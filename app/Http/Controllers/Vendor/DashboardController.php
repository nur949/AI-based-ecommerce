<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $vendor = $request->user('vendor');
        $month = now('Asia/Dhaka')->startOfMonth()->utc();

        return view('vendor.dashboard', [
            'vendor' => $vendor,
            'balance' => $vendor->balance(),
            'available' => $vendor->availableBalance(),
            'pending' => $vendor->pendingEarnings(),
            'monthSales' => (float) $vendor->orders()->where('created_at', '>=', $month)
                ->whereHas('order', fn ($o) => $o->whereNotIn('status', ['cancelled', 'returned']))->sum('items_total'),
            'toPack' => $vendor->orders()->where('fulfillment', 'new')
                ->whereHas('order', fn ($o) => $o->whereIn('status', ['pending', 'confirmed', 'processing']))->count(),
            'productCounts' => [
                'live' => $vendor->products()->where('is_active', true)->where('is_approved', true)->count(),
                'review' => $vendor->products()->where('is_approved', false)->count(),
                'low' => $vendor->products()->where('is_active', true)->where('stock', '<=', 5)->count(),
            ],
            'recent' => $vendor->orders()->with('order:id,order_number,status,created_at')->latest()->take(8)->get(),
        ]);
    }
}
