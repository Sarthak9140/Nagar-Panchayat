<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class officer extends Model
{
    protected $table = "officer";

    protected $fillable = [
        'name',
        'image',
        'title',
        'mobile'
    ];
}
