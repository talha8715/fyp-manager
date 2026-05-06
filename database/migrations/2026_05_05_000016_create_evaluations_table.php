<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('evaluations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('team_id')->constrained('teams')->onDelete('cascade');
            $table->foreignId('presentation_id')->nullable()->constrained('presentations')->onDelete('set null');
            $table->foreignId('evaluator_id')->constrained('users')->onDelete('cascade');
            $table->enum('type', ['proposal_defense', 'progress_review', 'final_defense']);
            $table->decimal('marks', 5, 2);
            $table->decimal('total_marks', 5, 2);
            $table->text('comments')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('evaluations');
    }
};
