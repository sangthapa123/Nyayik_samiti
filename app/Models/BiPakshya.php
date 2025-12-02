<?php

namespace App\Models;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BiPakshya extends Model
{
    use HasFactory, SoftDeletes;
    use HasFactory;

    protected $fillable = [
        'case_prakar',
        'nibedan_id',
        'bipakshya_prakar',
        'bipakshya_full_name',
        'bipakshya_age',
        'bipakshya_phone',
        // 'pakshya_province',
        // 'pakshya_district',
        'bipakshya_municipality',
        'bipakshya_ward',
        'bipakshya_tole',
        'bipakshya_father_name',
        'bipakshya_bajeko_name',
        'bipakshya_citizenship_no',
        'bipakshya_NagariktaJari_Miti',
        'bipakshya_Nagariktajari_jilla',
        'bipakshya_sastha_name',
        'bipakshya_sastha_darta_no',
        'bipakshya_sastha_darta_miti',
        'bipakshya_sastha_darta_karyelaye',
        'bipakshya_sastha_municipality',
        // 'pakshya_sastha_province',
        // 'pakshya_sastha_district',
        'bipakshya_sastha_ward',
        'bipakshya_sastha_tole',
        'bipakshya_sastha_phone',
        'status',
        'fiscal_year',
    ];


    // public function municipality()
    // {
    //     return $this->municipalityPakshya->name_np;
    // }

    public function municipalityBipakshya()
    {
        return $this->belongsTo(LocationMunicipality::class, 'bipakshya_municipality', 'id');
    }
    public function municipalityBipakshyaSastha()
    {
        return $this->belongsTo(LocationMunicipality::class, 'bipakshya_sastha_municipality', 'id');
    }
    public function statePakshya()
    {
        return $this->belongsTo(LocationState::class, 'state', 'id');
    }
    public function districtPakshya()
    {
        return $this->belongsTo(LocationDistrict::class, 'district', 'id');
    }
    public function NibedanBipakshya()
    {
        return $this->hasMany(BiPakshya::class, 'nibedan_id', 'id');
    }
}