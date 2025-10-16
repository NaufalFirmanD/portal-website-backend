<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Traits\HasRoles;

class TbBerita extends Model
{
    use HasFactory, HasRoles;

    protected $table = 'tb_berita';
    protected $primaryKey = 'id_berita';
    public $timestamps = false;
    protected $guarded = [];

    /**
     * FIX: Menambahkan relasi "belongsTo" ke model Pengguna.
     * Ini akan memberitahu Laravel bagaimana menghubungkan sebuah berita ke seorang pengguna.
     */
    public function pengguna()
    {
        // Argumen: Model Terkait, Kunci Asing (di tabel ini), Kunci Pemilik (di tabel tujuan)
        return $this->belongsTo(Pengguna::class, 'id_pengguna', 'id_pengguna');
    }

    public function imageNews()
    {
        $img = $this->gambar_depan_berita;

        if ($img && Storage::exists("upload-gambar/$img")) {
            $path_server = asset("assets/upload-gambar/$img");
        } else {
            $path_server = asset(config('jp.path_url_no_img'));
        }

        return $path_server;
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class);
    }
}