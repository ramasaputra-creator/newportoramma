<?php

namespace Tests\Feature;

use App\Models\Certificate;
use App\Models\Experience;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Skill;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortfolioRequirementsTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_portfolio_get_endpoints_return_profile_skills_projects_experience_and_certificates(): void
    {
        $profile = Profile::factory()->create(['full_name' => 'Ramma Saputra']);
        $skill = Skill::factory()->create(['name' => 'Laravel']);
        $project = Project::factory()->create([
            'title' => 'API Portofolio',
            'is_published' => true,
        ]);
        $project->skills()->attach($skill);
        $experience = Experience::factory()->create(['title' => 'Web Developer']);
        $certificate = Certificate::factory()->create(['title' => 'Laravel Dasar']);

        $this->getJson('/api/portfolio/profile')
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.id', $profile->id)
            ->assertJsonPath('data.full_name', 'Ramma Saputra')
            ->assertJsonMissingPath('data.created_at')
            ->assertJsonMissingPath('data.updated_at');

        $this->getJson('/api/portfolio/skills')
            ->assertOk()
            ->assertJsonPath('data.0.name', 'Laravel')
            ->assertJsonMissingPath('data.0.created_at')
            ->assertJsonMissingPath('data.0.updated_at');

        $this->getJson('/api/portfolio/projects')
            ->assertOk()
            ->assertJsonPath('data.0.slug', 'api-portofolio')
            ->assertJsonPath('data.0.skills.0.name', 'Laravel')
            ->assertJsonMissingPath('data.0.created_at')
            ->assertJsonMissingPath('data.0.updated_at');

        $this->getJson('/api/portfolio/projects/api-portofolio')
            ->assertOk()
            ->assertJsonPath('data.id', $project->id)
            ->assertJsonMissingPath('data.created_at')
            ->assertJsonMissingPath('data.updated_at');

        $this->getJson('/api/portfolio/experiences')
            ->assertOk()
            ->assertJsonPath('data.0.id', $experience->id)
            ->assertJsonMissingPath('data.0.created_at')
            ->assertJsonMissingPath('data.0.updated_at');

        $this->getJson('/api/portfolio/certificates')
            ->assertOk()
            ->assertJsonPath('data.0.id', $certificate->id)
            ->assertJsonMissingPath('data.0.created_at')
            ->assertJsonMissingPath('data.0.updated_at');
    }

    public function test_project_search_filters_public_projects_without_exposing_drafts(): void
    {
        Project::factory()->create([
            'title' => 'Aplikasi Laravel',
            'is_published' => true,
        ]);
        Project::factory()->create([
            'title' => 'Aplikasi HTML',
            'is_published' => true,
        ]);
        Project::factory()->create([
            'title' => 'Draft Laravel',
            'is_published' => false,
        ]);

        $this->getJson('/api/portfolio/projects?search=Laravel')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.title', 'Aplikasi Laravel');
    }

    public function test_contact_message_is_sanitized_and_persisted_with_created_status(): void
    {
        $this->postJson('/api/portfolio/messages', [
            'sender_name' => '<strong>Ramma</strong>',
            'sender_email' => 'ramma@example.com',
            'subject' => '<b>Kerja sama</b>',
            'body' => '<p>Saya ingin berdiskusi tentang proyek ini.</p>',
        ])
            ->assertCreated()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.sender_name', 'Ramma')
            ->assertJsonPath('data.subject', 'Kerja sama')
            ->assertJsonPath('data.body', 'Saya ingin berdiskusi tentang proyek ini.');

        $this->assertDatabaseHas('messages', [
            'sender_name' => 'Ramma',
            'sender_email' => 'ramma@example.com',
            'subject' => 'Kerja sama',
            'body' => 'Saya ingin berdiskusi tentang proyek ini.',
        ]);
    }

    public function test_contact_message_returns_custom_json_validation_errors_without_saving(): void
    {
        $this->postJson('/api/portfolio/messages', [
            'sender_name' => 'Al',
            'sender_email' => 'bukan-email',
            'subject' => '',
            'body' => 'Pendek',
        ])
            ->assertUnprocessable()
            ->assertJsonPath('status', 'error')
            ->assertJsonPath('message', 'Validasi data gagal. Silakan periksa kembali form isian Anda.')
            ->assertJsonValidationErrors(['sender_name', 'sender_email', 'subject', 'body']);

        $this->assertDatabaseCount('messages', 0);
    }

    public function test_contact_message_returns_the_custom_email_length_validation_message(): void
    {
        $this->postJson('/api/portfolio/messages', [
            'sender_name' => 'Ramma Saputra',
            'sender_email' => str_repeat('a', 64).'@'.str_repeat('b', 188).'.com',
            'subject' => 'Kerja sama',
            'body' => 'Saya ingin berdiskusi tentang sebuah proyek.',
        ])
            ->assertUnprocessable()
            ->assertJsonFragment(['Alamat email pengirim maksimal terdiri dari 255 karakter.']);

        $this->assertDatabaseCount('messages', 0);
    }

    public function test_admin_can_complete_skill_crud_and_unauthenticated_requests_are_rejected(): void
    {
        $this->getJson('/api/v1/admin/skills')->assertUnauthorized();

        $admin = User::factory()->create(['is_admin' => true]);
        $token = $admin->createToken('test-token', ['manage:projects'])->plainTextToken;
        $headers = ['Authorization' => 'Bearer '.$token];

        $created = $this->postJson('/api/v1/admin/skills', [
            'name' => 'Tailwind CSS',
            'category' => 'Frontend',
            'level' => 'Intermediate',
        ], $headers)
            ->assertCreated()
            ->assertJsonPath('data.name', 'Tailwind CSS');
        $skillId = $created->json('data.id');

        $this->assertDatabaseHas('skills', [
            'id' => $skillId,
            'name' => 'Tailwind CSS',
            'category' => 'Frontend',
        ]);

        $this->patchJson("/api/v1/admin/skills/{$skillId}", [
            'level' => 'Advanced',
        ], $headers)
            ->assertOk()
            ->assertJsonPath('data.level', 'Advanced');

        $this->deleteJson("/api/v1/admin/skills/{$skillId}", [], $headers)
            ->assertNoContent();

        $this->assertDatabaseMissing('skills', ['id' => $skillId]);
    }

    public function test_portfolio_login_alias_returns_an_ok_status_and_a_sanctum_token(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@example.com',
            'password' => 'correct-horse-battery',
            'is_admin' => true,
        ]);

        $this->postJson('/api/login', [
            'email' => $admin->email,
            'password' => 'correct-horse-battery',
        ])
            ->assertOk()
            ->assertJsonStructure(['token', 'user' => ['name', 'email']]);
    }
}
