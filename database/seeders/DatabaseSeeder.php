<?php

namespace Database\Seeders;

use App\Models\Bid;
use App\Models\Job;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            JobCategorySeeder::class,
            JobSeeder::class,
        ]);

        $accountants = [
            [
                'name' => 'Sarah Mitchell',
                'email' => 'sarah@accountanthub.test',
                'password' => 'password123',
                'phone' => '+1-555-0101',
            ],
            [
                'name' => 'James Chen',
                'email' => 'james@accountanthub.test',
                'password' => 'password123',
                'phone' => '+1-555-0102',
            ],
            [
                'name' => 'Maria Lopez',
                'email' => 'maria@accountanthub.test',
                'password' => 'password123',
                'phone' => '+1-555-0103',
            ],
        ];

        $users = collect($accountants)->map(function ($data) {
            return User::firstOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'password' => $data['password'],
                    'phone' => $data['phone'],
                ]
            );
        });

        $openJobs = Job::where('status', 'open')->take(15)->get();

        foreach ($users as $userIndex => $user) {
            foreach ($openJobs->slice($userIndex * 3, 5) as $job) {
                Bid::firstOrCreate(
                    [
                        'user_id' => $user->id,
                        'job_id' => $job->id,
                    ],
                    [
                        'proposed_price' => rand(
                            (int) $job->budget_min,
                            (int) $job->budget_max
                        ),
                        'estimated_delivery_time' => rand(3, 14).' days',
                        'cover_letter' => 'I have extensive experience handling similar engagements for clients in this industry. I would bring structured reporting and clear communication throughout the project.',
                        'relevant_experience' => 'Previously delivered comparable work for SMB and mid-market clients with strong feedback and on-time delivery.',
                    ]
                );
            }
        }
    }
}
