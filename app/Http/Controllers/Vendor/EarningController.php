<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Vendor;
use App\Support\Notifier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/** Ledger, payout history and payout requests. Money only leaves when admin marks it paid. */
class EarningController extends Controller
{
    public function index(Request $request)
    {
        $vendor = $request->user('vendor');

        return view('vendor.earnings', [
            'vendor' => $vendor,
            'balance' => $vendor->balance(),
            'available' => $vendor->availableBalance(),
            'pending' => $vendor->pendingEarnings(),
            'ledger' => $vendor->ledger()->latest('id')->paginate(25),
            'payouts' => $vendor->payouts()->latest('id')->take(10)->get(),
        ]);
    }

    public function requestPayout(Request $request)
    {
        $vendor = $request->user('vendor');
        $min = max((float) setting('vendor_min_payout', 500), 1);
        $data = $request->validate(['amount' => 'required|numeric|min:'.$min]);
        if (! $vendor->payout_method || ! $vendor->payout_account) {
            throw ValidationException::withMessages(['amount' => 'Add your payout account in Shop profile first.']);
        }

        // Lock the vendor row so two quick requests cannot both pass the balance check.
        $payout = DB::transaction(function () use ($vendor, $data) {
            $locked = Vendor::whereKey($vendor->id)->lockForUpdate()->first();
            if ((float) $data['amount'] > $locked->availableBalance()) {
                throw ValidationException::withMessages(['amount' => 'You can request up to '.money($locked->availableBalance()).' right now.']);
            }

            return $locked->payouts()->create([
                'amount' => round((float) $data['amount'], 2),
                'method' => $locked->payout_method,
                'account' => $locked->payout_account,
                'status' => 'requested',
            ]);
        });

        Notifier::send('Payout request from '.$vendor->shop_name, [
            'Amount' => money($payout->amount),
            'Method' => Vendor::PAYOUT_METHODS[$payout->method] ?? $payout->method,
            'Review' => route('admin.vendor-payouts.index'),
        ]);

        return back()->with('success', 'Payout of '.money($payout->amount).' requested.');
    }
}
