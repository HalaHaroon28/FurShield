<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('health_records', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->foreignId('pet_id')->constrained()->onDelete('cascade');
        $table->string('vaccination_name')->nullable();
        $table->date('vaccination_date')->nullable();
        $table->string('allergies')->nullable();
        $table->string('illnesses')->nullable();
        $table->text('treatment_history')->nullable();
        $table->string('milestones')->nullable();
        $table->boolean('insurance_policy')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
