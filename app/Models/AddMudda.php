<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AddMudda extends Model
{
    use HasFactory;
    use HasFactory, SoftDeletes;
    protected $fillable = [
        'aarthik_barsha',
        'darta_miti',
        'darta_number',
        'muddako_kisim',
        'bisaye',
        'ward',
        'status',
        'fiscal_year',

    ];
    public function Aarthik_barsha()
    {
        return $this->belongsTo(Setup::class, 'aarthik_barsha', 'id');
    }
    public function Muddako_kisim()
    {
        return $this->belongsTo(Setup::class, 'muddako_kisim', 'id');
    }
    public function Bisaye()
    {
        return $this->belongsTo(Setup::class, 'bisaye', 'id');
    }

}
