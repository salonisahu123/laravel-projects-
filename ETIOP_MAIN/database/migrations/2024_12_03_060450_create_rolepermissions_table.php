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
        Schema::create('rolepermissions', function (Blueprint $table) {
            // Auto increment and primary key
            $table->id();
            
            // Foreign key to users table (owner_id)
            $table->unsignedBigInteger('owner_id');
            $table->foreign('owner_id')
                ->references('id')->on('users')
                ->onDelete('cascade'); // Cascade on delete
            
            // Foreign key to roles table (role_id)
            $table->unsignedBigInteger('role_id');
            $table->foreign('role_id')
                ->references('id')->on('roles')
                ->onDelete('cascade'); // Cascade on delete
            
            // Staff permissions
            $table->boolean('staff_add')->default(1);
            $table->boolean('staff_edit')->default(1);
            $table->boolean('staff_update')->default(1);
            $table->boolean('staff_delete')->default(1);
            $table->boolean('staff_viewown')->default(1);
            $table->boolean('staff_viewall')->default(1);
            $table->boolean('staff_change_status')->default(1);

            // User permissions
            $table->boolean('user_add')->default(1);
            $table->boolean('user_edit')->default(1);
            $table->boolean('user_update')->default(1);
            $table->boolean('user_delete')->default(1);
            $table->boolean('user_viewown')->default(1);
            $table->boolean('user_viewall')->default(1);
            $table->boolean('user_change_status')->default(1);

            // Role permissions
            $table->boolean('role_add')->default(1);
            $table->boolean('role_edit')->default(1);
            $table->boolean('role_delete')->default(1);
            $table->boolean('role_viewown')->default(1);
            $table->boolean('role_viewall')->default(1);

            // RolePermission permissions
            $table->boolean('rolepermission_add')->default(1);
            $table->boolean('rolepermission_edit')->default(1);
            $table->boolean('rolepermission_delete')->default(1);
            $table->boolean('rolepermission_viewown')->default(1);
            $table->boolean('rolepermission_viewall')->default(1);

            // Shop permissions
            $table->boolean('shop_add')->default(1);
            $table->boolean('shop_edit')->default(1);
            $table->boolean('shop_delete')->default(1);
            $table->boolean('shop_viewown')->default(1);
            $table->boolean('shop_viewall')->default(1);
            $table->boolean('shop_change_status')->default(1);

            // Banner permissions
            $table->boolean('banner_add')->default(1);
            $table->boolean('banner_edit')->default(1);
            $table->boolean('banner_delete')->default(1);
            $table->boolean('banner_viewown')->default(1);
            $table->boolean('banner_viewall')->default(1);

            // Dashboard permissions
            $table->boolean('dashboard_viewown')->default(1);
            $table->boolean('dashboard_viewall')->default(1);

            // Timestamps for created_at and updated_at
            $table->timestamps(0); // Will use current timestamp for created_at and updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rolepermissions');
    }
};
