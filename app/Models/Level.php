<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\LogsActivity;

class Level extends Model
{
    use HasFactory;
    use SoftDeletes;
    use LogsActivity;
    
    // Estos son los campos que permitimos llenar desde el formulario
    protected $fillable = [
        'name',
        'sequence_order',
        'color',
        'description'
    ];

    protected $dates = ['deleted_at'];
}
