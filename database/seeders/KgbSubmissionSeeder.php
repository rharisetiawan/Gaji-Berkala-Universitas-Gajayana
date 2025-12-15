<?php

namespace Database\Seeders;

use App\Models\KgbSubmission;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class KgbSubmissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get non-admin users
        $users = User::whereIn('role', ['dosen', 'tendik'])->get();

        foreach ($users as $user) {
            if ($user->next_tmt_date) {
                KgbSubmission::create([
                    'user_id' => $user->id,
                    'status' => collect(['pending', 'verified'])->random(),
                    'old_salary' => rand(3000000, 7000000),
                    'new_salary' => null,
                    'tmt_target' => $user->next_tmt_date,
                ]);
            }
        }
    }
}
