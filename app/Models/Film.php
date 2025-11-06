<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Film extends Model
{
    //
    use HasFactory;
    
    protected $fillable = [
        'judul', 
        'ringkasan', 
        'tahun', 
        'poster', 
        'genre_id'
    ];

    public function genre()
    {
        return $this->belongsTo(Genre::class);
    }

    public function kritiks()
    {
        return $this->hasMany(Kritik::class);
    }
    
    public function casts()
    {
        return $this->belongsToMany(Cast::class, 'peran', 'film_id', 'cast_id')
                    ->withPivot('nama');
    }
}
