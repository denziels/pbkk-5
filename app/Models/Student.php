<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = ['nrp', 'nama', 'prodi', 'jenis_kelamin', 'ipk'];
}