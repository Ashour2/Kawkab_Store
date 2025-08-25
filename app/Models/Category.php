<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    public function videos(){

        return $this->hasMany(Video::class)->orderBy('created_at' , 'desc')->take(3);
    }
    public function images(){

        return $this->hasMany(Image::class)->orderBy('created_at' , 'desc')->take(3);
    }
}
