<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    protected $fillable = [
    'user_id', 'category_id', 'jenis_laporan', 'nama_barang',
    'deskripsi', 'foto', 'lokasi', 'tanggal_kejadian', 'status',
];

protected $casts = ['tanggal_kejadian' => 'date'];

public function user()
{
    return $this->belongsTo(User::class);
}

public function category()
{
    return $this->belongsTo(Category::class);
}

public function claims()
{
    return $this->hasMany(Claim::class);
}

}
