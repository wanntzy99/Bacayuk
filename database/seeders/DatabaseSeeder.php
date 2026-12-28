<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Promo;
use App\Models\Publisher;
use App\Models\Review;
use App\Models\User;
use App\Services\ShippingCalculator;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@bacayuk.local'],
            [
                'name' => 'Admin BacaYuk',
                'password' => Hash::make('password'),
                'role' => User::ROLE_ADMIN,
                'phone' => '08111222333',
                'address' => 'Jl. Literasi No. 1, Menteng',
                'city' => 'Jakarta Pusat',
                'postal_code' => '10310',
            ]
        );

        $customer = User::updateOrCreate(
            ['email' => 'pembeli@bacayuk.local'],
            [
                'name' => 'Budi Santoso',
                'password' => Hash::make('password'),
                'role' => User::ROLE_CUSTOMER,
                'phone' => '081234567890',
                'address' => 'Jl. Melati No. 18, Kebayoran Baru',
                'city' => 'Jakarta Selatan',
                'postal_code' => '12160',
            ]
        );

        $customer2 = User::updateOrCreate(
            ['email' => 'siti@bacayuk.local'],
            [
                'name' => 'Siti Rahmawati',
                'password' => Hash::make('password'),
                'role' => User::ROLE_CUSTOMER,
                'phone' => '081987654321',
                'address' => 'Jl. Dago Asri No. 45',
                'city' => 'Bandung',
                'postal_code' => '40135',
            ]
        );

        $categoriesData = [
            ['name' => 'Fiksi & Sastra', 'description' => 'Novel kontemporer, sastra Indonesia, dan cerita fiksi pilihan.'],
            ['name' => 'Pengembangan Diri', 'description' => 'Buku kebiasaan baik, produktivitas, psikologi populer, dan refleksi diri.'],
            ['name' => 'Teknologi & Pemrograman', 'description' => 'Panduan rekayasa perangkat lunak, arsitektur web, basis data, dan AI.'],
            ['name' => 'Bisnis & Keuangan', 'description' => 'Strategi kewirausahaan, manajemen produk, dan literasi finansial.'],
            ['name' => 'Sejarah & Budaya', 'description' => 'Catatan sejarah Nusantara, biografi tokoh, dan kajian budaya lokal.'],
            ['name' => 'Anak & Remaja', 'description' => 'Bacaan edukatif, dongeng Nusantara, dan fiksi remaja penuh imajinasi.'],
        ];

        $categories = [];
        foreach ($categoriesData as $item) {
            $slug = Str::slug($item['name']);
            $categories[$slug] = Category::updateOrCreate(
                ['slug' => $slug],
                ['name' => $item['name'], 'description' => $item['description']]
            );
        }

        $publishersData = [
            ['name' => 'Gramedia Pustaka Utama', 'city' => 'Jakarta', 'description' => 'Penerbit buku fiksi dan nonfiksi terkemuka di Indonesia sejak 1974.'],
            ['name' => 'Bentang Pustaka', 'city' => 'Yogyakarta', 'description' => 'Penerbit karya sastra, novel inspiratif, dan buku populer dari Yogyakarta.'],
            ['name' => 'Mizan Pustaka', 'city' => 'Bandung', 'description' => 'Penerbit buku pemikiran, pengembangan diri, dan bacaan keluarga.'],
            ['name' => 'Republika Penerbit', 'city' => 'Jakarta', 'description' => 'Penerbit novel sejarah, biografi, dan literatur humaniora.'],
            ['name' => 'Informatika Bandung', 'city' => 'Bandung', 'description' => 'Spesialis buku teks pemrograman, jaringan, dan ilmu komputer berbahasa Indonesia.'],
        ];

        $publishers = [];
        foreach ($publishersData as $item) {
            $slug = Str::slug($item['name']);
            $publishers[$slug] = Publisher::updateOrCreate(
                ['slug' => $slug],
                [
                    'name' => $item['name'],
                    'city' => $item['city'],
                    'description' => $item['description'],
                ]
            );
        }

        $booksData = [
            [
                'title' => 'Laskar Pelangi',
                'author' => 'Andrea Hirata',
                'category' => 'fiksi-sastra',
                'publisher' => 'bentang-pustaka',
                'isbn' => '978-979-3062-79-2',
                'price' => 98000,
                'discount_price' => 84000,
                'stock' => 24,
                'pages' => 529,
                'published_year' => 2005,
                'weight_grams' => 420,
                'is_featured' => true,
                'palette' => ['#0f766e', '#115e59', '#f59e0b'],
                'description' => 'Kisah persahabatan sepuluh anak dari keluarga sederhana di Belitung yang berjuang mempertahankan sekolah Muhammadiyah mereka dengan semangat belajar yang tak pernah padam.',
            ],
            [
                'title' => 'Bumi Manusia',
                'author' => 'Pramoedya Ananta Toer',
                'category' => 'fiksi-sastra',
                'publisher' => 'gramedia-pustaka-utama',
                'isbn' => '978-979-9731-23-4',
                'price' => 135000,
                'discount_price' => null,
                'stock' => 16,
                'pages' => 535,
                'published_year' => 2015,
                'weight_grams' => 480,
                'is_featured' => true,
                'palette' => ['#7c2d12', '#9a3412', '#fbbf24'],
                'description' => 'Roman sejarah legendaris Tetralogi Buru yang mengikuti perjalanan Minke, pemuda pribumi terpelajar di masa kolonial Hindia Belanda, dalam memperjuangkan martabat dan keadilan.',
            ],
            [
                'title' => 'Filosofi Teras',
                'author' => 'Henry Manampiring',
                'category' => 'pengembangan-diri',
                'publisher' => 'gramedia-pustaka-utama',
                'isbn' => '978-602-412-518-9',
                'price' => 108000,
                'discount_price' => 92000,
                'stock' => 35,
                'pages' => 346,
                'published_year' => 2019,
                'weight_grams' => 330,
                'is_featured' => true,
                'palette' => ['#1e3a8a', '#1d4ed8', '#38bdf8'],
                'description' => 'Pengantar praktis filsafat Stoisisme kuno yang relevan untuk mengatasi kecemasan, stres harian, dan membangun ketangguhan mental di era modern.',
            ],
            [
                'title' => 'Negeri 5 Menara',
                'author' => 'Ahmad Fuadi',
                'category' => 'fiksi-sastra',
                'publisher' => 'gramedia-pustaka-utama',
                'isbn' => '978-979-22-4861-6',
                'price' => 95000,
                'discount_price' => null,
                'stock' => 20,
                'pages' => 423,
                'published_year' => 2009,
                'weight_grams' => 370,
                'is_featured' => false,
                'palette' => ['#312e81', '#4338ca', '#f472b6'],
                'description' => 'Perjalanan Alif dari Maninjau merantau ke Pondok Madani dan memegang teguh mantra man jadda wajada bersama lima sahabatnya di bawah menara masjid.',
            ],
            [
                'title' => 'Clean Code Edisi Bahasa Indonesia',
                'author' => 'Rizky Pratama & Robert C. Martin',
                'category' => 'teknologi-pemrograman',
                'publisher' => 'informatika-bandung',
                'isbn' => '978-623-7131-55-1',
                'price' => 165000,
                'discount_price' => 145000,
                'stock' => 14,
                'pages' => 464,
                'published_year' => 2023,
                'weight_grams' => 540,
                'is_featured' => true,
                'palette' => ['#0f172a', '#1e293b', '#10b981'],
                'description' => 'Panduan komprehensif menulis kode yang rapi, mudah dibaca, teruji, dan mudah dipelihara untuk pengembang perangkat lunak modern.',
            ],
            [
                'title' => 'Mastering Laravel & MySQL',
                'author' => 'Bambang Hariyanto',
                'category' => 'teknologi-pemrograman',
                'publisher' => 'informatika-bandung',
                'isbn' => '978-623-7131-88-9',
                'price' => 148000,
                'discount_price' => null,
                'stock' => 19,
                'pages' => 390,
                'published_year' => 2025,
                'weight_grams' => 460,
                'is_featured' => true,
                'palette' => ['#881337', '#be123c', '#fda4af'],
                'description' => 'Membangun aplikasi web skala produksi dengan arsitektur MVC Laravel, optimasi query MySQL, autentikasi peran, serta keamanan sistem.',
            ],
            [
                'title' => 'Seni Hidup Minimalis',
                'author' => 'Fumio Sasaki',
                'category' => 'pengembangan-diri',
                'publisher' => 'mizan-pustaka',
                'isbn' => '978-602-441-098-3',
                'price' => 89000,
                'discount_price' => 76000,
                'stock' => 22,
                'pages' => 280,
                'published_year' => 2020,
                'weight_grams' => 290,
                'is_featured' => false,
                'palette' => ['#334155', '#475569', '#e2e8f0'],
                'description' => 'Bagaimana melepaskan barang yang tidak diperlukan memberi ruang lebih luas bagi fokus, ketenangan, dan kebahagiaan sejati.',
            ],
            [
                'title' => 'Arsitektur Bisnis Digital UMKM',
                'author' => 'Nadya Kusuma',
                'category' => 'bisnis-keuangan',
                'publisher' => 'mizan-pustaka',
                'isbn' => '978-602-441-215-4',
                'price' => 115000,
                'discount_price' => 99000,
                'stock' => 18,
                'pages' => 312,
                'published_year' => 2024,
                'weight_grams' => 340,
                'is_featured' => true,
                'palette' => ['#064e3b', '#047857', '#6ee7b7'],
                'description' => 'Langkah taktis membangun merek lokal, menghitung arus kas, strategi pemasaran digital, serta operasional logistik untuk pelaku UMKM.',
            ],
            [
                'title' => 'Psikologi Uang Lokal',
                'author' => 'Dimas Wijaya',
                'category' => 'bisnis-keuangan',
                'publisher' => 'bentang-pustaka',
                'isbn' => '978-602-291-910-0',
                'price' => 92000,
                'discount_price' => null,
                'stock' => 28,
                'pages' => 264,
                'published_year' => 2024,
                'weight_grams' => 280,
                'is_featured' => false,
                'palette' => ['#713f12', '#a16207', '#fde047'],
                'description' => 'Pelajaran berharga tentang perilaku mengelola gaji, dana darurat, investasi jangka panjang, dan kemandirian finansial keluarga Indonesia.',
            ],
            [
                'title' => 'Jejak Rempah Nusantara',
                'author' => 'Prof. Sri Margana',
                'category' => 'sejarah-budaya',
                'publisher' => 'republika-penerbit',
                'isbn' => '978-623-279-142-2',
                'price' => 129000,
                'discount_price' => 110000,
                'stock' => 12,
                'pages' => 398,
                'published_year' => 2022,
                'weight_grams' => 450,
                'is_featured' => false,
                'palette' => ['#451a03', '#78350f', '#fb923c'],
                'description' => 'Menelusuri jalur perdagangan rempah dari Maluku hingga pelabuhan-pelabuhan tua Nusantara yang membentuk wajah ekonomi dunia.',
            ],
            [
                'title' => 'Hikayat Kota Pelabuhan',
                'author' => 'Ratna Indraswari',
                'category' => 'sejarah-budaya',
                'publisher' => 'republika-penerbit',
                'isbn' => '978-623-279-201-6',
                'price' => 104000,
                'discount_price' => null,
                'stock' => 9,
                'pages' => 310,
                'published_year' => 2021,
                'weight_grams' => 350,
                'is_featured' => false,
                'palette' => ['#164e63', '#0e7490', '#67e8f9'],
                'description' => 'Kumpulan esai sejarah sosial tentang pertemuan budaya, arsitektur pecinan, dan dinamika masyarakat pesisir Jawa.',
            ],
            [
                'title' => 'Petualangan Kancil & Penjaga Hutan',
                'author' => 'Clara Ng',
                'category' => 'anak-remaja',
                'publisher' => 'mizan-pustaka',
                'isbn' => '978-602-441-330-4',
                'price' => 75000,
                'discount_price' => 65000,
                'stock' => 30,
                'pages' => 168,
                'published_year' => 2024,
                'weight_grams' => 240,
                'is_featured' => false,
                'palette' => ['#14532d', '#15803d', '#bef264'],
                'description' => 'Cerita fabel penuh ilustrasi imajinatif yang mengajarkan kecerdikan, kerja sama, dan kepedulian terhadap kelestarian hutan tropis.',
            ],
        ];

        Storage::disk('public')->makeDirectory('covers');
        Storage::disk('public')->makeDirectory('payment_proofs');

        $seededBooks = [];
        foreach ($booksData as $item) {
            $slug = Str::slug($item['title']);
            $coverRelativePath = "covers/{$slug}.svg";

            $svg = $this->generateCoverSvg(
                $item['title'],
                $item['author'],
                $categories[$item['category']]->name,
                $item['palette'][0],
                $item['palette'][1],
                $item['palette'][2]
            );
            Storage::disk('public')->put($coverRelativePath, $svg);

            $seededBooks[$slug] = Book::updateOrCreate(
                ['slug' => $slug],
                [
                    'category_id' => $categories[$item['category']]->id,
                    'publisher_id' => $publishers[$item['publisher']]->id,
                    'title' => $item['title'],
                    'author' => $item['author'],
                    'isbn' => $item['isbn'],
                    'price' => $item['price'],
                    'discount_price' => $item['discount_price'],
                    'stock' => $item['stock'],
                    'pages' => $item['pages'],
                    'published_year' => $item['published_year'],
                    'weight_grams' => $item['weight_grams'],
                    'cover_image' => $coverRelativePath,
                    'description' => $item['description'],
                    'is_featured' => $item['is_featured'],
                    'is_active' => true,
                ]
            );
        }

        $promosData = [
            [
                'code' => 'BACAYUK10',
                'name' => 'Diskon Pembaca Baru 10%',
                'description' => 'Diskon 10% hingga Rp 35.000 untuk minimal belanja Rp 100.000.',
                'discount_type' => 'percentage',
                'discount_value' => 10,
                'min_purchase' => 100000,
                'max_discount' => 35000,
                'usage_limit' => 200,
                'used_count' => 1,
                'valid_from' => now()->subDays(7),
                'valid_until' => now()->addMonths(6),
                'is_active' => true,
            ],
            [
                'code' => 'HEMAT25K',
                'name' => 'Potongan Langsung Rp 25.000',
                'description' => 'Potongan langsung Rp 25.000 untuk pembelian minimal Rp 180.000.',
                'discount_type' => 'fixed',
                'discount_value' => 25000,
                'min_purchase' => 180000,
                'max_discount' => null,
                'usage_limit' => 100,
                'used_count' => 0,
                'valid_from' => now()->subDays(3),
                'valid_until' => now()->addMonths(3),
                'is_active' => true,
            ],
            [
                'code' => 'SUBSIDI15K',
                'name' => 'Subsidi Ongkir Rp 15.000',
                'description' => 'Potongan Rp 15.000 untuk minimal belanja Rp 120.000.',
                'discount_type' => 'fixed',
                'discount_value' => 15000,
                'min_purchase' => 120000,
                'max_discount' => null,
                'usage_limit' => null,
                'used_count' => 0,
                'valid_from' => now()->subDays(1),
                'valid_until' => now()->addMonths(6),
                'is_active' => true,
            ],
        ];

        $promos = [];
        foreach ($promosData as $promo) {
            $promos[$promo['code']] = Promo::updateOrCreate(
                ['code' => $promo['code']],
                $promo
            );
        }

        // Seed 2 realistic orders if none exist yet so tracking & admin workflows work out of the box
        if (Order::count() === 0) {
            $book1 = $seededBooks['filosofi-teras'];
            $book2 = $seededBooks['laskar-pelangi'];
            $subtotal1 = $book1->effective_price + $book2->effective_price;
            $shipping1 = ShippingCalculator::calculate('Jabodetabek', 'JNE Reguler', $book1->weight_grams + $book2->weight_grams);
            $discount1 = (int) floor($subtotal1 * 0.10);

            $completedOrder = Order::create([
                'order_number' => 'BY-20261201-1001',
                'user_id' => $customer->id,
                'promo_id' => $promos['BACAYUK10']->id,
                'promo_code' => 'BACAYUK10',
                'recipient_name' => $customer->name,
                'recipient_phone' => $customer->phone,
                'shipping_address' => $customer->address,
                'shipping_city' => $customer->city,
                'shipping_postal_code' => $customer->postal_code,
                'shipping_zone' => 'Jabodetabek',
                'shipping_courier' => 'JNE Reguler',
                'shipping_cost' => $shipping1,
                'subtotal' => $subtotal1,
                'discount_amount' => $discount1,
                'total_amount' => $subtotal1 - $discount1 + $shipping1,
                'payment_method' => 'bank_transfer',
                'bank_name' => 'BCA',
                'sender_bank' => 'BCA',
                'sender_account_name' => 'Budi Santoso',
                'payment_confirmed_at' => now()->subDays(4),
                'status' => Order::STATUS_COMPLETED,
                'tracking_number' => 'JNEBY8829104421',
                'verified_at' => now()->subDays(3),
                'shipped_at' => now()->subDays(2),
                'completed_at' => now()->subDay(),
            ]);

            OrderItem::create([
                'order_id' => $completedOrder->id,
                'book_id' => $book1->id,
                'book_title' => $book1->title,
                'book_author' => $book1->author,
                'unit_price' => $book1->effective_price,
                'quantity' => 1,
                'subtotal' => $book1->effective_price,
            ]);

            OrderItem::create([
                'order_id' => $completedOrder->id,
                'book_id' => $book2->id,
                'book_title' => $book2->title,
                'book_author' => $book2->author,
                'unit_price' => $book2->effective_price,
                'quantity' => 1,
                'subtotal' => $book2->effective_price,
            ]);

            Review::create([
                'user_id' => $customer->id,
                'book_id' => $book1->id,
                'order_id' => $completedOrder->id,
                'rating' => 5,
                'comment' => 'Buku dikemas dengan rapi pakai bubble wrap, pengiriman cepat, dan isinya sangat mudah dipahami untuk pemula Stoisisme!',
            ]);

            $book3 = $seededBooks['mastering-laravel-mysql'];
            $shipping2 = ShippingCalculator::calculate('Jawa', 'SiCepat REG', $book3->weight_grams);

            $awaitingOrder = Order::create([
                'order_number' => 'BY-20261203-1002',
                'user_id' => $customer2->id,
                'recipient_name' => $customer2->name,
                'recipient_phone' => $customer2->phone,
                'shipping_address' => $customer2->address,
                'shipping_city' => $customer2->city,
                'shipping_postal_code' => $customer2->postal_code,
                'shipping_zone' => 'Jawa',
                'shipping_courier' => 'SiCepat REG',
                'shipping_cost' => $shipping2,
                'subtotal' => $book3->effective_price,
                'discount_amount' => 0,
                'total_amount' => $book3->effective_price + $shipping2,
                'payment_method' => 'bank_transfer',
                'bank_name' => 'Mandiri',
                'sender_bank' => 'Mandiri',
                'sender_account_name' => 'Siti Rahmawati',
                'payment_confirmed_at' => now()->subHours(2),
                'status' => Order::STATUS_AWAITING_VERIFICATION,
                'notes' => 'Tolong lapisi plastik agar aman saat hujan.',
            ]);

            OrderItem::create([
                'order_id' => $awaitingOrder->id,
                'book_id' => $book3->id,
                'book_title' => $book3->title,
                'book_author' => $book3->author,
                'unit_price' => $book3->effective_price,
                'quantity' => 1,
                'subtotal' => $book3->effective_price,
            ]);
        }
    }

    private function generateCoverSvg(
        string $title,
        string $author,
        string $category,
        string $bgStart,
        string $bgEnd,
        string $accent
    ): string {
        $safeTitle = htmlspecialchars($title, ENT_XML1, 'UTF-8');
        $safeAuthor = htmlspecialchars($author, ENT_XML1, 'UTF-8');
        $safeCategory = htmlspecialchars(strtoupper($category), ENT_XML1, 'UTF-8');

        $words = explode(' ', $safeTitle);
        $lines = [];
        $current = '';
        foreach ($words as $word) {
            if (mb_strlen($current . ' ' . $word) > 15 && $current !== '') {
                $lines[] = trim($current);
                $current = $word;
            } else {
                $current .= ' ' . $word;
            }
        }
        if ($current !== '') {
            $lines[] = trim($current);
        }
        $lines = array_slice($lines, 0, 4);

        $titleSvg = '';
        $startY = 175;
        foreach ($lines as $idx => $line) {
            $y = $startY + ($idx * 34);
            $titleSvg .= "<text x=\"36\" y=\"{$y}\" font-family=\"Georgia, serif\" font-size=\"26\" font-weight=\"bold\" fill=\"#ffffff\">{$line}</text>\n";
        }

        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 440" width="320" height="440">
  <defs>
    <linearGradient id="bg" x1="0%" y1="0%" x2="100%" y2="100%">
      <stop offset="0%" stop-color="{$bgStart}"/>
      <stop offset="100%" stop-color="{$bgEnd}"/>
    </linearGradient>
  </defs>
  <rect width="320" height="440" rx="12" fill="url(#bg)"/>
  <rect x="0" y="0" width="18" height="440" fill="rgba(0,0,0,0.22)"/>
  <circle cx="270" cy="70" r="95" fill="{$accent}" fill-opacity="0.16"/>
  <circle cx="50" cy="390" r="70" fill="#ffffff" fill-opacity="0.06"/>
  <rect x="36" y="42" width="44" height="5" rx="2.5" fill="{$accent}"/>
  <text x="36" y="72" font-family="system-ui, sans-serif" font-size="11" font-weight="700" letter-spacing="1.5" fill="{$accent}">{$safeCategory}</text>
  {$titleSvg}
  <line x1="36" y1="350" x2="284" y2="350" stroke="rgba(255,255,255,0.22)" stroke-width="1"/>
  <text x="36" y="382" font-family="system-ui, sans-serif" font-size="14" font-weight="600" fill="rgba(255,255,255,0.92)">{$safeAuthor}</text>
  <text x="36" y="406" font-family="system-ui, sans-serif" font-size="11" font-weight="600" letter-spacing="1" fill="rgba(255,255,255,0.55)">BACAYUK EDISI LOKAL</text>
</svg>
SVG;
    }
}
