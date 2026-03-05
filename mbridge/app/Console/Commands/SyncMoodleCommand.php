<?php

namespace App\Console\Commands;

use App\Jobs\SendWelcomeEmail;
use App\Models\EmployeeMoodle;
use App\Models\IntegrationLog;
use App\Services\MoodleService;
use Illuminate\Console\Command;

class SyncMoodleCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'mbridge:sync-moodle';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sync employees from HRIS to Moodle';

    /**
     * Execute the console command.
     */
    public function handle(MoodleService $moodleService)
    {
        $this->info('Starting Moodle Sync...');

        // 1. Create New Users (moodle_student_id is NULL)
        $newUsers = EmployeeMoodle::whereNull('moodle_student_id')->get();
        $this->info("Found " . $newUsers->count() . " new users to create.");

        foreach ($newUsers as $user) {
            try {
                $response = $moodleService->createUser($user->toArray());

                if ($response['status']) {
                    $user->update([
                        'moodle_student_id' => $response['moodle_student_id'],
                        'last_moodle_sync' => now(),
                    ]);

                    IntegrationLog::create([
                        'employee_moodle_id' => $user->id,
                        'action' => 'create user',
                        'status' => 'success',
                        'message' => $response['message'] ?? 'User created successfully',
                    ]);

                    // Dispatch email job
                    SendWelcomeEmail::dispatch($user);
                } else {
                    IntegrationLog::create([
                        'employee_moodle_id' => $user->id,
                        'action' => 'create user',
                        'status' => 'failed',
                        'message' => $response['message'] ?? 'Failed to create user',
                    ]);
                }
            } catch (\Exception $e) {
                IntegrationLog::create([
                    'employee_moodle_id' => $user->id,
                    'action' => 'create user',
                    'status' => 'failed',
                    'message' => $e->getMessage(),
                ]);
            }
        }

        // 2. Update Existing Users (updated_at > last_moodle_sync AND moodle_student_id IS NOT NULL)
        $updatedUsers = EmployeeMoodle::whereNotNull('moodle_student_id')
            ->where(function ($query) {
                $query->whereNull('last_moodle_sync') // Should not happen if created correctly, but safe to include
                      ->orWhereColumn('updated_at', '>', 'last_moodle_sync');
            })
            ->get();

        $this->info("Found " . $updatedUsers->count() . " users to update.");

        foreach ($updatedUsers as $user) {
             try {
                // Ensure we don't update if nothing changed, but the query handles that mostly.
                // However, timestamps precision might vary.

                $response = $moodleService->updateUser($user->moodle_student_id, $user->toArray());

                if ($response['status']) {
                    $user->update([
                        'last_moodle_sync' => now(),
                    ]);

                    $action = $user->emp_active_status ? 'update user' : 'deactivated account';

                    IntegrationLog::create([
                        'employee_moodle_id' => $user->id,
                        'action' => $action,
                        'status' => 'success',
                        'message' => $response['message'] ?? 'User updated successfully',
                    ]);
                } else {
                    IntegrationLog::create([
                        'employee_moodle_id' => $user->id,
                        'action' => 'update user',
                        'status' => 'failed',
                        'message' => $response['message'] ?? 'Failed to update user',
                    ]);
                }
            } catch (\Exception $e) {
                IntegrationLog::create([
                    'employee_moodle_id' => $user->id,
                    'action' => 'update user',
                    'status' => 'failed',
                    'message' => $e->getMessage(),
                ]);
            }
        }

        $this->info('Moodle Sync Completed.');
    }
}
