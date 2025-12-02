<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LocationState extends Model
{
    use HasFactory,SoftDeletes;
    public $timestamps = false;

    const types = [''];
    protected $fillable = [
        'name',
        'name_np',
    ];
}
