<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('mitigations', function (Blueprint $table) {
            $table->id();
            $table->enum('type', ['article', 'video']); // artikel teks / video
            $table->string('title');
            $table->string('category')->nullable();

            // untuk artikel
            $table->text('content')->nullable();

            // untuk video (youtube embed url / iframe src)
            $table->string('video_url')->nullable();
            $table->text('description')->nullable();

            // optional thumbnail (kalau mau)
            $table->string('thumbnail_url')->nullable();

            $table->unsignedBigInteger('user_id'); // pembuat (admin)
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mitigations');
    }
};
