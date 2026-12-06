<?php

namespace Paradox\NepalAddress\Facades;

use Illuminate\Support\Facades\Facade;

class NepalAddress extends Facade
{
    protected static function getFacadeAccessor(): string { return \Paradox\NepalAddress\NepalAddress::class; }
}
