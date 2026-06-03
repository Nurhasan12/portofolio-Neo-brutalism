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
        Schema::create('projects', function (Blueprint $table) {

            $table->id();
            $table->string('title');
            $table->string('sector');
            $table->text('brief')->nullable();
            $table->json('tech_stack')->nullable();
            $table->date('deployment_date')->nullable();
            $table->string('status')->nullable();
            $table->string('asset')->nullable();
            $table->string('documentation')->nullable();
            $table->boolean('is_pinned')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
