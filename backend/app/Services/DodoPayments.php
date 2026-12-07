<?php

namespace App\Services;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use RuntimeException;

/** Small wrapper around the Dodo Payments REST API. */
class DodoPayments
{
    public function configured(): bool
    {
        return filled(config('dodo.api_key')) && filled(config('dodo.products.monthly')) && filled(config('dodo.products.yearly'));
    }

    private function http(): PendingRequest
    {
        $base = config('dodo.mode') === 'live_mode' ? 'https://live.dodopayments.com' : 'https://test.dodopayments.com';

        return Http::baseUrl($base)->withToken(config('dodo.api_key'))->acceptJson()->timeout(20);
    }

    /** Returns the hosted checkout address the customer is sent to. */
    public function checkoutUrl(string $plan, string $email, string $name, int $userId, int $trialDays, string $returnUrl): string
    {
        $body = [
            'product_cart' => [['product_id' => config("dodo.products.$plan"), 'quantity' => 1]],
            'customer' => ['email' => $email, 'name' => $name],
            'return_url' => $returnUrl,
            // Comes back in the webhook, so we know whose payment it is.
            'metadata' => ['user_id' => (string) $userId, 'plan' => $plan, 'trial_days' => (string) $trialDays],
        ];
        if ($trialDays > 0) {
            $body['subscription_data'] = ['trial_period_days' => $trialDays];
        }

        $res = $this->http()->post('/checkouts', $body);
        if (! $res->successful() || ! $res->json('checkout_url')) {
            report(new RuntimeException('Dodo checkout failed: '.$res->status().' '.$res->body()));
            throw new RuntimeException('Could not start checkout.');
        }

        return $res->json('checkout_url');
    }

    /** Stops renewals; the customer keeps access until the paid period ends. */
    public function cancelAtPeriodEnd(string $subscriptionId): void
    {
        $res = $this->http()->patch("/subscriptions/$subscriptionId", ['cancel_at_next_billing_date' => true]);
        if (! $res->successful()) {
            report(new RuntimeException('Dodo cancel failed: '.$res->status().' '.$res->body()));
            throw new RuntimeException('Could not cancel the subscription.');
        }
    }

    /** Standard Webhooks signature check. $raw must be the untouched request body. */
    public function verifyWebhook(string $raw, ?string $id, ?string $timestamp, ?string $signature): bool
    {
        $secret = (string) config('dodo.webhook_key');
        if ($secret === '' || ! $id || ! $timestamp || ! $signature) {
            return false;
        }
        if (abs(time() - (int) $timestamp) > 300) {
            return false;   // too old or from the future (replay protection)
        }
        $key = str_starts_with($secret, 'whsec_') ? base64_decode(substr($secret, 6)) : $secret;
        $expected = base64_encode(hash_hmac('sha256', "$id.$timestamp.$raw", $key, true));

        foreach (explode(' ', $signature) as $part) {
            [$version, $sig] = array_pad(explode(',', $part, 2), 2, '');
            if ($version === 'v1' && hash_equals($expected, $sig)) {
                return true;
            }
        }

        return false;
    }
}
