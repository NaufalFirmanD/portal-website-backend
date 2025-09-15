<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Penulis extends Model
{
    use HasFactory, HasRoles;


     /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $guarded = [];

    protected $table = 'tb_penulis';
    public $timestamps = false;

    protected $primaryKey = 'id_penulis';

    public function opini(): HasMany
    {
        return $this->hasMany(Opini::class, 'id_penulis_opini');
    }


    public function pertanyaandari(): HasMany
    {
        return $this->HasMany(Pertanyaan::class, 'dari', 'id_penulis');
    }

    public function pertanyaankepada(): HasMany
    {
        return $this->HasMany(Pertanyaan::class, 'kepada', 'id_penulis');
    }

    public function imagePenulis()
    {
        $img = $this->image_penulis;

        if (Storage::exists("foto-profil/$img")) {
            $path_server = asset("assets/foto-profil/$img");
        }else{
            $path_server =  asset(config('jp.path_url_no_img'));
        }

        return $path_server;

    }

}
