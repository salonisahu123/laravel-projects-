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
        if (Schema::hasTable('fees')) {
            Schema::table('fees', function (Blueprint $table) {
                if (!Schema::hasColumn('fees', 'paid_amount')) {
                    $table->decimal('paid_amount', 10, 2)->default(0)->after('amount_due');
                }
                if (!Schema::hasColumn('fees', 'advance_amount')) {
                    $table->decimal('advance_amount', 10, 2)->default(0)->after('paid_amount');
                }
                if (!Schema::hasColumn('fees', 'payment_status')) {
                    $table->string('payment_status', 30)->default('pending')->after('advance_amount');
                }
                if (!Schema::hasColumn('fees', 'paid_at')) {
                    $table->dateTime('paid_at')->nullable()->after('due_date');
                }
                if (!Schema::hasColumn('fees', 'payment_note')) {
                    $table->string('payment_note')->nullable()->after('paid_at');
                }
            });
        }

        if (!Schema::hasTable('fee_histories')) {
            Schema::create('fee_histories', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('fee_id')->index();
                $table->unsignedBigInteger('student_id')->index();
                $table->string('action', 100);
                $table->decimal('amount_paid', 10, 2)->default(0);
                $table->decimal('old_due', 10, 2)->default(0);
                $table->decimal('new_due', 10, 2)->default(0);
                $table->decimal('advance_amount', 10, 2)->default(0);
                $table->string('status', 30)->nullable();
                $table->dateTime('payment_date')->nullable();
                $table->text('remarks')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fee_histories');

        if (Schema::hasTable('fees')) {
            Schema::table('fees', function (Blueprint $table) {
                $cols = ['paid_amount', 'advance_amount', 'payment_status', 'paid_at', 'payment_note'];
                foreach ($cols as $col) {
                    if (Schema::hasColumn('fees', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
};

