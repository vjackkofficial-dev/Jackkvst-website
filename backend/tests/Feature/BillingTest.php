<?php

namespace Tests\Feature;

use App\Models\Subscription;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class BillingTest extends TestCase
{
    use RefreshDatabase;

    private string $secret;

    protected function setUp(): void
    {
        parent::setUp();
        $this->secret = 'whsec_'.base64_encode('unit-test-secret');
        config([
            'dodo.webhook_key' => $this->secret,
            'dodo.api_key' => 'dodo_test_x',
            'dodo.products.monthly' => 'pdt_m',
            'dodo.products.yearly' => 'pdt_y',
        ]);
    }

    private function send(string $type, array $data, ?string $id = null, ?string $secretOverride = null, ?int $ts = null)
    {
        $body = json_encode(['type' => $type, 'data' => $data]);
        $id ??= 'msg_'.uniqid();
        $ts ??= time();
        $key = base64_decode(substr($secretOverride ?? $this->secret, 6));
        $sig = 'v1,'.base64_encode(hash_hmac('sha256', "$id.$ts.$body", $key, true));

        return $this->call('POST', '/webhooks/dodo', [], [], [], [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_WEBHOOK_ID' => $id,
            'HTTP_WEBHOOK_TIMESTAMP' => (string) $ts,
            'HTTP_WEBHOOK_SIGNATURE' => $sig,
        ], $body);
    }

    public function test_bad_signature_is_rejected(): void
    {
        $this->send('subscription.active', ['subscription_id' => 'sub_1'], null, 'whsec_'.base64_encode('other'))->assertStatus(401);
        $this->assertSame(0, Subscription::count());
    }

    public function test_old_timestamp_is_rejected(): void
    {
        $this->send('subscription.active', ['subscription_id' => 'sub_1'], null, null, time() - 4000)->assertStatus(401);
    }

    public function test_trial_then_renewal_then_cancel(): void
    {
        $user = User::factory()->create();
        $meta = ['user_id' => (string) $user->id, 'plan' => 'monthly', 'trial_days' => '14'];

        $this->send('subscription.active', ['subscription_id' => 'sub_1', 'metadata' => $meta, 'next_billing_date' => now()->addDays(14)->toIso8601String()])->assertOk();
        $sub = Subscription::first();
        $this->assertSame('trial', $sub->status);
        $this->assertTrue($sub->grantsAccess());
        $this->assertNotNull($sub->trial_ends_at);

        $this->send('subscription.renewed', ['subscription_id' => 'sub_1', 'metadata' => $meta, 'next_billing_date' => now()->addDays(44)->toIso8601String()])->assertOk();
        $this->assertSame('active', $sub->fresh()->status);

        $this->send('subscription.past_due', ['subscription_id' => 'sub_1', 'metadata' => $meta])->assertOk();
        $this->assertFalse($sub->fresh()->grantsAccess());

        $this->send('subscription.cancelled', ['subscription_id' => 'sub_1', 'metadata' => $meta])->assertOk();
        $this->assertSame('cancelled', $sub->fresh()->status);
        $this->assertSame(1, Subscription::count());
    }

    public function test_same_event_twice_is_applied_once(): void
    {
        $user = User::factory()->create();
        $data = ['subscription_id' => 'sub_9', 'metadata' => ['user_id' => (string) $user->id, 'plan' => 'yearly', 'trial_days' => '0']];
        $this->send('subscription.active', $data, 'msg_same')->assertOk();
        $this->send('subscription.active', $data, 'msg_same')->assertOk()->assertJson(['duplicate' => true]);
        $this->assertSame(1, Subscription::count());
        $this->assertSame('active', Subscription::first()->status);
    }

    public function test_checkout_needs_login(): void
    {
        $this->postJson('/billing/checkout', ['plan' => 'monthly'])->assertStatus(401);
    }

    public function test_checkout_returns_hosted_url_and_trial_once(): void
    {
        Http::fake(['*/checkouts' => Http::response(['checkout_url' => 'https://test.checkout.dodopayments.com/session/cks_1'], 200)]);
        $user = User::factory()->create();

        $this->actingAs($user)->postJson('/billing/checkout', ['plan' => 'monthly'])->assertOk()->assertJson(['url' => 'https://test.checkout.dodopayments.com/session/cks_1']);
        Http::assertSent(fn ($r) => $r['subscription_data']['trial_period_days'] === 14 && $r['product_cart'][0]['product_id'] === 'pdt_m' && $r['metadata']['user_id'] === (string) $user->id);

        // Someone who already had a plan gets no second free trial.
        Subscription::create(['user_id' => $user->id, 'plan' => 'monthly', 'status' => 'cancelled', 'provider_id' => 'sub_old']);
        Http::fake(['*/checkouts' => Http::response(['checkout_url' => 'https://x/y'], 200)]);
        $this->actingAs($user)->postJson('/billing/checkout', ['plan' => 'yearly'])->assertOk();
        Http::assertSent(fn ($r) => ! isset($r['subscription_data']) && $r['product_cart'][0]['product_id'] === 'pdt_y');
    }

    public function test_checkout_not_configured_gives_clear_error(): void
    {
        config(['dodo.products.monthly' => null]);
        $this->actingAs(User::factory()->create())->postJson('/billing/checkout', ['plan' => 'monthly'])->assertStatus(503);
    }

    public function test_user_with_plan_cannot_buy_again(): void
    {
        $user = User::factory()->create();
        Subscription::create(['user_id' => $user->id, 'plan' => 'monthly', 'status' => 'active', 'provider_id' => 'sub_a']);
        $this->actingAs($user)->postJson('/billing/checkout', ['plan' => 'monthly'])->assertStatus(409);
    }
}
