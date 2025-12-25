<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('candidates', function (Blueprint $table) {
            $table->string('nis')->nullable()->after('name');
            $table->string('class')->nullable()->after('nis');
            $table->string('academic_year')->nullable()->after('class'); // Tahun Ajaran
        });
    }

    public function down(): void
    {
        Schema::table('candidates', function (Blueprint $table) {
            $table->dropColumn(['nis', 'class', 'academic_year']);
        });
    }
};