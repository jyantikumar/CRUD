<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Stories extends Model
{
    protected $table="stories";
    // ADDED 'story_platform' here
    protected $fillable=['story_title', 'story_duo','story_status','story_url','story_platform','story_prevUrl','story_readingProgress','story_plot']; //////////////////sila lang yung columns
}