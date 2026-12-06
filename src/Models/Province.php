<?php

namespace Paradox\NepalAddress\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Province extends Model
{
    protected $table = 'nepal_provinces';
    protected $guarded = [];
    public $timestamps = false;

    public function districts(): HasMany { return $this->hasMany(District::class, 'province_id'); }
}
