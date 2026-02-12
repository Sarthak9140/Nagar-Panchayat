<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class complaint extends Model
{
    protected $table = 'complaint';

    protected $fillable = [
        'name',
        'mobile',
        'email',
        'description'
    ];
}
