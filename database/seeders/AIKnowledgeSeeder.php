<?php

namespace Database\Seeders;

use App\Models\AIKnowledgeDocument;
use Illuminate\Database\Seeder;

class AIKnowledgeSeeder extends Seeder
{
    public function run(): void
    {
        $documents = [
            [
                'title' => 'Cara booking jasa untuk customer',
                'topic' => 'booking',
                'audience' => 'customer',
                'keywords' => ['booking', 'pesan jasa', 'jadwal', 'alamat', 'pending', 'cara booking'],
                'priority' => 1,
                'content' => 'Customer memilih layanan dari daftar jasa atau detail jasa, lalu mengisi tanggal booking, alamat pengerjaan, catatan kebutuhan, dan estimasi harga jika ada. Setelah dikirim, status awal booking adalah pending. Provider dapat menerima atau menolak booking. Jika diterima, status menjadi accepted, lalu in_progress saat pekerjaan dimulai, dan completed saat pekerjaan selesai.',
            ],
            [
                'title' => 'Aturan pembatalan booking',
                'topic' => 'booking',
                'audience' => 'customer',
                'keywords' => ['cancel', 'batal', 'batalkan', 'pembatalan', 'cancelled'],
                'priority' => 2,
                'content' => 'Customer hanya boleh membatalkan booking ketika status masih pending. Booking yang sudah accepted, in_progress, completed, rejected, atau cancelled tidak dapat dibatalkan sendiri oleh customer melalui sistem MVP. Untuk kasus khusus, customer diarahkan menghubungi admin.',
            ],
            [
                'title' => 'Transisi status booking provider',
                'topic' => 'booking',
                'audience' => 'provider',
                'keywords' => ['accepted', 'rejected', 'in progress', 'completed', 'status booking', 'provider'],
                'priority' => 2,
                'content' => 'Provider hanya boleh mengubah booking miliknya. Status pending dapat diubah menjadi accepted atau rejected. Status accepted dapat diubah menjadi in_progress. Status in_progress dapat diubah menjadi completed. Status rejected, completed, dan cancelled adalah status akhir untuk workflow MVP.',
            ],
            [
                'title' => 'Aturan review dan rating',
                'topic' => 'review',
                'audience' => 'customer',
                'keywords' => ['review', 'rating', 'ulasan', 'bintang', 'completed'],
                'priority' => 1,
                'content' => 'Review hanya bisa diberikan oleh customer pemilik booking setelah booking berstatus completed. Satu booking hanya boleh memiliki satu review. Rating bernilai 1 sampai 5. Provider tidak boleh memberi review untuk dirinya sendiri. Rating rata-rata provider dihitung dari semua review yang diterima provider.',
            ],
            [
                'title' => 'Cara daftar sebagai provider',
                'topic' => 'provider',
                'audience' => 'provider',
                'keywords' => ['provider', 'penyedia jasa', 'daftar provider', 'profil provider', 'layanan'],
                'priority' => 1,
                'content' => 'User dapat mendaftar sebagai provider lewat halaman register dengan memilih role provider. Setelah masuk, provider perlu melengkapi profil bisnis, kota, alamat, nomor telepon, dan deskripsi. Provider kemudian dapat menambahkan layanan jasa, mengatur kategori, harga mulai, tipe harga, area layanan, status aktif atau nonaktif, serta mengunggah foto layanan.',
            ],
            [
                'title' => 'Arti provider terverifikasi',
                'topic' => 'verification',
                'audience' => 'all',
                'keywords' => ['verified', 'terverifikasi', 'verifikasi', 'provider terpercaya'],
                'priority' => 1,
                'content' => 'Provider terverifikasi berarti profil provider sudah ditinjau oleh admin JasaDekat. Status ini membantu customer lebih percaya, tetapi tidak menjamin provider pasti datang, tidak menjamin hasil pekerjaan, dan tidak menggantikan komunikasi langsung antara customer dan provider.',
            ],
            [
                'title' => 'Panduan memilih kategori jasa',
                'topic' => 'category',
                'audience' => 'customer',
                'keywords' => ['kategori', 'servis ac', 'montir', 'listrik', 'cleaning', 'guru les', 'fotografer', 'desain logo', 'ledeng'],
                'priority' => 1,
                'content' => 'Gunakan Servis Elektronik untuk AC, kulkas, mesin cuci, dan perangkat elektronik rumah. Gunakan Otomotif untuk montir motor atau mobil panggilan. Gunakan Rumah Tangga untuk listrik rumah dan kebutuhan rumah ringan. Gunakan Kebersihan untuk cleaning service. Gunakan Pendidikan untuk guru les. Gunakan Event & Dokumentasi untuk fotografer atau dokumentasi acara. Gunakan Desain & Digital untuk desain logo, konten, dan kebutuhan digital UMKM. Gunakan Pertukangan untuk ledeng, kayu, cat, dan perbaikan rumah ringan.',
            ],
            [
                'title' => 'Batasan CS AI JasaDekat',
                'topic' => 'ai_policy',
                'audience' => 'all',
                'keywords' => ['cs ai', 'ai', 'batasan', 'harga pasti', 'refund', 'data user', 'ubah status'],
                'priority' => 1,
                'content' => 'CS AI boleh menjelaskan cara menggunakan platform, membantu memilih kategori, menjelaskan status booking, dan mengarahkan user ke admin. CS AI tidak boleh membuat janji palsu, menentukan harga pasti, menjamin provider pasti datang, mengambil keputusan refund, mengakses data user lain, meminta password atau API key, atau mengubah status booking.',
            ],
            [
                'title' => 'Pembayaran dan refund MVP',
                'topic' => 'payment',
                'audience' => 'all',
                'keywords' => ['bayar', 'pembayaran', 'refund', 'uang kembali', 'komisi'],
                'priority' => 1,
                'content' => 'Versi MVP JasaDekat belum memiliki pembayaran online, komisi platform, atau fitur refund otomatis. Harga yang tampil adalah harga awal atau estimasi. Detail biaya harus dikonfirmasi dengan provider. Pertanyaan tentang pembayaran, refund, atau komplain finansial harus diarahkan ke admin untuk ditinjau manual.',
            ],
            [
                'title' => 'Jika provider tidak datang atau ada masalah layanan',
                'topic' => 'support',
                'audience' => 'customer',
                'keywords' => ['provider tidak datang', 'tidak datang', 'komplain', 'masalah', 'admin', 'bantuan'],
                'priority' => 1,
                'content' => 'Jika provider tidak datang, terlambat, atau terjadi masalah layanan, customer sebaiknya memeriksa status booking dan menghubungi admin. CS AI tidak boleh menjamin solusi, tidak boleh memutuskan refund, dan tidak boleh menyalahkan pihak tertentu tanpa bukti. Admin perlu meninjau kasus berdasarkan data booking dan komunikasi terkait.',
            ],
        ];

        foreach ($documents as $document) {
            AIKnowledgeDocument::updateOrCreate(
                ['title' => $document['title']],
                $document + ['is_active' => true]
            );
        }
    }
}

