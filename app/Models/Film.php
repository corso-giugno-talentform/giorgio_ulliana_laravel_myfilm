<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Film extends Model
{
    //
    use HasFactory;
    protected $ flillable = [
        'title',
        'description',
        'release_year',
        'genre',
        'cover',
        'duration',
        'created_at',
        'updated_at'
    ]
}
