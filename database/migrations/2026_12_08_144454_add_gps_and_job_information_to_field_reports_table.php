<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $columns = [
            'job_name' => fn (Blueprint $table) =>
                $table->string('job_name')->nullable(),

            'company_name' => fn (Blueprint $table) =>
                $table->string('company_name')->nullable(),

            'wp_number' => fn (Blueprint $table) =>
                $table->string('wp_number')->nullable(),

            'latitude' => fn (Blueprint $table) =>
                $table->double('latitude', 10, 7)->nullable(),

            'longitude' => fn (Blueprint $table) =>
                $table->double('longitude', 10, 7)->nullable(),

            'location_accuracy' => fn (Blueprint $table) =>
                $table->float('location_accuracy')->nullable(),
        ];

        foreach ($columns as $name => $definition) {
            if (!Schema::hasColumn('field_reports', $name)) {
                Schema::table('field_reports', function (Blueprint $table) use ($definition) {
                    $definition($table);
                });
            }
        }
    }

    public function down(): void
    {
        $columns = [
            'job_name',
            'company_name',
            'wp_number',
            'latitude',
            'longitude',
            'location_accuracy',
        ];

        foreach ($columns as $column) {
            if (Schema::hasColumn('field_reports', $column)) {
                Schema::table('field_reports', function (Blueprint $table) use ($column) {
                    $table->dropColumn($column);
                });
            }
        }
    }
};
