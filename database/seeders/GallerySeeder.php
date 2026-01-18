<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Gallery;

class GallerySeeder extends Seeder
{
    public function run()
    {
        $items = [
            [
                "path" => "/images/gallery-hunza.jpg",
                "title" => "Hunza Valley, Gilgit-Baltistan",
                "description" => "The breathtaking autumn colors of the Hunza Valley, offering a mesmerizing view of the surrounding peaks."
            ],
            [
                "path" => "/images/gallery-skardu.jpg",
                "title" => "Skardu, Baltistan",
                "description" => "A serene view of the cold desert in Skardu with snow-capped mountains in the backdrop."
            ],
            [
                "path" => "/images/gallery-fairy-meadows.jpg",
                "title" => "Fairy Meadows, Nanga Parbat",
                "description" => "The lush green meadows at the base of Nanga Parbat, a perfect spot for camping and stargazing."
            ],
            [
                "path" => "/images/gallery-attabad.jpg",
                "title" => "Attabad Lake, Hunza",
                "description" => "The deep turquoise waters of Attabad Lake created by a massive landslide, now a popular tourist attraction."
            ],
            [
                "path" => "/images/gallery-naran.jpg",
                "title" => "Naran Kaghan",
                "description" => "Scenic beauty of Naran Kaghan valley, famous for its rivers, lakes, and pleasant weather."
            ],
            [
                "path" => "/images/gallery-deosai.jpg",
                "title" => "Deosai Plains",
                "description" => "The land of giants, Deosai plains are the second highest plateaus in the world."
            ],
            [
                "path" => "/images/gallery-paris.jpg",
                "title" => "Paris, France",
                "description" => "Experience the romance and history of European architecture in a trip unlike any other."
            ],
            [
                "path" => "/images/gallery-swiss.jpg",
                "title" => "Swiss Alps, Switzerland",
                "description" => "Majestic snowy peaks and world-class skiing resorts in the heart of the Alps."
            ]
        ];

        foreach ($items as $item) {
            Gallery::create([
                'title' => $item['title'],
                'description' => $item['description'],
                'path' => $item['path'],
                'type' => 'url', // Treating local public files as URLs since they are already in public/
                'is_active' => true
            ]);
        }
    }
}
