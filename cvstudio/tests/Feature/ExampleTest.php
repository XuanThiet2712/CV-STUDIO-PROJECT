<?php

namespace Tests\Feature;

use App\Models\Cv;
use App\Models\Design;
use App\Models\Template;
use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_load(): void
    {
        foreach (['/', '/templates', '/pricing', '/about', '/contact', '/login', '/register', '/terms', '/privacy'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_guest_and_normal_user_are_blocked(): void
    {
        $this->get('/cvs')->assertRedirect('/login');
        $this->actingAs(User::factory()->create())->get('/admin')->assertForbidden();
    }

    public function test_user_cannot_open_another_users_cv(): void
    {
        $cv = Cv::create(['user_id' => User::factory()->create()->id, 'title' => 'A', 'color' => '#4F46E5',
            'font' => 'Inter', 'layout' => 'one', 'data' => []]);

        $this->actingAs(User::factory()->create())->get("/cvs/{$cv->id}/edit")->assertForbidden();
    }

    public function test_unpaid_premium_template_cannot_be_used(): void
    {
        $template = Template::create(['name' => 'P', 'description' => 'P', 'price' => 1000, 'style' => 'modern']);

        $this->actingAs(User::factory()->create())->post('/cvs', ['title' => 'A', 'color' => '#4F46E5',
            'font' => 'Inter', 'layout' => 'one', 'template_id' => $template->id, 'data' => ['name' => 'A']])
            ->assertSessionHasErrors('template_id');
    }

    public function test_reset_link_is_sent_in_vietnamese(): void
    {
        Notification::fake();
        $user = User::factory()->create();

        $this->post('/forgot-password', ['email' => $user->email])->assertSessionHas('status');

        Notification::assertSentTo($user, ResetPassword::class,
            fn ($mail) => $mail->toMail($user)->subject === 'Đặt lại mật khẩu CV Studio');
    }

    public function test_pending_order_shows_transfer_qr(): void
    {
        config(['payment' => ['bank' => 'TESTBANK', 'account' => '000', 'holder' => 'TEST']]);
        $user = User::factory()->create();
        $order = \App\Models\Order::create(['user_id' => $user->id, 'total' => 49000, 'status' => 'pending']);

        $this->actingAs($user)->get('/orders')->assertOk()
            ->assertSee('img.vietqr.io/image/TESTBANK-000', false)->assertSee($order->transferCode());
    }

    public function test_security_headers_are_sent(): void
    {
        $this->get('/')->assertHeader('X-Content-Type-Options', 'nosniff')->assertHeader('X-Frame-Options', 'SAMEORIGIN');
    }

    public function test_only_buyers_can_review(): void
    {
        $template = Template::create(['name' => 'R', 'description' => 'R', 'price' => 1000, 'style' => 'classic']);
        $user = User::factory()->create();

        $this->actingAs($user)->post("/templates/{$template->id}/reviews", ['rating' => 5])->assertForbidden();

        $order = \App\Models\Order::create(['user_id' => $user->id, 'total' => 1000, 'status' => 'paid']);
        $order->items()->create(['template_id' => $template->id, 'name' => 'R', 'price' => 1000]);

        $this->actingAs($user)->post("/templates/{$template->id}/reviews", ['rating' => 5, 'comment' => 'Tot'])->assertRedirect();
        $this->assertDatabaseHas('reviews', ['template_id' => $template->id, 'rating' => 5]);
    }

    public function test_registration_requires_accepting_terms(): void
    {
        $data = ['name' => 'A', 'email' => 'a@example.com', 'password' => 'matkhau123', 'password_confirmation' => 'matkhau123'];

        $this->post('/register', $data)->assertSessionHasErrors('terms');
        $this->post('/register', $data + ['terms' => '1'])->assertRedirect('/dashboard');
        $this->assertDatabaseHas('users', ['email' => 'a@example.com']);
    }

    public function test_blocked_user_cannot_login_or_keep_session(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->get('/dashboard')->assertOk();

        $user->forceFill(['is_blocked' => true])->save();

        $this->actingAs($user)->get('/dashboard')->assertRedirect('/login');
        $this->assertGuest();
        $this->post('/login', ['email' => $user->email, 'password' => 'password'])->assertSessionHasErrors('email');
    }

    public function test_admin_can_block_normal_user_but_not_admin(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();
        $user = User::factory()->create();

        $this->actingAs($admin)->put("/admin/users/{$user->id}/block")->assertRedirect();
        $this->assertTrue((bool) $user->fresh()->is_blocked);
        $this->actingAs($admin)->put("/admin/users/{$admin->id}/block")->assertForbidden();
    }

    public function test_marketplace_filters_by_category(): void
    {
        $cat = \App\Models\Category::create(['name' => 'Cat']);
        Template::create(['name' => 'InCat', 'description' => 'x', 'price' => 0, 'style' => 'classic', 'category_id' => $cat->id]);
        Template::create(['name' => 'NoCat', 'description' => 'x', 'price' => 0, 'style' => 'classic']);

        $this->get('/templates?category='.$cat->id)->assertSee('InCat')->assertDontSee('NoCat');
    }

    public function test_admin_can_create_plan_shown_on_pricing(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();

        $this->actingAs($admin)->post('/admin/plans', ['name' => 'Goi Thu', 'price' => 12000, 'features' => "Quyen loi mot\nQuyen loi hai"])->assertRedirect();

        $this->get('/pricing')->assertSee('Goi Thu')->assertSee('Quyen loi hai');
    }

    public function test_dashboard_lists_recent_cvs_and_pending_orders(): void
    {
        $user = User::factory()->create();
        Cv::create(['user_id' => $user->id, 'title' => 'CV gan day', 'color' => '#4F46E5', 'font' => 'Inter', 'layout' => 'one', 'data' => []]);
        \App\Models\Order::create(['user_id' => $user->id, 'total' => 1000, 'status' => 'pending']);

        $this->actingAs($user)->get('/dashboard')->assertOk()->assertSee('CV gan day')->assertSee('1 đơn đang chờ');
    }

    public function test_checkout_flow_creates_pending_order_without_claiming_payment(): void
    {
        $template = Template::create(['name' => 'Tra phi', 'description' => 'x', 'price' => 50000, 'style' => 'modern']);
        $user = User::factory()->create();

        $this->actingAs($user)->post("/cart/{$template->id}")->assertRedirect('/cart');
        $this->get('/cart')->assertOk()->assertSee('Tra phi');
        $this->get('/checkout')->assertOk();

        $response = $this->post('/orders');
        $order = \App\Models\Order::first();
        $response->assertRedirect("/orders/{$order->id}");
        $this->assertSame('pending', $order->status);
        $this->assertSame(50000, (int) $order->total);

        $this->get("/orders/{$order->id}")->assertOk()->assertSee('Đã tạo đơn hàng')->assertDontSee('Thanh toán thành công');
        $this->actingAs(User::factory()->create())->get("/orders/{$order->id}")->assertForbidden();
    }

    public function test_free_template_order_is_paid_immediately(): void
    {
        $template = Template::create(['name' => 'Mien phi', 'description' => 'x', 'price' => 0, 'style' => 'classic']);
        $user = User::factory()->create();

        $this->actingAs($user)->post("/cart/{$template->id}");
        $this->post('/orders');

        $this->assertSame('paid', \App\Models\Order::first()->status);
        $this->get('/orders/'.\App\Models\Order::first()->id)->assertSee('Đã nhận mẫu miễn phí');
    }

    public function test_marketplace_shows_selected_template_panel(): void
    {
        Template::create(['name' => 'Mau A', 'description' => 'Mo ta A', 'price' => 0, 'style' => 'classic']);
        $b = Template::create(['name' => 'Mau B', 'description' => 'Mo ta B', 'price' => 20000, 'style' => 'expert']);

        $this->get('/templates?selected='.$b->id)->assertOk()->assertSee('Mo ta B')->assertSee('Đăng nhập để dùng mẫu này');
        $this->get('/templates?style=classic')->assertSee('Mau A')->assertDontSee('Mau B');
    }

    public function test_template_detail_page_shows_buy_panel(): void
    {
        $template = Template::create(['name' => 'Chi tiet A', 'description' => 'Mo ta chi tiet', 'price' => 30000, 'style' => 'modern']);

        $this->get("/templates/{$template->id}")->assertOk()->assertSee('Mo ta chi tiet')->assertSee('Đăng nhập để dùng mẫu này');
        $this->actingAs(User::factory()->create())->get("/templates/{$template->id}")->assertSee('Thêm vào giỏ');
    }

    private function pendingOrder(int $total = 49000): \App\Models\Order
    {
        config(['payment.webhook_key' => 'k', 'payment.account' => '123']);

        return \App\Models\Order::create(['user_id' => User::factory()->create()->id, 'total' => $total, 'status' => 'pending']);
    }

    public function test_sepay_webhook_marks_order_paid_and_ignores_repeat(): void
    {
        $order = $this->pendingOrder();
        $payload = ['id' => 9001, 'transferType' => 'in', 'transferAmount' => 49000, 'content' => 'cvs'.$order->id.' mua mau', 'accountNumber' => '123'];
        $headers = ['Authorization' => 'Apikey k'];

        $this->postJson('/webhooks/sepay', $payload)->assertUnauthorized();
        $this->postJson('/webhooks/sepay', $payload, ['Authorization' => 'Apikey sai'])->assertUnauthorized();
        $this->assertSame('pending', $order->fresh()->status);

        $this->postJson('/webhooks/sepay', $payload, $headers)->assertOk()->assertJson(['success' => true]);
        $this->assertSame('paid', $order->fresh()->status);

        $order->update(['status' => 'pending']);
        $this->postJson('/webhooks/sepay', $payload, $headers)->assertOk();
        $this->assertSame('pending', $order->fresh()->status);
        $this->assertDatabaseCount('payment_transactions', 1);
    }

    public function test_sepay_webhook_rejects_underpaid_wrong_account_and_outgoing_money(): void
    {
        $order = $this->pendingOrder();
        $headers = ['Authorization' => 'Apikey k'];
        $base = ['transferType' => 'in', 'transferAmount' => 49000, 'content' => 'CVS'.$order->id, 'accountNumber' => '123'];

        $this->postJson('/webhooks/sepay', ['id' => 1, 'transferAmount' => 1000] + $base, $headers)->assertOk();
        $this->postJson('/webhooks/sepay', ['id' => 2, 'accountNumber' => '999'] + $base, $headers)->assertOk();
        $this->postJson('/webhooks/sepay', ['id' => 3, 'transferType' => 'out'] + $base, $headers)->assertOk();

        $this->assertSame('pending', $order->fresh()->status);
        $this->assertDatabaseHas('payment_transactions', ['provider_id' => '1', 'status' => 'mismatch']);
    }

    public function test_webhook_is_disabled_without_key_and_status_endpoint_is_private(): void
    {
        config(['payment.webhook_key' => null]);
        $this->postJson('/webhooks/sepay', ['id' => 1], ['Authorization' => 'Apikey '])->assertUnauthorized();

        $order = $this->pendingOrder();
        $this->actingAs($order->user_id ? User::find($order->user_id) : User::factory()->create())
            ->getJson("/orders/{$order->id}/status")->assertOk()->assertJson(['status' => 'pending']);
        $this->actingAs(User::factory()->create())->getJson("/orders/{$order->id}/status")->assertForbidden();
    }

    public function test_simulate_command_marks_pending_order_paid(): void
    {
        $order = $this->pendingOrder();

        $this->artisan('payment:simulate', ['order' => $order->id])->assertSuccessful();

        $this->assertSame('paid', $order->fresh()->status);
        $this->artisan('payment:simulate', ['order' => $order->id])->assertFailed();
    }

    public function test_admin_dashboard_lists_pending_orders_with_approve_button(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();
        $order = \App\Models\Order::create(['user_id' => User::factory()->create()->id, 'total' => 49000, 'status' => 'pending']);

        $this->actingAs($admin)->get('/admin')->assertOk()->assertSee($order->transferCode())->assertSee('Duyệt');
        $this->put("/admin/orders/{$order->id}")->assertRedirect();
        $this->assertSame('paid', $order->fresh()->status);
    }

    public function test_home_shows_latest_templates_and_sections(): void
    {
        Template::create(['name' => 'Mau moi nhat', 'description' => 'x', 'price' => 0, 'style' => 'classic']);

        $this->get('/')->assertOk()->assertSee('Mau moi nhat')->assertSee('Làm CV trong ba bước')->assertSee('Đăng ký miễn phí');
        $this->actingAs(User::factory()->create())->get('/')->assertSee('Tạo CV mới');
    }

    public function test_error_pages_are_in_vietnamese(): void
    {
        $this->get('/khong-co-trang-nay')->assertNotFound()->assertSee('Không tìm thấy trang');
        $this->actingAs(User::factory()->create())->get('/admin')->assertForbidden()->assertSee('không có quyền');
    }

    public function test_all_cv_styles_are_shipped_and_render(): void
    {
        $this->assertGreaterThanOrEqual(9, Template::count());

        foreach (array_keys(Template::STYLES) as $style) {
            $this->assertTrue(Template::where('style', $style)->exists(), "Thiếu mẫu cho kiểu $style");
            $this->get('/templates?style='.$style)->assertOk();
        }
    }

    public function test_builder_opens_with_every_style_and_about_page_has_faq(): void
    {
        $user = User::factory()->create();

        foreach (Template::where('price', 0)->get() as $template) {
            $this->actingAs($user)->get('/cvs/create?template='.$template->id)->assertOk();
        }

        $this->get('/about')->assertOk()->assertSee('Câu hỏi thường gặp');
    }

    private function makeAdmin(): User
    {
        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();

        return $admin;
    }

    private function makeApprovedSeller(): User
    {
        $user = User::factory()->create();
        \App\Models\SellerProfile::create(['user_id' => $user->id, 'status' => 'approved', 'pitch' => 'x', 'payout_info' => 'MB 123']);

        return $user;
    }

    public function test_seller_application_is_encrypted_and_needs_admin_approval(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->get('/seller/listings/create')->assertForbidden();

        $data = ['pitch' => 'Toi lam nhan su', 'payout_info' => 'MB 123 NGUYEN A'];
        $this->post('/seller/apply', $data)->assertSessionHasErrors('terms');
        $this->post('/seller/apply', $data + ['terms' => '1'])->assertRedirect('/seller');

        $profile = \App\Models\SellerProfile::first();
        $this->assertSame('pending', $profile->status);
        $this->assertSame('MB 123 NGUYEN A', $profile->payout_info);
        $this->assertNotSame('MB 123 NGUYEN A', \Illuminate\Support\Facades\DB::table('seller_profiles')->value('payout_info'));
        $this->get('/seller/listings/create')->assertForbidden();

        $this->actingAs($user)->put("/admin/community/sellers/{$profile->id}/approved")->assertForbidden();
        $this->actingAs($this->makeAdmin())->put("/admin/community/sellers/{$profile->id}/approved")->assertRedirect();
        $this->actingAs($user)->get('/seller/listings/create')->assertOk();
    }

    public function test_community_listing_locked_preview_purchase_and_claim(): void
    {
        config(['community.commission' => 20]);
        $seller = $this->makeApprovedSeller();
        $cv = Cv::create(['user_id' => $seller->id, 'title' => 'CV Goc', 'color' => '#4F46E5', 'font' => 'Inter', 'layout' => 'one',
            'data' => ['name' => 'Nguyen Van A', 'email' => 'a@x.com', 'job' => 'Nhan su', 'summary' => 'TOM TAT HIEN THI', 'experience' => 'BI_MAT_KINH_NGHIEM', 'education' => 'Dai hoc']]);

        $this->actingAs($seller)->post('/seller/listings', ['cv_id' => $cv->id, 'title' => 'CV Nhan su', 'description' => 'Mo ta', 'price' => 50000, 'confirm' => '1'])->assertRedirect('/seller');
        $listing = \App\Models\CvListing::first();
        $this->assertSame('pending', $listing->status);
        $this->assertArrayNotHasKey('name', $listing->data);
        $this->assertArrayNotHasKey('email', $listing->data);

        $this->get('/community')->assertDontSee('CV Nhan su');
        $this->actingAs(User::factory()->create())->get("/community/{$listing->id}")->assertNotFound();

        $admin = $this->makeAdmin();
        $this->actingAs($admin)->put("/admin/community/listings/{$listing->id}/approved")->assertRedirect();

        $this->actingAs(User::factory()->create())->get('/community')->assertSee('CV Nhan su');
        $this->get("/community/{$listing->id}")->assertOk()->assertSee('TOM TAT HIEN THI')->assertSee('Kinh nghiệm')->assertDontSee('BI_MAT_KINH_NGHIEM');

        $this->actingAs($seller)->post("/community/{$listing->id}/buy")->assertForbidden();

        $buyer = User::factory()->create();
        $this->actingAs($buyer)->post("/community/{$listing->id}/buy")->assertRedirect();
        $order = \App\Models\ListingOrder::first();
        $this->assertSame('pending', $order->status);
        $this->assertSame(40000, (int) $order->seller_amount);
        $this->post("/purchases/{$order->id}/claim")->assertForbidden();
        $this->actingAs(User::factory()->create())->get("/purchases/{$order->id}")->assertForbidden();

        $this->actingAs($admin)->put("/admin/community/orders/{$order->id}/approve")->assertRedirect();
        $this->actingAs($buyer)->post("/purchases/{$order->id}/claim")->assertRedirect();

        $copy = Cv::where('user_id', $buyer->id)->first();
        $this->assertSame('BI_MAT_KINH_NGHIEM', $copy->data['experience']);
        $this->assertSame($buyer->name, $copy->data['name']);

        $this->post("/purchases/{$order->id}/claim")->assertRedirect("/cvs/{$copy->id}/edit");
        $this->assertSame(1, Cv::where('user_id', $buyer->id)->count());
    }

    public function test_listing_needs_enough_content_and_valid_price(): void
    {
        $seller = $this->makeApprovedSeller();
        $thin = Cv::create(['user_id' => $seller->id, 'title' => 'Ngan', 'color' => '#4F46E5', 'font' => 'Inter', 'layout' => 'one', 'data' => ['summary' => 'Mot muc']]);
        $base = ['cv_id' => $thin->id, 'title' => 'T', 'description' => 'D', 'confirm' => '1'];

        $this->actingAs($seller)->post('/seller/listings', $base + ['price' => 50000])->assertSessionHasErrors('cv_id');
        $this->post('/seller/listings', $base + ['price' => 5])->assertSessionHasErrors('price');
        $this->assertSame(0, \App\Models\CvListing::count());
    }

    public function test_avatar_update_and_cv_duplicate(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();

        $this->actingAs($user)->put('/profile/avatar', ['avatar' => 'khong-phai-anh'])->assertSessionHasErrors('avatar');
        $this->put('/profile/avatar', ['avatar' => 'data:image/jpeg;base64,/9j/4AAQSkZJRg=='])->assertSessionHasNoErrors();
        $this->assertStringStartsWith('data:image/jpeg', $user->fresh()->avatar);
        $this->put('/profile/avatar', ['avatar' => ''])->assertSessionHasNoErrors();
        $this->assertNull($user->fresh()->avatar);

        $cv = Cv::create(['user_id' => $user->id, 'title' => 'CV A', 'color' => '#4F46E5', 'font' => 'Inter', 'layout' => 'one', 'data' => ['name' => 'A']]);
        $this->actingAs($other)->post("/cvs/{$cv->id}/duplicate")->assertForbidden();
        $this->actingAs($user)->post("/cvs/{$cv->id}/duplicate")->assertRedirect();
        $this->assertSame(2, Cv::where('user_id', $user->id)->count());
        $this->assertTrue(Cv::where('title', 'CV A (bản sao)')->exists());
    }

    public function test_previews_have_sample_avatar_and_wide_grid(): void
    {
        $this->get('/templates')->assertOk()->assertSee('tplGrid', false)->assertSee('<svg', false)->assertSee('sheetModal', false);
        $this->get('/')->assertOk()->assertSee('Nguyễn Minh Anh')->assertSee('Trần Quốc Bảo');
        $this->get('/community')->assertOk()->assertSee('tpl-grid', false);
    }

    private function sampleDoc(array $override = []): array
    {
        return ['v' => 1, 'page' => ['bg' => '#ffffff'], 'elements' => [array_merge([
            'id' => 'e1', 'type' => 'text', 'name' => 'Ten', 'x' => 10, 'y' => 10, 'w' => 200, 'h' => 40,
            'fill' => 'none', 'stroke' => 'none', 'sw' => 0, 'radius' => 0, 'opacity' => 1,
            'text' => 'Xin chao', 'font' => 'Inter', 'size' => 20, 'weight' => 700, 'italic' => false,
            'align' => 'left', 'color' => '#111827', 'lh' => 1.4, 'ls' => 0, 'upper' => false,
        ], $override)]];
    }

    public function test_designer_saves_updates_and_lists_designs(): void
    {
        $user = User::factory()->create();
        $png = 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==';
        $doc = $this->sampleDoc();
        $doc['elements'][] = ['id' => 'e2', 'type' => 'image', 'name' => 'Anh', 'x' => 0, 'y' => 0, 'w' => 100, 'h' => 100, 'fill' => 'none', 'stroke' => '#ffffff', 'sw' => 4, 'radius' => 9999, 'opacity' => 1, 'src' => $png, 'fit' => 'cover'];

        $this->actingAs($user)->get('/designs')->assertOk()->assertSee('Thiết kế CV tự do');
        $this->get('/designs/create?preset=dark')->assertOk()->assertSee('window.DESIGNER', false);

        $res = $this->postJson('/designs', ['title' => 'Mau cua toi', 'doc' => $doc, 'thumb' => 'data:image/jpeg;base64,/9j/4AAQSkZJRg=='])->assertOk();
        $design = Design::first();
        $this->assertSame($design->id, $res->json('id'));
        $this->assertSame('Xin chao', $design->doc['elements'][0]['text']);

        $doc['elements'][0]['text'] = 'Da sua';
        $this->putJson("/designs/{$design->id}", ['title' => 'Mau moi', 'doc' => $doc])->assertOk();
        $this->assertSame('Da sua', $design->fresh()->doc['elements'][0]['text']);
        $this->assertNotNull($design->fresh()->thumb);

        $this->get("/designs/{$design->id}/edit")->assertOk()->assertSee('Da sua');
        $this->get('/designs')->assertSee('Mau moi');
    }

    public function test_designer_rejects_unsafe_or_invalid_documents(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $this->postJson('/designs', ['title' => 'x', 'doc' => $this->sampleDoc(['color' => 'red'])])->assertStatus(422);
        $this->postJson('/designs', ['title' => 'x', 'doc' => $this->sampleDoc(['font' => 'Comic Sans'])])->assertStatus(422);
        $this->postJson('/designs', ['title' => 'x', 'doc' => $this->sampleDoc(['type' => 'script'])])->assertStatus(422);
        $this->postJson('/designs', ['title' => 'x', 'doc' => $this->sampleDoc(['w' => 0])])->assertStatus(422);

        $img = fn (string $src) => $this->sampleDoc(['type' => 'image', 'src' => $src, 'fit' => 'cover']);
        $this->postJson('/designs', ['title' => 'x', 'doc' => $img('javascript:alert(1)')])->assertStatus(422);
        $this->postJson('/designs', ['title' => 'x', 'doc' => $img('data:image/svg+xml;base64,PHN2Zz48L3N2Zz4=')])->assertStatus(422);
        $this->postJson('/designs', ['title' => 'x', 'doc' => $img('data:image/png;base64,@@@@')])->assertStatus(422);

        $many = $this->sampleDoc();
        $many['elements'] = array_map(fn ($i) => array_merge($many['elements'][0], ['id' => "e$i"]), range(1, 81));
        $this->postJson('/designs', ['title' => 'x', 'doc' => $many])->assertStatus(422);

        $this->assertSame(0, Design::count());
    }

    public function test_designs_are_private_duplicable_and_limited(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $design = Design::create(['user_id' => $owner->id, 'title' => 'Rieng', 'doc' => $this->sampleDoc()]);

        $this->get('/designs')->assertRedirect('/login');
        $this->actingAs($other)->get("/designs/{$design->id}/edit")->assertForbidden();
        $this->putJson("/designs/{$design->id}", ['title' => 'x', 'doc' => $this->sampleDoc()])->assertForbidden();
        $this->post("/designs/{$design->id}/duplicate")->assertForbidden();
        $this->delete("/designs/{$design->id}")->assertForbidden();
        $this->assertSame('Rieng', $design->fresh()->title);

        $this->actingAs($owner)->post("/designs/{$design->id}/duplicate")->assertRedirect();
        $this->assertTrue(Design::where('title', 'Rieng (bản sao)')->exists());

        for ($i = Design::where('user_id', $owner->id)->count(); $i < 30; $i++) {
            Design::create(['user_id' => $owner->id, 'title' => "D$i", 'doc' => $this->sampleDoc()]);
        }
        $this->postJson('/designs', ['title' => 'Thua', 'doc' => $this->sampleDoc()])->assertStatus(422);
    }

    private function docWith(array $texts): array
    {
        $base = $this->sampleDoc()['elements'][0];

        return ['v' => 1, 'page' => ['bg' => '#ffffff'], 'elements' => array_map(
            fn ($text, $i) => array_merge($base, ['id' => 'e'.($i + 1), 'text' => $text, 'y' => 10 + $i * 50]),
            $texts, array_keys($texts)
        )];
    }

    private function scratchDesign(User $user, array $texts, array $extra = []): Design
    {
        return Design::create($extra + ['user_id' => $user->id, 'title' => 'Ve tay', 'origin' => 'scratch',
            'thumb' => 'data:image/jpeg;base64,/9j/4AAQkZJRg==', 'doc' => $this->docWith($texts)]);
    }

    public function test_design_origin_only_moves_away_from_scratch(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $this->postJson('/designs', ['title' => 'A', 'doc' => $this->sampleDoc()])->assertOk();
        $this->assertSame('preset', Design::first()->origin, 'thiếu nguồn gốc thì coi là không bán được');

        $this->postJson('/designs', ['title' => 'B', 'doc' => $this->sampleDoc(), 'origin' => 'scratch'])->assertOk();
        $scratch = Design::where('title', 'B')->first();
        $this->assertSame('scratch', $scratch->origin);

        $this->putJson("/designs/{$scratch->id}", ['title' => 'B', 'doc' => $this->sampleDoc(), 'origin' => 'import'])->assertOk();
        $this->assertSame('import', $scratch->fresh()->origin);
        $this->putJson("/designs/{$scratch->id}", ['title' => 'B', 'doc' => $this->sampleDoc(), 'origin' => 'scratch'])->assertOk();
        $this->assertSame('import', $scratch->fresh()->origin, 'không quay lại thành tự thiết kế');

        $this->postJson('/designs', ['title' => 'C', 'doc' => $this->sampleDoc(), 'origin' => 'purchased'])->assertStatus(422);
    }

    public function test_designer_ai_endpoint_validates_and_calls_the_service(): void
    {
        $this->postJson('/designs/ai', ['mode' => 'improve', 'text' => 'x'])->assertUnauthorized();
        $this->actingAs(User::factory()->create());

        $this->postJson('/designs/ai', ['mode' => 'hack', 'text' => 'x'])->assertStatus(422);
        $this->postJson('/designs/ai', ['mode' => 'improve', 'text' => ''])->assertStatus(422);

        config(['ai.key' => null]);
        $this->postJson('/designs/ai', ['mode' => 'improve', 'text' => 'Xin chao'])->assertStatus(422)->assertJsonFragment(['message' => 'Chưa cấu hình GEMINI_API_KEY trong file .env.']);

        config(['ai.key' => 'test-key']);
        \Illuminate\Support\Facades\Http::fake(['generativelanguage.googleapis.com/*' => \Illuminate\Support\Facades\Http::response(
            ['candidates' => [['content' => ['parts' => [['text' => 'Ket qua AI']]]]]])]);
        $this->postJson('/designs/ai', ['mode' => 'improve', 'text' => 'Xin chao'])->assertOk()->assertJson(['result' => 'Ket qua AI']);
        \Illuminate\Support\Facades\Http::assertSent(fn ($r) => str_contains($r->body(), 'Xin chao') && $r->hasHeader('x-goog-api-key', 'test-key'));
    }

    public function test_import_endpoint_returns_only_own_cv(): void
    {
        $owner = User::factory()->create();
        $cv = Cv::create(['user_id' => $owner->id, 'title' => 'CV A', 'color' => '#0F766E', 'font' => 'Georgia', 'layout' => 'one', 'data' => ['name' => 'A', 'job' => 'Ke toan']]);

        $this->actingAs(User::factory()->create())->getJson("/designs/import/{$cv->id}")->assertForbidden();
        $this->actingAs($owner)->getJson("/designs/import/{$cv->id}")->assertOk()
            ->assertJson(['color' => '#0F766E', 'font' => 'Georgia', 'style' => 'classic', 'data' => ['job' => 'Ke toan']]);
        $this->get('/designs/create?preset=blank')->assertOk()->assertSee('Nhập từ CV của tôi')->assertSee('Trợ lý AI')->assertSee('Hoàn tác');
    }

    public function test_preset_fingerprint_detects_copied_sample_text(): void
    {
        $this->assertTrue(\App\Support\PresetFingerprint::matches($this->docWith(['ART DIRECTOR', 'Chuyên viên Marketing', 'Noi dung rieng'])));
        $this->assertFalse(\App\Support\PresetFingerprint::matches($this->docWith(['ART DIRECTOR', 'Noi dung rieng', 'Khac nua'])));
    }

    public function test_only_original_designs_can_be_listed_for_sale(): void
    {
        $seller = $this->makeApprovedSeller();
        $ok = ['title' => 'Mau', 'description' => 'Mo ta', 'price' => 40000, 'confirm' => '1'];
        $texts = ['Tieu de rieng', 'Noi dung rieng', 'Dong ba', 'Dong bon', 'Dong nam'];

        $this->actingAs(User::factory()->create())->get('/seller/designs/create')->assertForbidden();

        $preset = $this->scratchDesign($seller, $texts, ['origin' => 'preset']);
        $import = $this->scratchDesign($seller, $texts, ['origin' => 'import']);
        $bought = $this->scratchDesign($seller, $texts, ['origin' => 'purchased']);
        $noThumb = $this->scratchDesign($seller, $texts, ['thumb' => null]);
        $few = $this->scratchDesign($seller, ['Chi', 'Hai dong']);
        $copied = $this->scratchDesign($seller, ['ART DIRECTOR', 'Chuyên viên Marketing', 'Dong ba', 'Dong bon', 'Dong nam']);

        $this->actingAs($seller)->get('/seller/designs/create')->assertOk();
        foreach ([$preset, $import, $bought, $noThumb, $few, $copied] as $design) {
            $this->post('/seller/designs', $ok + ['design_id' => $design->id])->assertSessionHasErrors('design_id');
        }
        $this->post('/seller/designs', ['design_id' => $preset->id, 'title' => 'x', 'description' => 'x', 'price' => 40000])->assertSessionHasErrors('confirm');
        $this->assertSame(0, \App\Models\CvListing::count());

        $good = $this->scratchDesign($seller, $texts);
        $this->post('/seller/designs', $ok + ['design_id' => $good->id])->assertRedirect('/seller');
        $listing = \App\Models\CvListing::first();
        $this->assertSame('design', $listing->kind);
        $this->assertSame('pending', $listing->status);
        $this->assertSame('Noi dung rieng', $listing->design_doc['elements'][1]['text']);
    }

    public function test_design_listing_hides_source_until_purchase_then_copy_is_not_sellable(): void
    {
        config(['community.commission' => 20]);
        $seller = $this->makeApprovedSeller();
        $design = $this->scratchDesign($seller, ['Tieu de rieng', 'BI_MAT_THIET_KE', 'Dong ba', 'Dong bon', 'Dong nam']);
        $admin = $this->makeAdmin();

        $this->actingAs($seller)->post('/seller/designs', ['design_id' => $design->id, 'title' => 'Mau ve tay', 'description' => 'Mo ta', 'price' => 40000, 'confirm' => '1']);
        $listing = \App\Models\CvListing::first();
        $this->actingAs($admin)->get('/admin/community')->assertOk()->assertSee('design-view', false)->assertSee('Mau ve tay');
        $this->put("/admin/community/listings/{$listing->id}/approved")->assertRedirect();

        $buyer = User::factory()->create();
        $this->actingAs($buyer)->get('/community')->assertSee('Mau ve tay')->assertSee('design-thumb', false)->assertDontSee('BI_MAT_THIET_KE');
        $this->get("/community/{$listing->id}")->assertOk()->assertSee('Thiết kế tự do')->assertDontSee('BI_MAT_THIET_KE');

        $this->post("/community/{$listing->id}/buy")->assertRedirect();
        $order = \App\Models\ListingOrder::first();
        $this->post("/purchases/{$order->id}/claim")->assertForbidden();
        $this->actingAs($admin)->put("/admin/community/orders/{$order->id}/approve");

        $this->actingAs($buyer)->post("/purchases/{$order->id}/claim")->assertRedirect();
        $copy = Design::where('user_id', $buyer->id)->first();
        $this->assertSame('purchased', $copy->origin);
        $this->assertSame('BI_MAT_THIET_KE', $copy->doc['elements'][1]['text']);
        $this->assertSame($copy->id, $order->fresh()->design_id);
        $this->post("/purchases/{$order->id}/claim")->assertRedirect("/designs/{$copy->id}/edit");
        $this->assertSame(1, Design::where('user_id', $buyer->id)->count());

        \App\Models\SellerProfile::create(['user_id' => $buyer->id, 'status' => 'approved', 'pitch' => 'x', 'payout_info' => 'x']);
        $this->post('/seller/designs', ['design_id' => $copy->id, 'title' => 'Ban lai', 'description' => 'x', 'price' => 40000, 'confirm' => '1'])->assertSessionHasErrors('design_id');
        $this->assertSame(1, \App\Models\CvListing::count());
        $this->putJson("/designs/{$copy->id}", ['title' => 'x', 'doc' => $this->sampleDoc(), 'origin' => 'scratch'])->assertOk();
        $this->assertSame('purchased', $copy->fresh()->origin);
    }

    public function test_workspace_sidebar_is_shown_on_account_pages(): void
    {
        $this->actingAs(User::factory()->create());

        foreach (['/dashboard', '/cvs', '/designs', '/orders', '/favorites', '/seller', '/purchases'] as $url) {
            $this->get($url)->assertOk()->assertSee('ws-nav', false)->assertSee('Thiết kế tự do');
        }
    }
}
