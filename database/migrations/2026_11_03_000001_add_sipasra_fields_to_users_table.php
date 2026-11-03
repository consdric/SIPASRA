<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('nim', 50)->nullable()->after('email');
            $table->string('nip', 50)->nullable()->after('nim');
            $table->string('study_program', 100)->nullable()->after('nip');
            $table->string('specialization', 100)->nullable()->after('study_program');
            $table->string('phone_number', 30)->nullable()->after('specialization');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'nim',
                'nip',
                'study_program',
                'specialization',
                'phone_number',
            ]);
        });
    }
};

