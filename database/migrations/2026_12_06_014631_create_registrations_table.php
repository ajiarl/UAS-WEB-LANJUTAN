<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('registrations', function (Blueprint $table) {
            $table->id();
            $table->string('registration_number', 30)->unique();
            $table->foreignId('admission_wave_id')->constrained()->cascadeOnDelete();
            $table->foreignId('major_id')->constrained()->cascadeOnDelete();
            $table->string('full_name');
            $table->string('nisn', 20)->unique();
            $table->string('nik', 20);
            $table->enum('gender', ['L', 'P']);
            $table->string('birth_place');
            $table->date('birth_date');
            $table->string('religion', 30);
            $table->text('address');
            $table->string('phone', 20);
            $table->string('email')->nullable();
            $table->string('school_origin');
            $table->decimal('average_score', 5, 2)->default(0);
            $table->string('father_name');
            $table->string('mother_name');
            $table->string('parent_phone', 20);
            $table->string('photo_path')->nullable();
            $table->string('kk_path')->nullable();
            $table->string('ijazah_path')->nullable();
            $table->enum('status', ['pending', 'verified', 'accepted', 'rejected'])->default('pending');
            $table->text('admin_notes')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('registrations');
    }
};
