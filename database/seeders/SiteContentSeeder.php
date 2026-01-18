<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\SiteSetting;
use App\Models\Page;

class SiteContentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Site Settings
        $settings = [
            ['key' => 'site_name', 'value' => 'HillTrek', 'group' => 'general'],
            ['key' => 'logo_url', 'value' => '/logo.png', 'group' => 'general'],
            ['key' => 'footer_text', 'value' => '© 2025 HillTrek. All rights reserved.', 'group' => 'footer'],
            ['key' => 'contact_email', 'value' => 'info@hilltrek.com', 'group' => 'contact'],
            ['key' => 'contact_phone', 'value' => '+1 234 567 890', 'group' => 'contact'],
            ['key' => 'social_facebook', 'value' => 'https://facebook.com', 'group' => 'social'],
            ['key' => 'social_twitter', 'value' => 'https://twitter.com', 'group' => 'social'],
            ['key' => 'social_instagram', 'value' => 'https://instagram.com', 'group' => 'social'],
        ];

        foreach ($settings as $setting) {
            SiteSetting::updateOrCreate(['key' => $setting['key']], $setting);
        }

        // Pages
        $pages = [
            [
                'slug' => 'home',
                'title' => 'Home',
                'hero_title' => 'Welcome to HillTrek',
                'hero_subtitle' => 'Explore the world with us',
                'hero_image' => '/images/hero-bg.jpg',
            ],
            [
                'slug' => 'tours',
                'title' => 'Our Tours',
                'hero_title' => 'Find Your Adventure',
                'hero_subtitle' => 'Unforgettable journeys await',
                'hero_image' => '/images/climbing.jpg',
            ],
            [
                'slug' => 'destinations',
                'title' => 'Destinations',
                'hero_title' => 'Explore Destinations',
                'hero_subtitle' => 'Where will you go next?',
                'hero_image' => '/images/header-destinations.png',
            ],
            [
                'slug' => 'about',
                'title' => 'About Us',
                'hero_title' => 'About HillTrek',
                'hero_subtitle' => 'Our story and mission',
                'hero_image' => '/images/header-about.png',
            ],
            [
                'slug' => 'contact',
                'title' => 'Contact Us',
                'hero_title' => 'Get in Touch',
                'hero_subtitle' => 'We are here to help',
                'hero_image' => '/images/header-contact.png',
            ],
        ];

        foreach ($pages as $page) {
            Page::updateOrCreate(['slug' => $page['slug']], $page);
        }
    }
}
