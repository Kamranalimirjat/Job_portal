<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Job;
use App\Models\User;
use Illuminate\Support\Str;

class JobSeeder extends Seeder
{
    public function run()
    {
        $employer = User::first(); // Make sure you have an employer user in DB

        $jobs = [
            ['Laravel Developer', 'We need an experienced Laravel developer.', 1, 'Karachi', 40000, 80000],
            ['React Developer', 'Frontend developer with React experience.', 2, 'Lahore', 50000, 90000],
            ['Full Stack PHP Developer', 'Work on both frontend and backend with PHP & Laravel.', 1, 'Islamabad', 60000, 100000],
            ['Backend Laravel Engineer', 'Backend APIs development using Laravel.', 1, 'Karachi', 55000, 95000],
            ['Frontend Web Developer', 'HTML, CSS, JavaScript, and modern frontend frameworks.', 2, 'Faisalabad', 35000, 70000],
            ['Senior Laravel Developer', 'Lead Laravel projects and mentor junior devs.', 1, 'Lahore', 80000, 130000],
            ['Junior PHP Developer', 'Assist in backend development using PHP.', 1, 'Peshawar', 25000, 50000],
            ['WordPress & PHP Developer', 'Custom themes & plugin development.', 1, 'Rawalpindi', 30000, 60000],
            ['Web Application Developer', 'Develop scalable web applications.', 1, 'Multan', 45000, 85000],
            ['Laravel + Vue.js Developer', 'Build modern SPA with Laravel backend and Vue.js frontend.', 1, 'Karachi', 60000, 110000],
        ];

        foreach ($jobs as $job) {
            Job::create([
                'employer_id' => $employer->id,
                'title' => $job[0],
                'slug' => Str::slug($job[0]),
                'description' => $job[1],
                'category_id' => $job[2],
                'location' => $job[3],
                'salary_min' => $job[4],
                'salary_max' => $job[5],
            ]);
        }
    }
}
