<?php

namespace Paradox\NepalAddress\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class District extends Model
{
    protected $table = 'nepal_districts';
    protected $guarded = [];
    public $timestamps = false;

    public function province(): BelongsTo { return $this->belongsTo(Province::class, 'province_id'); }
    public function municipalities(): HasMany { return $this->hasMany(Municipality::class, 'district_id'); }
}
