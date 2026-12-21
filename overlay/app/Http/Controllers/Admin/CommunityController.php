<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CvListing;
use App\Models\ListingOrder;
use App\Models\SellerProfile;
use Illuminate\Http\Request;

class CommunityController extends Controller
{
    public function index()
    {
        return view('admin.community', [
            'applications' => SellerProfile::with('user')->where('status', 'pending')->latest()->get(),
            'listings' => CvListing::with('user')->where('status', 'pending')->latest()->get(),
            'orders' => ListingOrder::with(['listing', 'user'])->where('status', 'pending')->latest()->get(),
            'sellers' => SellerProfile::with('user')->where('status', 'approved')->get(),
            'earned' => ListingOrder::join('cv_listings', 'cv_listings.id', '=', 'listing_orders.listing_id')
                ->where('listing_orders.status', 'paid')
                ->selectRaw('cv_listings.user_id as seller_id, sum(listing_orders.seller_amount) as total')
                ->groupBy('cv_listings.user_id')->pluck('total', 'seller_id'),
        ]);
    }

    public function sellerDecision(SellerProfile $profile, string $decision)
    {
        abort_unless(in_array($decision, ['approved', 'rejected'], true), 404);
        $profile->update(['status' => $decision]);

        return back()->with('status', $decision === 'approved' ? 'Đã duyệt người bán.' : 'Đã từ chối đăng ký.');
    }

    public function listingDecision(Request $request, CvListing $listing, string $decision)
    {
        abort_unless(in_array($decision, ['approved', 'rejected'], true), 404);
        $note = $request->validate(['note' => ['nullable', 'string', 'max:300']])['note'] ?? null;
        $listing->update(['status' => $decision, 'review_note' => $decision === 'rejected' ? $note : null]);

        return back()->with('status', $decision === 'approved' ? 'Đã duyệt CV.' : 'Đã từ chối CV.');
    }

    public function approveOrder(ListingOrder $order)
    {
        abort_unless($order->status === 'pending', 422);
        $order->update(['status' => 'paid']);

        return back()->with('status', 'Đã duyệt đơn '.$order->transferCode().'.');
    }
}
