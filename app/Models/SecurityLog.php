<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SecurityLog extends Model
{
    protected $table = 'security_logs';
    
    protected $fillable = [
        'user_id',
        'user_name',
        'user_role',
        'action',
        'book_id',
        'book_title',
        'details',
        'severity',
        'ip_address'
    ];
}