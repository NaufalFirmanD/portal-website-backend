<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Traits\HasRoles;

class Pengguna extends Model
{
    use HasFactory, HasRoles;

    protected $table = 'tb_pengguna';
    protected $guarded = [];
    public $timestamps = false;

   
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class , 'id_user', 'id');
    }

    public function imageUsers()
    {
        $img = $this->gambar_pengguna;

        if (Storage::exists("foto-profil/$img")) {
            $path_server = asset("assets/foto-profil/$img");
        }else{
            $path_server =  asset(config('jp.path_url_no_img'));
        }
  
        return $path_server;
    }

}
