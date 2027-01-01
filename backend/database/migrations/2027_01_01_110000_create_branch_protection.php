<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('repository_branch_protections', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('repository_id')->constrained()->cascadeOnDelete();
            $table->string('branch', 255);
            $table->foreignId('reviewer_id')->constrained('users')->restrictOnDelete();
            $table->timestampsTz();
            $table->unique(['repository_id', 'branch']);
            $table->index(['repository_id', 'reviewer_id']);
        });
        Schema::create('pull_request_reviews', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('pull_request_id')->constrained()->cascadeOnDelete();
            $table->foreignId('repository_branch_protection_id')->constrained()->cascadeOnDelete();
            $table->foreignId('reviewer_id')->constrained('users')->restrictOnDelete();
            $table->string('decision', 24);
            $table->string('head_commit', 64);
            $table->string('head_generation', 32);
            $table->timestampsTz();
            $table->unique(['pull_request_id', 'repository_branch_protection_id']);
        });
        Schema::table('repository_action_runs', function (Blueprint $table): void {
            $table->string('head_generation', 32)->nullable();
            $table->index(['repository_id', 'branch', 'commit']);
        });
        Schema::table('pull_requests', function (Blueprint $table): void {
            $table->json('merge_policy')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('pull_requests', fn (Blueprint $table) => $table->dropColumn('merge_policy'));
        Schema::table('repository_action_runs', function (Blueprint $table): void {
            $table->dropIndex(['repository_id', 'branch', 'commit']);
            $table->dropColumn('head_generation');
        });
        Schema::dropIfExists('pull_request_reviews');
        Schema::dropIfExists('repository_branch_protections');
    }
};
