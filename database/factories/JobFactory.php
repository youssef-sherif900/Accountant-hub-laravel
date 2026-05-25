<?php

namespace Database\Factories;

use App\Models\Job;
use App\Models\JobCategory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Job>
 */
class JobFactory extends Factory
{
    protected $model = Job::class;

    public function definition(): array
    {
        $title = fake()->sentence(6);
        $company = fake()->company();
        $full = fake()->paragraphs(4, true);

        return [
            'category_id' => JobCategory::factory(),
            'title' => rtrim($title, '.'),
            'slug' => Str::slug($title).'-'.fake()->unique()->numberBetween(1000, 9999),
            'company_name' => $company,
            'company_description' => fake()->paragraph(),
            'company_location' => fake()->city().', '.fake()->country(),
            'short_description' => Str::limit($full, 120),
            'full_description' => $full,
            'required_skills' => fake()->randomElements(
                ['QuickBooks', 'Xero', 'Excel', 'GAAP', 'Tax Compliance', 'Payroll', 'Reconciliation', 'SAP', 'Audit', 'Forecasting'],
                fake()->numberBetween(2, 5)
            ),
            'budget_min' => fake()->numberBetween(100, 5000),
            'budget_max' => fake()->numberBetween(5001, 25000),
            'expected_delivery_time' => fake()->randomElement(['3 days', '1 week', '2 weeks', '1 month']),
            'deadline' => fake()->dateTimeBetween('-30 days', '+90 days'),
            'status' => 'open',
        ];
    }

    public function closed(): static
    {
        return $this->state(fn () => [
            'status' => 'closed',
            'deadline' => fake()->dateTimeBetween('-90 days', '-1 day'),
        ]);
    }

    public function open(): static
    {
        return $this->state(fn () => [
            'status' => 'open',
            'deadline' => fake()->dateTimeBetween('+1 day', '+90 days'),
        ]);
    }
}
