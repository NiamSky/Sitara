<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LandCertificate extends Model
{
    use HasFactory;

    protected $fillable = [
        'no_tanah',
        'person_id',
        'class',
        'pdf_path'
    ];

    public function person()
    {
        return $this->belongsTo(Person::class);
    }
}
