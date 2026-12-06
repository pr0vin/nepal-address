<?php

namespace Paradox\NepalAddress\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Municipality extends Model
{
    protected $table = 'nepal_municipalities';
    protected $guarded = [];
    public $timestamps = false;
    protected $casts = ['total_ward_number' => 'integer'];

    public function district(): BelongsTo { return $this->belongsTo(District::class, 'district_id'); }
    public function getWardNumbersAttribute(): array
    {
        return $this->total_ward_number ? range(1, $this->total_ward_number) : [];
    }
}
