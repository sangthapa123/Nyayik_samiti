<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;

class OfficeInfo extends Model
{
    use HasFactory;
    use HasFactory,SoftDeletes;

    protected $fillable = [
      'name_np',
      'name_en',
      'sub_name_np',
      'sub_name_en',
      'address_np',
      'address_en',
      'local_logo',
      'field_1',
      'field_2',
      'field_3',
      'field_4',
      
    ];
}
