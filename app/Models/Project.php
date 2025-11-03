<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Project extends Model
{
  
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'image',
        'client',
        'project_date',
        'project_url',
        'is_featured',
    ];

    protected $casts = [
        'project_date' => 'date',
        'is_featured' => 'boolean',
    ];

}
