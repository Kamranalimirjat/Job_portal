<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $cats = ['IT & Software', 'Marketing', 'HR', 'Sales', 'Finance', 'Design', 'Customer Support'];

        foreach ($cats as $c) {
            \App\Models\Category::create([
                'name' => $c,
                'slug' => \Str::slug($c)
            ]);
        }
    }
}
