# Lokma

Mekânları arayıp puanlayabileceğiniz, yorum yazabileceğiniz Laravel uygulaması.

![Lokma mekân listesi](docs/ekran.png)

## Özellikler

- Ada, mutfak türüne, şehre veya semte göre arama
- Ortalama puana göre sıralanan mekân listesi
- 1–5 yıldız puan ve yorum ekleme
- Örnek mekânları yükleyen seeder

## Teknolojiler

PHP 8.3+, Laravel, Blade, SQLite

## Çalıştırma

```powershell
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Site http://127.0.0.1:8000 adresinde açılır.

## Nereye bakmalı?

- `app/Http/Controllers/RestaurantController.php`: listeleme, arama ve yorum kaydı
- `app/Models/`: mekân ve yorum ilişkileri
- `resources/views/restaurants/`: sayfalar
