# paradox/nepal-address

A Laravel package for Nepal's province, district and local-level (municipality) data, with a cascading Province → District → Municipality picker and optional ward selection.

## Requirements

- PHP 8.2+
- Laravel 10, 11 or 12

## Installation

```bash
composer require paradox/nepal-address
php artisan migrate
php artisan db:seed --class="Paradox\\NepalAddress\\Database\\Seeders\\NepalAddressSeeder"
```

Publish config if you want to change the route prefix or disable package routes:

```bash
php artisan vendor:publish --tag=nepal-address-config
```

## Blade picker

The picker displays Province, District and Municipality dropdowns. Choosing a province filters districts; choosing a district filters municipalities. The application form submits **only `municipality_id`**. Ward selection is optional and, when enabled, submits `ward_number`.

```blade
<x-nepal-address::address-picker name="municipality_id" ward-name="ward_number" />
```

Edit form (preselects the municipality and ward):

```blade
<x-nepal-address::address-picker
    name="municipality_id"
    ward-name="ward_number"
    :selected="$record->municipality_id"
    :selected-ward="$record->ward_number"
/>
```

Hide ward selection:

```blade
<x-nepal-address::address-picker name="municipality_id" :show-ward="false" />
```

The package does not require Bootstrap, Tailwind, jQuery or a frontend framework. It uses native selects and fetch(). You can override its CSS in your application.

## Application migration

```php
$table->foreignId('municipality_id')->constrained('nepal_municipalities')->restrictOnDelete();
$table->unsignedTinyInteger('ward_number')->nullable(); // optional
```

Do not store province_id or district_id in your application table; they are derived through the municipality relationships.

## Model relationship

```php
use Paradox\\NepalAddress\\Traits\\BelongsToMunicipality;

class Household extends Model
{
    use BelongsToMunicipality;
}
```

```php
$household->municipality->district->province->name;
```

The trait also provides `inProvince($id)`, `inDistrict($id)` and `inMunicipality($id)` query scopes:

```php
Household::query()
    ->inProvince($request->integer('province_id') ?: null)
    ->inDistrict($request->integer('district_id') ?: null)
    ->inMunicipality($request->integer('municipality_id') ?: null)
    ->paginate();
```

## Facade / service

```php
use Paradox\\NepalAddress\\Facades\\NepalAddress;

NepalAddress::provinces();
NepalAddress::districts($provinceId);
NepalAddress::municipalities($districtId);
NepalAddress::findMunicipality($municipalityId);
```

## JSON endpoints

By default the package registers GET endpoints under `/nepal-address`:

- `/nepal-address/provinces`
- `/nepal-address/districts?province_id=1`
- `/nepal-address/municipalities?district_id=1`
- `/nepal-address/municipalities/{id}`

## Source data notes

The seed data was generated from the supplied MunicipalitySeeder text. It includes Nepali province, district and municipality names, local-level type and total ward count. The supplied source had one record, `चिंगाड गाउँपालिका`, without a `total_ward_number`; its count remains NULL. English names and ward names/numbers are not supplied by the source. Ward dropdown numbers are generated from `1..total_ward_number`; they are not separate official ward records.

## Important integration note

The component's default UI is intentionally framework-neutral. For production, review the municipality list and counts against the latest official government data before deployment.
