<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class THttpLog extends Model
{
    protected $connection = 'log';
    protected $table = 't_http_log';
    public $timestamps = false;
    public $incrementing = false;

    protected $fillable = [
        'id',
        'method',
        'full_url',
        'domain',
        'path',
        'path_index',
        'title',
        'ip',
        'header',
        'file',
        'body',
        'user_id',
        'created_at',
    ];
}
