<?php

namespace App\Models;

use Database\Factories\PartnerRequestFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PartnerRequest extends Model
{
    /** @use HasFactory<PartnerRequestFactory> */
    use HasFactory;

    /** @var list<string> */
    protected $fillable = ['name', 'email', 'phone', 'company', 'message'];
}
