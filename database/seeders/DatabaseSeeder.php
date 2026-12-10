<?php

namespace Database\Seeders;

use App\Models\JobCatgory;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Company;



class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::firstOrCreate(
            [
            'email' => 'admin@example.com',], 
            [
            'name' => 'Admin',
            'password' => Hash::make('12345678'),
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        $job_data = json_decode(file_get_contents(database_path('data/job_data.json')), true);

        foreach ($job_data['jobCategories'] ?? [] as $category) {
            $categoryName = is_array($category) ? $category['name'] : $category;

            JobCatgory::firstOrCreate([
                'name' => $categoryName,
            ]);
        }

        foreach ($job_data['companies'] ?? [] as $company) {
            $companyOwner = User::firstOrCreate(
                ['email' => fake()->unique()->safeEmail()],
                [
                    'name' => $company['name'],
                    'password' => Hash::make('12345678'),
                    'role' => 'company-owner',
                    'email_verified_at' => now(),
                ]
            );

            Company::create([
                'name' => $company['name'],
                'address' => $company['address'],
                'industry' => $company['industry'],
                'website' => $company['website'],
                'ownerId' => $companyOwner->id,
            ]);
        }

        foreach ($job_data['jobVacancies'] ?? [] as $vacancy) {
            $company = Company::where('name', $vacancy['company'])->firstOrFail();

            if ($company) {
                $jobCategory = JobCatgory::where('name', $vacancy['category'])->firstOrFail();

                if ($jobCategory) {
                    $company->jobVacancies()->create([
                        'title' => $vacancy['title'],
                        'description' => $vacancy['description'],
                        'location' => $vacancy['location'],
                        'salary' => $vacancy['salary'],
                        'categoryId' => $jobCategory->id,
                        'companyId' => $company->id,
                    ]);
                }
            }
        }
    }
}
