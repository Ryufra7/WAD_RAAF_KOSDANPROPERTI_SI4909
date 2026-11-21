<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kamar extends Model
{
    protected $fillable = ['tipe_kamar', 'ukuran', 'harga', 'fasilitas',];
}