<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ScenarioConfig extends Model
{
    use HasFactory;

    protected $fillable = [
        'scenario_key', // SCENARIO_A, SCENARIO_B, SCENARIO_C
        'name',
        'route_code',
        'route_description',
        'delay_threshold_hours',
        'primary_exception',
        'target_kpi',
        'description',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'delay_threshold_hours' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function shipments(): HasMany
    {
        return $this->hasMany(Shipment::class, 'scenario_id');
    }
}
