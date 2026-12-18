<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Permission extends Model
{
    use HasFactory;

    protected $table = 'permissions';

    protected $fillable = [

        'role_id',
        'user_id',

        // Student
        'student_add',
        'student_edit',
        'student_delete',
        'student_view',
        'student_change_status',

        // Coach
        'coach_add',
        'coach_edit',
        'coach_delete',
        'coach_view',

        // Batch
        'batch_add',
        'batch_edit',
        'batch_delete',
        'batch_view',


       
         // Coach Schedule
         'coach_schedule_view',
          'coach_schedule_view_all',
        // Request Class
        'request_class_view',
        'request_class_update_status',
        'request_class_delete',

        // Class
        'class_view',
        'class_delete',

        // Enquiry
        'enquiry_view',
        'enquiry_delete',

        // Fee
        'fee_add',
        'fee_edit',
        'fee_delete',
        'fee_view',

        // Assignment
        'assignment_add',
        'assignment_view',
        'assignment_delete',

        // Role Permission
        'role_add',
        'role_edit',
        'role_delete',
        'role_view',
        
        'completed_class_view',
        'completed_class_delete',
        'coach_change_status',
     
// Student
'student_view_all',

// Coach
'coach_view_all',

// Batch
'batch_view_all',

// Request Class
'request_class_view_all',

// Completed Class
'completed_class_view_all',

// Class
'class_view_all',

// Enquiry
'enquiry_view_all',

// Fee
'fee_view_all',

// Assignment
'assignment_view_all',

// Role Permission
'role_view_all',

// Staff
'staff_add',
'staff_edit',
'staff_delete',
'staff_view',
'staff_view_all',

// Attendance
'attendance_add',
'attendance_edit',
'attendance_delete',
'attendance_view',
'attendance_view_all',

// Monthly Class Logs
'monthly_class_logs_add',
'monthly_class_logs_edit',
'monthly_class_logs_delete',
'monthly_class_logs_view',
'monthly_class_logs_view_all',

// Auto Recordings
'auto_recordings_add',
'auto_recordings_edit',
'auto_recordings_delete',
'auto_recordings_view',
'auto_recordings_view_all',

// Syllabus
'syllabus_add',
'syllabus_edit',
'syllabus_delete',
'syllabus_view',
'syllabus_view_all',

// PGN Library
'pgn_library_add',
'pgn_library_edit',
'pgn_library_delete',
'pgn_library_view',
'pgn_library_view_all',

// Test Links
'test_links_add',
'test_links_edit',
'test_links_delete',
'test_links_view',
'test_links_view_all',

// Study Materials
'study_materials_add',
'study_materials_edit',
'study_materials_delete',
'study_materials_view',
'study_materials_view_all',

// Progress Tracker
'progress_tracker_view',
'progress_tracker_view_all',

    ];

    protected $casts = [

        'student_add' => 'boolean',
        'student_edit' => 'boolean',
        'student_delete' => 'boolean',
        'student_view' => 'boolean',
        'student_change_status' => 'boolean',

        'coach_add' => 'boolean',
        'coach_edit' => 'boolean',
        'coach_delete' => 'boolean',
        'coach_view' => 'boolean',

        'batch_add' => 'boolean',
        'batch_edit' => 'boolean',
        'batch_delete' => 'boolean',
        'batch_view' => 'boolean',

        'coach_schedule_view' => 'boolean',
         'coach_schedule_view_all' => 'boolean',

        'request_class_view' => 'boolean',
        'request_class_update_status' => 'boolean',
        'request_class_delete' => 'boolean',

        'class_view' => 'boolean',
        'class_delete' => 'boolean',

        'enquiry_view' => 'boolean',
        'enquiry_delete' => 'boolean',

        'fee_add' => 'boolean',
        'fee_edit' => 'boolean',
        'fee_delete' => 'boolean',
        'fee_view' => 'boolean',

        'assignment_add' => 'boolean',
        'assignment_view' => 'boolean',
        'assignment_delete' => 'boolean',

        'role_add' => 'boolean',
        'role_edit' => 'boolean',
        'role_delete' => 'boolean',
        'role_view' => 'boolean',
        'completed_class_view'=>'boolean',
        
        'completed_class_view'=>'boolean',
        'completed_class_delete'=>'boolean',
       
'student_view_all' => 'boolean',
'coach_view_all' => 'boolean',
'batch_view_all' => 'boolean',
'request_class_view_all' => 'boolean',
'completed_class_view_all' => 'boolean',
'class_view_all' => 'boolean',
'enquiry_view_all' => 'boolean',
'fee_view_all' => 'boolean',
'assignment_view_all' => 'boolean',
'role_view_all' => 'boolean',

'staff_add' => 'boolean',
'staff_edit' => 'boolean',
'staff_delete' => 'boolean',
'staff_view' => 'boolean',
'staff_view_all' => 'boolean',

'attendance_add' => 'boolean',
'attendance_edit' => 'boolean',
'attendance_delete' => 'boolean',
'attendance_view' => 'boolean',
'attendance_view_all' => 'boolean',

'monthly_class_logs_add' => 'boolean',
'monthly_class_logs_edit' => 'boolean',
'monthly_class_logs_delete' => 'boolean',
'monthly_class_logs_view' => 'boolean',
'monthly_class_logs_view_all' => 'boolean',

'auto_recordings_add' => 'boolean',
'auto_recordings_edit' => 'boolean',
'auto_recordings_delete' => 'boolean',
'auto_recordings_view' => 'boolean',
'auto_recordings_view_all' => 'boolean',

'syllabus_add' => 'boolean',
'syllabus_edit' => 'boolean',
'syllabus_delete' => 'boolean',
'syllabus_view' => 'boolean',
'syllabus_view_all' => 'boolean',

'pgn_library_add' => 'boolean',
'pgn_library_edit' => 'boolean',
'pgn_library_delete' => 'boolean',
'pgn_library_view' => 'boolean',
'pgn_library_view_all' => 'boolean',

'test_links_add' => 'boolean',
'test_links_edit' => 'boolean',
'test_links_delete' => 'boolean',
'test_links_view' => 'boolean',
'test_links_view_all' => 'boolean',

'study_materials_add' => 'boolean',
'study_materials_edit' => 'boolean',
'study_materials_delete' => 'boolean',
'study_materials_view' => 'boolean',
'study_materials_view_all' => 'boolean',

'progress_tracker_view' => 'boolean',
'progress_tracker_view_all' => 'boolean',
        
        
    ];

    /**
     * Role Relationship
     */
    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    /**
     * User Relationship
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

