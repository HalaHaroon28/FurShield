<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('adoption_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pet_id')->constrained('pets')->onDelete('cascade');
            $table->unsignedBigInteger('pet_owner_id'); // user_id of pet's owner
            $table->string('pet_name');
            $table->unsignedBigInteger('shelter_id'); // user_id of shelter
            $table->string('shelter_email');
            $table->text('reason')->nullable(); // shelter explains why adopting
            $table->string('status')->default('pending'); // pending, approved, rejected
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('adoption_requests');
    }
};
