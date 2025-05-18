<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Person extends Model
{
    use HasFactory;

    // Deklarasikan nama tabel secara eksplisit
    protected $table = 'persons';

    protected $fillable = ['name'];

    public function landCertificates()
    {
        return $this->hasMany(LandCertificate::class);
    }
}