<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AuditLog extends Model
{
    protected $fillable = [
        'admin_id',
        'action',
        'details',
    ];

    public function admin(): BelongsTo
    {
        return $this->belongsTo(Admin::class);
    }

    public static function record(int $adminId, string $action, string $details): self
    {
        return static::create([
            'admin_id' => $adminId,
            'action' => $action,
            'details' => $details,
        ]);
    }
}