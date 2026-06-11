<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('themes', function (Blueprint $table) {
            $table->string('source_type')->default('builtin')->after('is_builtin');
            $table->string('status')->default('published')->after('source_type');
            $table->string('preview_image')->nullable()->after('screenshot');
            $table->string('thumbnail')->nullable()->after('preview_image');
            $table->json('draft_config')->nullable()->after('settings');
            $table->json('published_config')->nullable()->after('draft_config');
            $table->unsignedBigInteger('published_version_id')->nullable()->after('published_config');
            $table->timestamp('last_published_at')->nullable()->after('published_version_id');
            $table->unsignedBigInteger('updated_by')->nullable()->after('last_published_at');
        });
    }

    public function down(): void
    {
        Schema::table('themes', function (Blueprint $table) {
            $table->dropColumn([
                'source_type',
                'status',
                'preview_image',
                'thumbnail',
                'draft_config',
                'published_config',
                'published_version_id',
                'last_published_at',
                'updated_by',
            ]);
        });
    }
};
