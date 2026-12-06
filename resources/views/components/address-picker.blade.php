@php
    $selected = $selected ?? null;
    $selectedWard = $selectedWard ?? null;
    $showWard = $showWard ?? true;
    $wardName = $wardName ?? 'ward_number';

    $provinceLabel = $provinceLabel ?? 'प्रदेश';
    $districtLabel = $districtLabel ?? 'जिल्ला';
    $municipalityLabel = $municipalityLabel ?? 'पालिका';
    $wardLabel = $wardLabel ?? 'वडा नं.';
    $placeholder = $placeholder ?? 'पालिका खोज्नुहोस्...';
    $name = $name ?? 'municipality_id';
    $columns = $columns ?? 3;

    $pickerId = 'nepal-address-' . \Illuminate\Support\Str::uuid();
@endphp

<div id="{{ $pickerId }}" class="nepal-address-picker" data-selected="{{ $selected }}"
    data-selected-ward="{{ $selectedWard }}"
    data-endpoint="{{ url(config('nepal-address.route_prefix', 'nepal-address')) }}"
    data-placeholder="{{ $placeholder }}">
    {{-- Province --}}
    <div class="nepal-address-field">
        <label>{{ $provinceLabel }}</label>

        <div class="na-search-container">
            <input type="search" class="na-search na-province-search" placeholder="प्रदेश खोज्नुहोस्..."
                autocomplete="off">

            <span class="na-search-icon">⌕</span>

            <div class="na-results na-province-results"></div>
        </div>
    </div>

    {{-- District --}}
    <div class="nepal-address-field">
        <label>{{ $districtLabel }}</label>

        <div class="na-search-container">
            <input type="search" class="na-search na-district-search" placeholder="जिल्ला खोज्नुहोस्..."
                autocomplete="off" disabled>

            <span class="na-search-icon">⌕</span>

            <div class="na-results na-district-results"></div>
        </div>
    </div>

    {{-- Municipality --}}
    <div class="nepal-address-field">
        <label>{{ $municipalityLabel }}</label>

        <div class="na-search-container">
            <input type="search" class="na-search na-municipality-search" placeholder="{{ $placeholder }}"
                autocomplete="off" disabled>

            <span class="na-search-icon">⌕</span>

            <div class="na-results na-municipality-results"></div>
        </div>

        <input type="hidden" name="{{ $name }}" class="na-municipality-value" value="{{ $selected }}">
    </div>

    {{-- Ward --}}
    @if ($showWard && $wardName)
        <div class="nepal-address-field">
            <label>{{ $wardLabel }}</label>

            <select name="{{ $wardName }}" class="na-ward" disabled>
                <option value="">वडा छान्नुहोस्</option>
            </select>
        </div>
    @endif
</div>

