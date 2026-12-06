<?php

namespace Paradox\NepalAddress;

use Paradox\NepalAddress\Models\Province;
use Paradox\NepalAddress\Models\District;
use Paradox\NepalAddress\Models\Municipality;

class NepalAddress
{
    public function provinces() { return Province::query()->orderBy('name')->get(); }
    public function districts(?int $provinceId = null) { return District::query()->when($provinceId, fn ($q) => $q->where('province_id', $provinceId))->orderBy('name')->get(); }
    public function municipalities(?int $districtId = null) { return Municipality::query()->when($districtId, fn ($q) => $q->where('district_id', $districtId))->orderBy('name')->get(); }
    public function findMunicipality(int $id): ?Municipality { return Municipality::with('district.province')->find($id); }
}
