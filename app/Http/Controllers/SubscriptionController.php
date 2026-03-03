<?php

namespace App\Http\Controllers;

use App\Models\Church;
use App\Models\Subscription;
use Illuminate\Http\Request;

class SubscriptionController extends Controller
{
    public function subscribe(Request $request, $churchId)
    {
        $request->validate([
            'amount' => 'required|numeric|min:0',
            'duration_months' => 'required|integer|min:1',
        ]);

        $church = Church::findOrFail($churchId);

        $subscription = Subscription::create([
            'church_id' => $churchId,
            'amount' => $request->amount,
            'expires_at' => now()->addMonths($request->duration_months),
        ]);

        return response()->json([
            'message' => 'Subscription created successfully',
            'subscription' => $subscription,
        ], 201);
    }

    public function billing($churchId)
    {
        $church = Church::findOrFail($churchId);

        $subscriptions = Subscription::where('church_id', $churchId)
            ->latest()
            ->paginate(20);

        return response()->json([
            'subscriptions' => $subscriptions,
        ]);
    }
}