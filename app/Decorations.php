<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Decorations extends Model
{
    protected $table = 'decorations';
    protected $fillable = ['title', 'description', 'imagen', 'price'];
}
