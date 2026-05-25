<?php

namespace Database\Seeders;

use App\Models\Job;
use App\Models\JobCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class JobSeeder extends Seeder
{
    public function run(): void
    {
        $templates = [
            [
                'title' => 'Monthly Bookkeeping for E-commerce Store',
                'company_name' => 'ShopFlow Inc.',
                'short' => 'Looking for an experienced bookkeeper to handle monthly reconciliation and P&L reports.',
                'budget' => [500, 1200],
                'skills' => ['QuickBooks', 'E-commerce', 'Reconciliation'],
            ],
            [
                'title' => 'Annual Tax Return Preparation for LLC',
                'company_name' => 'BrightPath Consulting',
                'short' => 'Need a CPA to prepare federal and state returns for a multi-member LLC.',
                'budget' => [800, 2000],
                'skills' => ['Tax Compliance', 'LLC', 'Form 1065'],
            ],
            [
                'title' => 'Payroll Processing for 25 Employees',
                'company_name' => 'NovaStaff HR',
                'short' => 'Bi-weekly payroll runs with benefits deductions and quarterly filings.',
                'budget' => [400, 900],
                'skills' => ['Payroll', 'ADP', 'Benefits'],
            ],
            [
                'title' => 'Financial Audit Support Q2',
                'company_name' => 'Atlas Manufacturing',
                'short' => 'Assist external auditors with schedules, sampling, and documentation.',
                'budget' => [2000, 6000],
                'skills' => ['Audit', 'GAAP', 'Sampling'],
            ],
            [
                'title' => 'Accounts Receivable Cleanup',
                'company_name' => 'ClearView Medical',
                'short' => 'Reconcile aging AR and improve collections workflow documentation.',
                'budget' => [600, 1500],
                'skills' => ['AR', 'Collections', 'Excel'],
            ],
            [
                'title' => 'CFO Advisory — Growth Stage Startup',
                'company_name' => 'LaunchPad Ventures',
                'short' => 'Part-time CFO to build financial model and investor reporting pack.',
                'budget' => [3000, 8000],
                'skills' => ['Forecasting', 'Fundraising', 'Board Reporting'],
            ],
            [
                'title' => 'Xero Migration and Setup',
                'company_name' => 'Coastal Realty Group',
                'short' => 'Migrate from spreadsheets to Xero with chart of accounts design.',
                'budget' => [700, 1800],
                'skills' => ['Xero', 'Migration', 'Chart of Accounts'],
            ],
            [
                'title' => 'Sales Tax Filing Multi-State',
                'company_name' => 'Urban Goods Co.',
                'short' => 'Monthly sales tax filings across 8 states for online retail.',
                'budget' => [900, 2200],
                'skills' => ['Sales Tax', 'Nexus', 'Compliance'],
            ],
            [
                'title' => 'Budget Planning FY2027',
                'company_name' => 'GreenField Nonprofit',
                'short' => 'Build department budgets and grant allocation models.',
                'budget' => [1200, 3500],
                'skills' => ['Budgeting', 'Nonprofit', 'Grants'],
            ],
            [
                'title' => 'Forensic Accounting Review',
                'company_name' => 'Summit Legal Partners',
                'short' => 'Review transactions for dispute litigation support.',
                'budget' => [5000, 15000],
                'skills' => ['Forensic', 'Litigation', 'Investigation'],
            ],
        ];

        $categories = JobCategory::all();
        $companies = [
            'ShopFlow Inc.' => 'E-commerce fulfillment and retail analytics platform.',
            'BrightPath Consulting' => 'Management consulting for SMB professional services.',
            'NovaStaff HR' => 'Staffing agency with distributed workforce.',
            'Atlas Manufacturing' => 'Industrial equipment manufacturer.',
            'ClearView Medical' => 'Regional healthcare provider network.',
            'LaunchPad Ventures' => 'Seed-stage venture studio.',
            'Coastal Realty Group' => 'Residential and commercial brokerage.',
            'Urban Goods Co.' => 'Direct-to-consumer lifestyle brand.',
            'GreenField Nonprofit' => 'Environmental education nonprofit.',
            'Summit Legal Partners' => 'Boutique litigation law firm.',
        ];

        foreach ($templates as $index => $template) {
            $category = $categories[$index % $categories->count()];
            $deadline = now()->addDays(rand(5, 60));
            $status = 'open';

            Job::create([
                'category_id' => $category->id,
                'title' => $template['title'],
                'slug' => Str::slug($template['title']),
                'company_name' => $template['company_name'],
                'company_description' => $companies[$template['company_name']] ?? fake()->paragraph(),
                'company_location' => fake()->city().', USA',
                'short_description' => $template['short'],
                'full_description' => $template['short']."\n\n".fake()->paragraphs(3, true),
                'required_skills' => $template['skills'],
                'budget_min' => $template['budget'][0],
                'budget_max' => $template['budget'][1],
                'expected_delivery_time' => fake()->randomElement(['5 days', '2 weeks', '1 month']),
                'deadline' => $deadline,
                'status' => $status,
            ]);
        }

        Job::factory()
            ->count(22)
            ->sequence(
                fn ($sequence) => [
                    'category_id' => $categories[$sequence->index % $categories->count()]->id,
                    'status' => $sequence->index % 5 === 0 ? 'closed' : 'open',
                    'deadline' => $sequence->index % 5 === 0
                        ? now()->subDays(rand(1, 30))
                        : now()->addDays(rand(3, 90)),
                ]
            )
            ->create();
    }
}
