<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CodPlan extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'plan_name',
        'percentage',
        'terms_condition',
    ];
}
