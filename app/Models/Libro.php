<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Libro extends Model
{
    use HasFactory;

    protected $fillable = [
        'titulo',
        'autor',
        'descripcion',
        'portada',
    ];

    // ✅ Relación con comentarios
    public function comentarios()
    {
        return $this->hasMany(Comentario::class);
    }

    // ✅ Relación con likes
public function likes()
{
    return $this->belongsToMany(User::class, 'likes', 'libro_id', 'user_id');
}


}
