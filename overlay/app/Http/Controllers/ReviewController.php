<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Review;
use App\Models\Template;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request, Template $template)
    {
        $data = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ]);

        // Chỉ người đã thanh toán mẫu này mới được đánh giá
        abort_unless((Order::templateStatuses($request->user()->id)[$template->id] ?? null) === 'paid', 403);

        Review::updateOrCreate(['user_id' => $request->user()->id, 'template_id' => $template->id], $data);

        return back()->with('status', 'Cảm ơn bạn đã đánh giá.');
    }
}
