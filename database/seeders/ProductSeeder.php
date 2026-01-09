<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create categories
        $categories = [
            ['name' => 'Elektronik', 'description' => 'Perangkat elektronik terkini'],
            ['name' => 'Pakaian', 'description' => 'Koleksi pakaian fashion'],
            ['name' => 'Makanan', 'description' => 'Produk makanan dan minuman'],
            ['name' => 'Buku', 'description' => 'Koleksi buku terlengkap'],
            ['name' => 'Olahraga', 'description' => 'Perlengkapan olahraga'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }

        // Create sample products with placeholder images
        $products = [
            [
                'name' => 'Laptop Asus ExpertBook',
                'description' => 'Laptop profesional dengan performa tinggi, prosesor Intel generasi terbaru, RAM 16GB, SSD 512GB, layar 15.6 inch FHD',
                'price' => 12500000,
                'category_id' => 1,
                'image' => 'products/laptop.jpg'
            ],
            [
                'name' => 'Gado-Gado',
                'description' => 'Makanan tradisional Indonesia yang lezat, terdiri dari sayuran segar, tahu, telur, dan saus kacang kental',
                'price' => 25000,
                'category_id' => 3,
                'image' => 'products/gado-gado.jpg'
            ],
            [
                'name' => 'Jaket Kulit Premium',
                'description' => 'Jaket kulit asli berkualitas tinggi, nyaman dipakai, tahan lama, tersedia berbagai ukuran dan warna',
                'price' => 850000,
                'category_id' => 2,
                'image' => 'products/jacket.jpg'
            ],
            [
                'name' => 'Novel Laskar Pelangi',
                'description' => 'Buku klasik Indonesia karya Andrea Hirata, cerita inspiratif tentang pendidikan dan perjuangan',
                'price' => 65000,
                'category_id' => 4,
                'image' => 'products/novel.jpg'
            ],
            [
                'name' => 'Sepatu Olahraga Nike',
                'description' => 'Sepatu olahraga berkualitas tinggi dengan teknologi cushioning terbaik, cocok untuk lari dan aktivitas sehari-hari',
                'price' => 1200000,
                'category_id' => 5,
                'image' => 'products/shoes.jpg'
            ],
            [
                'name' => 'Smartphone Android 5G',
                'description' => 'Smartphone flagship dengan layar AMOLED 6.7 inch, kamera 108MP, baterai 5000mAh, fast charging 65W',
                'price' => 8999000,
                'category_id' => 1,
                'image' => 'products/smartphone.jpg'
            ],
            [
                'name' => 'Tas Branded Gucci',
                'description' => 'Tas branded original dari Gucci, desain eksklusif, material premium, cocok untuk berbagai acara',
                'price' => 5000000,
                'category_id' => 2,
                'image' => 'products/bag.jpg'
            ],
            [
                'name' => 'Kopi Arabika Premium',
                'description' => 'Kopi arabika pilihan dari perkebunan terbaik, biji kopi premium, aroma kuat dan rasa nikmat',
                'price' => 250000,
                'category_id' => 3,
                'image' => 'products/coffee.jpg'
            ],
        ];

        // Create products - hanya database tanpa gambar asli dulu
        foreach ($products as $product) {
            // Jangan simpan path gambar dulu, buat tanpa gambar terlebih dahulu
            $data = $product;
            unset($data['image']);
            Product::create($data);
        }
    }
}
