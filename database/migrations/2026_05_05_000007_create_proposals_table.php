<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('proposals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('team_id')->constrained('teams')->onDelete('cascade');
            $table->string('title');
            $table->text('abstract');
            $table->foreignId('domain_id')->constrained('project_domains')->onDelete('restrict');
            $table->text('tools_technologies')->nullable();
            $table->enum('status', [
                'draft', 'submitted', 'under_review',
                'approved', 'rejected', 'revision_required'
            ])->default('draft');
            $table->timestamp('submitted_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('proposals');
    }
};
