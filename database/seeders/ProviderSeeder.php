<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\City;
use App\Models\Country;
use App\Models\Provider;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class ProviderSeeder extends Seeder
{
    public function run(): void
    {
        $providersData = [
            [
                'user' => [
                    'name' => 'Diva House Owner',
                    'email' => 'divahouse@ihuriro.com',
                ],
                'provider' => [
                    'name' => 'Diva House Beauty',
                    'slug' => 'diva-house-beauty',
                    'description' => 'Flagship beauty & wellness salon offering waxing, makeup, lashes, nails, hair, tattoo, and piercing services.',
                    'phone' => '+250 788 000 001',
                    'email' => 'divahousebeauty@gmail.com',
                    'address' => 'KG 14 Ave, Kimihurura',
                    'district' => 'Gasabo',
                    'city' => 'Kigali',
                    'latitude' => -1.9536000,
                    'longitude' => 30.0919000,
                    'opening_time' => '08:00:00',
                    'closing_time' => '18:00:00',
                    'is_active' => true,
                    'is_verified' => true,
                ],
            ],
            [
                'user' => [
                    'name' => 'Kigali Glow Owner',
                    'email' => 'kigaliglow@ihuriro.com',
                ],
                'provider' => [
                    'name' => 'Kigali Glow Studio',
                    'slug' => 'kigali-glow-studio',
                    'description' => 'Modern beauty studio in downtown Kigali specializing in makeup, lashes, and nail care.',
                    'phone' => '+250 788 000 002',
                    'email' => 'kigaliglow@ihuriro.com',
                    'address' => 'KN 4 Ave, Nyarugenge',
                    'district' => 'Nyarugenge',
                    'city' => 'Kigali',
                    'latitude' => -1.9441000,
                    'longitude' => 30.0619000,
                    'opening_time' => '08:30:00',
                    'closing_time' => '19:00:00',
                    'is_active' => true,
                    'is_verified' => true,
                ],
            ],
            [
                'user' => [
                    'name' => 'Remera Luxe Owner',
                    'email' => 'remeraluxe@ihuriro.com',
                ],
                'provider' => [
                    'name' => 'Remera Luxe Spa',
                    'slug' => 'remera-luxe-spa',
                    'description' => 'Relaxing beauty & hair lounge in Remera offering hairstyling, waxing, and spa treatments.',
                    'phone' => '+250 788 000 003',
                    'email' => 'remeraluxe@ihuriro.com',
                    'address' => 'KG 11 Ave, Remera',
                    'district' => 'Gasabo',
                    'city' => 'Kigali',
                    'latitude' => -1.9579000,
                    'longitude' => 30.1127000,
                    'opening_time' => '09:00:00',
                    'closing_time' => '20:00:00',
                    'is_active' => true,
                    'is_verified' => true,
                ],
            ],
            [
                'user' => [
                    'name' => 'Diva House Nairobi Owner',
                    'email' => 'nairobi@ihuriro.com',
                ],
                'provider' => [
                    'name' => 'Diva House Nairobi',
                    'slug' => 'diva-house-nairobi',
                    'description' => 'Our flagship Kenyan studio in Nairobi CBD offering hair, makeup, lashes, nails, and waxing.',
                    'phone' => '+254 700 000 001',
                    'email' => 'nairobi@ihuriro.com',
                    'address' => 'Bihi Towers, Moi Avenue',
                    'district' => 'Nairobi CBD',
                    'city' => 'Nairobi',
                    'latitude' => -1.2833000,
                    'longitude' => 36.8219000,
                    'opening_time' => '08:00:00',
                    'closing_time' => '19:00:00',
                    'is_active' => true,
                    'is_verified' => true,
                ],
            ],
            [
                'user' => [
                    'name' => 'Diva House Mombasa Owner',
                    'email' => 'mombasa@ihuriro.com',
                ],
                'provider' => [
                    'name' => 'Diva House Mombasa',
                    'slug' => 'diva-house-mombasa',
                    'description' => 'Coastal beauty & wellness salon in Bamburi Fisheries offering hairstyling, nails, and spa rituals.',
                    'phone' => '+254 700 000 002',
                    'email' => 'mombasa@ihuriro.com',
                    'address' => 'Bamburi Fisheries',
                    'district' => 'Bamburi',
                    'city' => 'Mombasa',
                    'latitude' => -3.9978000,
                    'longitude' => 39.7185000,
                    'opening_time' => '08:30:00',
                    'closing_time' => '19:30:00',
                    'is_active' => true,
                    'is_verified' => true,
                ],
            ],
        ];

        $createdProviders = [];

        foreach ($providersData as $item) {
            $user = User::updateOrCreate(
                ['email' => $item['user']['email']],
                [
                    'name' => $item['user']['name'],
                    'password' => Hash::make('provider123'),
                    'is_admin' => false,
                    'role' => 'provider',
                ]
            );

            $createdProviders[] = Provider::updateOrCreate(
                ['slug' => $item['provider']['slug']],
                array_merge($item['provider'], ['user_id' => $user->id])
            );
        }

        // Assign any unassigned services to the flagship provider
        $flagship = $createdProviders[0];
        Service::whereNull('provider_id')->update(['provider_id' => $flagship->id]);

        // Ensure Rwanda & Kenya countries/cities exist
        $rwanda = Country::updateOrCreate(
            ['code' => 'RW'],
            ['name' => 'Rwanda', 'currency' => 'RWF', 'is_active' => true]
        );
        City::updateOrCreate(
            ['country_id' => $rwanda->id, 'name' => 'Kigali'],
            ['is_active' => true]
        );

        $kenya = Country::updateOrCreate(
            ['code' => 'KE'],
            ['name' => 'Kenya', 'currency' => 'KES', 'is_active' => true]
        );
        $nairobiCity = City::updateOrCreate(
            ['country_id' => $kenya->id, 'name' => 'Nairobi'],
            ['is_active' => true]
        );
        $mombasaCity = City::updateOrCreate(
            ['country_id' => $kenya->id, 'name' => 'Mombasa'],
            ['is_active' => true]
        );

        // Seed sample services for the other providers with different pricing
        $sampleServices = [
            $createdProviders[1]->id => [
                [
                    'name' => 'Bridal Makeup Package',
                    'description' => 'Full bridal glam makeup with lashes and touch-up kit at Kigali Glow Studio.',
                    'category' => 'makeup',
                    'duration_minutes' => 90,
                    'price_rwf' => 65000,
                    'icon' => 'sparkles',
                    'sort_order' => 1,
                ],
                [
                    'name' => 'Classic Lash Extensions',
                    'description' => 'Natural-looking classic lash extensions applied with precision.',
                    'category' => 'lashes',
                    'duration_minutes' => 75,
                    'price_rwf' => 28000,
                    'icon' => 'eye',
                    'sort_order' => 2,
                ],
                [
                    'name' => 'Gel Manicure & Nail Art',
                    'description' => 'Long-lasting gel polish with custom minimalist nail art.',
                    'category' => 'nails',
                    'duration_minutes' => 60,
                    'price_rwf' => 18000,
                    'icon' => 'hand',
                    'sort_order' => 3,
                ],
            ],
            $createdProviders[2]->id => [
                [
                    'name' => 'Silk Press & Deep Conditioning',
                    'description' => 'Nourishing deep conditioning treatment followed by a sleek silk press.',
                    'category' => 'hair',
                    'duration_minutes' => 90,
                    'price_rwf' => 22000,
                    'icon' => 'scissors',
                    'sort_order' => 1,
                ],
                [
                    'name' => 'Brazilian Waxing',
                    'description' => 'Gentle Brazilian waxing with soothing post-wax care.',
                    'category' => 'waxing',
                    'duration_minutes' => 45,
                    'price_rwf' => 22000,
                    'icon' => 'star',
                    'sort_order' => 2,
                ],
                [
                    'name' => 'Full Body Scrubbing',
                    'description' => 'Rejuvenating full body exfoliation and hydration ritual.',
                    'category' => 'waxing',
                    'duration_minutes' => 90,
                    'price_rwf' => 95000,
                    'icon' => 'sparkles',
                    'sort_order' => 3,
                ],
            ],
        ];

        $usesCategoryId = Schema::hasColumn('services', 'category_id');

        foreach ($sampleServices as $providerId => $services) {
            $provider = Provider::find($providerId);
            foreach ($services as $svc) {
                $slug = Str::slug($svc['name'] . '-' . $provider->slug);
                $categorySlug = $svc['category'];
                unset($svc['category']);

                $data = array_merge($svc, [
                    'provider_id' => $providerId,
                    'is_active' => true,
                ]);

                if ($usesCategoryId) {
                    $category = Category::firstOrCreate(
                        ['slug' => $categorySlug],
                        ['name' => ucfirst($categorySlug)]
                    );
                    $data['category_id'] = $category->id;
                } else {
                    $data['category'] = $categorySlug;
                }

                $serviceModel = Service::updateOrCreate(['slug' => $slug], $data);
            }
        }

        // Seed sample services for Nairobi & Mombasa providers and attach to cities
        $kenyaServices = [
            $createdProviders[3]->id => [
                'city' => $nairobiCity,
                'items' => [
                    ['name' => 'Bridal & Editorial Glam', 'category' => 'makeup', 'duration_minutes' => 90, 'price_rwf' => 5500, 'icon' => 'sparkles', 'description' => 'Full glam makeup at Bihi Towers, Moi Avenue, Nairobi.'],
                    ['name' => 'Volume Lash Extensions', 'category' => 'lashes', 'duration_minutes' => 90, 'price_rwf' => 3500, 'icon' => 'eye', 'description' => 'Soft volume lash extensions at our Nairobi CBD studio.'],
                    ['name' => 'Gel Manicure & Pedicure', 'category' => 'nails', 'duration_minutes' => 75, 'price_rwf' => 2500, 'icon' => 'hand', 'description' => 'Long-lasting gel polish and spa pedicure in Nairobi.'],
                ],
            ],
            $createdProviders[4]->id => [
                'city' => $mombasaCity,
                'items' => [
                    ['name' => 'Silk Press & Hydration Spa', 'category' => 'hair', 'duration_minutes' => 90, 'price_rwf' => 2800, 'icon' => 'scissors', 'description' => 'Coastal humidity-proof silk press at Bamburi Fisheries, Mombasa.'],
                    ['name' => 'Full Body Scrub & Glow', 'category' => 'waxing', 'duration_minutes' => 75, 'price_rwf' => 4500, 'icon' => 'sparkles', 'description' => 'Refreshing coastal body exfoliation at Bamburi Fisheries.'],
                    ['name' => 'Classic Lash Extensions', 'category' => 'lashes', 'duration_minutes' => 75, 'price_rwf' => 3000, 'icon' => 'eye', 'description' => 'Natural classic lashes at our Mombasa salon.'],
                ],
            ],
        ];

        foreach ($kenyaServices as $pId => $group) {
            $prov = Provider::find($pId);
            foreach ($group['items'] as $idx => $item) {
                $slug = Str::slug($item['name'] . '-' . $prov->slug);
                $catSlug = $item['category'];
                unset($item['category']);
                $svcData = array_merge($item, [
                    'provider_id' => $pId,
                    'sort_order' => $idx + 1,
                    'is_active' => true,
                ]);
                if ($usesCategoryId) {
                    $cat = Category::firstOrCreate(['slug' => $catSlug], ['name' => ucfirst($catSlug)]);
                    $svcData['category_id'] = $cat->id;
                } else {
                    $svcData['category'] = $catSlug;
                }
                $svcModel = Service::updateOrCreate(['slug' => $slug], $svcData);
                $svcModel->cities()->syncWithoutDetaching([$group['city']->id => ['price_rwf' => $item['price_rwf']]]);
            }
        }
    }
}
