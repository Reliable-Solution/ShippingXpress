<?php

namespace Database\Seeders;

use App\Models\MetaTemplate;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TemplateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $templates = [
            ['name' => 'Basic Template'],
            ['name' => 'Professional Template'],
            ['name' => 'Modern Template'],
            ['name' => 'Minimal Template'],
            ['name' => 'Creative Template'],
        ];

        foreach ($templates as $template) {
            MetaTemplate::create($template);
        }
    }
}
