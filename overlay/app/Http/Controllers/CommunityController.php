<?php

namespace App\Http\Controllers;

use App\Models\Cv;
use App\Models\CvListing;
use App\Models\Design;
use App\Models\ListingOrder;
use App\Models\Template;
use Illuminate\Http\Request;

class CommunityController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'sort' => ['nullable', 'in:newest,price_asc,price_desc'],
        ]);

        $query = CvListing::with('user')->where('status', 'approved')
            ->when($filters['q'] ?? null, fn ($q, $term) => $q->where('title', 'like', "%{$term}%"));

        match ($filters['sort'] ?? 'newest') {
            'price_asc' => $query->orderBy('price'),
            'price_desc' => $query->orderByDesc('price'),
            default => $query->latest('id'),
        };

        return view('community.index', ['listings' => $query->paginate(12)->withQueryString(), 'filters' => $filters]);
    }

    public function show(Request $request, CvListing $listing)
    {
        $user = $request->user();
        $canView = $listing->status === 'approved' || ($user && ($user->id === $listing->user_id || $user->is_admin));
        abort_unless($canView, 404);

        return view('community.show', [
            'listing' => $listing->load('user'),
            'isOwner' => $user && $user->id === $listing->user_id,
            'order' => $user ? ListingOrder::where('user_id', $user->id)->where('listing_id', $listing->id)->first() : null,
        ]);
    }

    public function buy(Request $request, CvListing $listing)
    {
        abort_unless($listing->status === 'approved', 404);
        abort_if($listing->user_id === $request->user()->id, 403, 'Bạn không thể mua CV của chính mình.');

        $commission = max(0, min(100, (int) config('community.commission')));

        $order = ListingOrder::firstOrCreate(
            ['user_id' => $request->user()->id, 'listing_id' => $listing->id],
            ['price' => $listing->price, 'seller_amount' => intdiv($listing->price * (100 - $commission), 100), 'status' => 'pending']
        );

        return redirect()->route('community.orders.show', $order);
    }

    public function purchases(Request $request)
    {
        return view('community.purchases', [
            'orders' => ListingOrder::with('listing')->where('user_id', $request->user()->id)->latest()->get(),
        ]);
    }

    public function orderShow(Request $request, ListingOrder $order)
    {
        abort_unless($order->user_id === $request->user()->id, 403);

        return view('community.order', ['order' => $order->load('listing')]);
    }

    public function claim(Request $request, ListingOrder $order)
    {
        abort_unless($order->user_id === $request->user()->id && $order->status === 'paid', 403);

        if ($order->listing->kind === 'design') {
            return $this->claimDesign($request, $order);
        }

        if ($order->cv_id && ($cv = Cv::where('user_id', $order->user_id)->find($order->cv_id))) {
            return redirect()->route('cvs.edit', $cv);
        }

        $listing = $order->listing;
        $user = $request->user();
        $usable = Template::availableFor($user->id)->pluck('id')->contains($listing->template_id);

        $cv = Cv::create([
            'user_id' => $user->id,
            'title' => mb_substr($listing->title, 0, 80).' (bản sao)',
            'color' => $listing->color,
            'font' => $listing->font,
            'layout' => $listing->layout,
            'template_id' => $usable ? $listing->template_id : null,
            'data' => ($listing->data ?? []) + ['name' => $user->name, 'email' => $user->email],
        ]);
        $order->update(['cv_id' => $cv->id]);

        return redirect()->route('cvs.edit', $cv)->with('status', 'Đã tạo bản sao trong tài khoản của bạn. Hãy điền thông tin cá nhân và chỉnh lại cho phù hợp.');
    }

    private function claimDesign(Request $request, ListingOrder $order)
    {
        if ($order->design_id && ($existing = Design::where('user_id', $order->user_id)->find($order->design_id))) {
            return redirect()->route('designs.edit', $existing);
        }

        if (Design::where('user_id', $order->user_id)->count() >= 30) {
            return back()->with('status', 'Bạn đã đạt tối đa 30 thiết kế. Hãy xóa bớt rồi nhận lại.');
        }

        $listing = $order->listing;
        $design = Design::create([
            'user_id' => $order->user_id,
            'title' => mb_substr($listing->title, 0, 80).' (đã mua)',
            'doc' => $listing->design_doc,
            'thumb' => $listing->thumb,
            'origin' => 'purchased',
        ]);
        $order->update(['design_id' => $design->id]);

        return redirect()->route('designs.edit', $design)->with('status', 'Đã thêm thiết kế vào tài khoản. Bạn sửa được chữ, ảnh và màu. Thiết kế đã mua không được bán lại.');
    }
}
