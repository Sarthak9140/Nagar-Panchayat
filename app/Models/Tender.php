<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tender extends Model
{
    protected $table = '_tender';

    protected $fillable = [
        'name',
        'ref_no',
        'description',
        'tender_file'
    ];
}
