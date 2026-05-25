<?php

namespace Database\Seeders;

use App\Models\JobCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class JobCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Bookkeeping',
            'Tax Preparation',
            'Financial Audit',
            'Payroll Management',
            'Accounts Payable/Receivable',
            'Financial Reporting',
            'Budget Planning',
            'Forensic Accounting',
            'Tax Advisory',
            'CFO Services',
        ];

        foreach ($categories as $name) {
            JobCategory::firstOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'name' => $name,
                    'description' => "Accounting jobs in the {$name} category.",
                ]
            );
        }
    }
}
