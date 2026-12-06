<?php

namespace Paradox\NepalAddress\Http\Controllers;

use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Paradox\NepalAddress\Models\Province;
use Paradox\NepalAddress\Models\District;
use Paradox\NepalAddress\Models\Municipality;

class AddressLookupController extends Controller
{
    public function provinces() { return Province::query()->orderBy('name')->get(['id', 'name']); }

    public function districts(Request $request)
    {
        return District::query()->when($request->filled('province_id'), fn ($q) => $q->where('province_id', $request->integer('province_id')))->orderBy('name')->get(['id', 'province_id', 'name']);
    }

    public function municipalities(Request $request)
    {
        return Municipality::query()
            ->when($request->filled('province_id'), fn ($q) => $q->whereHas('district', fn ($d) => $d->where('province_id', $request->integer('province_id'))))
            ->when($request->filled('district_id'), fn ($q) => $q->where('district_id', $request->integer('district_id')))
            ->orderBy('name')->get(['id', 'district_id', 'name', 'type', 'total_ward_number']);
    }

    public function municipality(Municipality $municipality)
    {
        return $municipality->load('district.province');
    }
}
