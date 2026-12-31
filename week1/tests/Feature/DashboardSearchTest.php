<?php

namespace Tests\Feature;

use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardSearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_course_search_filters_results_to_the_authenticated_users_courses(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();

        $owner->courses()->create([
            'name' => 'Laravel Search Course',
            'description' => 'Owned by this user',
            'duration' => 4,
            'fee' => 100,
            'difficulty' => 'Easy',
        ]);
        $other->courses()->create([
            'name' => 'Laravel Hidden Course',
            'description' => 'Owned by another user',
            'duration' => 4,
            'fee' => 100,
            'difficulty' => 'Easy',
        ]);

        $response = $this->actingAs($owner)
            ->getJson(route('courses.search', ['search' => 'Laravel']));

        $response->assertOk();
        $rows = $response->json('rows');
        $this->assertStringContainsString('Laravel Search Course', $rows);
        $this->assertStringNotContainsString('Laravel Hidden Course', $rows);
    }

    public function test_student_search_matches_name_or_email_and_student_pages_remain_paginated(): void
    {
        $this->actingAs(User::factory()->create());

        foreach (range(1, 12) as $number) {
            Student::create([
                'name' => $number === 12 ? 'Unique Search Student' : "Student {$number}",
                'email' => "student{$number}@example.com",
                'phone' => '1234567890',
                'address' => '1 Main Street',
                'date_of_birth' => '2000-05-10',
            ]);
        }

        $response = $this->getJson(route('students.search', ['search' => 'Unique Search']));
        $response->assertOk();
        $rows = $response->json('rows');
        $this->assertStringContainsString('Unique Search Student', $rows);
        $this->assertStringNotContainsString('Student 1</td>', $rows);

        $this->get(route('students.index'))
            ->assertOk()
            ->assertSee('Student 10')
            ->assertDontSee('Unique Search Student');

        $this->get(route('students.index', ['page' => 2]))
            ->assertOk()
            ->assertSee('Unique Search Student');
    }
}
