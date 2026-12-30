<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('role_permissions')) {
            Schema::create('role_permissions', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('school_id');
                $table->string('role', 30);       // admin, manager, accountant, teacher, student
                $table->string('module', 50);      // students, fees, attendance, etc.
                $table->boolean('can_view')->default(false);
                $table->boolean('can_create')->default(false);
                $table->boolean('can_edit')->default(false);
                $table->boolean('can_delete')->default(false);
                $table->timestamps();

                $table->unique(['school_id', 'role', 'module']);
                $table->index(['school_id', 'role']);
            });
        }

        // Seed default permissions for all existing schools
        $schools = \DB::table('schools')->pluck('id');

        $modules = [
            'dashboard', 'students', 'families', 'attendance',
            'classes', 'fees', 'fee_bulk', 'fee_dues',
            'transport', 'staff', 'notices', 'settings',
            'academic_sessions', 'exams',
        ];

        // Default permissions per role
        $defaults = [
            'admin' => [
                'dashboard'         => [true, true, true, true],
                'students'          => [true, true, true, true],
                'families'          => [true, true, true, true],
                'attendance'        => [true, true, true, false],
                'classes'           => [true, true, true, true],
                'fees'              => [true, true, true, true],
                'fee_bulk'          => [true, true, false, false],
                'fee_dues'          => [true, false, false, false],
                'transport'         => [true, true, true, true],
                'staff'             => [true, true, true, true],
                'notices'           => [true, true, true, true],
                'settings'          => [true, false, true, false],
                'academic_sessions' => [true, true, true, true],
                'exams'             => [true, true, true, true],
            ],
            'manager' => [
                'dashboard'         => [true, false, false, false],
                'students'          => [true, true, true, false],
                'families'          => [true, true, true, false],
                'attendance'        => [true, true, true, false],
                'classes'           => [true, true, true, false],
                'fees'              => [true, true, true, false],
                'fee_bulk'          => [true, true, false, false],
                'fee_dues'          => [true, false, false, false],
                'transport'         => [true, true, true, false],
                'staff'             => [true, false, false, false],
                'notices'           => [true, true, true, false],
                'settings'          => [false, false, false, false],
                'academic_sessions' => [true, true, true, false],
                'exams'             => [true, true, true, false],
            ],
            'accountant' => [
                'dashboard'         => [true, false, false, false],
                'students'          => [true, false, false, false],
                'families'          => [false, false, false, false],
                'attendance'        => [false, false, false, false],
                'classes'           => [true, false, false, false],
                'fees'              => [true, true, true, false],
                'fee_bulk'          => [true, true, false, false],
                'fee_dues'          => [true, false, false, false],
                'transport'         => [true, false, false, false],
                'staff'             => [false, false, false, false],
                'notices'           => [true, false, false, false],
                'settings'          => [false, false, false, false],
                'academic_sessions' => [false, false, false, false],
                'exams'             => [false, false, false, false],
            ],
            'teacher' => [
                'dashboard'         => [true, false, false, false],
                'students'          => [true, false, false, false],
                'families'          => [false, false, false, false],
                'attendance'        => [true, true, true, false],
                'classes'           => [true, false, false, false],
                'fees'              => [false, false, false, false],
                'fee_bulk'          => [false, false, false, false],
                'fee_dues'          => [false, false, false, false],
                'transport'         => [false, false, false, false],
                'staff'             => [false, false, false, false],
                'notices'           => [true, false, false, false],
                'settings'          => [false, false, false, false],
                'academic_sessions' => [false, false, false, false],
                'exams'             => [true, true, true, false],
            ],
            'student' => [
                'dashboard'         => [true, false, false, false],
                'students'          => [false, false, false, false],
                'families'          => [false, false, false, false],
                'attendance'        => [true, false, false, false],
                'classes'           => [false, false, false, false],
                'fees'              => [true, false, false, false],
                'fee_bulk'          => [false, false, false, false],
                'fee_dues'          => [false, false, false, false],
                'transport'         => [false, false, false, false],
                'staff'             => [false, false, false, false],
                'notices'           => [true, false, false, false],
                'settings'          => [false, false, false, false],
                'academic_sessions' => [false, false, false, false],
                'exams'             => [true, false, false, false],
            ],
        ];

        foreach ($schools as $schoolId) {
            foreach ($defaults as $role => $perms) {
                foreach ($perms as $module => $actions) {
                    // Skip if already exists
                    $exists = \DB::table('role_permissions')
                        ->where('school_id', $schoolId)
                        ->where('role', $role)
                        ->where('module', $module)
                        ->exists();

                    if (!$exists) {
                        \DB::table('role_permissions')->insert([
                            'school_id'  => $schoolId,
                            'role'       => $role,
                            'module'     => $module,
                            'can_view'   => $actions[0],
                            'can_create' => $actions[1],
                            'can_edit'   => $actions[2],
                            'can_delete' => $actions[3],
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }
                }
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('role_permissions');
    }
};
