<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RolePermission extends Model
{
    use HasFactory;

    // Table name (optional if it follows Laravel's convention)
    protected $table = 'rolepermissions';

    // Define the fillable attributes for mass assignment
    protected $fillable = [
        'owner_id',
        'role_id',
        'staff_add',
        'staff_edit',
        'staff_update',
        'staff_delete',
        'staff_viewown',
        'staff_viewall',
        'staff_change_status',
        'user_add',
        'user_edit',
        'user_update',
        'user_delete',
        'user_viewown',
        'user_viewall',
        'user_change_status',
        'role_add',
        'role_edit',
        'role_delete',
        'role_viewown',
        'role_viewall',
        'rolepermission_add',
        'rolepermission_edit',
        'rolepermission_delete',
        'rolepermission_viewown',
        'rolepermission_viewall',
        'shop_add',
        'shop_edit',
        'shop_delete',
        'shop_viewown',
        'shop_viewall',
        'shop_change_status',
        'banner_add',
        'banner_edit',
        'banner_delete',
        'banner_viewown',
        'banner_viewall',
        'dashboard_viewown',
        'dashboard_viewall',
        'category_viewall','category_viewown' ,'category_add' ,'category_edit' ,'category_delete' 
         ,'owners_viewall', 'owners_viewown', 'owners_add', 'owners_edit',
        'owners_delete','requirement_view','requirement_delete' , 
        'subcategory_viewall','subcategory_viewown' ,'subcategory_add' ,'subcategory_edit' ,'subcategory_delete' 
        ,'support_view','support_delete',

    ];

    // The "casts" property is used to cast attributes to a specific data type
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the owner (User) that owns the role permission.
     */
    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    /**
     * Get the role associated with the role permission.
     */
    public function role()
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

    /**
     * Handle default values for the permissions.
     */
    // public static function boot()
    // {
    //     parent::boot();

    //     // Automatically set default values when creating a new RolePermission
    //     static::creating(function ($rolePermission) {
    //         // Set default values for all permission fields
    //         $rolePermission->staff_add = $rolePermission->staff_edit = $rolePermission->staff_update =
    //         $rolePermission->staff_delete = $rolePermission->staff_viewown = $rolePermission->staff_viewall =
    //         $rolePermission->staff_change_status = $rolePermission->user_add = $rolePermission->user_edit =
    //         $rolePermission->user_update = $rolePermission->user_delete = $rolePermission->user_viewown =
    //         $rolePermission->user_viewall = $rolePermission->user_change_status = $rolePermission->role_add =
    //         $rolePermission->role_edit = $rolePermission->role_delete = $rolePermission->role_viewown =
    //         $rolePermission->role_viewall = $rolePermission->rolepermission_add = $rolePermission->rolepermission_edit =
    //         $rolePermission->rolepermission_delete = $rolePermission->rolepermission_viewown = $rolePermission->rolepermission_viewall =
    //         $rolePermission->shop_add = $rolePermission->shop_edit = $rolePermission->shop_delete =
    //         $rolePermission->shop_viewown = $rolePermission->shop_viewall = $rolePermission->shop_change_status =
    //         $rolePermission->banner_add = $rolePermission->banner_edit = $rolePermission->banner_delete =
    //         $rolePermission->banner_viewown = $rolePermission->banner_viewall = $rolePermission->dashboard_viewown =
    //         $rolePermission->dashboard_viewall = 1;
    //     });
    // }
}
