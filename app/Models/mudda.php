<?php

namespace App\Models;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class mudda extends Model
{
 use HasFactory, SoftDeletes;
    protected $fillable = [
        "darta_miti_dekhi",
        "darta_miti_samma",
        "aarthik_barsha",
        "darta_number",
        "bisaye",
        "muddako_kisim",
        "muddako_stithi",
        "ward",
        "pakshya",
        "bipakshya",
        "status",
        "fiscal_year"
    ];
}
