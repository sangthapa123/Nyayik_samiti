<?php

namespace App\Models;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pakshya extends Model
{
    use HasFactory;
    
    use HasFactory, SoftDeletes;
    protected $fillable = [
        'case_prakar',
        'nibedan_id',
        'pakshya_prakar',
        'pakshya_full_name',
        // 'pakshya_Mname',
        // 'pakshya_Lname',
        'pakshya_age',
        'pakshya_phone',
        // 'pakshya_province',
        // 'pakshya_district',
        'pakshya_municipality',
        'pakshya_ward',
        'pakshya_tole',
        'pakshya_father_name',
        'pakshya_bajeko_name',
        'pakshya_citizenship_no',
        'pakshya_NagariktaJari_Miti',
        'pakshya_Nagariktajari_jilla',
        'pakshya_sastha_name',
        'pakshya_sastha_darta_no',
        'pakshya_sastha_darta_miti',
        'pakshya_sastha_darta_karyelaye',
        'pakshya_sastha_municipality',
        // 'pakshya_sastha_province',
        // 'pakshya_sastha_district',
        'pakshya_sastha_ward',
        'pakshya_sastha_tole',
        'pakshya_sastha_phone',
        'status',
        'fiscal_year',
    ];


    // public function municipality()
    // {
    //     return $this->municipalityPakshya->name_np;
    // }

    public function municipalityPakshya()
    {
        return $this->belongsTo(LocationMunicipality::class, 'pakshya_municipality', 'id');
    }
    public function municipalityPakshyaSastha()
    {
        return $this->belongsTo(LocationMunicipality::class, 'pakshya_sastha_municipality', 'id');
    }
    public function statePakshya()
    {
        return $this->belongsTo(LocationState::class, 'state', 'id');
    }
    public function districtPakshya()
    {
        return $this->belongsTo(LocationDistrict::class, 'district', 'id');
    }
    public function NibedanPakshya()
    {
        return $this->hasMany(Pakshya::class, 'nibedan_id', 'id');
    }
}
