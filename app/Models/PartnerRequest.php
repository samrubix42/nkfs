<?php

namespace App\Models;

use App\Models\Concerns\IsLead;
use Database\Factories\PartnerRequestFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PartnerRequest extends Model
{
    /** @use HasFactory<PartnerRequestFactory> */
    use HasFactory, IsLead;

    /** @var list<string> */
    protected $fillable = ['name', 'email', 'phone', 'company', 'message', 'status', 'notes'];
}
