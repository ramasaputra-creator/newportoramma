<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class PortfolioApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_api_returns_only_published_projects(): void
    {
        $published = Project::factory()->create([
            'title' => 'Proyek Terbit',
            'is_published' => true,
        ]);
        $draft = Project::factory()->create([
            'title' => 'Proyek Draft',
            'is_published' => false,
        ]);

        $this->getJson('/api/v1/projects')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $published->id)
            ->assertJsonPath('data.0.title', 'Proyek Terbit');

        $this->getJson("/api/v1/projects/{$published->id}")
            ->assertOk()
            ->assertJsonPath('data.title', 'Proyek Terbit');

        $this->getJson("/api/v1/projects/{$draft->id}")->assertNotFound();
    }

    public function test_admin_can_login_and_complete_project_crud(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@example.com',
            'password' => 'correct-horse-battery',
            'is_admin' => true,
        ]);
        $token = $this->postJson('/api/v1/auth/login', [
            'email' => $admin->email,
            'password' => 'correct-horse-battery',
        ])->assertCreated()->json('token');

        $headers = ['Authorization' => 'Bearer '.$token];
        $projectData = [
            'title' => 'Proyek Baru',
            'description' => 'Deskripsi proyek yang cukup lengkap.',
            'tech_stack' => ['Laravel', 'Tailwind CSS'],
            'is_published' => true,
        ];
        $created = $this->postJson('/api/v1/admin/projects', $projectData, $headers)
            ->assertCreated()
            ->assertJsonPath('data.title', 'Proyek Baru');
        $projectId = $created->json('data.id');

        $this->assertDatabaseHas('projects', [
            'id' => $projectId,
            'is_published' => true,
        ]);

        $this->getJson('/api/v1/admin/projects', $headers)
            ->assertOk()
            ->assertJsonPath('data.0.id', $projectId);

        $this->patchJson("/api/v1/admin/projects/{$projectId}", [
            'title' => 'Proyek Diperbarui',
        ], $headers)
            ->assertOk()
            ->assertJsonPath('data.title', 'Proyek Diperbarui');

        $this->deleteJson("/api/v1/admin/projects/{$projectId}", [], $headers)
            ->assertNoContent();

        $deletedProject = Project::withTrashed()->findOrFail($projectId);
        $this->assertSoftDeleted($deletedProject);
        $this->getJson('/api/v1/admin/projects', $headers)
            ->assertOk()
            ->assertJsonPath('data.0.is_deleted', true);
        $this->getJson('/api/v1/projects')->assertJsonCount(0, 'data');

        $this->postJson("/api/v1/admin/projects/{$projectId}/restore", [], $headers)
            ->assertOk()
            ->assertJsonPath('data.is_deleted', false);

        $this->assertNotSoftDeleted($deletedProject->fresh());
        $this->getJson('/api/v1/projects')->assertJsonCount(1, 'data');
    }

    public function test_project_crud_requires_an_admin_token(): void
    {
        $this->getJson('/api/v1/admin/projects')->assertUnauthorized();

        $user = User::factory()->create();
        $token = $user->createToken('test-token', ['manage:projects'])->plainTextToken;

        $this->getJson('/api/v1/admin/projects', [
            'Authorization' => 'Bearer '.$token,
        ])->assertForbidden();
    }

    public function test_admin_can_revoke_their_token(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $token = $admin->createToken('test-token', ['manage:projects'])->plainTextToken;
        $headers = ['Authorization' => 'Bearer '.$token];

        $this->postJson('/api/v1/auth/logout', [], $headers)->assertOk();
        $this->assertDatabaseCount('personal_access_tokens', 0);
        Auth::forgetGuards();

        $this->getJson('/api/v1/admin/projects', $headers)->assertUnauthorized();
    }

    public function test_contact_api_saves_valid_messages_and_rejects_invalid_data(): void
    {
        $message = [
            'name' => 'Ramma Saputra',
            'email' => 'ramma@example.com',
            'subject' => 'Kerja sama',
            'message' => 'Saya ingin berdiskusi tentang sebuah proyek.',
        ];

        $this->postJson('/api/v1/messages', $message)
            ->assertCreated()
            ->assertJsonPath('message', 'Pesan berhasil dikirim.');

        $this->assertDatabaseHas('contact_messages', [
            'email' => 'ramma@example.com',
            'subject' => 'Kerja sama',
        ]);

        $this->postJson('/api/v1/messages', ['email' => 'bukan-email'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'email', 'subject', 'message']);

        $this->assertDatabaseCount('contact_messages', 1);
    }

    public function test_non_admin_accounts_cannot_obtain_a_management_token(): void
    {
        $user = User::factory()->create([
            'email' => 'member@example.com',
            'password' => 'correct-horse-battery',
            'is_admin' => false,
        ]);

        $this->postJson('/api/v1/auth/login', [
            'email' => $user->email,
            'password' => 'correct-horse-battery',
        ])->assertUnprocessable()
            ->assertJsonValidationErrors(['email']);

        $this->assertDatabaseCount('personal_access_tokens', 0);
    }

    public function test_frontend_pages_render_with_the_built_assets(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('projectsList', false)
            ->assertSee('Database aktif:', false)
            ->assertSee('24312112')
            ->assertSee('IF 24 Cx')
            ->assertSee('Universitas Teknokrat Indonesia')
            ->assertSee('11 Agustus 2006')
            ->assertSee('Laravel')
            ->assertSee('data-theme-toggle', false)
            ->assertSee('sm:grid-cols-2', false)
            ->assertSee('lg:grid-cols-3', false);

        $this->get('/contact')
            ->assertOk()
            ->assertSee('contactForm', false)
            ->assertSee('data-theme-toggle', false);

        $this->get('/admin')
            ->assertOk()
            ->assertSee('Portfolio CMS')
            ->assertSee('data-theme-toggle', false)
            ->assertSee('projectImagePreview', false)
            ->assertSee('projectDeleteDialog', false);

        $this->get('/admin/login')
            ->assertOk()
            ->assertSee('adminLoginForm', false)
            ->assertSee('Masuk administrator');
    }
}
