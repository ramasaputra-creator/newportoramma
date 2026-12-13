<?php

namespace App\Models;

use Database\Factories\CertificateFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Certificate extends Model
{
    /** @use HasFactory<CertificateFactory> */
    use HasFactory;

    protected $fillable = [
        'title',
        'issuer',
        'issued_date',
        'credential_url',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'issued_date' => 'date',
        ];
    }
}
