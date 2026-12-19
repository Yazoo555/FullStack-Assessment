<?php

namespace Database\Seeders;

use App\Models\Template;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TemplateSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed a small set of sample card templates.
     */
    public function run(): void
    {
        $templates = [
            [
                'title' => 'Classic Rose',
                'description' => 'A timeless red-rose design for a heartfelt, traditional declaration.',
            ],
            [
                'title' => 'Golden Hour',
                'description' => 'Soft gold accents and gentle light for an elegant, quiet moment.',
            ],
            [
                'title' => 'Midnight Sparkle',
                'description' => 'Deep navy tones and delicate stars for a message that feels like magic.',
            ],
            [
                'title' => 'Paper Hearts',
                'description' => 'Playful hand-cut paper hearts for a sweet, handmade feeling.',
            ],
            [
                'title' => 'Sunset Promise',
                'description' => 'Warm amber and coral gradients for a love note that glows.',
            ],
            [
                'title' => 'Sweet Serenade',
                'description' => 'A melody-inspired layout for words straight from the heart.',
            ],
        ];

        foreach ($templates as $template) {
            Template::firstOrCreate(
                ['title' => $template['title']],
                [
                    'description' => $template['description'],
                    'is_active' => true,
                ],
            );
        }
    }
}
