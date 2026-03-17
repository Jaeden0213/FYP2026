<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StoreItem;
use App\Models\Redemption;
use App\Models\UserAchievementTier;
use App\Services\StoreService;

class StoreController extends Controller
{
    public function index()
    {
        $items = StoreItem::where('is_active', true)->get();
        return view('store.index', compact('items'));
    }

    public function redeem($id, StoreService $service)
    {
        $item = StoreItem::findOrFail($id);
        $service->redeem(auth()->user(), $item);

        return back()->with('success', 'Redeemed successfully! Your voucher QR has been generated.');
    }

    public function inventory()
    {
        $redemptions = Redemption::with('storeItem')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        $myAchievements = UserAchievementTier::with('tier.achievement')
            ->where('user_id', auth()->id())
            ->where('is_claimed', true)
            ->latest()
            ->get();

        return view('inventory.index', compact('redemptions', 'myAchievements'));
    }

    public function verifyVoucher($token)
    {
        $redemption = Redemption::with('storeItem', 'user')
            ->where('qr_token', $token)
            ->first();

        if (!$redemption) {
            return view('inventory.verify', [
                'success' => false,
                'message' => 'Invalid voucher QR code.',
            ]);
        }

        if ($redemption->used_at) {
            return view('inventory.verify', [
                'success' => false,
                'message' => 'This voucher has already been used.',
                'redemption' => $redemption,
            ]);
        }

        if ($redemption->expires_at && now()->greaterThan($redemption->expires_at)) {
            return view('inventory.verify', [
                'success' => false,
                'message' => 'This voucher has expired.',
                'redemption' => $redemption,
            ]);
        }

        $redemption->update([
            'used_at' => now(),
            'status' => 'redeemed',
        ]);

        return view('inventory.verify', [
            'success' => true,
            'message' => 'Voucher verified successfully.',
            'redemption' => $redemption,
        ]);
    }
}