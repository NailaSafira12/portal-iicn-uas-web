<?php

namespace Tests\Feature;

use App\Models\News;
use App\Models\StudentProject;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortalFeatureTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_public_portal_pages_and_portfolio_render_successfully(): void
    {
        $this->get('/')->assertOk()->assertSee('Institut Informatika Cerdas Nusantara');
        $this->get('/profil')->assertOk()->assertSee('Visi');
        $this->get('/program-studi')->assertOk()->assertSee('S1 Informatika');
        $this->get('/fasilitas')->assertOk()->assertSee('Laboratorium Kecerdasan Buatan');
        $this->get('/berita')->assertOk();
        $this->get('/pengumuman')->assertOk();
        $this->get('/portofolio')->assertOk()->assertSee('EcoPulse');
    }

    public function test_public_portfolio_can_filter_by_tag_and_view_detail(): void
    {
        $response = $this->get('/portofolio?tag=cybersecurity');
        $response->assertOk();
        $response->assertSee('ShieldNet');
        $response->assertDontSee('KampusPay');

        $project = StudentProject::where('slug', 'ecopulse-pemantauan-kualitas-udara-iot')->firstOrFail();
        $this->get('/portofolio/'.$project->slug)
            ->assertOk()
            ->assertSee($project->title)
            ->assertSee('Rizky Pratama');
    }

    public function test_editor_is_forbidden_from_admin_only_modules_including_users(): void
    {
        $editor = User::where('role', 'editor')->firstOrFail();

        $this->actingAs($editor)->get('/admin')->assertOk();
        $this->actingAs($editor)->get('/admin/projects')->assertOk();
        $this->actingAs($editor)->get('/admin/tags')->assertOk();
        $this->actingAs($editor)->get('/admin/news')->assertOk();
        $this->actingAs($editor)->get('/admin/announcements')->assertOk();

        // Editor must receive HTTP 403 on admin-only routes
        $this->actingAs($editor)->get('/admin/users')->assertStatus(403);
        $this->actingAs($editor)->get('/admin/settings')->assertStatus(403);
        $this->actingAs($editor)->get('/admin/study-programs')->assertStatus(403);
        $this->actingAs($editor)->get('/admin/facilities')->assertStatus(403);
    }

    public function test_admin_can_access_user_management_and_create_user(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();

        $this->actingAs($admin)->get('/admin/users')->assertOk();

        $response = $this->actingAs($admin)->post('/admin/users', [
            'name' => 'Editor Baru',
            'email' => 'editor.baru@iicn.ac.id',
            'role' => 'editor',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect('/admin/users');
        $this->assertDatabaseHas('users', [
            'email' => 'editor.baru@iicn.ac.id',
            'role' => 'editor',
        ]);
    }

    public function test_editor_can_create_student_project_with_tags_and_validation_works(): void
    {
        $editor = User::where('role', 'editor')->firstOrFail();
        $tags = Tag::take(2)->pluck('id')->all();

        $invalid = $this->actingAs($editor)->post('/admin/projects', [
            'title' => '',
        ]);
        $invalid->assertSessionHasErrors(['title', 'student_name', 'student_nim', 'summary', 'description', 'year']);

        $response = $this->actingAs($editor)->post('/admin/projects', [
            'title' => 'SmartLibrary: Katalog Digital Kampus',
            'student_name' => 'Andi Wijaya',
            'student_nim' => '2310114099',
            'summary' => 'Sistem katalog buku digital berbasis web.',
            'description' => 'Deskripsi lengkap proyek SmartLibrary.',
            'year' => 2026,
            'is_published' => '1',
            'tags' => $tags,
        ]);

        $response->assertRedirect('/admin/projects');
        $project = StudentProject::where('student_nim', '2310114099')->firstOrFail();
        $this->assertCount(2, $project->tags);
    }

    public function test_duplicate_slug_is_rejected_by_server_validation(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $existing = News::firstOrFail();

        $response = $this->actingAs($admin)->post('/admin/news', [
            'title' => 'Berita Duplikat',
            'slug' => $existing->slug,
            'content' => 'Konten berita.',
        ]);

        $response->assertSessionHasErrors(['slug']);
    }
}
