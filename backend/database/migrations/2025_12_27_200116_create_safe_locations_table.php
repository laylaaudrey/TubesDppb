<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('safe_locations', function (Blueprint $table) {
            $table->id();
            $table->string('name');                 // nama lokasi
            $table->string('address')->nullable();  // alamat
            $table->enum('type', ['indoor', 'outdoor'])->default('outdoor');
            $table->decimal('lat', 10, 7);
            $table->decimal('lng', 10, 7);
            $table->text('note')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('safe_locations');
    }
};
