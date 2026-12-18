<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class RequestRecordingRemovedTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('email')->nullable();
            $table->string('user_type')->nullable();
            $table->unsignedBigInteger('role_id')->nullable();
            $table->string('status')->nullable();
            $table->timestamps();
        });

        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->timestamps();
        });

        Schema::create('staff_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('role_id')->nullable();
            $table->timestamps();
        });

        Schema::create('permissions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('role_id');
            $table->boolean('request_class_view')->default(true);
            $table->boolean('request_class_view_all')->default(true);
            $table->timestamps();
        });
    }

    public function test_request_recording_is_hidden_from_admin_staff_coach_and_student_sidebars(): void
    {
        DB::table('roles')->insert([
            'id' => 1,
            'name' => 'Manager',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('permissions')->insert([
            'role_id' => 1,
            'request_class_view' => true,
            'request_class_view_all' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        foreach (['admin', 'staff', 'coach', 'student'] as $role) {
            $user = User::create([
                'name' => ucfirst($role) . ' User',
                'email' => $role . '@example.com',
                'user_type' => $role,
                'role_id' => $role === 'staff' ? 1 : null,
            ]);

            if ($role === 'staff') {
                DB::table('staff_details')->insert([
                    'user_id' => $user->id,
                    'role_id' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            Auth::login($user);

            $sidebar = $this->blade('<x-admin-sidebar />');
            $sidebar->assertDontSee('Request Recordings');
            $sidebar->assertDontSee('Request Class Recordings');
            $sidebar->assertDontSee('student-request-recordings');
            $sidebar->assertDontSee('all-recordings');
        }
    }

    public function test_request_recording_routes_are_removed(): void
    {
        $this->assertFalse(Route::has('student.recordings'));
        $this->assertFalse(Route::has('student.recordings.create'));
        $this->assertFalse(Route::has('student.recordings.store'));
        $this->assertFalse(Route::has('student.showAllRecording'));
        $this->assertFalse(Route::has('admin.recording.updateStatus'));
        $this->assertFalse(Route::has('admin.recording.destroy'));
        $this->assertFalse(Route::has('admin.recording.upload.store'));

        $student = User::create([
            'name' => 'Student User',
            'email' => 'student2@example.com',
            'user_type' => 'student',
        ]);

        $this->actingAs($student)->get('/student-request-recordings')->assertNotFound();
        $this->actingAs($student)->get('/all-recordings')->assertNotFound();
    }
}
