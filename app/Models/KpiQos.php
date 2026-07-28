<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KpiQos extends Model
{
    use HasFactory;

    protected $table = 'kpi_qos';

    protected $fillable = ['site_radio_id', 'ts', 'latence', 'debit', 'coupures'];

    protected function casts(): array
    {
        return [
            'ts' => 'datetime',
            'latence' => 'float',
            'debit' => 'float',
            'coupures' => 'integer',
        ];
    }

    public function siteRadio(): BelongsTo
    {
        return $this->belongsTo(SiteRadio::class);
    }
}
