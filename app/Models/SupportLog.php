<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SupportLog extends Model
{
    protected $table = 'support_logs';

    protected $fillable = ['customer', 'channel', 'issue', 'reply'];

    protected $casts = [];
}
