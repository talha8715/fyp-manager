<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('presentation_panels', function (Blueprint $table) {
            $table->id();
            $table->foreignId('presentation_id')->constrained('presentations')->onDelete('cascade');
            $table->foreignId('supervisor_id')->constrained('users')->onDelete('cascade');
            $table->enum('role', ['chair', 'member'])->default('member');
            $table->timestamps();

            $table->unique(['presentation_id', 'supervisor_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('presentation_panels');
    }
};