@once
    <script>
        (function() {
            'use strict';

            const init = async (root) => {
                if (root.dataset.initialized) return;
                root.dataset.initialized = '1';

                const endpoint = root.dataset.endpoint;

                const provinceSearch = root.querySelector('.na-province-search');
                const districtSearch = root.querySelector('.na-district-search');
                const municipalitySearch = root.querySelector('.na-municipality-search');

                const provinceResults = root.querySelector('.na-province-results');
                const districtResults = root.querySelector('.na-district-results');
                const municipalityResults = root.querySelector('.na-municipality-results');

                const municipalityValue = root.querySelector('.na-municipality-value');
                const ward = root.querySelector('.na-ward');

                const selected = root.dataset.selected || '';
                const selectedWard = root.dataset.selectedWard || '';

                let provinces = [];
                let districts = [];
                let municipalities = [];

                let provinceId = '';
                let districtId = '';

                const fetchJson = async (url) => {
                    const response = await fetch(url, {
                        headers: {
                            'Accept': 'application/json'
                        }
                    });

                    if (!response.ok) {
                        throw new Error('ठेगाना विवरण लोड गर्न सकिएन।');
                    }

                    return response.json();
                };

                const normalize = (value) => {
                    return String(value || '')
                        .toLocaleLowerCase('ne')
                        .normalize('NFC')
                        .trim();
                };

                // Generic searchable dropdown.
                const createSearchableDropdown = (
                    input,
                    results,
                    items,
                    placeholder,
                    onSelect,
                    searchType = false
                ) => {
                    const render = () => {
                        const keyword = normalize(input.value);

                        const filtered = items().filter(item => {
                            const name = normalize(item.name);
                            const type = normalize(item.type);

                            return !keyword ||
                                name.includes(keyword) ||
                                (searchType && type.includes(keyword));
                        });

                        results.innerHTML = '';

                        // Allow clearing province/district filters.
                        if (placeholder === 'सबै प्रदेश' ||
                            placeholder === 'सबै जिल्ला') {

                            const allButton = document.createElement('button');
                            allButton.type = 'button';
                            allButton.className = 'na-result-item na-all-option';
                            allButton.textContent = placeholder;

                            allButton.addEventListener('click', () => {
                                input.value = '';
                                results.classList.remove('active');
                                onSelect(null);
                            });

                            results.appendChild(allButton);
                        }

                        if (!filtered.length) {
                            const empty = document.createElement('div');
                            empty.className = 'na-no-results';
                            empty.textContent = 'कुनै विवरण भेटिएन';
                            results.appendChild(empty);
                        }

                        filtered.forEach(item => {
                            const button = document.createElement('button');

                            button.type = 'button';
                            button.className = 'na-result-item';
                            button.textContent = item.name;

                            button.addEventListener('click', () => {
                                input.value = item.name;
                                results.classList.remove('active');
                                onSelect(item);
                            });

                            results.appendChild(button);
                        });
                    };

                    input.addEventListener('focus', () => {
                        render();
                        results.classList.add('active');
                    });

                    input.addEventListener('input', () => {
                        render();
                        results.classList.add('active');

                        // Remove previous selection when the text changes.
                        onSelect(null, true);
                    });

                    input.addEventListener('keydown', (event) => {
                        if (event.key === 'Escape') {
                            results.classList.remove('active');
                        }
                    });

                    document.addEventListener('click', (event) => {
                        if (!input.parentElement.contains(event.target)) {
                            results.classList.remove('active');
                        }
                    });

                    return {
                        render
                    };
                };

                // Clear district and municipality.
                const resetDistrict = () => {
                    districtId = '';
                    districts = [];

                    districtSearch.value = '';
                    districtSearch.disabled = !provinces.length;

                    districtResults.classList.remove('active');
                    districtResults.innerHTML = '';

                    resetMunicipality();
                };

                const resetMunicipality = () => {
                    municipalities = [];

                    municipalitySearch.value = '';
                    municipalitySearch.disabled = !districts.length;

                    municipalityResults.classList.remove('active');
                    municipalityResults.innerHTML = '';

                    municipalityValue.value = '';

                    if (ward) {
                        ward.innerHTML = '<option value="">वडा छान्नुहोस्</option>';
                        ward.disabled = true;
                    }
                };

                // Load provinces.
                const loadProvinces = async () => {
                    provinces = await fetchJson(endpoint + '/provinces');

                    provinceSearch.disabled = false;
                };

                // Load districts according to province.
                const loadDistricts = async (id = '') => {
                    const url = new URL(
                        endpoint + '/districts',
                        window.location.origin
                    );

                    if (id) {
                        url.searchParams.set('province_id', id);
                    }

                    districts = await fetchJson(url);
                    districtSearch.disabled = false;
                };

                // Load municipalities according to district/province.
                const loadMunicipalities = async (dId = '', pId = '') => {
                    const url = new URL(
                        endpoint + '/municipalities',
                        window.location.origin
                    );

                    if (dId) {
                        url.searchParams.set('district_id', dId);
                    }

                    if (pId) {
                        url.searchParams.set('province_id', pId);
                    }

                    municipalities = await fetchJson(url);
                    municipalitySearch.disabled = false;
                };

                // Province dropdown.
                const provinceDropdown = createSearchableDropdown(
                    provinceSearch,
                    provinceResults,
                    () => provinces,
                    'सबै प्रदेश',
                    async (item, typing = false) => {
                        if (typing) {
                            provinceId = '';
                            resetDistrict();
                            return;
                        }

                        provinceId = item ? item.id : '';

                        resetDistrict();

                        await loadDistricts(provinceId);
                        districtDropdown.render();
                    }
                );

                // District dropdown.
                const districtDropdown = createSearchableDropdown(
                    districtSearch,
                    districtResults,
                    () => districts,
                    'सबै जिल्ला',
                    async (item, typing = false) => {
                        if (typing) {
                            districtId = '';
                            resetMunicipality();
                            return;
                        }

                        districtId = item ? item.id : '';

                        resetMunicipality();

                        await loadMunicipalities(districtId, provinceId);
                        municipalityDropdown.render();
                    }
                );

                // Municipality dropdown.
                const municipalityDropdown = createSearchableDropdown(
                    municipalitySearch,
                    municipalityResults,
                    () => municipalities,
                    'पालिका',
                    async (item, typing = false) => {
                            municipalityValue.value = item ? item.id : '';

                            if (typing) {
                                if (ward) {
                                    ward.innerHTML = '<option value="">वडा छान्नुहोस्</option>';
                                    ward.disabled = true;
                                }
                                return;
                            }

                            if (ward) {
                                await loadWards(item ? item.id : '');
                            }
                        },
                        true
                );

                // Load wards for selected municipality.
                const loadWards = async (municipalityId, selectedValue = '') => {
                    if (!ward) return;

                    ward.innerHTML = '<option value="">वडा छान्नुहोस्</option>';
                    ward.disabled = true;

                    if (!municipalityId) return;

                    const item = await fetchJson(
                        endpoint + '/municipalities/' + encodeURIComponent(municipalityId)
                    );

                    const count = Number(item.total_ward_number);

                    if (!Number.isInteger(count) || count < 1) return;

                    for (let i = 1; i <= count; i++) {
                        const option = document.createElement('option');

                        option.value = i;
                        option.textContent = 'वडा ' + i;

                        if (String(i) === String(selectedValue)) {
                            option.selected = true;
                        }

                        ward.appendChild(option);
                    }

                    ward.disabled = false;
                };

                // Initialize.
                try {
                    await loadProvinces();
                    provinceDropdown.render();

                    if (selected) {
                        const item = await fetchJson(
                            endpoint + '/municipalities/' + encodeURIComponent(selected)
                        );

                        provinceId = item.district.province_id;
                        districtId = item.district_id;

                        const provinceItem = provinces.find(
                            p => String(p.id) === String(provinceId)
                        );

                        if (provinceItem) {
                            provinceSearch.value = provinceItem.name;
                        }

                        await loadDistricts(provinceId);

                        const districtItem = districts.find(
                            d => String(d.id) === String(districtId)
                        );

                        if (districtItem) {
                            districtSearch.value = districtItem.name;
                        }

                        await loadMunicipalities(districtId, provinceId);

                        const municipalityItem = municipalities.find(
                            m => String(m.id) === String(selected)
                        );

                        if (municipalityItem) {
                            municipalitySearch.value = municipalityItem.name;
                        }

                        municipalityValue.value = selected;

                        if (ward) {
                            await loadWards(selected, selectedWard);
                        }
                    } else {
                        await loadDistricts();
                        await loadMunicipalities();
                    }

                } catch (error) {
                    console.error('Nepal Address Picker:', error);
                }
            };

            const boot = () => {
                document.querySelectorAll('.nepal-address-picker').forEach(init);
            };

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', boot);
            } else {
                boot();
            }

        })
        ();
    </script>
