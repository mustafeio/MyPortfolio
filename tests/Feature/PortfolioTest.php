<?php

namespace Tests\Feature;

use App\Models\Certificate;
use App\Models\Education;
use App\Models\Message;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Setting;
use App\Models\Skill;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortfolioTest extends TestCase
{
    use RefreshDatabase;

    private const PAGES = ['/', '/about', '/skills', '/projects', '/certificates', '/education', '/contact'];

    private function admin(): User
    {
        $user = User::factory()->create();
        $user->is_admin = true;
        $user->save();

        return $user;
    }

    public function test_pages_load_with_an_empty_database(): void
    {
        foreach (self::PAGES as $page) {
            $this->get($page)->assertOk();
        }
    }

    public function test_pages_load_with_content(): void
    {
        Profile::create(['full_name' => 'Owner', 'email' => 'owner@example.com']);
        Skill::create(['name' => 'Linux', 'category' => 'Systems', 'proficiency' => 'Intermediate']);
        Education::create(['institution' => 'Uni', 'qualification' => 'BSc', 'start_date' => '2024-09-01']);
        Project::create(['title' => 'Plain', 'description' => 'Text']);
        Certificate::create(['title' => 'Cert', 'issuer' => 'Google', 'issue_date' => '2026-07-27']);

        foreach (self::PAGES as $page) {
            $this->get($page)->assertOk()->assertDontSee('00:00:00');
        }

        $this->get('/education')->assertSee('Sep 2024 – Present');
        $this->get('/certificates')->assertSee('Google, July 2026');
        $this->get('/contact')->assertSee('mailto:owner@example.com', false);
    }

    public function test_home_shows_the_featured_project(): void
    {
        Project::create(['title' => 'Star', 'description' => 'Text', 'is_featured' => true]);
        foreach (['One', 'Two', 'Three'] as $title) {
            Project::create(['title' => "Newer {$title}", 'description' => 'Text']);
        }

        $this->assertSame('Star', $this->get('/')->viewData('project')->title);
    }

    public function test_home_shows_the_professional_certificate_and_a_timeline(): void
    {
        foreach (['Second' => '2026-05-28', 'Google Professional Certificate' => '2026-07-27', 'First' => '2026-03-17', 'Undated' => null] as $title => $date) {
            Certificate::create(['title' => $title, 'issuer' => 'Google', 'issue_date' => $date]);
        }

        $response = $this->get('/')->assertOk()->assertSee('Google, July 2026');

        $this->assertSame('Google Professional Certificate', $response->viewData('mainCertificate')->title);
        $this->assertSame(['Undated', 'First', 'Second'], $response->viewData('timeline')->pluck('title')->all());
    }

    public function test_social_links_from_settings_are_shown(): void
    {
        Setting::create(['key' => 'github_url', 'value' => 'https://github.com/example']);

        $this->get('/contact')->assertSee('https://github.com/example')->assertSee('aria-label="GitHub"', false)->assertDontSee('LinkedIn');
    }

    public function test_a_visitor_can_send_a_message(): void
    {
        $this->post('/contact', [
            'name' => 'Visitor',
            'email' => 'visitor@example.com',
            'message' => 'Hello, I would like to talk.',
        ])->assertRedirect('/contact')->assertSessionHas('success');

        $this->assertDatabaseHas('messages', ['email' => 'visitor@example.com', 'is_read' => false]);
        $this->actingAs($this->admin())->get('/admin/messages')->assertSee('Visitor');
    }

    public function test_invalid_and_spam_messages_are_not_saved(): void
    {
        $this->post('/contact', ['name' => '', 'email' => 'nope', 'message' => 'x'])
            ->assertSessionHasErrors(['name', 'email', 'message']);

        $this->post('/contact', [
            'name' => 'Bot',
            'email' => 'bot@example.com',
            'message' => 'Buy cheap things now',
            'website' => 'https://spam.example',
        ]);

        $this->assertSame(0, Message::count());
    }

    public function test_certificate_edit_form_keeps_the_issue_date(): void
    {
        $certificate = Certificate::create(['title' => 'Cert', 'issuer' => 'Google', 'issue_date' => '2026-07-27']);

        $this->actingAs($this->admin())
            ->get("/admin/certificates/{$certificate->id}/edit")
            ->assertSee('value="2026-07-27"', false);
    }

    public function test_admin_pages_reject_non_admins(): void
    {
        $this->get('/admin')->assertRedirect('/login');
        $this->actingAs(User::factory()->create())->get('/admin')->assertForbidden();
    }

    public function test_every_admin_page_loads(): void
    {
        $this->actingAs($this->admin());

        // Nothing filled in yet: the dashboard says what is missing.
        $this->get('/admin')->assertOk()->assertSee('No projects');

        Project::create(['title' => 'P', 'description' => 'Text']);
        Certificate::create(['title' => 'C', 'issuer' => 'Google']);
        Skill::create(['name' => 'S', 'category' => 'Systems']);
        Education::create(['institution' => 'I', 'qualification' => 'Q']);
        Message::create(['name' => 'V', 'email' => 'v@example.com', 'message' => 'Hello there']);
        Setting::create(['key' => 'github_url', 'value' => 'https://github.com/example']);

        $this->get('/admin')->assertOk()->assertDontSee('No projects');

        foreach (['projects', 'certificates', 'skills', 'education'] as $section) {
            $this->get("/admin/{$section}")->assertOk();
            $this->get("/admin/{$section}/create")->assertOk();
            $this->get("/admin/{$section}/1/edit")->assertOk();
        }

        foreach (['profile', 'settings', 'messages', 'messages/1'] as $page) {
            $this->get("/admin/{$page}")->assertOk();
        }
    }

    public function test_social_links_are_saved_on_the_dashboard_and_shown_on_the_site(): void
    {
        $this->actingAs($this->admin());

        // The missing https:// is added.
        $this->put('/admin/social-links', ['github_url' => 'github.com/example', 'whatsapp_url' => 'https://wa.me/252000000'])
            ->assertSessionHasNoErrors()
            ->assertSessionHas('social_saved');

        foreach (['/', '/contact', '/admin'] as $page) {
            $this->get($page)->assertOk()->assertSee('https://github.com/example')->assertSee('https://wa.me/252000000');
        }

        // Saving the other settings leaves the links alone.
        $this->put('/admin/settings', ['site_title' => 'My site'])->assertSessionHasNoErrors();
        $this->get('/')->assertSee('https://github.com/example');

        // An empty field hides its icon.
        $this->put('/admin/social-links', ['github_url' => '']);
        $this->get('/')->assertDontSee('https://github.com/example');
    }

    public function test_unsafe_social_links_and_visitors_are_rejected(): void
    {
        $this->put('/admin/social-links', ['github_url' => 'https://github.com/x'])->assertRedirect('/login');

        $this->actingAs($this->admin())
            ->put('/admin/social-links', ['github_url' => 'javascript:alert(1)'])
            ->assertSessionHasErrorsIn('social', ['github_url']);

        $this->assertDatabaseMissing('settings', ['key' => 'github_url']);
    }

    public function test_every_layout_has_the_light_mode_button(): void
    {
        $this->get('/')->assertSee('data-theme-toggle', false);
        $this->get('/login')->assertSee('data-theme-toggle', false);
        $this->actingAs($this->admin())->get('/admin')->assertSee('data-theme-toggle', false);
    }
}
