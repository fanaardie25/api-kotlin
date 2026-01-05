<?php

namespace Database\Seeders;

use App\Models\Job;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class JobSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('job_vacancies')->insert([
            [
                'category' => 'remote',
                'job_name' => 'Backend Developer',
                'company_name' => 'PT Teknologi Maju',
                'location' => 'Jakarta',
                'required' => 'Laravel, MySQL, REST API',
            ],
            [
                'category' => 'onSite',
                'job_name' => 'Frontend Developer',
                'company_name' => 'PT Digital Nusantara',
                'location' => 'Bandung',
                'required' => 'Vue.js / React, HTML, CSS',
            ],
            [
                'category' => 'remote',
                'job_name' => 'Digital Marketing',
                'company_name' => 'CV Kreatif Jaya',
                'location' => 'Surabaya',
                'required' => 'SEO, Ads, Social Media',
            ],
            [
                'category' => 'remote',
                'job_name' => 'Digital Marketing',
                'company_name' => 'CV Kreatif Jaya',
                'location' => 'Surabaya',
                'required' => 'SEO, Ads, Social Media',
            ],
            [
                'category' => 'onSite',
                'job_name' => 'Digital Marketing',
                'company_name' => 'CV Kreatif Jaya',
                'location' => 'Surabaya',
                'required' => 'SEO, Ads, Social Media',
            ],
        ]);
    }
}
