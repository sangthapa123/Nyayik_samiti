<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LocationMunicipality extends Model
{
    use HasFactory,SoftDeletes;
    public $timestamps = false;

    const types = ['name'];
    protected $fillable = [
      'state_id',
      'district_id',
      'name',
      'name_np',
    ];

    public function address(){
    return $this->state->name.','.$this->municipality->name.','.$this->district->name;
    }


    public function state()
    {
        return $this->belongsTo(LocationState::class,'state_id','id');
    }

    public function district()
    {
        return $this->belongsTo(LocationDistrict::class,'district_id','id');
    }

}
