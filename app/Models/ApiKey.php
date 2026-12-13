<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Override;

class ApiKey extends Model
{
    protected $table = 'table_api_keys';

    #[Override]
    public function getRouteKeyName()
    {
        return 'uuid';
    }

    protected $fillable = [
        'uuid',
        'user_id',
        'name',
        'key',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
