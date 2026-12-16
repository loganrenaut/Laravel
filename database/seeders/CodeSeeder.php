<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CodeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        Project::create([
            'title' => 'Portfolio ESGI',
            'description' => 'Personal Website for academic projects, built with Laravel and Tailwind.',
            'status' => 'en_cours'
            'url' => 'https://portfolio-esgi.example.com',
        ]);

        Project::create([
            'title' => 'Game Code Snippets for Schüts',
            'description' => 'Snippets of my code that I\'d like to share.',
            'status' => 'en_cours'
            'url' => 'https://snippet.example.com',
        ]);

        Project::create([
            'title' => 'Upcoming features',
            'description' => 'Tasks management with filters and priorities.',
            'status' => 'en_cours'
            'url' => 'https://upcoming-feature.example.com',
        ]);

        Project::create([
            'title' => 'Promotional Blog',
            'description' => 'Articles about features and upcoming games or updates',
            'status' => 'en_cours'
            'url' => 'https://blog-promo.example.com',
        ]);

        Project::factory()->count(4)->create();
    }
    }
}
