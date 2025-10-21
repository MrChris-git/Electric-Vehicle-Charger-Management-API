<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Facility extends Model
{
    use HasFactory;

    protected $table = 'facilities';

    protected $primaryKey = 'mapID';

    protected $fillable = [
        'districtID',
        'map_type',
        'name_e',
        'address_e',
    ];
}
