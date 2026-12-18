<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table) {
            if (!Schema::hasColumn('students', 'dob')) {
                $table->date('dob')->nullable();
            }
            if (!Schema::hasColumn('students', 'parent_name')) {
                $table->string('parent_name')->nullable();
            }
            if (!Schema::hasColumn('students', 'address')) {
                $table->string('address')->nullable();
            }
            if (!Schema::hasColumn('students', 'level')) {
                $table->string('level')->nullable();
            }
            if (!Schema::hasColumn('students', 'date_of_joining')) {
                $table->date('date_of_joining')->nullable();
            }
        });

        // Preserve legacy student fields before dropping the old column names.
        if (Schema::hasColumn('students', 'father_name')) {
            DB::table('students')
                ->whereNull('parent_name')
                ->whereNotNull('father_name')
                ->update(['parent_name' => DB::raw('`father_name`')]);
        }

        if (Schema::hasColumn('students', 'city')) {
            DB::table('students')
                ->whereNull('address')
                ->whereNotNull('city')
                ->update(['address' => DB::raw('`city`')]);
        }

        Schema::table('students', function (Blueprint $table) {
            $toDrop = [];
            foreach (['father_name', 'city'] as $col) {
                if (Schema::hasColumn('students', $col)) {
                    $toDrop[] = $col;
                }
            }
            if (!empty($toDrop)) {
                $table->dropColumn($toDrop);
            }
        });

        Schema::table('coaches', function (Blueprint $table) {
            if (!Schema::hasColumn('coaches', 'date_of_joining')) {
                $table->date('date_of_joining')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            if (!Schema::hasColumn('students', 'father_name')) {
                $table->string('father_name')->nullable();
            }
            if (!Schema::hasColumn('students', 'city')) {
                $table->string('city')->nullable();
            }
            $toDrop = array_values(array_filter(
                ['dob', 'parent_name', 'address', 'level', 'date_of_joining'],
                fn ($col) => Schema::hasColumn('students', $col)
            ));
            if (!empty($toDrop)) {
                $table->dropColumn($toDrop);
            }
        });

        Schema::table('coaches', function (Blueprint $table) {
            if (Schema::hasColumn('coaches', 'date_of_joining')) {
                $table->dropColumn('date_of_joining');
            }
        });
    }
};
