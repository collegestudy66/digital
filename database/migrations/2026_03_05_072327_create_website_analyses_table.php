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
        Schema::create('website_analyses', function (Blueprint $table) {
            $table->id();
            $table->string('goal')->nullable();
            $table->string('name');
            $table->string('email');
            $table->string('phone', 15);
            $table->string('company', 100);
            $table->string('website', 100);
            $table->string('target', 100)->nullable();
            $table->string('service', 100)->nullable();
            $table->text('message')->nullable();
            $table->string('form_title')->nullable();
            $table->string('action')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('website_analyses');
    }
};
