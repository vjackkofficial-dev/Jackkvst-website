<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Services\DodoPayments;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Throwable;

class BillingController extends Controller
{
    public function checkout(Request $request, DodoPayments $dodo): JsonResponse
    {
        $plan = $request->validate(['plan' => ['required', 'in:monthly,yearly']])['plan'];
        $user = $request->user();

        if (! $dodo->configured()) {
            return response()->json(['message' => 'Payments are not set up yet. Please try again later.'], 503);
        }
        if ($user->subscription?->grantsAccess()) {
            return response()->json(['message' => 'You already have an active plan.'], 409);
        }

        // One free trial per account: anyone who ever had a plan pays from day one.
        $trialDays = $user->subscriptions()->exists() ? 0 : (int) Setting::pricing()['trialDays'];

        try {
            $url = $dodo->checkoutUrl($plan, $user->email, $user->name, $user->id, $trialDays, url('/my-account?checkout=done'));
        } catch (Throwable) {
            return response()->json(['message' => 'Could not start checkout. Please try again.'], 502);
        }

        return response()->json(['url' => $url]);
    }

    public function cancel(Request $request, DodoPayments $dodo): JsonResponse
    {
        $sub = $request->user()->subscription;
        if (! $sub || ! $sub->provider_id || ! $sub->grantsAccess()) {
            return response()->json(['message' => 'You have no active plan to cancel.'], 422);
        }
        try {
            $dodo->cancelAtPeriodEnd($sub->provider_id);
        } catch (Throwable) {
            return response()->json(['message' => 'Could not cancel right now. Please try again.'], 502);
        }
        $sub->forceFill(['cancelled_at' => now()])->save();

        return response()->json(['ok' => true]);
    }
}
