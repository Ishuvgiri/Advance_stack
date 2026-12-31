<?php

namespace Database\Seeders;

use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::where('email', 'admin@example.com')->firstOrFail();

        $courses = [
            [
                'name' => 'Laravel Fundamentals',
                'description' => 'Build web applications with Laravel routing, controllers, Blade, and Eloquent.',
                'duration' => 6,
                'fee' => 249.00,
                'difficulty' => 'Easy',
                'is_active' => true,
            ],
            [
                'name' => 'Advanced PHP Development',
                'description' => 'Explore object-oriented PHP, testing, dependency injection, and application design.',
                'duration' => 8,
                'fee' => 399.00,
                'difficulty' => 'Hard',
                'is_active' => true,
            ],
            [
                'name' => 'Database Design',
                'description' => 'Learn relational modeling, SQL queries, indexing, and migrations.',
                'duration' => 4,
                'fee' => 179.00,
                'difficulty' => 'Medium',
                'is_active' => true,
            ],
            [
                'name' => 'Frontend Web Development',
                'description' => 'Create responsive interfaces with HTML, CSS, JavaScript, and Bootstrap.',
                'duration' => 7,
                'fee' => 299.00,
                'difficulty' => 'Medium',
                'is_active' => true,
            ],
            [
                'name' => 'REST API Development',
                'description' => 'Design and build RESTful APIs with validation, authentication, and JSON responses.',
                'duration' => 5,
                'fee' => 229.00,
                'difficulty' => 'Hard',
                'is_active' => false,
            ],
        ];

        foreach ($courses as $course) {
            $admin->courses()->updateOrCreate(
                ['name' => $course['name']],
                $course
            );
        }

        $students = [
            ['name' => 'Avery Johnson', 'email' => 'avery.johnson@example.com', 'phone' => '555-0101', 'address' => '12 Maple Street', 'date_of_birth' => '2002-04-15'],
            ['name' => 'Jordan Smith', 'email' => 'jordan.smith@example.com', 'phone' => '555-0102', 'address' => '48 Oak Avenue', 'date_of_birth' => '2001-09-23'],
            ['name' => 'Taylor Brown', 'email' => 'taylor.brown@example.com', 'phone' => '555-0103', 'address' => '7 River Road', 'date_of_birth' => '2003-01-08'],
            ['name' => 'Morgan Davis', 'email' => 'morgan.davis@example.com', 'phone' => '555-0104', 'address' => '91 Hill Lane', 'date_of_birth' => '2000-12-02'],
            ['name' => 'Casey Wilson', 'email' => 'casey.wilson@example.com', 'phone' => '555-0105', 'address' => '35 Cedar Court', 'date_of_birth' => '2002-07-19'],
            ['name' => 'Riley Garcia', 'email' => 'riley.garcia@example.com', 'phone' => '555-0106', 'address' => '204 Lake View', 'date_of_birth' => '2001-03-11'],
            ['name' => 'Jamie Martinez', 'email' => 'jamie.martinez@example.com', 'phone' => '555-0107', 'address' => '63 Pine Crescent', 'date_of_birth' => '2003-05-27'],
            ['name' => 'Drew Thompson', 'email' => 'drew.thompson@example.com', 'phone' => '555-0108', 'address' => '18 Garden Walk', 'date_of_birth' => '2000-10-30'],
            ['name' => 'Cameron Lee', 'email' => 'cameron.lee@example.com', 'phone' => '555-0109', 'address' => '5 Station Road', 'date_of_birth' => '2002-02-14'],
            ['name' => 'Quinn Patel', 'email' => 'quinn.patel@example.com', 'phone' => '555-0110', 'address' => '76 Meadow Drive', 'date_of_birth' => '2001-06-05'],
            ['name' => 'Skyler Nguyen', 'email' => 'skyler.nguyen@example.com', 'phone' => '555-0111', 'address' => '29 Birch Way', 'date_of_birth' => '2003-11-17'],
            ['name' => 'Reese Clark', 'email' => 'reese.clark@example.com', 'phone' => '555-0112', 'address' => '102 Park Street', 'date_of_birth' => '2000-08-21'],
        ];

        foreach ($students as $student) {
            Student::updateOrCreate(
                ['email' => $student['email']],
                $student
            );
        }
    }
}
