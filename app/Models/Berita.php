<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\File; // <-- PENTING: Pastikan ini ada
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Support\Str;

// Pastikan model Gallery di-import jika memang diperlukan oleh logika lama
// Jika tidak, Anda bisa menghapusnya.
use App\Models\Gallery;

class Berita extends Model
{
    use HasFactory, HasRoles;

    /**
     * Nama tabel yang digunakan oleh model ini.
     * v_berita kemungkinan adalah sebuah VIEW. Pastikan view ini ada di database Anda.
     */
    protected $table = 'tb_berita';

    /**
     * Primary key dari tabel.
     */
    protected $primaryKey = 'id_berita';

    /**
     * Atribut yang tidak diizinkan untuk diisi secara massal (mass assignable).
     * Menggunakan array kosong berarti semua atribut boleh diisi.
     */
    protected $guarded = [];

    /**
     * Relasi ke model Pengguna.
     * Mengasumsikan 'id_pengguna' ada di 'v_berita' dan 'tb_pengguna'.
     */
    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna', 'id_pengguna');
    }

    /**
     * Cek apakah artikel mengandung link YouTube.
     */
    public function is_youtube()
    {
        $artikel_berita = $this->artikel_berita;
        $find = "https://www.youtube.com/";
        $checking = Str::contains((string) $artikel_berita, $find);
        return $checking ? '1' : null;
    }

    /**
     * Menghasilkan URL gambar utama berita.
     */
    public function imageNews()
    {
        $filename = $this->gambar_depan_berita;
        $tipe_gambar = $this->tipe_gambar_utama;

        // Jika tipe gambar adalah video, langsung ambil thumbnail YouTube
        if ($tipe_gambar == 'video') {
            return 'https://img.youtube.com/vi/' . $filename . '/sddefault.jpg';
        }

        // Jika tipe gambar adalah image
        if ($tipe_gambar == 'image' && $filename) {
            // Asumsi path gambar Anda adalah: public/assets/upload-gambar/NAMA_FILE.JPG
            $imagePath = 'assets/upload-gambar/' . $filename;

            // Periksa apakah file benar-benar ada di dalam folder public
            if (File::exists(public_path($imagePath))) {
                // Buat URL lengkap ke file tersebut
                return asset($imagePath);
            }
        }

        // Jika kondisi di atas tidak terpenuhi, kembalikan gambar default
        // Pastikan file ini ada: public/assets/broken.webp
        return asset(config('jp.path_url_no_img', 'assets/broken.webp'));
    }

    /**
     * Menghasilkan URL gambar profil penulis berita.
     */
    public function imageNewsUsers()
    {
        $img = $this->gambar_pengguna;

        if ($img) {
            // Asumsi path foto profil adalah: public/assets/foto-profil/NAMA_FILE.JPG
            $imagePath = "assets/foto-profil/" . $img;

            // Periksa apakah file benar-benar ada
            if (File::exists(public_path($imagePath))) {
                return asset($imagePath);
            }
        }

        // Jika tidak ada gambar, kembalikan gambar profil default
        // Pastikan file ini ada: public/assets/no-profile-pic.webp
        return asset(config('jp.path_url_no_img_profile', 'assets/no-profile-pic.webp'));
    }
}
