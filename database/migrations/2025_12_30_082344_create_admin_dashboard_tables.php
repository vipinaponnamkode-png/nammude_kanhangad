<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // News Articles Table
        Schema::create('news_articles', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('content');
            $table->string('category'); // Sports, Magazine, Politics, Technology, Fashion
            $table->string('image')->nullable();
            $table->string('author')->default('Admin');
            $table->integer('views')->default(0);
            $table->integer('comments')->default(0);
            $table->integer('shares')->default(0);
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_breaking')->default(false);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        // Featured Sections Table
        Schema::create('featured_sections', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('category'); // Education, Jobs, Fashion, Politics
            $table->text('description');
            $table->string('image');
            $table->string('link')->nullable();
            $table->integer('order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Sidebar Links Table
        Schema::create('sidebar_links', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('image');
            $table->string('link');
            $table->integer('order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Banner Settings Table
        Schema::create('banner_settings', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description');
            $table->string('image');
            $table->string('button_text')->nullable();
            $table->string('button_link')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Site Settings Table
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('news_articles');
        Schema::dropIfExists('featured_sections');
        Schema::dropIfExists('sidebar_links');
        Schema::dropIfExists('banner_settings');
        Schema::dropIfExists('site_settings');
    }
};