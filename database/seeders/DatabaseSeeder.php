<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Order;
use App\Models\EscrowTransaction;
use App\Models\Review;
use App\Models\Wishlist;
use App\Models\Auction;
use App\Models\AuctionBid;
use App\Models\FlashSale;
use App\Models\FlashSaleProduct;
use App\Models\LoyaltyPointsLog;
use App\Models\Chat;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $imageGen = new ProductImageGenerator();
        $imageBasePath = public_path('images/products');
        $this->ensureDir($imageBasePath);

        // ========== USERS ==========
        $admin = User::create([
            'name' => 'Admin exbarang',
            'email' => 'admin@exbarang.id',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'phone' => '081234567890',
            'city' => 'Jakarta',
            'bio' => 'Administrator platform exbarang.id',
            'loyalty_points' => 0,
        ]);

        $sellers = [];
        $sellerData = [
            ['name' => 'Toko Vintage Jakarta', 'email' => 'vintage@exbarang.id', 'city' => 'Jakarta', 'bio' => 'Spesialis barang vintage & antik berkualitas. Trusted seller sejak 2020.', 'is_seller_pro' => true, 'is_verified_seller' => true, 'seller_pro_until' => now()->addMonths(6)],
            ['name' => 'Gadget Second Bandung', 'email' => 'gadget@exbarang.id', 'city' => 'Bandung', 'bio' => 'Jual gadget bekas berkualitas. Semua unit sudah dicek dan dites.', 'is_seller_pro' => true, 'is_verified_seller' => true, 'seller_pro_until' => now()->addMonths(3)],
            ['name' => 'Thrift Fashion Surabaya', 'email' => 'thrift@exbarang.id', 'city' => 'Surabaya', 'bio' => 'Fashion thrift premium untuk tampil stylish tanpa mahal.', 'is_seller_pro' => false, 'is_verified_seller' => true],
            ['name' => 'Furniture Bekas Jogja', 'email' => 'furnitur@exbarang.id', 'city' => 'Yogyakarta', 'bio' => 'Furniture bekas berkualitas, bersih dan terawat.', 'is_seller_pro' => false, 'is_verified_seller' => false],
            ['name' => 'Koleksi Langka Bali', 'email' => 'koleksi@exbarang.id', 'city' => 'Bali', 'bio' => 'Spesialis barang koleksi langka & limited edition.', 'is_seller_pro' => true, 'is_verified_seller' => true, 'seller_pro_until' => now()->addMonths(12)],
            ['name' => 'Sporty Gear Medan', 'email' => 'sporty@exbarang.id', 'city' => 'Medan', 'bio' => 'Peralatan olahraga dan outdoor bekas berkualitas.', 'is_seller_pro' => false, 'is_verified_seller' => true],
            ['name' => 'OtoParts Malang', 'email' => 'otoparts@exbarang.id', 'city' => 'Malang', 'bio' => 'Sparepart dan aksesoris otomotif bekas original.', 'is_seller_pro' => false, 'is_verified_seller' => false],
            ['name' => 'BukuLama Semarang', 'email' => 'bukulama@exbarang.id', 'city' => 'Semarang', 'bio' => 'Buku bekas, komik, dan vinyl koleksi.', 'is_seller_pro' => false, 'is_verified_seller' => true],
        ];

        foreach ($sellerData as $data) {
            $sellers[] = User::create(array_merge($data, [
                'password' => Hash::make('password'),
                'role' => 'seller',
                'phone' => '08' . rand(1000000000, 9999999999),
                'loyalty_points' => rand(100, 5000),
            ]));
        }

        $buyers = [];
        $buyerData = [
            ['name' => 'Andi Pratama', 'email' => 'andi@gmail.com', 'city' => 'Jakarta'],
            ['name' => 'Siti Nurhaliza', 'email' => 'siti@gmail.com', 'city' => 'Bandung'],
            ['name' => 'Budi Santoso', 'email' => 'budi@gmail.com', 'city' => 'Surabaya'],
            ['name' => 'Dewi Lestari', 'email' => 'dewi@gmail.com', 'city' => 'Yogyakarta'],
            ['name' => 'Rizky Ramadhan', 'email' => 'rizky@gmail.com', 'city' => 'Semarang'],
            ['name' => 'Putri Ayu', 'email' => 'putri@gmail.com', 'city' => 'Malang'],
            ['name' => 'Fajar Nugroho', 'email' => 'fajar@gmail.com', 'city' => 'Medan'],
            ['name' => 'Maya Sari', 'email' => 'maya@gmail.com', 'city' => 'Bali'],
            ['name' => 'Dani Kurniawan', 'email' => 'dani@gmail.com', 'city' => 'Jakarta'],
            ['name' => 'Lina Marlina', 'email' => 'lina@gmail.com', 'city' => 'Bandung'],
        ];

        foreach ($buyerData as $data) {
            $buyers[] = User::create(array_merge($data, [
                'password' => Hash::make('password'),
                'role' => 'buyer',
                'phone' => '08' . rand(1000000000, 9999999999),
                'loyalty_points' => rand(0, 2000),
            ]));
        }

        // ========== CATEGORIES ==========
        $categories = [];
        $categoryData = [
            ['name' => 'Elektronik', 'slug' => 'elektronik', 'icon' => 'fas fa-laptop', 'description' => 'Smartphone, laptop, kamera, dan gadget bekas berkualitas'],
            ['name' => 'Fashion Pria', 'slug' => 'fashion-pria', 'icon' => 'fas fa-tshirt', 'description' => 'Pakaian, sepatu, dan aksesoris pria bekas branded'],
            ['name' => 'Fashion Wanita', 'slug' => 'fashion-wanita', 'icon' => 'fas fa-female', 'description' => 'Pakaian, tas, dan aksesoris wanita bekas premium'],
            ['name' => 'Furniture', 'slug' => 'furniture', 'icon' => 'fas fa-couch', 'description' => 'Mebel dan perabot rumah tangga bekas berkualitas'],
            ['name' => 'Buku & Media', 'slug' => 'buku-media', 'icon' => 'fas fa-book', 'description' => 'Buku, vinyl, CD, dan media koleksi bekas'],
            ['name' => 'Olahraga', 'slug' => 'olahraga', 'icon' => 'fas fa-futbol', 'description' => 'Peralatan olahraga dan outdoor bekas'],
            ['name' => 'Otomotif', 'slug' => 'otomotif', 'icon' => 'fas fa-motorcycle', 'description' => 'Aksesoris dan sparepart kendaraan bekas'],
            ['name' => 'Koleksi & Hobi', 'slug' => 'koleksi-hobi', 'icon' => 'fas fa-gem', 'description' => 'Barang koleksi, vintage, dan hobi langka'],
        ];

        foreach ($categoryData as $data) {
            $categories[] = Category::create($data);
        }

        // ========== PRODUCTS DATA ==========
        $products = [];
        $productData = [
            // Elektronik
            ['title' => 'iPhone 13 Pro 256GB Graphite - Mulus 98%', 'category' => 0, 'seller' => 1, 'price' => 8500000, 'original_price' => 16999000, 'grade' => 'A', 'brand' => 'Apple', 'condition_detail' => 'like_new', 'description' => 'iPhone 13 Pro 256GB warna Graphite. Kondisi mulus 98%, baterai health 89%. Fullset box, charger, dan kabel. Garansi toko 30 hari. Layar mulus tanpa gores, body tidak penyok. Face ID dan semua fitur normal.', 'location' => 'Jakarta Selatan', 'weight' => 0.3, 'defects' => 'Baterai health 89%', 'history' => 'Dibeli Maret 2022, pemakaian normal sehari-hari'],
            ['title' => 'MacBook Pro 2019 13" i5 8GB 256GB - Normal Jaya', 'category' => 0, 'seller' => 1, 'price' => 7200000, 'original_price' => 19999000, 'grade' => 'B', 'brand' => 'Apple', 'condition_detail' => 'good', 'description' => 'MacBook Pro 2019 13 inch, prosesor Intel i5, RAM 8GB, SSD 256GB. Kondisi overall bagus, keyboard dan trackpad responsive. Cycle count 320. Cocok untuk kerja dan kuliah.', 'location' => 'Jakarta Pusat', 'weight' => 1.4, 'defects' => 'Lecet minor di body bawah, cycle count 320', 'history' => 'Dibeli 2020, dipakai untuk kerja remote'],
            ['title' => 'Canon EOS 7D Mark II + Lensa 24-70mm f/4L', 'category' => 0, 'seller' => 4, 'price' => 12500000, 'original_price' => 28000000, 'grade' => 'A', 'brand' => 'Canon', 'condition_detail' => 'like_new', 'description' => 'Canon EOS 7D Mark II body + lensa Canon EF 24-70mm f/4L IS USM. Shutter count baru 15.000. Sensor bersih, autofocus cepat dan akurat. Cocok untuk fotografer profesional.', 'location' => 'Bali', 'weight' => 1.8, 'defects' => 'Tidak ada cacat berarti', 'history' => 'Pemakaian weekend photographer'],
            ['title' => 'PlayStation 5 Disc Edition + 2 Controller', 'category' => 0, 'seller' => 1, 'price' => 5800000, 'original_price' => 8999000, 'grade' => 'B', 'brand' => 'Sony', 'condition_detail' => 'good', 'description' => 'PS5 Disc Edition lengkap dengan 2 controller DualSense. Firmware terbaru, SSD masih lega. Include kabel HDMI dan power cable original.', 'location' => 'Jakarta Barat', 'weight' => 4.5, 'defects' => 'Gores halus di body, controller sedikit yellowish', 'history' => 'Dibeli launch day 2020'],
            ['title' => 'Samsung Galaxy S23 Ultra 512GB Phantom Black', 'category' => 0, 'seller' => 1, 'price' => 9200000, 'original_price' => 19999000, 'grade' => 'A', 'brand' => 'Samsung', 'condition_detail' => 'like_new', 'description' => 'Samsung Galaxy S23 Ultra 512GB warna Phantom Black. Kondisi mulus 99%, baterai health 94%. Fullset lengkap dengan S Pen. Kamera 200MP bekerja sempurna.', 'location' => 'Bandung', 'weight' => 0.3, 'defects' => 'Tidak ada cacat', 'history' => 'Dibeli Februari 2023, upgrade ke S24'],
            ['title' => 'iPad Pro 12.9 M1 128GB WiFi + Apple Pencil 2', 'category' => 0, 'seller' => 1, 'price' => 9500000, 'original_price' => 16999000, 'grade' => 'A', 'brand' => 'Apple', 'condition_detail' => 'like_new', 'description' => 'iPad Pro 12.9 inch M1 chip 128GB WiFi only. Include Apple Pencil 2 original. Layar Mini-LED mulus tanpa gores. Cocok untuk desainer dan content creator.', 'location' => 'Jakarta Selatan', 'weight' => 0.7, 'defects' => 'Tidak ada cacat', 'history' => 'Dibeli 2022, pemakaian untuk ilustrasi digital'],
            ['title' => 'Sony WH-1000XM5 Noise Canceling Headphone', 'category' => 0, 'seller' => 1, 'price' => 3200000, 'original_price' => 5999000, 'grade' => 'B', 'brand' => 'Sony', 'condition_detail' => 'good', 'description' => 'Sony WH-1000XM5 headphone wireless dengan noise canceling terbaik di kelasnya. Baterai tahan 30 jam. Ear pads masih empuk dan nyaman.', 'location' => 'Jakarta Timur', 'weight' => 0.25, 'defects' => 'Lecet halus di headband, ear pad masih bagus', 'history' => 'Dibeli 2023, jarang dipakai karena WFH berakhir'],
            ['title' => 'Nintendo Switch OLED White + 5 Game', 'category' => 0, 'seller' => 4, 'price' => 3500000, 'original_price' => 5499000, 'grade' => 'A', 'brand' => 'Nintendo', 'condition_detail' => 'like_new', 'description' => 'Nintendo Switch OLED model white. Include 5 game cartridge (Zelda BOTW, Mario Odyssey, Animal Crossing, Smash Bros, Pokemon Arceus). Screen protector sudah terpasang.', 'location' => 'Bali', 'weight' => 0.4, 'defects' => 'Tidak ada cacat', 'history' => 'Dibeli 2022, main jarang karena sibuk kerja'],
            ['title' => 'DJI Mini 3 Pro Fly More Combo + RC', 'category' => 0, 'seller' => 1, 'price' => 7800000, 'original_price' => 14999000, 'grade' => 'A', 'brand' => 'DJI', 'condition_detail' => 'like_new', 'description' => 'DJI Mini 3 Pro Fly More Combo dengan DJI RC. Flight time total rendah, kamera 4K HDR. Include 3 baterai, charging hub, dan carrying bag original.', 'location' => 'Jakarta Utara', 'weight' => 0.5, 'defects' => 'Tidak ada cacat', 'history' => 'Dibeli 2023, terbang total 15 jam saja'],
            ['title' => 'GoPro Hero 11 Black + Media Mod + 3 Baterai', 'category' => 0, 'seller' => 4, 'price' => 4200000, 'original_price' => 7999000, 'grade' => 'B', 'brand' => 'GoPro', 'condition_detail' => 'good', 'description' => 'GoPro Hero 11 Black lengkap dengan Media Mod dan 3 baterai. Kualitas video 5.3K stabil. Waterproof tanpa housing. Cocok untuk vlogger dan traveler.', 'location' => 'Bali', 'weight' => 0.4, 'defects' => 'Gores di lensa depan (tidak mempengaruhi hasil)', 'history' => 'Pemakaian traveling ke 5 negara'],

            // Fashion Pria
            ['title' => 'Nike Air Jordan 1 Retro High OG "Bred" Size 42', 'category' => 1, 'seller' => 2, 'price' => 2800000, 'original_price' => 5500000, 'grade' => 'B', 'brand' => 'Nike', 'condition_detail' => 'good', 'description' => 'Nike Air Jordan 1 Retro High OG colorway "Bred" (Hitam Merah) size 42 EU. Kondisi 8/10, sole masih tebal. Insole original. Cocok untuk koleksi atau daily wear.', 'location' => 'Surabaya', 'weight' => 0.8, 'defects' => 'Crease normal di toebox, outsole sedikit aus', 'history' => 'Dibeli dari store resmi, pemakaian casual'],
            ['title' => 'Jaket Denim Levis Vintage 70s Trucker Jacket', 'category' => 1, 'seller' => 2, 'price' => 1500000, 'original_price' => 3200000, 'grade' => 'A', 'brand' => "Levi's", 'condition_detail' => 'good', 'description' => "Jaket denim Levi's Trucker Jacket era 70-an original vintage. Warna faded blue natural dari pemakaian. Tag dan label masih intact. Size M fit to L.", 'location' => 'Surabaya', 'weight' => 0.6, 'defects' => 'Fading alami, kancing berfungsi semua', 'history' => 'Vintage piece dari kolektor Jepang'],
            ['title' => 'Uniqlo Blocktech Parka 3D Cut Olive Size L', 'category' => 1, 'seller' => 2, 'price' => 650000, 'original_price' => 1299000, 'grade' => 'A', 'brand' => 'Uniqlo', 'condition_detail' => 'like_new', 'description' => 'Uniqlo Blocktech Parka 3D Cut warna Olive size L. Waterproof dan windproof. Kondisi hampir baru, pemakaian 3x saja. Ritsleting YKK mulus.', 'location' => 'Surabaya', 'weight' => 0.5, 'defects' => 'Tidak ada cacat', 'history' => 'Dibeli 2023, jarang dipakai karena cuaca panas'],
            ['title' => 'Adidas Ultraboost 22 Triple Black Size 43', 'category' => 1, 'seller' => 2, 'price' => 1800000, 'original_price' => 3200000, 'grade' => 'B', 'brand' => 'Adidas', 'condition_detail' => 'good', 'description' => 'Adidas Ultraboost 22 Triple Black size 43. Boost midsole masih responsive dan empuk. Upper Primeknit tidak ada sobek. Cocok untuk lari harian.', 'location' => 'Surabaya', 'weight' => 0.7, 'defects' => 'Outsole sedikit aus di heel, upper masih bagus', 'history' => 'Dibeli 2022, dipakai lari 3x seminggu'],
            ['title' => 'Dickies Work Pants 873 Slim Straight Khaki 32', 'category' => 1, 'seller' => 2, 'price' => 450000, 'original_price' => 950000, 'grade' => 'A', 'brand' => 'Dickies', 'condition_detail' => 'like_new', 'description' => 'Dickies Work Pants model 873 Slim Straight warna Khaki size 32. Kain twill tebal dan tahan lama. Kondisi seperti baru, tidak ada noda.', 'location' => 'Surabaya', 'weight' => 0.4, 'defects' => 'Tidak ada cacat', 'history' => 'Dibeli 2023, salah size jadi jarang dipakai'],

            // Fashion Wanita
            ['title' => 'Tas Kulit Messenger Bag Vintage Handmade', 'category' => 2, 'seller' => 2, 'price' => 850000, 'original_price' => 1800000, 'grade' => 'B', 'brand' => 'Handmade', 'condition_detail' => 'good', 'description' => 'Tas messenger bag kulit asli handmade. Patina cantik dari pemakaian. Jahitan kuat, hardware brass original. Muat laptop 13 inch.', 'location' => 'Surabaya', 'weight' => 0.9, 'defects' => 'Patina alami di kulit, tidak ada sobek', 'history' => 'Dipakai 2 tahun untuk kerja'],
            ['title' => 'Zara Trench Coat Double Breasted Cream Size M', 'category' => 2, 'seller' => 2, 'price' => 780000, 'original_price' => 1599000, 'grade' => 'A', 'brand' => 'Zara', 'condition_detail' => 'like_new', 'description' => 'Zara Trench Coat double breasted warna Cream size M. Kain waterproof coating. Cutting slim fit elegan. Cocok untuk acara formal atau office wear.', 'location' => 'Surabaya', 'weight' => 0.8, 'defects' => 'Tidak ada cacat', 'history' => 'Dibeli 2023, dipakai 2x acara kantor'],
            ['title' => 'Coach Crossbody Bag Signature Canvas Brown', 'category' => 2, 'seller' => 4, 'price' => 2100000, 'original_price' => 4500000, 'grade' => 'B', 'brand' => 'Coach', 'condition_detail' => 'good', 'description' => 'Coach Crossbody Bag motif Signature Canvas warna Brown. Kulit asli trim. Ritsleting dan hardware masih mulus. Include dust bag.', 'location' => 'Bali', 'weight' => 0.4, 'defects' => 'Lecet minor di hardware, canvas masih bagus', 'history' => 'Hadiah 2022, jarang dipakai'],
            ['title' => 'Converse Chuck 70s High Black Size 38', 'category' => 2, 'seller' => 2, 'price' => 650000, 'original_price' => 1299000, 'grade' => 'B', 'brand' => 'Converse', 'condition_detail' => 'good', 'description' => 'Converse Chuck Taylor 70s High Top Black size 38. Canvas tebal 70s lebih premium. Sole masih tebal dan empuk. Insole Lunarlon nyaman.', 'location' => 'Surabaya', 'weight' => 0.6, 'defects' => 'Canvas sedikit pudar, sole masih bagus', 'history' => 'Dibeli 2021, daily wear sehari-hari'],

            // Furniture
            ['title' => 'Kursi Mid-Century Modern Teak Scandinavia', 'category' => 3, 'seller' => 3, 'price' => 3200000, 'original_price' => 6500000, 'grade' => 'A', 'brand' => 'Vintage', 'condition_detail' => 'good', 'description' => 'Kursi kayu jati (teak) bergaya Mid-Century Modern Scandinavian. Cushion baru diganti. Struktur kayu kokoh tanpa goyang. Cocok untuk ruang tamu atau ruang baca.', 'location' => 'Yogyakarta', 'weight' => 8.0, 'defects' => 'Patina ringan di kayu (menambah karakter)', 'history' => 'Kursi vintage era 60-an, direstorasi'],
            ['title' => 'Meja Kerja Kayu Jati Minimalis 120x60cm', 'category' => 3, 'seller' => 3, 'price' => 1800000, 'original_price' => 3500000, 'grade' => 'A', 'brand' => 'Handmade', 'condition_detail' => 'like_new', 'description' => 'Meja kerja minimalis dari kayu jati solid ukuran 120x60 cm. Finishing natural oil. Kaki besi powder coated hitam. Include cable management tray.', 'location' => 'Yogyakarta', 'weight' => 15.0, 'defects' => 'Tidak ada cacat', 'history' => 'Dibeli 2023, pindah kantor jadi dijual'],
            ['title' => 'Rak Buku Industrial Besi & Kayu 5 Tingkat', 'category' => 3, 'seller' => 3, 'price' => 950000, 'original_price' => 1800000, 'grade' => 'B', 'brand' => 'Industrial', 'condition_detail' => 'good', 'description' => 'Rak buku industrial style 5 tingkat dari kombinasi besi hollow dan kayu pinus. Kokoh, bisa muat banyak buku. Desain modern cocok untuk apartemen.', 'location' => 'Yogyakarta', 'weight' => 12.0, 'defects' => 'Gores halus di frame besi, kayu masih mulus', 'history' => 'Dibeli 2022, pindah rumah jadi dijual'],

            // Buku & Media
            ['title' => 'Komik Naruto Full Set Vol 1-72 + Bonus', 'category' => 4, 'seller' => 7, 'price' => 2800000, 'original_price' => 5600000, 'grade' => 'B', 'brand' => 'Elex Media', 'condition_detail' => 'good', 'description' => 'Komik Naruto full set volume 1 sampai 72 edisi Elex Media Komputindo. Kondisi baca bagus, spine tidak rusak. Include bonus poster dan databook.', 'location' => 'Semarang', 'weight' => 18.0, 'defects' => 'Beberapa volume ada yellowing di pinggir kertas', 'history' => 'Koleksi pribadi dari 2010-2015'],
            ['title' => 'Vinyl The Beatles Abbey Road Original UK Press', 'category' => 4, 'seller' => 7, 'price' => 3500000, 'original_price' => 7000000, 'grade' => 'A', 'brand' => 'Apple Records', 'condition_detail' => 'like_new', 'description' => 'Vinyl The Beatles Abbey Road original UK pressing 1969. Cover VG+, vinyl NM. Suara analog yang hangat dan khas. Include inner sleeve original.', 'location' => 'Semarang', 'weight' => 0.4, 'defects' => 'Cover ada ring wear minor', 'history' => 'Dibeli dari kolektor vinyl UK tahun 2023'],

            // Olahraga
            ['title' => 'Sepeda Polygon Premier 4 MTB 27.5 Size M', 'category' => 5, 'seller' => 5, 'price' => 3200000, 'original_price' => 6500000, 'grade' => 'B', 'brand' => 'Polygon', 'condition_detail' => 'good', 'description' => 'Sepeda Polygon Premier 4 MTB 27.5 inch size M. Groupset Shimano Altus 3x9 speed. Fork Suntour lockout masih empuk. Ban thick tread masih 70%.', 'location' => 'Medan', 'weight' => 14.0, 'defects' => 'Gores di frame, chainring sedikit aus', 'history' => 'Dibeli 2021, dipakai trail ringan seminggu sekali'],
            ['title' => 'Dumbbell Set Adjustable 20kg Bowflex Style', 'category' => 5, 'seller' => 5, 'price' => 1200000, 'original_price' => 2500000, 'grade' => 'A', 'brand' => 'PowerBlock', 'condition_detail' => 'like_new', 'description' => 'Dumbbell adjustable set total 20kg (2x10kg) model power block. Bisa adjust berat 2kg-10kg per tangan. Quick change mechanism masih smooth. Include stand.', 'location' => 'Medan', 'weight' => 20.0, 'defects' => 'Tidak ada cacat', 'history' => 'Dibeli 2023, gym membership aktif jadi jarang dipakai'],

            // Otomotif
            ['title' => 'Helm Arai RX-7X Haga Replica Size M', 'category' => 6, 'seller' => 6, 'price' => 4500000, 'original_price' => 9500000, 'grade' => 'B', 'brand' => 'Arai', 'condition_detail' => 'good', 'description' => 'Helm full face Arai RX-7X Haga Replica size M (57-58cm). Visor clear + dark smoke. Inner pad masih empuk dan tidak bau. SNI dan DOT certified.', 'location' => 'Malang', 'weight' => 1.6, 'defects' => 'Gores halus di visor, shell ada minor scratch', 'history' => 'Dibeli 2022, pemakaian touring saja'],
            ['title' => 'Velg Rays TE37 17 inch 5x114.3 ORI JDM', 'category' => 6, 'seller' => 6, 'price' => 8500000, 'original_price' => 18000000, 'grade' => 'A', 'brand' => 'Volk Racing', 'condition_detail' => 'like_new', 'description' => 'Velg Volk Racing TE37 17 inch PCD 5x114.3 lebar 8J ET35. Original made in Japan. Ringan forged. Finish Bronze original. Cocok untuk Civic, Accord, CRV.', 'location' => 'Malang', 'weight' => 20.0, 'defects' => 'Tidak ada cacat', 'history' => 'Dibeli 2023, hanya display di showroom'],

            // Koleksi & Hobi
            ['title' => 'Jam Tangan Seiko 5 Automatic Vintage 1970s', 'category' => 7, 'seller' => 4, 'price' => 1200000, 'original_price' => 2500000, 'grade' => 'B', 'brand' => 'Seiko', 'condition_detail' => 'good', 'description' => 'Jam tangan Seiko 5 Automatic era 1970-an. Mesin masih berjalan akurat. Dial memiliki patina cantik yang menambah karakter vintage. Bracelet original stainless steel.', 'location' => 'Bali', 'weight' => 0.1, 'defects' => 'Patina di dial, crystal ada micro-scratch', 'history' => 'Koleksi pribadi, serviced tahun 2024'],
            ['title' => 'Hot Toys Iron Man Mark 85 Avengers Endgame', 'category' => 7, 'seller' => 4, 'price' => 5500000, 'original_price' => 12000000, 'grade' => 'A', 'brand' => 'Hot Toys', 'condition_detail' => 'like_new', 'description' => 'Hot Toys MMS528D30 Iron Man Mark 85 dari Avengers Endgame. Scale 1/6. LED di chest, hands, dan eyes masih nyala. Include semua accessories dan shipper box.', 'location' => 'Bali', 'weight' => 1.5, 'defects' => 'Tidak ada cacat', 'history' => 'Dibeli 2020, display di detolf dengan kaca'],
            ['title' => 'Set Prangko Indonesia 1960-1970an Full Album', 'category' => 7, 'seller' => 7, 'price' => 1800000, 'original_price' => 3500000, 'grade' => 'B', 'brand' => 'Pos Indonesia', 'condition_detail' => 'good', 'description' => 'Koleksi prangko Indonesia era 1960-1970 dalam album filateli. Ratusan prangko berbagai tema: fauna, flora, presiden, olahraga. Kondisi terawat.', 'location' => 'Semarang', 'weight' => 0.8, 'defects' => 'Beberapa prangko ada stamp hinge', 'history' => 'Warisan dari kakek yang kolektor prangko'],
            ['title' => 'Gitar Akustik Yamaha FG830 Natural', 'category' => 7, 'seller' => 4, 'price' => 2100000, 'original_price' => 4200000, 'grade' => 'A', 'brand' => 'Yamaha', 'condition_detail' => 'like_new', 'description' => 'Gitar akustik Yamaha FG830 warna Natural. Solid spruce top, rosewood back & sides. Suara warm dan projection bagus. Fret tidak ada buzzing. Include soft case.', 'location' => 'Bali', 'weight' => 2.0, 'defects' => 'Tidak ada cacat', 'history' => 'Dibeli 2023, belajar 3 bulan lalu vakum'],
        ];

        foreach ($productData as $i => $data) {
            $product = Product::create([
                'user_id' => $sellers[$data['seller']]->id,
                'category_id' => $categories[$data['category']]->id,
                'title' => $data['title'],
                'slug' => Str::slug($data['title']) . '-' . Str::random(5),
                'description' => $data['description'],
                'price' => $data['price'],
                'original_price' => $data['original_price'] ?? null,
                'grade' => $data['grade'],
                'brand' => $data['brand'],
                'condition_detail' => $data['condition_detail'],
                'status' => 'active',
                'is_verified' => true,
                'is_boosted' => $i < 5,
                'boost_until' => $i < 5 ? now()->addDays(rand(3, 14)) : null,
                'views' => rand(50, 5000),
                'location' => $data['location'],
                'weight' => $data['weight'] ?? null,
                'defects' => $data['defects'] ?? null,
                'history' => $data['history'] ?? null,
            ]);

            $products[] = $product;

            $catName = $categories[$data['category']]->name;
            $genData = [
                'id' => $product->id,
                'title' => $data['title'],
                'price' => $data['price'],
                'original_price' => $data['original_price'] ?? null,
                'grade' => $data['grade'],
                'brand' => $data['brand'],
                'condition_detail' => $data['condition_detail'],
                'location' => $data['location'] ?? 'Jakarta',
                'weight' => $data['weight'] ?? 1.0,
                'defects' => $data['defects'] ?? null,
                'history' => $data['history'] ?? null,
            ];

            $generatedPaths = $imageGen->generateAll($imageBasePath, $genData, $catName);

            foreach ($generatedPaths as $angle => $relPath) {
                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => $relPath,
                    'angle' => $angle,
                    'is_primary' => $angle === 'front',
                    'sort_order' => array_search($angle, ['front', 'side', 'top', 'detail', 'back']),
                ]);
            }

            $videoPath = $imageGen->generate360Video($imageBasePath, $product->id, $generatedPaths);
            if ($videoPath) {
                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => $videoPath,
                    'angle' => '360_video',
                    'is_primary' => false,
                    'sort_order' => 99,
                ]);
            }
        }

        // ========== AUCTION PRODUCTS ==========
        $auctionProducts = [
            ['title' => 'Kamera Leica M6 Rangefinder Collector Item', 'category' => 0, 'seller' => 4, 'price' => 45000000, 'grade' => 'A', 'description' => 'Kamera Leica M6 rangefinder classic, kondisi mint. Barang koleksi langka. Shutter akurat di semua speed.', 'brand' => 'Leica', 'condition_detail' => 'like_new', 'location' => 'Bali'],
            ['title' => 'Rolex Submariner Vintage 1980s Ref 16800', 'category' => 7, 'seller' => 4, 'price' => 120000000, 'grade' => 'A', 'description' => 'Rolex Submariner Date Ref. 16800 era 1980-an. Tritium dial, insert bezel original. Papers included.', 'brand' => 'Rolex', 'condition_detail' => 'like_new', 'location' => 'Bali'],
            ['title' => 'Gibson Les Paul Standard 1959 Reissue', 'category' => 7, 'seller' => 0, 'price' => 35000000, 'grade' => 'A', 'description' => 'Gibson Les Paul Standard 59 Reissue, warna Heritage Cherry Sunburst. Suara vintage tone yang luar biasa.', 'brand' => 'Gibson', 'condition_detail' => 'like_new', 'location' => 'Jakarta'],
            ['title' => 'Hot Wheels Redline 1968 Custom Camaro Red', 'category' => 7, 'seller' => 4, 'price' => 8500000, 'grade' => 'A', 'description' => 'Hot Wheels Redline 1968 Custom Camaro warna Red (Pinkish) original US. Kondisi blister card sealed. Sangat langka untuk kolektor diecast.', 'brand' => 'Hot Wheels', 'condition_detail' => 'like_new', 'location' => 'Bali'],
            ['title' => 'Sneakers Nike Dunk Low Panda Size 42', 'category' => 1, 'seller' => 2, 'price' => 2200000, 'grade' => 'A', 'description' => 'Nike Dunk Low Retro White Black "Panda" size 42. Kondisi DS (Deadstock) belum pernah dipakai. Box dan paper original. Sneakers hype yang timeless.', 'brand' => 'Nike', 'condition_detail' => 'like_new', 'location' => 'Surabaya'],
        ];

        foreach ($auctionProducts as $idx => $apData) {
            $ap = Product::create([
                'user_id' => $sellers[$apData['seller']]->id,
                'category_id' => $categories[$apData['category']]->id,
                'title' => $apData['title'],
                'slug' => Str::slug($apData['title']) . '-' . Str::random(5),
                'description' => $apData['description'],
                'price' => $apData['price'],
                'grade' => $apData['grade'],
                'brand' => $apData['brand'],
                'condition_detail' => $apData['condition_detail'],
                'status' => 'active',
                'is_verified' => true,
                'views' => rand(500, 8000),
                'location' => $apData['location'],
            ]);

            $catName = $categories[$apData['category']]->name;
            $genData = [
                'id' => $ap->id,
                'title' => $apData['title'],
                'price' => $apData['price'],
                'original_price' => null,
                'grade' => $apData['grade'],
                'brand' => $apData['brand'],
                'condition_detail' => $apData['condition_detail'],
                'location' => $apData['location'],
                'weight' => 1.0,
                'defects' => null,
                'history' => null,
            ];

            $generatedPaths = $imageGen->generateAll($imageBasePath, $genData, $catName);

            foreach ($generatedPaths as $angle => $relPath) {
                ProductImage::create([
                    'product_id' => $ap->id,
                    'image_path' => $relPath,
                    'angle' => $angle,
                    'is_primary' => $angle === 'front',
                    'sort_order' => array_search($angle, ['front', 'side', 'top', 'detail', 'back']),
                ]);
            }

            $videoPath = $imageGen->generate360Video($imageBasePath, $ap->id, $generatedPaths);
            if ($videoPath) {
                ProductImage::create([
                    'product_id' => $ap->id,
                    'image_path' => $videoPath,
                    'angle' => '360_video',
                    'is_primary' => false,
                    'sort_order' => 99,
                ]);
            }

            $startBid = $apData['price'] * 0.4;
            $currentBid = $startBid + (rand(1, 10) * $apData['price'] * 0.02);

            $auction = Auction::create([
                'product_id' => $ap->id,
                'seller_id' => $sellers[$apData['seller']]->id,
                'start_price' => $startBid,
                'current_bid' => $currentBid,
                'min_increment' => $apData['price'] * 0.01,
                'highest_bidder_id' => $buyers[rand(0, count($buyers) - 1)]->id,
                'status' => 'active',
                'start_time' => now()->subHours(rand(1, 48)),
                'end_time' => now()->addHours(rand(12, 72)),
                'total_bids' => rand(5, 25),
            ]);

            for ($b = 0; $b < rand(3, 8); $b++) {
                AuctionBid::create([
                    'auction_id' => $auction->id,
                    'user_id' => $buyers[rand(0, count($buyers) - 1)]->id,
                    'bid_amount' => $startBid + ($b * $apData['price'] * 0.02),
                ]);
            }
        }

        // ========== ORDERS ==========
        $orderStatuses = [
            ['order_status' => 'completed', 'escrow_status' => 'released', 'shipping_status' => 'delivered'],
            ['order_status' => 'completed', 'escrow_status' => 'released', 'shipping_status' => 'delivered'],
            ['order_status' => 'shipped', 'escrow_status' => 'held', 'shipping_status' => 'in_transit'],
            ['order_status' => 'processing', 'escrow_status' => 'held', 'shipping_status' => 'waiting'],
            ['order_status' => 'completed', 'escrow_status' => 'released', 'shipping_status' => 'delivered'],
            ['order_status' => 'completed', 'escrow_status' => 'released', 'shipping_status' => 'delivered'],
            ['order_status' => 'shipped', 'escrow_status' => 'held', 'shipping_status' => 'in_transit'],
            ['order_status' => 'processing', 'escrow_status' => 'held', 'shipping_status' => 'waiting'],
        ];

        $orders = [];
        foreach ($orderStatuses as $idx => $status) {
            $product = $products[$idx % count($products)];
            $buyer = $buyers[$idx % count($buyers)];
            $commission = $product->price * 0.07;

            $order = Order::create([
                'order_number' => 'EXB-' . date('Ymd') . '-' . strtoupper(Str::random(6)),
                'buyer_id' => $buyer->id,
                'seller_id' => $product->user_id,
                'product_id' => $product->id,
                'amount' => $product->price,
                'commission' => $commission,
                'shipping_cost' => rand(15000, 30000),
                'escrow_status' => $status['escrow_status'],
                'shipping_status' => $status['shipping_status'],
                'order_status' => $status['order_status'],
                'shipping_courier' => ['J&T Express', 'SiCepat', 'JNE Regular'][rand(0, 2)],
                'tracking_number' => $status['order_status'] !== 'processing' ? strtoupper(Str::random(12)) : null,
                'payment_method' => ['GoPay', 'OVO', 'QRIS', 'Transfer BCA'][rand(0, 3)],
                'shipping_address' => $buyer->city . ', Indonesia',
                'paid_at' => now()->subDays(rand(1, 30)),
                'shipped_at' => $status['shipping_status'] !== 'waiting' ? now()->subDays(rand(1, 15)) : null,
                'delivered_at' => $status['order_status'] === 'completed' ? now()->subDays(rand(1, 7)) : null,
                'completed_at' => $status['order_status'] === 'completed' ? now()->subDays(rand(1, 5)) : null,
            ]);

            $orders[] = $order;

            EscrowTransaction::create([
                'order_id' => $order->id,
                'amount' => $product->price + $order->shipping_cost,
                'status' => $status['escrow_status'] === 'released' ? 'released' : 'holding',
                'held_at' => $order->paid_at,
                'released_at' => $status['escrow_status'] === 'released' ? $order->completed_at : null,
            ]);

            if ($status['order_status'] === 'completed') {
                $points = (int) ($product->price / 10000);
                LoyaltyPointsLog::create([
                    'user_id' => $buyer->id,
                    'type' => 'earned',
                    'points' => $points,
                    'description' => 'Pembelian: ' . $product->title,
                    'order_id' => $order->id,
                ]);
            }
        }

        // ========== REVIEWS ==========
        $reviewComments = [
            'Barang sesuai deskripsi, penjual ramah dan responsif. Packing aman banget!',
            'Grade A memang mantap! Barangnya hampir seperti baru. Recommended seller!',
            'Pengiriman cepat, barang mulus. Escrow bikin tenang. Terima kasih exbarang!',
            'Overall puas, ada sedikit gores tapi sudah diinfokan. Jujur dan terpercaya.',
            'Harga worth it banget untuk kualitas segini. Pasti repeat order!',
            'Barang sampai dengan aman, kondisi sesuai foto semua angle. Keren!',
            'Seller pro memang beda, respon cepat dan barang berkualitas. Recommended!',
            'Packing rapi dengan bubble wrap tebal. Barang sesuai ekspektasi.',
        ];

        foreach ($orders as $idx => $order) {
            if ($order->order_status === 'completed') {
                Review::create([
                    'order_id' => $order->id,
                    'reviewer_id' => $order->buyer_id,
                    'seller_id' => $order->seller_id,
                    'product_id' => $order->product_id,
                    'rating' => rand(4, 5),
                    'comment' => $reviewComments[$idx % count($reviewComments)],
                ]);
            }
        }

        // ========== WISHLISTS ==========
        foreach ($buyers as $buyer) {
            $randomProducts = array_rand(array_flip(range(0, count($products) - 1)), min(5, count($products)));
            if (!is_array($randomProducts)) $randomProducts = [$randomProducts];
            foreach ($randomProducts as $pIdx) {
                Wishlist::firstOrCreate([
                    'user_id' => $buyer->id,
                    'product_id' => $products[$pIdx]->id,
                ]);
            }
        }

        // ========== FLASH SALES ==========
        $flashSale = FlashSale::create([
            'title' => 'Mega Flash Sale Juni - Diskon Gila s/d 50%!',
            'description' => 'Flash sale spesial akhir bulan! Barang berkualitas dengan harga super miring. Jangan sampai kehabisan!',
            'discount_percent' => 30,
            'status' => 'active',
            'start_time' => now()->subHours(2),
            'end_time' => now()->addHours(22),
        ]);

        foreach (array_slice($products, 0, 6) as $fp) {
            FlashSaleProduct::create([
                'flash_sale_id' => $flashSale->id,
                'product_id' => $fp->id,
                'flash_price' => $fp->price * 0.7,
                'stock' => 1,
                'sold' => rand(0, 1),
            ]);
        }

        $upcomingFlashSale = FlashSale::create([
            'title' => 'Weekend Thrift Fest - Semua Serba Hemat!',
            'description' => 'Event spesial weekend untuk para pencinta thrift dan barang bekas berkualitas.',
            'discount_percent' => 40,
            'status' => 'upcoming',
            'start_time' => now()->addDays(3),
            'end_time' => now()->addDays(4),
        ]);

        // ========== CHATS ==========
        $chatMessages = [
            ['sender' => $buyers[0], 'receiver' => $sellers[1], 'message' => 'Kak, iPhone 13 Pro-nya masih ada? Bisa nego sedikit?'],
            ['sender' => $sellers[1], 'receiver' => $buyers[0], 'message' => 'Masih ada kak! Boleh nego tipis. Budget berapa?'],
            ['sender' => $buyers[0], 'receiver' => $sellers[1], 'message' => 'Bisa Rp 8 juta flat ga kak? Saya ambil langsung.'],
            ['sender' => $sellers[1], 'receiver' => $buyers[0], 'message' => 'Deal di 8.2 juta ya kak, sudah termasuk ongkir. Silakan checkout!'],
            ['sender' => $buyers[1], 'receiver' => $sellers[2], 'message' => 'Jaket Levis-nya fit to size berapa ya?'],
            ['sender' => $sellers[2], 'receiver' => $buyers[1], 'message' => 'Size M tapi fit to L kak. Panjang 60cm, lebar dada 52cm.'],
            ['sender' => $buyers[2], 'receiver' => $sellers[1], 'message' => 'PS5-nya masih ada garansi Sony ga kak?'],
            ['sender' => $sellers[1], 'receiver' => $buyers[2], 'message' => 'Garansi Sony sudah habis kak, tapi saya kasih garansi toko 7 hari.'],
            ['sender' => $buyers[3], 'receiver' => $sellers[3], 'message' => 'Meja kerjanya bisa kirim ke Jakarta ga kak? Ongkir berapa?'],
            ['sender' => $sellers[3], 'receiver' => $buyers[3], 'message' => 'Bisa kak, ongkir Jogja-Jakarta sekitar 150rb untuk furniture.'],
        ];

        foreach ($chatMessages as $cm) {
            Chat::create([
                'sender_id' => $cm['sender']->id,
                'receiver_id' => $cm['receiver']->id,
                'message' => $cm['message'],
                'is_read' => rand(0, 1),
                'product_id' => $products[rand(0, min(9, count($products) - 1))]->id,
            ]);
        }

        echo "\n========== SEEDING COMPLETED ==========\n";
        echo "Users: " . User::count() . "\n";
        echo "Categories: " . Category::count() . "\n";
        echo "Products: " . Product::count() . "\n";
        echo "Product Images: " . ProductImage::count() . "\n";
        echo "Orders: " . Order::count() . "\n";
        echo "Reviews: " . Review::count() . "\n";
        echo "Auctions: " . Auction::count() . "\n";
        echo "Flash Sales: " . FlashSale::count() . "\n";
        echo "Chats: " . Chat::count() . "\n";
        echo "\nLogin Admin: admin@exbarang.id / password\n";
        echo "Login Seller: vintage@exbarang.id / password\n";
        echo "Login Buyer: andi@gmail.com / password\n";
        echo "=======================================\n";
    }

    private function ensureDir(string $path): void
    {
        if (!is_dir($path)) {
            mkdir($path, 0755, true);
        }
    }
}
