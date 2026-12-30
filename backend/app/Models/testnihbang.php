<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class testnihbang extends Model
{
    protected $connection = 'mongodb';
    // protected $collections = 'testapi';
    protected $table = 'testapi';

    protected $fillable = [
        'title',
        'content',
    ];
}