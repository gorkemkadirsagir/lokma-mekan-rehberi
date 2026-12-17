<?php

namespace Database\Seeders;

use App\Models\Restaurant;
use Illuminate\Database\Seeder;

class RestaurantSeeder extends Seeder
{
    public function run(): void
    {
        $places = [
            ['name' => 'Kıyı Lokantası', 'category' => 'Balık & Deniz Ürünleri', 'city' => 'İstanbul', 'district' => 'Karaköy', 'emoji' => '🐟', 'description' => 'Mevsim balıkları, günlük mezeler ve Boğaz havası. Arkadaşlarla uzun bir akşam yemeği için güzel bir adres.'],
            ['name' => 'Fırın Arası', 'category' => 'Kahve & Fırın', 'city' => 'İstanbul', 'district' => 'Moda', 'emoji' => '🥐', 'description' => 'Güne taze kruvasan ve iyi kahveyle başlamak isteyenlere samimi bir mahalle fırını.'],
            ['name' => 'Lokanta 1923', 'category' => 'Türk Mutfağı', 'city' => 'İstanbul', 'district' => 'Balat', 'emoji' => '🍲', 'description' => 'Ev yapımı günlük yemekler, zeytinyağlılar ve klasik tatlılarla sıcak bir lokanta.'],
            ['name' => 'Yeşil Tabak', 'category' => 'Vejetaryen', 'city' => 'İstanbul', 'district' => 'Cihangir', 'emoji' => '🥗', 'description' => 'Renkli salatalar, bitki bazlı tabaklar ve mevsim ürünleriyle hafif bir mola.'],
            ['name' => 'Taş Fırın Pizza', 'category' => 'İtalyan', 'city' => 'İstanbul', 'district' => 'Beşiktaş', 'emoji' => '🍕', 'description' => 'İnce hamur, taş fırın ve paylaşmalık pizzalar. Kalabalık sofralar için ideal.'],
            ['name' => 'Gece Döneri', 'category' => 'Sokak Lezzeti', 'city' => 'İstanbul', 'district' => 'Kadıköy', 'emoji' => '🥙', 'description' => 'Geç saatlere kadar açık, bol malzemeli döner ve hızlı bir atıştırmalık durağı.'],
        ];

        foreach ($places as $place) {
            $restaurant = Restaurant::firstOrCreate(['name' => $place['name']], $place);
            if ($restaurant->reviews()->doesntExist()) {
                $restaurant->reviews()->create([
                    'author' => 'Mekan Rehberi',
                    'rating' => 4,
                    'comment' => 'Güzel atmosferi ve lezzetli seçenekleriyle tekrar uğranacak bir yer.',
                ]);
            }
        }
    }
}
