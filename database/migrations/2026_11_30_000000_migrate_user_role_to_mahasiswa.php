<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('users')
            ->where('role', 'user')
            ->update(['role' => 'mahasiswa']);

        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('mahasiswa')->change();
        });
    }

    public function down(): void
    {
        DB::table('users')
            ->where('role', 'mahasiswa')
            ->update(['role' => 'user']);

        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('user')->change();
        });
    }
};
