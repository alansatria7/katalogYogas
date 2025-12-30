<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    public function run()
    {
        DB::table('products')->insert([
            [
                'nama' => 'Sirup Frambozen',
                'deskripsi' => 'Perpaduan manis dan asam frambozen yang segar, bikin minuman terasa ringan dan menyenangkan.',
                'gambar_kaca' => 'frambozen.jpg',
                'gambar_plastik' => '', // 1
                'gambar_detail' => 'frambozen.jpg',
                'harga' => 15000,
                'ml' => 250,
                'bg' => '#ff4d4d'
            ],
            [
                'nama' => 'Sirup Rozen',
                'deskripsi' => 'Aroma bunga rozen yang lembut dengan rasa manis elegan, pas untuk sajian istimewa.',
                'gambar_kaca' => 'frambozen.jpg',
                'gambar_plastik' => '', // 2
                'gambar_detail' => 'rozen_detail.jpg',
                'harga' => 15000,
                'ml' => 250,
                'bg' => '#ff4d4d'
            ],
            [
                'nama' => 'Sirup Jeruk Keprok',
                'deskripsi' => 'Rasa jeruk yang cerah dan menyegarkan, cocok diminum kapan saja untuk melepas dahaga.',
                'gambar_kaca' => '',
                'gambar_plastik' => 'jeruk-keprok-plastik.jpg', // 3
                'gambar_detail' => 'frambozen.jpg',
                'harga' => 15000,
                'ml' => 250,
                'bg' => '#FB692F'
            ],
            [
                'nama' => 'Sirup Jahe',
                'deskripsi' => 'Hangatnya jahe berpadu dengan manis alami, memberi sensasi nyaman di setiap tegukan.',
                'gambar_kaca' => 'frambozen.jpg',
                'gambar_plastik' => '', // 4
                'gambar_detail' => 'jahe_detail.jpg',
                'ml' => 250,
                'harga' => 15000,   
                'bg' => '#C68642'
            ],
            [
                'nama' => 'Sirup Melon',
                'deskripsi' => 'Manis lembut dan segar khas melon, memberikan rasa ringan yang menenangkan.',
                'gambar_kaca' => '',
                'gambar_plastik' => 'jeruk-keprok-plastik.jpg', // 5
                'gambar_detail' => 'melon_detail.jpg',
                'harga' => 15000,
                'ml' => 250,
                'bg' => '#50C878'
            ],
            [
                'nama' => 'Sirup Lemon',
                'deskripsi' => 'Kesegaran lemon dengan sentuhan asam yang seimbang, bikin minuman terasa lebih hidup.',
                'gambar_kaca' => 'frambozen.jpg',
                'gambar_plastik' => 'jeruk-keprok-plastik.jpg',
                'gambar_detail' => 'lemon_detail.jpg',
                'harga' => 15000,
                'ml' => 250,
                'bg' => '#EAE86F'
            ],
            [
                'nama' => 'Sirup Kawis',
                'deskripsi' => 'Rasa unik kawis yang segar dan khas, memberikan sensasi berbeda dari citrus biasa.',
                'gambar_kaca' => 'frambozen.jpg',
                'gambar_plastik' => 'jeruk-keprok-plastik.jpg',
                'gambar_detail' => 'kawis_detail.jpg',
                'harga' => 15000,
                'ml' => 250,
                'bg' => '#483C32'
            ],
            [
                'nama' => 'Sirup Mocca',
                'deskripsi' => 'Perpaduan kopi dan cokelat yang lembut, menghadirkan rasa hangat dan kaya.',
                'gambar_kaca' => 'mocca.jpg',
                'gambar_plastik' => '',
                'gambar_detail' => 'mocca_detail.jpg',
                'harga' => 15000,
                'ml' => 250,
                'bg' => '#483C32'
            ],
            [
                'nama' => 'Sirup Leci',
                'deskripsi' => 'Manis segar leci dengan aroma khas yang lembut dan menyenangkan.',
                'gambar_kaca' => 'leci_kaca.jpg',
                'gambar_plastik' => '',
                'gambar_detail' => 'leci_detail.jpg',
                'harga' => 15000,
                'ml' => 250,
                'bg' => '#F4A7B9'
            ],
            [
                'nama' => 'Sirup Nanas',
                'deskripsi' => 'Segarnya nanas tropis dengan rasa manis-asam yang menyegarkan.',
                'gambar_kaca' => 'nanas_kaca.jpg',
                'gambar_plastik' => '',
                'gambar_detail' => 'nanas_detail.jpg',
                'harga' => 15000,
                'ml' => 250,
                'bg' => '#ffff00'
            ],
            [
                'nama' => 'Sirup Mangga',
                'deskripsi' => 'Manis legit mangga matang, menghadirkan rasa tropis yang kaya.',
                'gambar_kaca' => 'mangga_kaca.jpg',
                'gambar_plastik' => '',
                'gambar_detail' => 'mangga_detail.jpg',
                'harga' => 15000,
                'ml' => 250,
                'bg' => '#FFA500'
            ],
            [
                'nama' => 'Sirup Jambu',
                'deskripsi' => 'Rasa jambu yang segar dan ringan, pas untuk minuman sehari-hari.',
                'gambar_kaca' => 'jambu_kaca.jpg',
                'gambar_plastik' => '',
                'gambar_detail' => 'jambu_detail.jpg',
                'harga' => 15000,
                'ml' => 250,
                'bg' => '#E84A5F'
            ],

               [
                'nama' => 'Sirup Mangga',
                'deskripsi' => 'Manis legit mangga matang, menghadirkan rasa tropis yang kaya.',
                'gambar_kaca' => 'mangga_kaca.jpg',
                'gambar_plastik' => '',
                'gambar_detail' => 'mangga_detail.jpg',
                'harga' => 15000,
                'ml' => 250,
                'bg' => '#FFA500'
            ],
            [
                'nama' => 'Sirup Jambu',
                'deskripsi' => 'Rasa jambu yang segar dan ringan, pas untuk minuman sehari-hari.',
                'gambar_kaca' => 'jambu_kaca.jpg',
                'gambar_plastik' => '',
                'gambar_detail' => 'jambu_detail.jpg',
                'harga' => 15000,
                'ml' => 250,
                'bg' => '#E84A5F'
            ]
        ]);
    }
}