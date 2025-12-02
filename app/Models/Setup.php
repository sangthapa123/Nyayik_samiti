<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Setup extends Model
{
    use HasFactory;
    use HasFactory,SoftDeletes;
    protected $table='setups';

    const types = ['आर्थिक बर्ष','विषय', 'मुद्दाकाे स्तिथि','मुद्दाकाे किसिम','वार्ड'];

    protected $fillable=[
        "type",
        "value",
        "value_nep",
        "status",

    ];
}
