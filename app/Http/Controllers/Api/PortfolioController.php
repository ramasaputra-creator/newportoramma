<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CertificateResource;
use App\Http\Resources\ExperienceResource;
use App\Http\Resources\ProfileResource;
use App\Http\Resources\ProjectResource;
use App\Http\Resources\SkillResource;
use App\Models\Certificate;
use App\Models\Experience;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Skill;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    /** Return the public profile from GET /api/portfolio/profile. */
    public function profile(): JsonResponse
    {
        $profile = Profile::query()->first();

        if ($profile === null) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data profil belum dikonfigurasi.',
                'data' => null,
            ], 404);
        }

        return $this->success('Data profil berhasil diambil.', ProfileResource::make($profile)->resolve());
    }

    /** Return skills grouped by category from GET /api/portfolio/skills. */
    public function skills(): JsonResponse
    {
        $skills = Skill::query()->orderBy('category')->orderBy('name')->get();

        return $this->success(
            'Data skill berhasil diambil.',
            SkillResource::collection($skills)->resolve(),
            $skills->count(),
        );
    }

    /** Return published projects from GET /api/portfolio/projects. */
    public function projects(Request $request): JsonResponse
    {
        $query = Project::query()
            ->where('is_published', true)
            ->with('skills')
            ->latest();

        if ($request->filled('search')) {
            $search = (string) $request->query('search');
            $query->where(function ($builder) use ($search): void {
                $builder->where('title', 'like', "%{$search}%")
                    ->orWhere('summary', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $query->where('category', $request->query('category'));
        }

        $projects = $query->get();

        return $this->success(
            'Data proyek berhasil diambil.',
            ProjectResource::collection($projects)->resolve(),
            $projects->count(),
        );
    }

    /** Return a published project by slug from GET /api/portfolio/projects/{slug}. */
    public function projectDetail(string $slug): JsonResponse
    {
        $project = Project::query()
            ->where('is_published', true)
            ->with('skills')
            ->where('slug', $slug)
            ->firstOrFail();

        return $this->success('Detail proyek berhasil diambil.', ProjectResource::make($project)->resolve());
    }

    /** Return education and experience from GET /api/portfolio/experiences. */
    public function experiences(): JsonResponse
    {
        $experiences = Experience::query()
            ->orderByDesc('is_current')
            ->orderByDesc('start_date')
            ->get();

        return $this->success(
            'Data pengalaman berhasil diambil.',
            ExperienceResource::collection($experiences)->resolve(),
            $experiences->count(),
        );
    }

    /** Return certificates from GET /api/portfolio/certificates. */
    public function certificates(): JsonResponse
    {
        $certificates = Certificate::query()->orderByDesc('issued_date')->get();

        return $this->success(
            'Data sertifikat berhasil diambil.',
            CertificateResource::collection($certificates)->resolve(),
            $certificates->count(),
        );
    }

    private function success(string $message, mixed $data, ?int $total = null): JsonResponse
    {
        $response = [
            'status' => 'success',
            'message' => $message,
        ];

        if ($total !== null) {
            $response['total'] = $total;
        }

        $response['data'] = $data;

        return response()->json($response);
    }
}
