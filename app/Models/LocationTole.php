<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LocationTole extends Model
{
    use HasFactory,SoftDeletes;

    const types = ['name'];
    protected $fillable = [
        'state_id',
        'district_id',
        'municipality_id',
        'name',
        'name_np',
      ];

      public function state()
      {
          return $this->belongsTo(LocationState::class,'state_id','id');
      }

      public function district()
      {
          return $this->belongsTo(LocationDistrict::class,'district_id','id');
      }
      public function municipality()
      {
          return $this->belongsTo(LocationMunicipality::class,'municipality_id','id');
      }
}
