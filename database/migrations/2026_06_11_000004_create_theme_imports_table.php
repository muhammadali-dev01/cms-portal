<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('theme_imports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('theme_id')->nullable()->constrained()->nullOnDelete();
            $table->string('filename');
            $table->string('format')->default('zip');
            $table->string('status');
            $table->json('validation_errors')->nullable();
            $table->unsignedBigInteger('imported_by')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('theme_imports');
    }
};
