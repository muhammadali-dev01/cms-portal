<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('theme_versions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('theme_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('version_number');
            $table->json('content');
            $table->string('status')->default('draft');
            $table->string('change_note')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();

            $table->unique(['theme_id', 'version_number']);
            $table->index(['theme_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('theme_versions');
    }
};
