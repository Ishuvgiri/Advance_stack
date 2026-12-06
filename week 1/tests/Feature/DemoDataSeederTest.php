<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DemoDataSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_seeder_adds_demo_records_idempotently(): void
    {
        $this->seed(DatabaseSeeder::class);

        $admin = User::where('email', 'admin@example.com')->firstOrFail();
        $this->assertSame(5, $admin->courses()->count());
        $this->assertDatabaseCount('students', 12);

        $this->seed(DatabaseSeeder::class);

        $this->assertSame(5, $admin->courses()->count());
        $this->assertDatabaseCount('courses', 5);
        $this->assertDatabaseCount('students', 12);
    }
}
