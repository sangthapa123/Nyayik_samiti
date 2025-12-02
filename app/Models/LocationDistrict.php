<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LocationDistrict extends Model
{
    use HasFactory,SoftDeletes;
    public $timestamps = false;

    const types = ['name'];
    protected $fillable = [
      'state_id',
      'name',
      'name_np',
    ];

    public function state()
    {
        return $this->belongsTo(LocationState::class,'state_id','id');
    }
}
