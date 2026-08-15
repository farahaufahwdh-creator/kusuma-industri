<?php

namespace App\Controllers;

use App\Models\HeroModel;
use App\Models\KeunggulanModel;
use App\Models\SejarahModel;
use App\Models\ProdukModel;
use App\Models\CabangModel;
use App\Models\MarketplaceModel;
use App\Models\GaleriModel;
use App\Models\AwardsModel;
use App\Models\PengaturanModel;
use App\Models\SectionHeadingModel;

class Industri extends BaseController
{
    protected $helpers = ['icon'];

    /**
     * Halaman depan (public). Semua data sekarang diambil dari
     * database lewat Model — begitu diedit lewat /admin, langsung
     * kelihatan berubah di sini juga.
     */
    public function index()
    {
        $pengaturan = (new PengaturanModel())->getSingle();

        $data = [
            'title'      => ($pengaturan['brand'] ?? 'Kusuma Agro Industri') . ' - ' . ($pengaturan['nama_pt'] ?? ''),
            'pengaturan' => $pengaturan,
            'heading'    => (new SectionHeadingModel())->getAllKeyed(),
            'hero'       => (new HeroModel())->orderBy('urutan', 'ASC')->findAll(),
            'keunggulanUtama' => (new KeunggulanModel())->byGrup('tentang'),
            'kenapa'     => (new KeunggulanModel())->byGrup('kenapa'),
            'sejarah'    => (new SejarahModel())->orderBy('urutan', 'ASC')->findAll(),
            'sejarahGambar' => $pengaturan['sejarah_gambar'] ?? '',
            'produk'     => (new ProdukModel())->findAllDecoded(),
            'cabang'     => (new CabangModel())->findAll(),
            'toko'       => [
                'marketplace' => (new MarketplaceModel())->orderBy('urutan', 'ASC')->findAll(),
                'store' => [
                    'nama'     => $pengaturan['store_nama'] ?? 'Kusuma Mart',
                    'alamat'   => $pengaturan['store_alamat'] ?? '',
                    'jam'      => $pengaturan['store_jam'] ?? '',
                    'telepon'  => $pengaturan['store_telepon'] ?? '',
                    'foto'     => $pengaturan['store_foto'] ?? '',
                    'maps_url' => !empty($pengaturan['store_maps_url'])
                        ? $pengaturan['store_maps_url']
                        : 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode(($pengaturan['store_nama'] ?? 'Kusuma Mart') . ', ' . ($pengaturan['store_alamat'] ?? '')),
                ],
            ],
            'galeri'     => (new GaleriModel())->orderBy('urutan', 'ASC')->findAll(),
            'awards'     => (new AwardsModel())->findAll(),
            'kontak'     => [
                'alamat'       => $pengaturan['alamat'] ?? '',
                'telepon_free' => $pengaturan['telepon_free'] ?? '',
                'whatsapp'     => $pengaturan['whatsapp'] ?? '',
                'instagram'    => [
                    ['handle' => $pengaturan['ig1_handle'] ?? '', 'url' => $pengaturan['ig1_url'] ?? ''],
                    ['handle' => $pengaturan['ig2_handle'] ?? '', 'url' => $pengaturan['ig2_url'] ?? ''],
                ],
                'maps_query'   => $pengaturan['maps_query'] ?? '',
            ],
        ];

        // company profile dipakai di beberapa section (hero, tentang)
        $data['company'] = [
            'brand'     => $pengaturan['brand'] ?? '',
            'tagline'   => $pengaturan['tagline'] ?? '',
            'deskripsi' => $pengaturan['deskripsi'] ?? '',
            'statistik' => [
                ['angka' => '500+',  'label' => 'Total Pekerja'],
                ['angka' => '50 Ton','label' => 'Produksi / Minggu'],
                ['angka' => '13',    'label' => 'Kota Distribusi'],
                ['angka' => '2000',  'label' => 'Berdiri Sejak'],
            ],
        ];
        

        $data['promoKategori'] = [
            [
                'tag' => 'Retail', 'judul' => 'Belanja Satuan',
                'teks' => 'Beli produk Kusuma satuan lewat marketplace atau langsung ke store kami — cocok buat kebutuhan rumah tangga.',
                'gambar' => base_url('Upload/promo/retail.jpg'), 'tombol' => 'Belanja Sekarang', 'link' => '#toko',
            ],
            [
                'tag' => 'Grosir', 'judul' => 'Kerja Sama Distributor',
                'teks' => 'Mau jadi mitra distributor? Hubungi cabang terdekat untuk info kerja sama dan harga khusus partai besar.',
                'gambar' => base_url('Upload/promo/grosir.jpg'), 'tombol' => 'Lihat Cabang', 'link' => '#cabang',
            ],
        ];

        return view('industri/index', $data);
    }
}
