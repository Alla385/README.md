<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    // Разрешаем массовое заполнение этих полей
    protected $fillable = ['name', 'email', 'phone', 'address', 'city_id'];

    // Связь с городом
    public function city()
    {
        return $this->belongsTo(City::class);
    }
}