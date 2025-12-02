<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;

class Melmilap extends Model
{
    use HasFactory, SoftDeletes;
    protected $fillable = [
        "full_name",
        "municipality",
        "state",
        "district",
        "ward",
        "phone",
        "email",
        "photo",
        "fiscal_year",
        "status"
    ];
    public function municipalityMelmilap()
    {
        return $this->belongsTo(LocationMunicipality::class, 'municipality', 'id');
    }
    
    public function stateMelmilap()
    {
        return $this->belongsTo(LocationState::class, 'state', 'id');
    }
    public function districtMelmilap()
    {
        return $this->belongsTo(LocationDistrict::class, 'district', 'id');
    }
   
}
 
