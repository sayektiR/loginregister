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
        Schema::table('users', function (Blueprint $table) {
            $table->string('username')->unique()->after('email');
            $table->date('birth_date')->after('username');
            $table->enum('role', ['admin', 'siswa_magang', 'mahasiswa_magang'])->default('siswa_magang')->after('birth_date');
            $table->string('job_type')->nullable()->after('role');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['username', 'birth_date', 'role', 'job_type']);
        });
    }
};
