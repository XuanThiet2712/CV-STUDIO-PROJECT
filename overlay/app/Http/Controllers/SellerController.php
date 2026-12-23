<?php

namespace App\Http\Controllers;

use App\Models\Cv;
use App\Models\CvListing;
use App\Models\Design;
use App\Models\ListingOrder;
use App\Models\SellerProfile;
use App\Support\PresetFingerprint;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;

class SellerController extends Controller
{
    public function index(Request $request)
    {
        $profile = SellerProfile::where('user_id', $request->user()->id)->first();
        $listings = collect();
        $sales = collect();

        if ($profile?->status === 'approved') {
            $listings = CvListing::where('user_id', $request->user()->id)->latest()->get();
            $sales = ListingOrder::whereIn('listing_id', $listings->pluck('id'))->where('status', 'paid')->get();
        }

        return view('seller.index', [
            'profile' => $profile,
            'listings' => $listings,
            'salesCount' => $sales->countBy('listing_id'),
            'earnings' => $sales->sum('seller_amount'),
            'commission' => config('community.commission'),
        ]);
    }

    public function apply(Request $request)
    {
        $existing = SellerProfile::where('user_id', $request->user()->id)->first();
        abort_if($existing && in_array($existing->status, ['pending', 'approved'], true), 403);

        $data = $request->validate([
            'pitch' => ['required', 'string', 'max:600'],
            'payout_info' => ['required', 'string', 'max:300'],
            'terms' => ['accepted'],
        ], ['terms.accepted' => 'Bạn cần đồng ý với các điều kiện dành cho người bán.']);

        SellerProfile::updateOrCreate(
            ['user_id' => $request->user()->id],
            ['pitch' => $data['pitch'], 'payout_info' => $data['payout_info'], 'status' => 'pending']
        );

        return redirect()->route('seller.index')->with('status', 'Đã gửi đăng ký. Chúng tôi sẽ xem xét và phản hồi.');
    }

    public function createListing(Request $request)
    {
        $this->requireApproved($request);

        return view('seller.listing-form', ['cvs' => Cv::where('user_id', $request->user()->id)->latest('updated_at')->get()]);
    }

    public function storeListing(Request $request)
    {
        $this->requireApproved($request);
        $userId = $request->user()->id;

        $data = $request->validate([
            'cv_id' => ['required', Rule::exists('cvs', 'id')->where('user_id', $userId)],
            'title' => ['required', 'string', 'max:100'],
            'description' => ['required', 'string', 'max:800'],
            'price' => ['required', 'integer', 'min:10000', 'max:2000000'],
            'confirm' => ['accepted'],
        ], ['confirm.accepted' => 'Bạn cần xác nhận nội dung là của bạn và đã bỏ thông tin nhạy cảm.']);

        $cv = Cv::with('template')->where('user_id', $userId)->findOrFail($data['cv_id']);

        // Bản chụp chỉ giữ nội dung, bỏ họ tên, email, điện thoại, địa chỉ và ảnh
        $snapshot = array_filter(
            Arr::only($cv->data ?? [], array_merge(['job'], array_keys(CvListing::SECTIONS))),
            fn ($value) => is_string($value) && trim($value) !== ''
        );

        if (count(array_intersect_key($snapshot, CvListing::SECTIONS)) < 2) {
            return back()->withInput()->withErrors(['cv_id' => 'CV cần có ít nhất hai mục nội dung (ví dụ kinh nghiệm và học vấn).']);
        }

        CvListing::create([
            'user_id' => $userId,
            'template_id' => $cv->template_id,
            'title' => $data['title'],
            'description' => $data['description'],
            'price' => $data['price'],
            'style' => $cv->template?->style ?? 'classic',
            'color' => $cv->color,
            'font' => $cv->font,
            'layout' => $cv->layout,
            'data' => $snapshot,
            'status' => 'pending',
        ]);

        return redirect()->route('seller.index')->with('status', 'Đã gửi CV để duyệt. CV hiện công khai sau khi được duyệt.');
    }

    public function createDesignListing(Request $request)
    {
        $this->requireApproved($request);
        $own = Design::where('user_id', $request->user()->id);

        return view('seller.design-form', [
            'designs' => (clone $own)->where('origin', 'scratch')->latest('updated_at')->get(),
            'blocked' => (clone $own)->where('origin', '!=', 'scratch')->count(),
        ]);
    }

    public function storeDesignListing(Request $request)
    {
        $this->requireApproved($request);
        $userId = $request->user()->id;

        $data = $request->validate([
            'design_id' => ['required', Rule::exists('designs', 'id')->where('user_id', $userId)],
            'title' => ['required', 'string', 'max:100'],
            'description' => ['required', 'string', 'max:800'],
            'price' => ['required', 'integer', 'min:10000', 'max:2000000'],
            'confirm' => ['accepted'],
        ], ['confirm.accepted' => 'Bạn cần xác nhận đây là thiết kế do chính bạn vẽ từ đầu.']);

        $design = Design::where('user_id', $userId)->findOrFail($data['design_id']);
        $fail = fn (string $message) => back()->withInput()->withErrors(['design_id' => $message]);

        if ($design->origin !== 'scratch') {
            return $fail('Chỉ bán được thiết kế tự vẽ từ trang trắng. Thiết kế này bắt đầu từ mẫu có sẵn, nhập từ CV hoặc đã mua nên không bán được.');
        }

        if (! $design->thumb) {
            return $fail('Hãy mở thiết kế và bấm Lưu để tạo hình xem trước.');
        }

        if (count($design->doc['elements'] ?? []) < 5) {
            return $fail('Thiết kế cần có ít nhất 5 phần tử.');
        }

        if (PresetFingerprint::matches($design->doc)) {
            return $fail('Thiết kế dùng lại nội dung của mẫu có sẵn nên không bán được. Hãy thay bằng nội dung của bạn.');
        }

        CvListing::create([
            'user_id' => $userId, 'kind' => 'design', 'title' => $data['title'], 'description' => $data['description'],
            'price' => $data['price'], 'style' => 'classic', 'color' => '#4F46E5', 'font' => 'Inter', 'layout' => 'one',
            'data' => [], 'design_doc' => $design->doc, 'thumb' => $design->thumb, 'status' => 'pending',
        ]);

        return redirect()->route('seller.index')->with('status', 'Đã gửi thiết kế để duyệt. Thiết kế hiện công khai sau khi được duyệt.');
    }

    public function destroyListing(Request $request, CvListing $listing)
    {
        abort_unless($listing->user_id === $request->user()->id, 403);
        $listing->update(['status' => 'unlisted']);

        return back()->with('status', 'Đã gỡ CV khỏi cửa hàng.');
    }

    private function requireApproved(Request $request): void
    {
        abort_unless(SellerProfile::where('user_id', $request->user()->id)->where('status', 'approved')->exists(), 403, 'Bạn chưa là người bán.');
    }
}
