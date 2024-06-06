<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Traits\HasRoles;

class Biro extends Model
{
    use HasFactory, HasRoles;

    protected $table = 'tb_biro';
    // protected $primaryKey = 'id_biro';
    protected $guarded = [];
    public $timestamps = false;

}
