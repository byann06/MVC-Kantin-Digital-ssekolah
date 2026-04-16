<?php

class MenuModel {
    private $menus = [
        'nasi-goreng' => [
            'nama'      => 'Nasi Goreng Spesial',
            'harga'     => 18000,
            'deskripsi' => 'Pedas',
            'detail'    => 'Nasi goreng dengan telur mata sapi, ayam suwir, dan sambal merah istimewa.',
            'emoji'     => '🍳',
            'warna'     => '#F97316',
        ],
        'mie-ayam' => [
            'nama'      => 'Mie Ayam Bakso',
            'harga'     => 15000,
            'deskripsi' => 'Gurih',
            'detail'    => 'Mie kenyal dengan topping ayam cincang dan bakso sapi jumbo.',
            'emoji'     => '🍜',
            'warna'     => '#EAB308',
        ],
        'soto-ayam' => [
            'nama'      => 'Soto Ayam Lamongan',
            'harga'     => 14000,
            'deskripsi' => 'Sehat',
            'detail'    => 'Kuah bening segar dengan ayam kampung, taoge, dan perkedel jagung.',
            'emoji'     => '🍲',
            'warna'     => '#84CC16',
        ],
        'ayam-geprek' => [
            'nama'      => 'Ayam Geprek Komplit',
            'harga'     => 22000,
            'deskripsi' => 'Pedas',
            'detail'    => 'Ayam crispy geprek dengan sambal bawang level 1-5, lalapan segar.',
            'emoji'     => '🍗',
            'warna'     => '#EF4444',
        ],
        'gado-gado' => [
            'nama'      => 'Gado-Gado Jakarta',
            'harga'     => 13000,
            'deskripsi' => 'Sehat',
            'detail'    => 'Sayuran rebus segar dengan bumbu kacang kental dan kerupuk udang.',
            'emoji'     => '🥗',
            'warna'     => '#22C55E',
        ],
        'bakso-mercon' => [
            'nama'      => 'Bakso Mercon',
            'harga'     => 17000,
            'deskripsi' => 'Pedas',
            'detail'    => 'Bakso urat jumbo dengan kuah merah super pedas, mie dan bihun.',
            'emoji'     => '🍡',
            'warna'     => '#DC2626',
        ],
        'es-teh-susu' => [
            'nama'      => 'Es Teh Susu Tapioka',
            'harga'     => 10000,
            'deskripsi' => 'Manis',
            'detail'    => 'Teh susu segar dengan boba tapioka kenyal dan brown sugar caramel.',
            'emoji'     => '🧋',
            'warna'     => '#A78BFA',
        ],
        'pisang-coklat' => [
            'nama'      => 'Pisang Coklat Keju',
            'harga'     => 8000,
            'deskripsi' => 'Manis',
            'detail'    => 'Pisang goreng crispy dengan topping coklat leleh dan keju parut.',
            'emoji'     => '🍫',
            'warna'     => '#92400E',
        ],
        'nasi-padang' => [
            'nama'      => 'Nasi Padang Lengkap',
            'harga'     => 25000,
            'deskripsi' => 'Pedas',
            'detail'    => 'Nasi putih dengan rendang sapi, gulai tahu, daun singkong, dan sambal hijau.',
            'emoji'     => '🍛',
            'warna'     => '#B45309',
        ],
        'jus-alpukat' => [
            'nama'      => 'Jus Alpukat Kental',
            'harga'     => 12000,
            'deskripsi' => 'Sehat',
            'detail'    => 'Alpukat segar blender dengan susu kental manis dan sirup coklat.',
            'emoji'     => '🥑',
            'warna'     => '#15803D',
        ],
    ];

    public function getAllMenus() {
        return $this->menus;
    }

    public function getMenuBySlug($slug) {
        return isset($this->menus[$slug]) ? $this->menus[$slug] : null;
    }
}
