<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AboutSection extends Model
{
    protected $table = 'about_section';
    
    protected $fillable = [
        'title',
        'content',
        'image',
        'button_text',
        'button_link'
    ];
}
