<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('menus', function (Blueprint $table) {
            if (! Schema::hasColumn('menus', 'kind')) {
                $table->enum('kind', ['navigation', 'breadcrumb'])->default('navigation')->after('slug');
            }

            if (! Schema::hasColumn('menus', 'scope')) {
                $table->enum('scope', ['static', 'dynamic'])->default('static')->after('kind');
            }

            if (! Schema::hasColumn('menus', 'page_id')) {
                $table->foreignId('page_id')
                    ->nullable()
                    ->after('created_by')
                    ->constrained('pages')
                    ->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('menus', function (Blueprint $table) {
            if (Schema::hasColumn('menus', 'page_id')) {
                $table->dropConstrainedForeignId('page_id');
            }

            if (Schema::hasColumn('menus', 'scope')) {
                $table->dropColumn('scope');
            }

            if (Schema::hasColumn('menus', 'kind')) {
                $table->dropColumn('kind');
            }
        });
    }
};
