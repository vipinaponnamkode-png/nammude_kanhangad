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
        
Schema::create('about_sections', function (Blueprint $table) {
    $table->id();
    $table->string('slug')->unique();          // e.g. 'overview', 'history'
    $table->string('title');
    $table->text('content');                   // HTML allowed (store safe)
    $table->string('image')->nullable();       // store path like 'about/xxx.jpg'
    $table->integer('order')->default(0);
    $table->boolean('is_visible')->default(true);
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('about_sections');
    }
};
