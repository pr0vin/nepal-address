<?php

namespace Paradox\NepalAddress\Traits;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Paradox\NepalAddress\Models\Municipality;

trait BelongsToMunicipality
{
    public function municipality(): BelongsTo { return $this->belongsTo(Municipality::class, 'municipality_id'); }

    public function scopeInProvince($query, ?int $provinceId)
    {
        return $query->when($provinceId, fn ($q) => $q->whereHas('municipality.district', fn ($d) => $d->where('province_id', $provinceId)));
    }

    public function scopeInDistrict($query, ?int $districtId)
    {
        return $query->when($districtId, fn ($q) => $q->whereHas('municipality', fn ($m) => $m->where('district_id', $districtId)));
    }

    public function scopeInMunicipality($query, ?int $municipalityId)
    {
        return $query->when($municipalityId, fn ($q) => $q->where('municipality_id', $municipalityId));
    }
}
