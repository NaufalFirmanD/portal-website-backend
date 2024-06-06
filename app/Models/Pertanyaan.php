<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pertanyaan extends Model
{
    use HasFactory;

    protected $table = 'tb_pertanyaan';

    protected $primaryKey = 'id_pertanyaan';
    protected $guarded = [];
    public $timestamps = false;

  
    public function userdari(): BelongsTo
    {
        return $this->belongsTo(Penulis::class,'dari', 'id_penulis');
    }   

    public function userkepada(): BelongsTo
    {
        return $this->belongsTo(Penulis::class,'kepada', 'id_penulis');
    }


}
