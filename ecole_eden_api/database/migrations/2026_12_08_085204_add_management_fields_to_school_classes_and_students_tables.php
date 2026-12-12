<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('school_classes', function (Blueprint $table) {
            $table->string('name')->after('id');
            $table->string('level', 20)->after('name');
            $table->string('school_year', 20)->after('level');
            $table->unsignedInteger('capacity')->default(40)->after('school_year');
            $table->boolean('is_active')->default(true)->after('capacity');

            $table->unique(
                ['name', 'school_year'],
                'school_classes_name_year_unique'
            );
        });

        Schema::table('students', function (Blueprint $table) {
            $table->foreignId('class_id')
                ->nullable()
                ->after('class_name')
                ->constrained('school_classes')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropConstrainedForeignId('class_id');
        });

        Schema::table('school_classes', function (Blueprint $table) {
            $table->dropUnique('school_classes_name_year_unique');

            $table->dropColumn([
                'name',
                'level',
                'school_year',
                'capacity',
                'is_active',
            ]);
        });
    }
};