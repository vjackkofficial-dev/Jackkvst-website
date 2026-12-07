<?php

namespace App\Http\Controllers;

use App\Models\Subscription;
use App\Models\User;
use App\Services\DodoPayments;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class DodoWebhookController extends Controller
{
    public function handle(Request $request, DodoPayments $dodo)
    {
        $raw = $request->getContent();
        if (! $dodo->verifyWebhook($raw, $request->header('webhook-id'), $request->header('webhook-timestamp'), $request->header('webhook-signature'))) {
            return response()->json(['error' => 'Invalid signature'], 401);
        }

        // Dodo may send the same event more than once.
        $id = $request->header('webhook-id');
        if (! Cache::add("dodo.webhook.$id", 1, now()->addDays(7))) {
            return response()->json(['ok' => true, 'duplicate' => true]);
        }

        $event = json_decode($raw, true) ?: [];
        $type = (string) ($event['type'] ?? '');
        $data = (array) ($event['data'] ?? []);

        if (str_starts_with($type, 'subscription.')) {
            $this->subscriptionEvent($type, $data);
        }

        return response()->json(['ok' => true]);
    }

    private function subscriptionEvent(string $type, array $d): void
    {
        $providerId = $d['subscription_id'] ?? null;
        if (! $providerId) {
            return;
        }
        $meta = (array) ($d['metadata'] ?? []);
        $sub = Subscription::where('provider_id', $providerId)->first();

        $userId = $sub?->user_id
            ?? (isset($meta['user_id']) ? User::whereKey((int) $meta['user_id'])->value('id') : null)
            ?? User::where('email', strtolower((string) ($d['customer']['email'] ?? '')))->value('id');
        if (! $userId) {
            Log::warning('Dodo webhook for unknown user', ['type' => $type, 'subscription' => $providerId]);

            return;
        }

        $sub ??= new Subscription(['user_id' => $userId, 'provider_id' => $providerId, 'plan' => ($meta['plan'] ?? 'monthly'), 'status' => 'incomplete']);
        $next = ! empty($d['next_billing_date']) ? Carbon::parse($d['next_billing_date']) : $sub->renews_at;
        $trialDays = (int) ($meta['trial_days'] ?? 0);

        switch ($type) {
            case 'subscription.active':
                if ($trialDays > 0 && ! $sub->exists) {
                    $sub->status = 'trial';
                    $sub->trial_ends_at = now()->addDays($trialDays);
                } elseif ($sub->status !== 'trial') {
                    $sub->status = 'active';
                }
                break;
            case 'subscription.renewed':
                $sub->status = 'active';
                break;
            case 'subscription.past_due':
            case 'subscription.on_hold':
                $sub->status = 'past_due';
                break;
            case 'subscription.cancelled':
            case 'subscription.expired':
            case 'subscription.failed':
                $sub->status = 'cancelled';
                $sub->cancelled_at ??= now();
                break;
            default: // subscription.updated and others: only keep dates in sync
                break;
        }

        $sub->renews_at = $next;
        $sub->save();
    }
}
