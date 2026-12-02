<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SupportTicket extends Model
{
    protected $table = 'support_tickets';

    protected $fillable = ['subject', 'priority', 'owner', 'open'];

    protected $casts = ['open' => 'boolean'];
}
