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
            // Menambahkan kolom role
            $table->enum('role', ['admin', 'mahasiswa'])->default('mahasiswa')->after('password');
            
            // Menambahkan kolom untuk relasi ke tabel mahasiswa dan dosen
            $table->char('npm', 10)->nullable()->after('role');
            $table->char('nidn', 10)->nullable()->after('npm');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'npm', 'nidn']);
        });
    }
};
