<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('news', function (Blueprint $table) {
            if (!Schema::hasColumn('news', 'category')) {
                $table->string('category')->nullable()->after('title');
            }

            if (!Schema::hasColumn('news', 'content')) {
                // keep description for backward compatibility and add content
                $table->text('content')->nullable()->after('description');
            }

            if (!Schema::hasColumn('news', 'author')) {
                $table->string('author')->nullable()->after('category');
            }

            if (!Schema::hasColumn('news', 'is_published')) {
                $table->boolean('is_published')->default(false)->after('image');
            }

            if (!Schema::hasColumn('news', 'is_featured')) {
                $table->boolean('is_featured')->default(false)->after('is_published');
            }

            if (!Schema::hasColumn('news', 'is_breaking')) {
                $table->boolean('is_breaking')->default(false)->after('is_featured');
            }

            if (!Schema::hasColumn('news', 'views')) {
                $table->unsignedBigInteger('views')->default(0)->after('is_breaking');
            }

            if (!Schema::hasColumn('news', 'comments')) {
                $table->unsignedInteger('comments')->default(0)->after('views');
            }

            if (!Schema::hasColumn('news', 'shares')) {
                $table->unsignedInteger('shares')->default(0)->after('comments');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('news', function (Blueprint $table) {
            if (Schema::hasColumn('news', 'shares')) {
                $table->dropColumn('shares');
            }

            if (Schema::hasColumn('news', 'comments')) {
                $table->dropColumn('comments');
            }

            if (Schema::hasColumn('news', 'views')) {
                $table->dropColumn('views');
            }

            if (Schema::hasColumn('news', 'is_breaking')) {
                $table->dropColumn('is_breaking');
            }

            if (Schema::hasColumn('news', 'is_featured')) {
                $table->dropColumn('is_featured');
            }

            if (Schema::hasColumn('news', 'is_published')) {
                $table->dropColumn('is_published');
            }

            if (Schema::hasColumn('news', 'author')) {
                $table->dropColumn('author');
            }

            if (Schema::hasColumn('news', 'content')) {
                $table->dropColumn('content');
            }

            if (Schema::hasColumn('news', 'category')) {
                $table->dropColumn('category');
            }
        });
    }
};