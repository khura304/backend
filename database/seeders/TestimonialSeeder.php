<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $testimonials = [
            [
                'name' => "Sarah Johnson",
                'role' => "Adventure Enthusiast",
                'image' => "https://ui-avatars.com/api/?name=Sarah+Johnson&background=random",
                'content' => "The trip to Hunza was absolutely magical. Hilltrek took care of everything, from the best hotels to the most knowledgeable guides. Highly recommended!",
                'rating' => 5,
                'is_active' => true,
            ],
            [
                'name' => "Michael Chen",
                'role' => "Photographer",
                'image' => "https://ui-avatars.com/api/?name=Michael+Chen&background=random",
                'content' => "As a photographer, I needed specific timing for shots. The team was incredibly accommodating and got me to the perfect spots at the perfect times.",
                'rating' => 5,
                'is_active' => true,
            ],
            [
                'name' => "Ayesha Khan",
                'role' => "Family Traveler",
                'image' => "https://ui-avatars.com/api/?name=Ayesha+Khan&background=random",
                'content' => "Traveling with kids can be stressful, but Hilltrek made it effortless. Safe transport, kid-friendly food options, and amazing patience from our guide.",
                'rating' => 5,
                'is_active' => true,
            ],
        ];

        foreach ($testimonials as $testimonial) {
            \App\Models\Testimonial::create($testimonial);
        }
    }
}
