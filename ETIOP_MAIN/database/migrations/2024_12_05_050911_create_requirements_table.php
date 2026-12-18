<?php 
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRequirementsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('requirements', function (Blueprint $table) {
            $table->id(); // AUTO_INCREMENT for id column
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // Ensures correct type and cascade delete
            $table->string('name');
            $table->string('email');
            $table->string('shop_no');
            $table->text('message');
            $table->timestamps(); // created_at and updated_at
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('requirements');
    }
}
