<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\AcademicSession;
use App\Models\ClassModel;
use App\Models\Section;
use App\Models\Subject;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Super Admin user (you)
        User::firstOrCreate(
            ['email' => 'superadmin@gpic.edu.in'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('gpic@super2026'),
                'role' => 'super_admin',
                'is_active' => true,
            ]
        );

        // School Admin user
        User::firstOrCreate(
            ['email' => 'admin@gpic.edu.in'],
            [
                'name' => 'Admin',
                'password' => Hash::make('gpic@2026'),
                'role' => 'admin',
                'is_active' => true,
            ]
        );

        // Academic session
        AcademicSession::firstOrCreate(
            ['name' => '2026-27'],
            [
                'start_date' => '2026-04-01',
                'end_date' => '2027-03-31',
                'is_active' => true,
            ]
        );

        // Classes: Nursery to 12
        $classes = ['Nursery', 'LKG', 'UKG'];
        for ($i = 1; $i <= 12; $i++) $classes[] = "Class $i";

        foreach ($classes as $index => $name) {
            $class = ClassModel::firstOrCreate(
                ['name' => $name],
                ['numeric_name' => $index > 2 ? $index - 2 : 0, 'sort_order' => $index]
            );
            // Add section A for each class
            Section::firstOrCreate(['class_id' => $class->id, 'name' => 'A'], ['capacity' => 40]);
        }

        // Common subjects
        $subjects = ['Hindi', 'English', 'Mathematics', 'Science', 'Social Science', 'Sanskrit', 'Computer', 'Physical Education', 'Drawing'];
        foreach ($subjects as $subj) {
            Subject::firstOrCreate(['name' => $subj], ['type' => 'theory']);
        }

        // Default settings
        $settings = [
            'school_name' => 'Global Public Inter College',
            'school_address' => 'Gola Gokarannath, Lakhimpur Kheri, Uttar Pradesh',
            'school_phone' => '',
            'school_email' => 'info@gpic.edu.in',
            'school_logo' => 'images/gpic-logo.jpg',
        ];
        foreach ($settings as $key => $value) {
            DB::table('settings')->updateOrInsert(['key' => $key], ['value' => $value, 'updated_at' => now()]);
        }
    }
}
