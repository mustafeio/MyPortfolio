<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    protected $fillable = [
        'full_name',
        'professional_title',
        'bio',
        'profile_image',
        'cv_file',
        'location',
        'email',
    ];
}
