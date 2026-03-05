<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;

class MoodleService
{
    /**
     * Create a user in Moodle.
     *
     * @param array $data
     * @return array
     */
    public function createUser(array $data): array
    {
        // Mocking the API call
        Log::info('Moodle Service Mock: Creating user', $data);

        // Simulate a successful response from Moodle
        // In a real scenario, this would be an HTTP request to Moodle's API
        // e.g., core_user_create_users function
        // parameters: username, password, firstname, lastname, email, etc.
        // And also simulate "force password change"

        return [
            'status' => true,
            'moodle_student_id' => 'MDL-' . rand(10000, 99999),
            'message' => 'User created successfully in Moodle (Mock)',
        ];
    }

    /**
     * Update a user in Moodle.
     *
     * @param string $moodleStudentId
     * @param array $data
     * @return array
     */
    public function updateUser(string $moodleStudentId, array $data): array
    {
        // Mocking the API call
        Log::info("Moodle Service Mock: Updating user with ID {$moodleStudentId}", $data);

        // Simulate a successful response
        return [
            'status' => true,
            'message' => 'User updated successfully in Moodle (Mock)',
        ];
    }
}
