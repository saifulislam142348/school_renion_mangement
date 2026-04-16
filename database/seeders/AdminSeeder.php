<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\User::create([
            'name' => 'Admin Selim',
            'username' => 'selim',
            'email' => 'selim@example.com',
            'password' => \Illuminate\Support\Facades\Hash::make('selim'),
            'role' => 'admin',
        ]);

        \App\Models\Banner::create([
            'title' => 'Mogra Pals Union High School Reunion',
            'subtitle' => 'SSC Batch 2014 – 12 Year Reunion Celebration',
            'image' => 'reunion_banner.png',
            'status' => true,
        ]);

        \App\Models\ExpenseCategory::create(['name' => 'Food', 'status' => true]);
        \App\Models\ExpenseCategory::create(['name' => 'Decoration', 'status' => true]);
        \App\Models\ExpenseCategory::create(['name' => 'Sound System', 'status' => true]);

       

        \App\Models\Sponsor::create([
            'name' => 'Shahadut',
            'note' => 'T-shirt Sponsor',
            'status' => true,
        ]);

        \App\Models\Post::create([
            'title' => 'Event Announcement',
            'content' => 'We are excited to announce our 12-year reunion event! Stay tuned for more details.',
            'status' => true,
        ]);
    }
}
