<?php

return [
    'jenis_ke_divisi' => [
        'banner' => 'Banner',
        'finishing_banner' => 'Finishing Banner',
        'indoor' => 'Indoor',
        'a3' => 'A3',
        'cutting' => 'Cutting',
        'textile' => 'Textile',
        'dtf' => 'DTF',
    ],

    'divisi_produksi' => [
        'Banner',
        'Finishing Banner',
        'Indoor',
        'A3',
        'Cutting',
        'Textile',
        'DTF',
    ],

    // Opsi status produksi per divisi (default: ketiga status jika tidak didefinisikan)
    'status_produksi_opsi' => [
        'Banner' => ['Proses Produksi', 'Selesai Produksi'],
    ],

    'redirect_login' => [
        'Admin' => '/order/admin',
        'Kasir' => '/order/kasir',
        'Banner' => '/order/produksi',
        'Indoor' => '/order/produksi',
        'A3' => '/order/produksi',
        'Cutting' => '/order/produksi',
        'Textile' => '/order/produksi',
        'DTF' => '/order/produksi',
        'Finishing Banner' => '/order/produksi',
        'Head Produksi' => '/head-produksi',
    ],

    'jenis_pembayaran' => ['DP', 'Lunas', 'Bayar Saat Ambil'],

    'status_pembayaran' => ['Belum Lunas', 'DP', 'Lunas', 'Bayar Saat Ambil'],
];
