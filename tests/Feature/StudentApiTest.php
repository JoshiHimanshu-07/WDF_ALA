<?php

namespace Tests\Feature;

use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_creates_a_student(): void
    {
        $payload = [
            'name' => 'Rahul Sharma',
            'email' => 'rahul@example.com',
            'phone' => '9876543210',
            'course' => 'BCA',
        ];

        $response = $this->postJson('/api/students', $payload);

        $response
            ->assertCreated()
            ->assertJson([
                'message' => 'Student created successfully.',
                'data' => $payload,
            ]);

        $this->assertDatabaseHas('students', $payload);
    }

    public function test_it_validates_student_creation_requests(): void
    {
        $response = $this->postJson('/api/students', []);

        $response
            ->assertStatus(422)
            ->assertJsonValidationErrors(['name', 'email', 'phone', 'course']);
    }

    public function test_it_fetches_all_students(): void
    {
        $studentA = Student::create([
            'name' => 'Aman Verma',
            'email' => 'aman@example.com',
            'phone' => '9000000001',
            'course' => 'BSc',
        ]);

        $studentB = Student::create([
            'name' => 'Priya Singh',
            'email' => 'priya@example.com',
            'phone' => '9000000002',
            'course' => 'MCA',
        ]);

        $response = $this->getJson('/api/students');

        $response
            ->assertOk()
            ->assertJsonFragment(['id' => $studentA->id, 'email' => $studentA->email])
            ->assertJsonFragment(['id' => $studentB->id, 'email' => $studentB->email]);
    }

    public function test_it_fetches_a_single_student(): void
    {
        $student = Student::create([
            'name' => 'Neha Patel',
            'email' => 'neha@example.com',
            'phone' => '9000000003',
            'course' => 'BCom',
        ]);

        $response = $this->getJson("/api/students/{$student->id}");

        $response
            ->assertOk()
            ->assertJson([
                'message' => 'Student fetched successfully.',
                'data' => [
                    'id' => $student->id,
                    'name' => 'Neha Patel',
                    'email' => 'neha@example.com',
                    'phone' => '9000000003',
                    'course' => 'BCom',
                ],
            ]);
    }

    public function test_it_returns_not_found_for_missing_student(): void
    {
        $response = $this->getJson('/api/students/9999');

        $response
            ->assertNotFound()
            ->assertJson([
                'message' => 'Student not found.',
            ]);
    }

    public function test_it_updates_a_student(): void
    {
        $student = Student::create([
            'name' => 'Karan Mehta',
            'email' => 'karan@example.com',
            'phone' => '9000000004',
            'course' => 'BBA',
        ]);

        $payload = [
            'name' => 'Karan Malhotra',
            'email' => 'karan.m@example.com',
            'phone' => '9111111111',
            'course' => 'MBA',
        ];

        $response = $this->putJson("/api/students/{$student->id}", $payload);

        $response
            ->assertOk()
            ->assertJson([
                'message' => 'Student updated successfully.',
                'data' => array_merge(['id' => $student->id], $payload),
            ]);

        $this->assertDatabaseHas('students', array_merge(['id' => $student->id], $payload));
    }

    public function test_it_deletes_a_student(): void
    {
        $student = Student::create([
            'name' => 'Simran Kaur',
            'email' => 'simran@example.com',
            'phone' => '9000000005',
            'course' => 'BA',
        ]);

        $response = $this->deleteJson("/api/students/{$student->id}");

        $response
            ->assertOk()
            ->assertJson([
                'message' => 'Student deleted successfully.',
            ]);

        $this->assertDatabaseMissing('students', ['id' => $student->id]);
    }
}