@endonce

<style>
    /* Main address picker */
    .nepal-address-picker {
        display: grid !important;
        grid-template-columns: repeat({{ $columns }}, minmax(0, 1fr)) !important;
        gap: 16px;
        width: 100%;
        max-width: 100%;
        box-sizing: border-box;
    }

    .nepal-address-field {
        display: flex;
        flex-direction: column;
        gap: 6px;
        min-width: 0;
        width: 100%;
        box-sizing: border-box;
    }

    .nepal-address-field label {
        font-size: 14px;
        font-weight: 600;
        color: #374151;
    }

    .na-search-container {
        position: relative;
        width: 100%;
        min-width: 0;
    }

    .na-search,
    .na-ward {
        display: block;
        width: 100%;
        min-width: 0;
        height: 42px;
        padding: 8px 12px;
        border: 1px solid #d1d5db;
        border-radius: 6px;
        background: #fff;
        color: #111827;
        font-size: 14px;
        box-sizing: border-box;
    }

    .na-search {
        padding-right: 38px;
    }

    .na-search:focus {
        border-color: #2563eb;
        outline: none;
        box-shadow: 0 0 0 2px rgba(37, 99, 235, .12);
    }

    .na-search:disabled,
    .na-ward:disabled {
        background: #f3f4f6;
        cursor: not-allowed;
    }

    .na-search-icon {
        position: absolute;
        right: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: #6b7280;
        pointer-events: none;
    }

    .na-results {
        display: none;
        position: absolute;
        top: calc(100% + 4px);
        left: 0;
        right: 0;
        z-index: 9999;
        max-height: 220px;
        overflow-y: auto;
        background: #fff;
        border: 1px solid #d1d5db;
        border-radius: 6px;
        box-shadow: 0 6px 18px rgba(0, 0, 0, .12);
    }

    .na-results.active {
        display: block;
    }

    .na-result-item {
        display: block;
        width: 100%;
        padding: 10px 12px;
        border: 0;
        border-bottom: 1px solid #f3f4f6;
        background: #fff;
        color: #374151;
        text-align: left;
        font-size: 14px;
        cursor: pointer;
    }

    .na-result-item:hover {
        background: #eff6ff;
        color: #1d4ed8;
    }

    .na-all-option {
        font-weight: 600;
        background: #f9fafb;
    }

    .na-no-results {
        padding: 12px;
        color: #9ca3af;
        font-size: 14px;
        text-align: center;
    }

    /* Tablet: 2 columns */
    @media screen and (min-width: 768px) and (max-width: 1199px) {
        .nepal-address-picker {
            grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
        }
    }

    /* Mobile: FORCE 1 column */
    @media screen and (max-width: 767px) {

        .nepal-address-picker,
        div.nepal-address-picker {
            display: grid !important;
            grid-template-columns: 1fr !important;
            grid-auto-flow: row !important;
            width: 100% !important;
            gap: 14px !important;
        }

        .nepal-address-picker>.nepal-address-field {
            display: flex !important;
            width: 100% !important;
            max-width: 100% !important;
            grid-column: 1 / -1 !important;
        }

        .nepal-address-picker .na-search-container,
        .nepal-address-picker .na-search,
        .nepal-address-picker .na-ward {
            width: 100% !important;
            max-width: 100% !important;
        }

        .nepal-address-picker .na-search,
        .nepal-address-picker .na-ward {
            height: 44px;
            font-size: 16px;
        }
    }
</style>
