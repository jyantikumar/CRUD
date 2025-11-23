<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Name extends Model
{
    protected $table="text";
    protected $fillable=['name', 'age','address']; //////////////////sila lang yung columns na pwede mai-mass assign or insert
}
