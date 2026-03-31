<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::first();
        if (!$user) return;

        $categories = [
            ['name' => 'Salary',        'color' => '#4ade80', 'type' => 'income'],
            ['name' => 'Freelance',     'color' => '#34d399', 'type' => 'income'],
            ['name' => 'Food',          'color' => '#f97316', 'type' => 'expense'],
            ['name' => 'Transport',     'color' => '#60a5fa', 'type' => 'expense'],
            ['name' => 'Utilities',     'color' => '#a78bfa', 'type' => 'expense'],
            ['name' => 'Entertainment', 'color' => '#f472b6', 'type' => 'expense'],
            ['name' => 'Health',        'color' => '#fb7185', 'type' => 'expense'],
            ['name' => 'Savings',       'color' => '#38bdf8', 'type' => 'expense'],
        ];

        foreach ($categories as $cat) {
            $user->categories()->create($cat);
        }
    }
 }

