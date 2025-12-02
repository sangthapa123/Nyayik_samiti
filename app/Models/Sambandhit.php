<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sambandhit extends Model
{
    use HasFactory;
    protected $fillable = [
        'case_prakar',
        'nibedan_id',
        'sambandhit_prakar',
        'sambandhit_full_name',
        // 'pakshya_Mname',
        // 'pakshya_Lname',
        'sambandhit_age',
        'sambandhit_phone',
        // 'pakshya_province',
        // 'pakshya_district',
        'sambandhit_municipality',
        'sambandhit_ward',
        'sambandhit_tole',
        'sambandhit_father_name',
        'sambandhit_bajeko_name',
        'sambandhit_citizenship_no',
        'sambandhit_NagariktaJari_Miti',
        'sambandhit_Nagariktajari_jilla',
        'sambandhit_sastha_name',
        'sambandhit_sastha_darta_no',
        'sambandhit_sastha_darta_miti',
        'sambandhit_sastha_darta_karyelaye',
        'sambandhit_sastha_municipality',
        // 'pakshya_sastha_province',
        // 'pakshya_sastha_district',
        'sambandhit_sastha_ward',
        'sambandhit_sastha_tole',
        'sambandhit_sastha_phone',
        'status',
        'fiscal_year',
    ];


    // public function municipality()
    // {
    //     return $this->municipalityPakshya->name_np;
    // }

    public function municipalitySambandhit()
    {
        return $this->belongsTo(LocationMunicipality::class, 'sambandhit_municipality', 'id');
    }
    public function municipalitySambandhitSastha()
    {
        return $this->belongsTo(LocationMunicipality::class, 'sambandhit_sastha_municipality', 'id');
    }
    public function statePakshya()
    {
        return $this->belongsTo(LocationState::class, 'state', 'id');
    }
    public function districtPakshya()
    {
        return $this->belongsTo(LocationDistrict::class, 'district', 'id');
    }
}
