<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Status extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'lead_stage_id',
        'color_code',
        'description',
        'sort_order',
        'is_active',
        'is_need_sms',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
        'lead_stage_id' => 'integer',
        'is_need_sms' => 'boolean',
    ];

    /**
     * Get the lead stage associated with the status.
     */
    public function leadStage()
    {
        return $this->belongsTo(LeadStage::class, 'lead_stage_id');
    }

    /**
     * Get the SMS template associated with this status.
     */
    public function smsTemplate()
    {
        return $this->hasOne(SmsTemplate::class);
    }

    /**
     * Scope a query to only include active statuses.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope a query to sort statuses by their sort_order.
     */
    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order', 'asc');
    }

    /**
     * Scope a query to search statuses by name, color code, or description.
     */
    public function scopeSearch(Builder $query, ?string $search): Builder
    {
        if (empty($search)) {
            return $query;
        }

        return $query->where(function (Builder $q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('color_code', 'like', "%{$search}%")
              ->orWhere('description', 'like', "%{$search}%");
        });
    }
}
