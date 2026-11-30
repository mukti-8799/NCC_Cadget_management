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
        Schema::create('cadets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('unit_id')->nullable()->constrained('units')->nullOnDelete();
            $table->string('roll_number', 30)->unique();
            $table->string('enrollment_no', 40)->nullable()->unique();
            $table->string('name', 150);
            $table->date('date_of_birth');
            $table->enum('gender', ['Male', 'Female', 'Other']);
            $table->enum('category', ['JD', 'SD', 'JW', 'SW'])->default('SD'); // JD = Junior Division, SD = Senior Division, JW = Junior Wing, SW = Senior Wing
            $table->string('rank', 50)->default('Cadet');
            $table->enum('wing', ['Army', 'Navy', 'Air Force'])->default('Army');
            $table->string('college', 200);
            $table->string('course', 100)->nullable();
            $table->tinyInteger('year')->default(1);
            $table->string('phone', 20);
            $table->string('email', 150)->nullable();
            $table->text('address')->nullable();
            $table->string('blood_group', 10)->nullable();
            $table->enum('ncc_certificate', ['A', 'B', 'C', 'None'])->default('None');
            $table->string('camp_attended', 255)->nullable();
            $table->enum('status', ['Active', 'Inactive', 'Passed Out'])->default('Active');
            $table->string('photo', 255)->nullable();
            $table->date('joined_date');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cadets');
    }
};

