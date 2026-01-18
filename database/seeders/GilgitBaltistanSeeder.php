<?php

namespace Database\Seeders;

use App\Models\Destination;
use App\Models\Tour;
use Illuminate\Database\Seeder;

class GilgitBaltistanSeeder extends Seeder
{
    public function run(): void
    {
        $destinations = [
            [
                'name' => 'Hunza Valley',
                'slug' => 'hunza-valley',
                'description' => 'A mountainous valley in the Gilgit-Baltistan region of Pakistan.',
                'city' => 'Hunza',
                'best_time_to_visit' => 'April to October',
                'image_url' => 'https://images.unsplash.com/photo-1589136142558-9de69fc01e23?q=80&w=1000'
            ],
            [
                'name' => 'Skardu',
                'slug' => 'skardu',
                'description' => 'Skardu is a city in Gilgit-Baltistan region of Pakistan, and serves as the capital of Skardu District.',
                'city' => 'Skardu',
                'best_time_to_visit' => 'May to September',
                'image_url' => 'https://images.unsplash.com/photo-1627844718626-4c7b80668b94?q=80&w=1000'
            ],
            [
                'name' => 'Gilgit',
                'slug' => 'gilgit',
                'description' => 'Gilgit is the capital city of the Gilgit-Baltistan region, offering a rich history and culture.',
                'city' => 'Gilgit',
                'best_time_to_visit' => 'May to October',
                'image_url' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/e/e0/Gilgit_City_View.jpg/1200px-Gilgit_City_View.jpg'
            ],
            [
                'name' => 'Fairy Meadows',
                'slug' => 'fairy-meadows',
                'description' => 'A grassland near one of the base camp sites of the Nanga Parbat.',
                'city' => 'Diamer',
                'best_time_to_visit' => 'June to September',
                'image_url' => 'https://upload.wikimedia.org/wikipedia/commons/9/91/Fairy_Meadows_Nanga_Parbat.jpg'
            ],
            [
                'name' => 'Naltar Valley',
                'slug' => 'naltar-valley',
                'description' => 'Known for its colorful lakes, it is situated 40 km from Gilgit.',
                'city' => 'Gilgit',
                'best_time_to_visit' => 'June to August (Skiing in Winter)',
                'image_url' => 'https://upload.wikimedia.org/wikipedia/commons/4/4a/Naltar_Lake_Satrangi_Lake.jpg'
            ],
            [
                'name' => 'Phander Lake',
                'slug' => 'phander-lake',
                'description' => 'Phander Lake is situated in the Phander Village, in Ghizer District.',
                'city' => 'Ghizer',
                'best_time_to_visit' => 'June to September',
                'image_url' => 'https://upload.wikimedia.org/wikipedia/commons/0/00/Phander_Lake_Ghizer.jpg'
            ],
            [
                'name' => 'Deosai National Park',
                'slug' => 'deosai-national-park',
                'description' => 'The majestic Deosai Plains are the second highest plateaus in the world.',
                'city' => 'Astore/Skardu',
                'best_time_to_visit' => 'July to September',
                'image_url' => 'https://upload.wikimedia.org/wikipedia/commons/7/7e/Deosai_Plains_Pakistan.jpg'
            ],
            [
                'name' => 'Khunjerab Pass',
                'slug' => 'khunjerab-pass',
                'description' => 'The highest paved international border crossing in the world.',
                'city' => 'Hunza',
                'best_time_to_visit' => 'May to October',
                'image_url' => 'https://upload.wikimedia.org/wikipedia/commons/c/c3/Khunjerab_Pass.jpg'
            ],
            [
                'name' => 'Attabad Lake',
                'slug' => 'attabad-lake',
                'description' => 'A lake in Gojal Valley, Hunza, created by a landslide in 2010.',
                'city' => 'Hunza',
                'best_time_to_visit' => 'April to October',
                'image_url' => 'https://upload.wikimedia.org/wikipedia/commons/5/5b/Attabad_Lake_Hunza.jpg'
            ],
            [
                'name' => 'Rakaposhi View Point',
                'slug' => 'rakaposhi-view-point',
                'description' => 'A viewpoint offering stunning views of Rakaposhi mountain in Nagar Valley.',
                'city' => 'Nagar',
                'best_time_to_visit' => 'Year-round',
                'image_url' => 'https://upload.wikimedia.org/wikipedia/commons/1/18/Rakaposhi_View_Point.jpg'
            ],
            [
                'name' => 'Altit Fort',
                'slug' => 'altit-fort',
                'description' => 'An ancient fort in the Altit town in the Hunza Valley.',
                'city' => 'Hunza',
                'best_time_to_visit' => 'Year-round',
                'image_url' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/5/58/Altit_Fort_Hunza.jpg/1200px-Altit_Fort_Hunza.jpg'
            ],
            [
                'name' => 'Baltit Fort',
                'slug' => 'baltit-fort',
                'description' => 'An ancient fort in the Baltit town in the Hunza Valley.',
                'city' => 'Hunza',
                'best_time_to_visit' => 'Year-round',
                'image_url' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/c/c2/Baltit_Fort_Hunza_Valley.jpg/1200px-Baltit_Fort_Hunza_Valley.jpg'
            ],
            [
                'name' => 'Passu Cones',
                'slug' => 'passu-cones',
                'description' => 'Iconic mountain peaks located in the Gojal Valley.',
                'city' => 'Hunza',
                'best_time_to_visit' => 'Year-round',
                'image_url' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/1/1d/Passu_Cones.jpg/1200px-Passu_Cones.jpg'
            ],
            [
                'name' => 'Hussaini Suspension Bridge',
                'slug' => 'hussaini-suspension-bridge',
                'description' => 'Known as one of the most dangerous bridges in the world.',
                'city' => 'Hunza',
                'best_time_to_visit' => 'Year-round',
                'image_url' => 'https://upload.wikimedia.org/wikipedia/commons/3/36/Hussaini_Suspension_Bridge.jpg'
            ],
            [
                'name' => 'Shangrila Resort (Kachura Lake)',
                'slug' => 'shangrila-resort',
                'description' => 'A famous tourist resort located at Lower Kachura Lake.',
                'city' => 'Skardu',
                'best_time_to_visit' => 'April to October',
                'image_url' => 'https://upload.wikimedia.org/wikipedia/commons/6/67/Shangrila_Resort_Skardu.jpg'
            ],
            [
                'name' => 'Upper Kachura Lake',
                'slug' => 'upper-kachura-lake',
                'description' => 'A crystal clear lake located in Skardu district.',
                'city' => 'Skardu',
                'best_time_to_visit' => 'May to September',
                'image_url' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/f/f6/Upper_Kachura_Lake_Skardu.jpg/1200px-Upper_Kachura_Lake_Skardu.jpg'
            ],
            [
                'name' => 'Satpara Lake',
                'slug' => 'satpara-lake',
                'description' => 'A natural lake near Skardu, supplying water to Skardu Valley.',
                'city' => 'Skardu',
                'best_time_to_visit' => 'May to September',
                'image_url' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/8/87/Satpara_Lake_Skardu.jpg/1200px-Satpara_Lake_Skardu.jpg'
            ],
            [
                'name' => 'Manthokha Waterfall',
                'slug' => 'manthokha-waterfall',
                'description' => 'A waterfall located in Kharmang Valley, Skardu.',
                'city' => 'Skardu',
                'best_time_to_visit' => 'May to October',
                'image_url' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/2/23/Manthokha_Waterfall.jpg/1200px-Manthokha_Waterfall.jpg'
            ],
            [
                'name' => 'Shigar Fort',
                'slug' => 'shigar-fort',
                'description' => 'The Fort on Rock is an old fort of Baltistan, located in Shigar.',
                'city' => 'Shigar',
                'best_time_to_visit' => 'Year-round',
                'image_url' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/4/4e/Shigar_Fort.jpg/1200px-Shigar_Fort.jpg'
            ],
            [
                'name' => 'Khaplu Palace',
                'slug' => 'khaplu-palace',
                'description' => 'Locally known as Yabgo Khar, is an old fort and palace in Khaplu.',
                'city' => 'Ghanche',
                'best_time_to_visit' => 'Year-round',
                'image_url' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/b/b2/Khaplu_Palace.jpg/1200px-Khaplu_Palace.jpg'
            ],
            [
                'name' => 'Astore Valley',
                'slug' => 'astore-valley',
                'description' => 'Known for its versatile natural beauty and access to Rama Meadows.',
                'city' => 'Astore',
                'best_time_to_visit' => 'May to October',
                'image_url' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/a/a6/Astore_Valley.jpg/1200px-Astore_Valley.jpg'
            ],
            [
                'name' => 'Rama Meadows',
                'slug' => 'rama-meadows',
                'description' => 'A serene meadow located near Astore, with a beautiful lake.',
                'city' => 'Astore',
                'best_time_to_visit' => 'June to September',
                'image_url' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/e/e0/Rama_Lake_Astore.jpg/1200px-Rama_Lake_Astore.jpg'
            ],
            [
                'name' => 'Minimarg',
                'slug' => 'minimarg',
                'description' => 'A scenic village in Astore District, known for its beauty.',
                'city' => 'Astore',
                'best_time_to_visit' => 'June to September',
                'image_url' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/d/d4/Minimarg_Astore.jpg/1200px-Minimarg_Astore.jpg'
            ],
            [
                'name' => 'Domel',
                'slug' => 'domel',
                'description' => 'Domel is known for its Rainbow Lake and breathtaking scenery.',
                'city' => 'Astore',
                'best_time_to_visit' => 'June to September',
                'image_url' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/6/6c/Domel_Astore.jpg/1200px-Domel_Astore.jpg'
            ],
            [
                'name' => 'Gupis',
                'slug' => 'gupis',
                'description' => 'Located in Ghizer District, famous for Khalti Lake.',
                'city' => 'Ghizer',
                'best_time_to_visit' => 'May to October',
                'image_url' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/5/52/Gupis_Ghizer.jpg/1200px-Gupis_Ghizer.jpg'
            ],
            [
                'name' => 'Yasin Valley',
                'slug' => 'yasin-valley',
                'description' => 'A high mountain valley in the Hindu Kush mountains.',
                'city' => 'Ghizer',
                'best_time_to_visit' => 'May to October',
                'image_url' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/9/91/Yasin_Valley.jpg/1200px-Yasin_Valley.jpg'
            ],
            [
                'name' => 'Ishkoman Valley',
                'slug' => 'ishkoman-valley',
                'description' => 'A refreshing valley located in Ghizer district, near Afghanistan border.',
                'city' => 'Ghizer',
                'best_time_to_visit' => 'May to October',
                'image_url' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/8/8e/Ishkoman_Valley.jpg/1200px-Ishkoman_Valley.jpg'
            ],
            [
                'name' => 'Shimshal Valley',
                'slug' => 'shimshal-valley',
                'description' => 'A remote valley bordering China, known for its mountaineering.',
                'city' => 'Hunza',
                'best_time_to_visit' => 'June to September',
                'image_url' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/7/7f/Shimshal_Valley.jpg/1200px-Shimshal_Valley.jpg'
            ],
            [
                'name' => 'Chapursan Valley',
                'slug' => 'chapursan-valley',
                'description' => 'A remote valley in Upper Hunza, towards the Wakhan Corridor.',
                'city' => 'Hunza',
                'best_time_to_visit' => 'June to September',
                'image_url' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/a/a2/Chapursan_Valley.jpg/1200px-Chapursan_Valley.jpg'
            ],
            [
                'name' => 'Misgar',
                'slug' => 'misgar',
                'description' => 'A village in Gojal Tehsil of Hunza District.',
                'city' => 'Hunza',
                'best_time_to_visit' => 'May to October',
                'image_url' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/3/3d/Misgar_Valley.jpg/1200px-Misgar_Valley.jpg'
            ]
        ];

        foreach ($destinations as $dest) {
            Destination::updateOrCreate(
                ['slug' => $dest['slug']],
                $dest
            );
        }

        // Fetch destination IDs for tours
        $hunza = Destination::where('slug', 'hunza-valley')->first();
        $skardu = Destination::where('slug', 'skardu')->first();
        $fairyMeadows = Destination::where('slug', 'fairy-meadows')->first();
        $naltar = Destination::where('slug', 'naltar-valley')->first();
        $gilgit = Destination::where('slug', 'gilgit')->first();
        $deosai = Destination::where('slug', 'deosai-national-park')->first();
        $khunjerab = Destination::where('slug', 'khunjerab-pass')->first();
        $phander = Destination::where('slug', 'phander-lake')->first();

        $tours = [
            [
                'destination_id' => $hunza->id,
                'title' => 'Hunza Valley Cultural Discovery',
                'slug' => 'hunza-cultural-discovery',
                'price' => 500.00,
                'duration_days' => 5,
                'description' => 'Immerse yourself in the rich culture and history of Hunza.',
                'itinerary' => json_encode([
                    ['day' => 1, 'title' => 'Arrival in Gilgit, Drive to Hunza'],
                    ['day' => 2, 'title' => 'Visit Altit and Baltit Forts'],
                    ['day' => 3, 'title' => 'Explore Karimabad Market and Cafe de Hunza'],
                    ['day' => 4, 'title' => 'Day trip to Hopper Glacier'],
                    ['day' => 5, 'title' => 'Departure']
                ]),
                'inclusions' => json_encode(['Hotel', 'Breakfast', 'Guide', 'Transport']),
                'image_url' => $hunza->image_url,
                'is_featured' => true
            ],
            [
                'destination_id' => $skardu->id,
                'title' => 'Skardu Highlights & Shangrila',
                'slug' => 'skardu-highlights-shangrila',
                'price' => 600.00,
                'duration_days' => 6,
                'description' => 'Experience the best of Skardu, from lakes to deserts.',
                'itinerary' => json_encode([
                    ['day' => 1, 'title' => 'Arrival Skardu'],
                    ['day' => 2, 'title' => 'Upper Kachura Lake & Shangrila'],
                    ['day' => 3, 'title' => 'Katpana Desert and Sadpara Lake'],
                    ['day' => 4, 'title' => 'Shigar Fort Visit'],
                    ['day' => 5, 'title' => 'Manthokha Waterfall'],
                    ['day' => 6, 'title' => 'Fly back']
                ]),
                'inclusions' => json_encode(['Resort Stay', 'Jeep', 'All Meals']),
                'image_url' => $skardu->image_url,
                'is_featured' => true
            ],
            [
                'destination_id' => $fairyMeadows->id,
                'title' => 'Fairy Meadows & Nanga Parbat Base Camp',
                'slug' => 'fairy-meadows-trek',
                'price' => 400.00,
                'duration_days' => 4,
                'description' => 'A thrilling jeep ride and trek to the magical Fairy Meadows.',
                'itinerary' => json_encode([
                    ['day' => 1, 'title' => 'Drive to Raikot Bridge, Jeep to Tatto, Trek to FM'],
                    ['day' => 2, 'title' => 'Trek to Beyal Camp and Base Camp View'],
                    ['day' => 3, 'title' => 'Free day at Fairy Meadows'],
                    ['day' => 4, 'title' => 'Trek down and return']
                ]),
                'inclusions' => json_encode(['Huts/Camps', 'Meals', 'Guide', 'Jeep']),
                'image_url' => $fairyMeadows->image_url,
                'is_featured' => true
            ],
            [
                'destination_id' => $naltar->id,
                'title' => 'Naltar Valley Lakes Expedition',
                'slug' => 'naltar-valley-lakes',
                'price' => 350.00,
                'duration_days' => 3,
                'description' => 'Visit the colorful lakes of Naltar.',
                'itinerary' => json_encode([
                    ['day' => 1, 'title' => 'Drive from Gilgit to Naltar'],
                    ['day' => 2, 'title' => 'Visit Blue Lake, Satrangi Lake'],
                    ['day' => 3, 'title' => 'Return to Gilgit']
                ]),
                'inclusions' => json_encode(['Transport', 'Hotel', 'Breakfast']),
                'image_url' => $naltar->image_url,
                'is_featured' => false
            ],
            [
                'destination_id' => $khunjerab->id,
                'title' => 'Khunjerab Pass Top of the World',
                'slug' => 'khunjerab-pass-tour',
                'price' => 550.00,
                'duration_days' => 5,
                'description' => 'Journey to the China border at Khunjerab Pass.',
                'itinerary' => json_encode([
                    ['day' => 1, 'title' => 'Gilgit to Hunza'],
                    ['day' => 2, 'title' => 'Attabad Lake & Passu Cones'],
                    ['day' => 3, 'title' => 'Drive to Khunjerab Pass and back to Sost'],
                    ['day' => 4, 'title' => 'Explore Sost and Hussaini Bridge'],
                    ['day' => 5, 'title' => 'Return to Gilgit']
                ]),
                'inclusions' => json_encode(['Transport', 'Hotel', 'Breakfast']),
                'image_url' => $khunjerab->image_url,
                'is_featured' => false
            ],
            [
                'destination_id' => $gilgit->id,
                'title' => 'Gilgit & Hugngza Express',
                'slug' => 'gilgit-hunza-express',
                'price' => 300.00,
                'duration_days' => 3,
                'description' => 'A short but sweet tour of the main attractions.',
                'itinerary' => json_encode([
                    ['day' => 1, 'title' => 'Gilgit City Tour'],
                    ['day' => 2, 'title' => 'Day trip to Hunza'],
                    ['day' => 3, 'title' => 'Departure']
                ]),
                'inclusions' => json_encode(['Transport', 'Hotel', 'Guide']),
                'image_url' => $gilgit->image_url,
                'is_featured' => false
            ],
            [
                'destination_id' => $deosai->id,
                'title' => 'Deosai Plains Camping Adventure',
                'slug' => 'deosai-camping',
                'price' => 450.00,
                'duration_days' => 4,
                'description' => 'Camp under the stars in the land of giants.',
                'itinerary' => json_encode([
                    ['day' => 1, 'title' => 'Skardu to Deosai (Sheosar Lake)'],
                    ['day' => 2, 'title' => 'Explore Deosai Plains'],
                    ['day' => 3, 'title' => 'Wildlife sighting (Brown Bears)'],
                    ['day' => 4, 'title' => 'Return to Skardu']
                ]),
                'inclusions' => json_encode(['Camping Gear', 'Meals', 'Jeep', 'Guide']),
                'image_url' => $deosai->image_url,
                'is_featured' => true
            ],
            [
                'destination_id' => $hunza->id,
                'title' => 'Autumn in Hunza',
                'slug' => 'autumn-in-hunza',
                'price' => 550.00,
                'duration_days' => 6,
                'description' => 'Witness the golden colors of Hunza in autumn.',
                'itinerary' => json_encode([
                    ['day' => 1, 'title' => 'Arrival'],
                    ['day' => 2, 'title' => 'Altit/Baltit Royal Gardens'],
                    ['day' => 3, 'title' => 'Nagar Valley colors'],
                    ['day' => 4, 'title' => 'Upper Hunza/Gojal'],
                    ['day' => 5, 'title' => 'Duikar Sunset'],
                    ['day' => 6, 'title' => 'Departure']
                ]),
                'inclusions' => json_encode(['Hotel', 'Transport', 'Guide']),
                'image_url' => $hunza->image_url,
                'is_featured' => true
            ],
            [
                'destination_id' => $hunza->id,
                'title' => 'Cherry Blossom Spring Tour',
                'slug' => 'cherry-blossom-spring',
                'price' => 550.00,
                'duration_days' => 6,
                'description' => 'See the valley turn pink and white in Spring.',
                'itinerary' => json_encode([
                    ['day' => 1, 'title' => 'Arrival'],
                    ['day' => 2, 'title' => 'Karimabad & Aliabad'],
                    ['day' => 3, 'title' => 'Rakaposhi View Point'],
                    ['day' => 4, 'title' => 'Gulmit & Ghulkin'],
                    ['day' => 5, 'title' => 'Passu'],
                    ['day' => 6, 'title' => 'Departure']
                ]),
                'inclusions' => json_encode(['Hotel', 'Transport', 'Guide']),
                'image_url' => $hunza->image_url,
                'is_featured' => true
            ],
            [
                'destination_id' => $phander->id,
                'title' => 'Phander Lake Fishing Retreat',
                'slug' => 'phander-fishing',
                'price' => 400.00,
                'duration_days' => 4,
                'description' => 'Relax and fish in the trout-rich waters of Phander.',
                'itinerary' => json_encode([
                    ['day' => 1, 'title' => 'Gilgit to Phander'],
                    ['day' => 2, 'title' => 'Fishing at Phander Lake'],
                    ['day' => 3, 'title' => 'Short treks nearby'],
                    ['day' => 4, 'title' => 'Return to Gilgit']
                ]),
                'inclusions' => json_encode(['Hotel', 'Fishing Permit Assistance', 'Transport']),
                'image_url' => $phander->image_url,
                'is_featured' => false
            ]
        ];

        foreach ($tours as $tour) {
            Tour::updateOrCreate(
                ['slug' => $tour['slug']],
                $tour
            );
        }
    }
}
