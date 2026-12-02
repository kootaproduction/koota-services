<?php

namespace Database\Seeders;

use App\Models\Service;
use App\Models\Testimonial;
use App\Models\Transformation;
use Illuminate\Database\Seeder;

class TransformationAndTestimonialSeeder extends Seeder
{
    public function run(): void
    {
        $homeCleaning = Service::where('slug', 'home-cleaning')->first();
        $perbaikan = Service::where('slug', 'perbaikan-rumah')->first();
        $sampah = Service::where('slug', 'pengangkutan-sampah')->first();

        // 1. Transformations (Before & After)
        $transformations = [
            [
                'service_id' => $homeCleaning?->id,
                'title' => 'Kuras & Sanitasi Total Toren Air 1.500 Liter',
                'category' => 'Home Cleaning',
                'image_before' => '/images/transformations/toren-before.jpg',
                'image_after' => '/images/transformations/toren-after.jpg',
                'description' => 'Pembersihan endapan lumut kerak hitam tebal 5 tahun dan lumpur dasar tandon air menggunakan chemical food-grade aman tanpa merusak struktur toren.',
                'location' => 'Surabaya Barat',
                'duration' => '3 Jam Pengerjaan',
                'order' => 1,
                'is_featured' => true,
            ],
            [
                'service_id' => $homeCleaning?->id,
                'title' => 'Hydro-Vacuum Sedot Tungau Kasur King Size & Sofa',
                'category' => 'Home Cleaning',
                'image_before' => '/images/transformations/kasur-before.jpg',
                'image_after' => '/images/transformations/kasur-after.jpg',
                'description' => 'Ekstraksi debu mikro dan tungau hingga serat kain terdalam dengan filter HEPA standar medis. Mengatasi masalah alergi kulit dan saluran pernapasan.',
                'location' => 'Malang',
                'duration' => '2 Jam Pengerjaan',
                'order' => 2,
                'is_featured' => true,
            ],
            [
                'service_id' => $perbaikan?->id,
                'title' => 'Waterproofing & Perbaikan Atap Dak Beton Rembes Parah',
                'category' => 'Perbaikan Rumah',
                'image_before' => '/images/transformations/dak-before.jpg',
                'image_after' => '/images/transformations/dak-after.jpg',
                'description' => 'Injeksi celah retak dak beton, perataan talang air seng, dan pelapisan serat fiber membrane 3 lapis bergaransi anti-bocor 12 bulan.',
                'location' => 'Denpasar, Bali',
                'duration' => '2 Hari Kerja',
                'order' => 3,
                'is_featured' => true,
            ],
            [
                'service_id' => $sampah?->id,
                'title' => 'Evakuasi Puing Sisa Bongkaran Rumah & Limbah Bulky',
                'category' => 'Pengangkutan Sampah',
                'image_before' => '/images/transformations/puing-before.jpg',
                'image_after' => '/images/transformations/puing-after.jpg',
                'description' => 'Pembersihan 2 dump truck puing semen, pecahan genteng, sisa kayu lapuk, dan perabotan lama bekas renovasi ruko hingga bersih tuntas.',
                'location' => 'Jakarta Selatan',
                'duration' => '1 Hari Kerja',
                'order' => 4,
                'is_featured' => true,
            ],
        ];

        foreach ($transformations as $t) {
            Transformation::create($t);
        }

        // 2. Testimonials (Client Reviews)
        $testimonials = [
            [
                'service_id' => $homeCleaning?->id,
                'client_name' => 'Bpk. Hendra Wijaya',
                'client_title' => 'Pemilik Rumah di Citraland',
                'rating' => 5,
                'content' => 'Pelayanan deep cleaning KOOTA sangat memuaskan! Toren air yang sudah bertahun-tahun berlumut tebal dibersihkan sampai jernih seperti baru. Teknisi datang tepat waktu dan ramah sekali.',
                'avatar' => null,
                'location' => 'Surabaya',
                'order' => 1,
                'is_published' => true,
            ],
            [
                'service_id' => $perbaikan?->id,
                'client_name' => 'Ibu Maria Kusuma',
                'client_title' => 'Pengelola Villa Sanur',
                'rating' => 5,
                'content' => 'Atap dak vila kami rembes setiap kali hujan lebat. Tim tukang dari KOOTA langsung tanggap mengecek titik bocor, penawaran transparan tanpa biaya aneh-aneh, dan sekarang sudah 3 bulan tidak ada bocor sama sekali!',
                'avatar' => null,
                'location' => 'Bali',
                'order' => 2,
                'is_published' => true,
            ],
            [
                'service_id' => $sampah?->id,
                'client_name' => 'Pak Dimas Aryanto',
                'client_title' => 'Owner Restoran & Kafe',
                'rating' => 5,
                'content' => 'Langganan angkut sampah komersial KOOTA sangat membantu operasional kafe kami. Armada truk datang rutin sesuai jadwal, bak tertutup rapi jadi tidak ada bau tercecer. Sangat profesional!',
                'avatar' => null,
                'location' => 'Malang',
                'order' => 3,
                'is_published' => true,
            ],
            [
                'service_id' => $homeCleaning?->id,
                'client_name' => 'dr. Anita Larasati',
                'client_title' => 'Dokter Spesialis Anak',
                'rating' => 5,
                'content' => 'Anak saya sensitif debu dan gatal alergi. Setelah kasur dan sofa disedot hydro-vacuum oleh tim KOOTA, kualitas tidur keluarga jadi jauh lebih nyenyak. Hasil kotoran filternya ditunjukkan langsung ke kami. Sangat terpercaya.',
                'avatar' => null,
                'location' => 'Jakarta Selatan',
                'order' => 4,
                'is_published' => true,
            ],
            [
                'service_id' => $homeCleaning?->id,
                'client_name' => 'Ibu Ratna Dewi',
                'client_title' => 'Pemilik Rumah di Graha Mukti',
                'rating' => 5,
                'content' => 'Tim KOOTA sangat teliti membersihkan rumah pascarenovasi kami. Debu semen di lantai granit dan kusen jendela bersih total tanpa ada goresan sedikit pun.',
                'avatar' => null,
                'location' => 'Sidoarjo',
                'order' => 5,
                'is_published' => true,
            ],
            [
                'service_id' => $sampah?->id,
                'client_name' => 'Pak Agus Salim',
                'client_title' => 'Manajer Operasional Gudang',
                'rating' => 5,
                'content' => 'Pengangkutan limbah non-B3 dan sampah rutin area gudang kami berjalan sangat tertib. Armada selalu tiba tepat waktu dan dokumentasinya rapi.',
                'avatar' => null,
                'location' => 'Gresik',
                'order' => 6,
                'is_published' => true,
            ],
            [
                'service_id' => $perbaikan?->id,
                'client_name' => 'Ibu Clarissa Tan',
                'client_title' => 'Pemilik Apartemen Waterplace',
                'rating' => 5,
                'content' => 'Kelistrikan unit apartemen sempat sering trip dan AC kamar utama bocor air. Teknisi KOOTA datang di hari yang sama, perbaikannya cepat dan bergaransi.',
                'avatar' => null,
                'location' => 'Surabaya',
                'order' => 7,
                'is_published' => true,
            ],
            [
                'service_id' => $homeCleaning?->id,
                'client_name' => 'Bpk. Kevin Hartono',
                'client_title' => 'Pengelola Co-Working Space',
                'rating' => 5,
                'content' => 'Kami memakai layanan general cleaning dan sedot tungau sofa kantor secara berkala. Ruangan kerja selalu wangi, bebas debu, dan nyaman bagi seluruh tim.',
                'avatar' => null,
                'location' => 'Jakarta',
                'order' => 8,
                'is_published' => true,
            ],
        ];

        foreach ($testimonials as $testi) {
            Testimonial::create($testi);
        }
    }
}

