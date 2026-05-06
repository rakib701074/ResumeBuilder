<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\ResumeTemplate;

class ResumeTemplateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ResumeTemplate::insert([
            [
                'template_name' => 'Modern Blue',
                'template_slug' => 'template1',
                'preview_image' => 'Template/template1.jpg',
                'is_premium' => false,
                'status' => true,
            ],
            [
                'template_name' => 'Classic Professional',
                'template_slug' => 'template2',
                'preview_image' => 'Template/template2.jpg',
                'is_premium' => false,
                'status' => true,
            ],
            [
                'template_name' => 'Creative Designer',
                'template_slug' => 'template3',
                'preview_image' => 'Template/template3.jpg',
                'is_premium' => true,
                'status' => true,
            ],
        ]);
    }
}
