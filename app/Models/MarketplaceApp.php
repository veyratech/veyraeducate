<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MarketplaceApp extends Model
{
    protected $fillable = [
        'developer_id',
        'name',
        'slug',
        'description',
        'category',
        'icon',
        'access_url',
        'source_file',
        'demo_url',
        'documentation_url',
        'price_idr',
        'revenue_share_percent',
        'status',
        'approved_by',
        'approved_at',
        'rejection_reason',
    ];

    protected function casts(): array
    {
        return [
            'price_idr' => 'integer',
            'revenue_share_percent' => 'integer',
            'approved_at' => 'datetime',
        ];
    }

    public function developer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'developer_id');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }

    public function formatPrice(): string
    {
        return $this->price_idr > 0
            ? 'Rp '.number_format($this->price_idr, 0, ',', '.')
            : 'Gratis';
    }

    public function revenueShareLabel(): string
    {
        return $this->revenue_share_percent.'% developer / '.(100 - $this->revenue_share_percent).'% platform';
    }

    public function toWebAppArray(): array
    {
        return [
            'slug' => $this->slug,
            'name' => $this->name,
            'description' => $this->description,
            'category' => $this->category,
            'icon' => $this->icon,
            'access_url' => $this->access_url,
            'source_file' => $this->source_file,
            'enabled' => true,
        ];
    }
}
