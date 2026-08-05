<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Visitor extends Model
{
    protected $fillable = [
        'article_id',
        'ip_address',
        'user_agent',
        'country',
        'os',
        'browser',
        'referrer',
    ];

    const UPDATED_AT = null;

    public function article()
    {
        return $this->belongsTo(Article::class);
    }
}
