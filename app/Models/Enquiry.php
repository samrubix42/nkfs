<?php

namespace App\Models;

use App\Models\Concerns\IsLead;
use Database\Factories\EnquiryFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Enquiry extends Model
{
    /** @use HasFactory<EnquiryFactory> */
    use HasFactory, IsLead;

    /** @var list<string> */
    protected $fillable = ['first_name', 'last_name', 'email', 'phone', 'profile', 'location', 'message', 'status', 'notes'];
}
