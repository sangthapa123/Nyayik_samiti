<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DateFiles extends Model
{
    use HasFactory;
    protected $fillable = [
        'nibedan_id',
        'tarekh_miti',
        'myad_jari_miti',
        'myad_bujheko_miti',
        'pesi_miti',
        'faisala_miti',
        'nibedan_baris',
        'nagariktako_pratilipi',
        'status',
        'fiscal_year',
    ];
}
