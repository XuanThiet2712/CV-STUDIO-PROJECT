<?php

namespace Tests\Feature;

use App\Models\Cv;
use App\Models\Template;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_load(): void
    {
        foreach (['/', '/templates', '/pricing', '/about', '/contact', '/login', '/register'] as $url) {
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
}
