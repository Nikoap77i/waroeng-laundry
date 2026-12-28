<?php

namespace Database\Seeders;

use App\Models\Faq;
use App\Models\Gallery;
use App\Models\GalleryCategory;
use App\Models\LaundryService;
use App\Models\Promotion;
use App\Models\ServiceCategory;
use App\Models\Testimonial;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class SampleDataSeeder extends Seeder
{
    public function run(): void
    {
        // Service Categories
        $selfService = ServiceCategory::updateOrCreate(
            ['name' => 'Self Service'],
            ['description' => 'Sewa mesin cuci dan pengering secara mandiri.', 'is_addon' => false]
        );
        $paketCuci = ServiceCategory::updateOrCreate(
            ['name' => 'Paket Cuci'],
            ['description' => 'Layanan cuci terima beres dengan hitungan per kilogram.', 'is_addon' => false]
        );
        $tambahan = ServiceCategory::updateOrCreate(
            ['name' => 'Tambahan'],
            ['description' => 'Add-on deterjen dan pewangi.', 'is_addon' => true]
        );

        $services = [
            [
                'category_id' => $selfService->id,
                'name' => 'Mesin Cuci',
                'description' => 'Sewa satu siklus cuci. Belum termasuk deterjen, pewangi (kecuali ada promo atau bawa sendiri), dan pengeringan penuh.',
                'price' => 10000,
                'unit' => '1 coin',
                'estimated_time' => '45 Menit',
                'status' => true,
                'is_featured' => true,
                'pricing_type' => LaundryService::PRICING_PER_USE,
                'extra_kg_price' => null,
                'max_weight' => null,
                'package_weight' => null,
                'package_price' => null,
            ],
            [
                'category_id' => $selfService->id,
                'name' => 'Mesin Pengering',
                'description' => 'Sewa mesin dryer untuk mengeringkan cucian setelah dicuci.',
                'price' => 20000,
                'unit' => '2 coin',
                'estimated_time' => '45 Menit',
                'status' => true,
                'is_featured' => true,
                'pricing_type' => LaundryService::PRICING_PER_USE,
                'extra_kg_price' => null,
                'max_weight' => null,
                'package_weight' => null,
                'package_price' => null,
            ],
            [
                'category_id' => $paketCuci->id,
                'name' => 'Cuci Kering Lipat',
                'description' => 'Terima beres: dicuci, dikeringkan, dan dilipat tanpa disetrika.',
                'price' => 20000,
                'unit' => 'Kg',
                'estimated_time' => '2 Hari',
                'status' => true,
                'is_featured' => true,
                'pricing_type' => LaundryService::PRICING_PER_KG,
                'extra_kg_price' => 3000,
                'max_weight' => 8,
                'package_weight' => null,
                'package_price' => null,
            ],
            [
                'category_id' => $paketCuci->id,
                'name' => 'Cuci Kering Setrika',
                'description' => 'Terima beres: dicuci, dikeringkan, dan disetrika.',
                'price' => 30000,
                'unit' => 'Kg',
                'estimated_time' => '2 Hari',
                'status' => true,
                'is_featured' => true,
                'pricing_type' => LaundryService::PRICING_PER_KG,
                'extra_kg_price' => 7500,
                'max_weight' => null,
                'package_weight' => 6,
                'package_price' => 45000,
            ],
            [
                'category_id' => $tambahan->id,
                'name' => 'Deterjen',
                'description' => 'Add-on.',
                'price' => 1000,
                'unit' => 'sachet',
                'estimated_time' => '-',
                'status' => true,
                'is_featured' => false,
                'pricing_type' => LaundryService::PRICING_PER_ITEM,
                'extra_kg_price' => null,
                'max_weight' => null,
                'package_weight' => null,
                'package_price' => null,
            ],
            [
                'category_id' => $tambahan->id,
                'name' => 'Pewangi',
                'description' => 'Add-on.',
                'price' => 1000,
                'unit' => 'sachet',
                'estimated_time' => '-',
                'status' => true,
                'is_featured' => false,
                'pricing_type' => LaundryService::PRICING_PER_ITEM,
                'extra_kg_price' => null,
                'max_weight' => null,
                'package_weight' => null,
                'package_price' => null,
            ],
        ];

        $activeNames = collect($services)->pluck('name')->all();
        LaundryService::whereNotIn('name', $activeNames)->update(['status' => false, 'is_featured' => false]);

        foreach ($services as $service) {
            LaundryService::updateOrCreate(
                ['name' => $service['name']],
                $service
            );
        }

        // Gallery Categories & Galleries
        $outletCat = GalleryCategory::firstOrCreate(
            ['name' => 'Area Outlet'],
            ['description' => 'Suasana tempat usaha Waroeng Laundry di Lidah Kulon 214, Surabaya.']
        );
        $processCat = GalleryCategory::firstOrCreate(
            ['name' => 'Proses Laundry'],
            ['description' => 'Dokumentasi proses pencucian, pengeringan, dan setrika uap.']
        );

        $this->ensurePlaceholderAsset('galleries/outlet-1.svg', 'Outlet Waroeng Laundry', '#0ea5e9');
        $this->ensurePlaceholderAsset('galleries/proses-1.svg', 'Mesin Cuci Modern', '#0284c7');
        $this->ensurePlaceholderAsset('promotions/promo-1.svg', 'Potongan Rp15.000', '#0369a1');
        $this->ensurePlaceholderAsset('promotions/promo-2.svg', 'Potongan Rp10.000', '#0f766e');
        $this->ensurePlaceholderAsset('promotions/promo-3.svg', 'Potongan Rp5.000', '#1d4ed8');
        $this->ensurePlaceholderAsset('promotions/promo-4.svg', 'Potongan Rp7.500', '#4338ca');

        Gallery::firstOrCreate(
            ['title' => 'Tampak Depan Waroeng Laundry'],
            [
                'category_id' => $outletCat->id,
                'description' => 'Lokasi strategis dan bersih di Lidah Kulon 214, Surabaya.',
                'image' => 'galleries/outlet-1.svg',
            ]
        );

        Gallery::firstOrCreate(
            ['title' => 'Proses Cuci & Pengeringan Higienis'],
            [
                'category_id' => $processCat->id,
                'description' => 'Satu mesin untuk satu pelanggan agar pakaian tetap higienis.',
                'image' => 'galleries/proses-1.svg',
            ]
        );

        // Promotions (Nominal Rupiah)
        $promos = [
            [
                'title' => 'Promo Pelanggan Lidah Kulon',
                'description' => 'Nikmati potongan harga Rp15.000 untuk layanan laundry Anda.',
                'discount' => 15000,
                'image' => 'promotions/promo-1.svg',
            ],
            [
                'title' => 'Promo Cuci Akhir Pekan',
                'description' => 'Hemat Rp10.000 untuk semua paket cuci kering.',
                'discount' => 10000,
                'image' => 'promotions/promo-2.svg',
            ],
            [
                'title' => 'Promo Setrika Rapi',
                'description' => 'Potongan Rp7.500 untuk paket Cuci Kering Setrika.',
                'discount' => 7500,
                'image' => 'promotions/promo-4.svg',
            ],
            [
                'title' => 'Promo Hemat Harian',
                'description' => 'Potongan langsung Rp5.000 tanpa minimal belanja.',
                'discount' => 5000,
                'image' => 'promotions/promo-3.svg',
            ],
        ];

        foreach ($promos as $promo) {
            Promotion::updateOrCreate(
                ['title' => $promo['title']],
                [
                    'description' => $promo['description'],
                    'discount' => $promo['discount'],
                    'image' => $promo['image'],
                    'start_date' => now()->subDays(5)->toDateString(),
                    'end_date' => now()->addMonths(2)->toDateString(),
                    'status' => true,
                ]
            );
        }

        // Testimonials
        $testimonials = [
            [
                'customer_name' => 'Ibu Rina - Lidah Kulon',
                'message' => 'Cucian selalu wangi, rapi, dan antar-jemputnya gratis serta tepat waktu!',
                'rating' => 5,
                'status' => true,
            ],
            [
                'customer_name' => 'Budi Santoso',
                'message' => 'Self service mesin cuci dan pengeringnya bersih dan praktis.',
                'rating' => 5,
                'status' => true,
            ],
            [
                'customer_name' => 'Siti Aminah',
                'message' => 'Harga terjangkau dan admin WhatsApp sangat responsif.',
                'rating' => 4,
                'status' => true,
            ],
            [
                'customer_name' => 'Dewi Lestari',
                'message' => 'Paket Cuci Kering Setrika 6 kg hemat banget, hasilnya rapi!',
                'rating' => 5,
                'status' => true,
            ],
        ];

        foreach ($testimonials as $testimonial) {
            Testimonial::firstOrCreate(
                ['customer_name' => $testimonial['customer_name']],
                $testimonial
            );
        }

        // FAQ
        $faqs = [
            [
                'category' => 'Antar-Jemput',
                'question' => 'Apakah layanan antar-jemput benar-benar gratis?',
                'answer' => 'Ya, layanan antar-jemput 100% gratis khusus untuk alamat di wilayah Lidah Kulon, Surabaya.',
                'status' => true,
            ],
            [
                'category' => 'Antar-Jemput',
                'question' => 'Bagaimana jika alamat saya di luar Lidah Kulon?',
                'answer' => 'Pelanggan di luar Lidah Kulon tetap dapat memesan secara online dan mengantar/mengambil cucian langsung di outlet kami di Lidah Kulon 214, Surabaya.',
                'status' => true,
            ],
            [
                'category' => 'Harga & Pembayaran',
                'question' => 'Mengapa total harga di website bersifat estimasi?',
                'answer' => 'Harga di website bersifat estimasi. Harga pasti akan diinformasikan admin melalui WhatsApp atau langsung di outlet setelah penimbangan.',
                'status' => true,
            ],
            [
                'category' => 'Jam Operasional',
                'question' => 'Kapan jam buka Waroeng Laundry?',
                'answer' => 'Senin–Kamis buka pukul 06.30–22.00 WIB, sedangkan Jumat–Minggu buka pukul 06.30–22.30 WIB.',
                'status' => true,
            ],
        ];

        foreach ($faqs as $faq) {
            Faq::firstOrCreate(
                ['question' => $faq['question']],
                $faq
            );
        }
    }

    private function ensurePlaceholderAsset(string $path, string $label, string $color): void
    {
        if (Storage::disk('public')->exists($path)) {
            return;
        }

        $svg = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="800" height="500" viewBox="0 0 800 500">
  <rect width="800" height="500" fill="{$color}" rx="16"/>
  <text x="50%" y="50%" dominant-baseline="middle" text-anchor="middle" fill="#ffffff" font-family="sans-serif" font-size="32" font-weight="bold">{$label}</text>
</svg>
SVG;

        Storage::disk('public')->put($path, $svg);
    }
}
