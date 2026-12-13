<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->string('slug')->nullable()->unique();
            $table->string('category')->default('Web Development');
            $table->string('summary')->default('');
            $table->string('thumbnail_url')->nullable();
            $table->string('github_url')->nullable();
            $table->boolean('is_featured')->default(false);
        });

        DB::table('projects')->select(['id', 'title', 'description'])->orderBy('id')->each(function (object $project): void {
            $baseSlug = Str::slug($project->title) ?: 'project-'.$project->id;
            $slug = $baseSlug;
            $suffix = 1;

            while (DB::table('projects')->where('slug', $slug)->exists()) {
                $slug = $baseSlug.'-'.$suffix++;
            }

            DB::table('projects')->where('id', $project->id)->update([
                'slug' => $slug,
                'summary' => Str::limit(strip_tags($project->description), 255),
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropColumn(['category', 'summary', 'thumbnail_url', 'github_url', 'is_featured']);
            $table->dropUnique(['slug']);
            $table->dropColumn('slug');
        });
    }
};
