<?php

namespace Paradox\NepalAddress\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class AddressPicker extends Component
{
    public function __construct(
        public string $name = 'municipality_id',
        public ?string $wardName = 'ward_number',
        public int|string|null $selected = null,
        public int|string|null $selectedWard = null,
        public bool $showWard = true,
        public string $provinceLabel = 'प्रदेश',
        public string $districtLabel = 'जिल्ला',
        public string $municipalityLabel = 'पालिका',
        public string $wardLabel = 'वडा नं.',
        public string $placeholder = 'पालिका छान्नुहोस्',
        public int $columns = 3,
    ) {
        if ($this->showWard) {
            $this->columns = 4 ?: 3;
        }
    }


    public function render(): View
    {
        return view('nepal-address::components.address-picker', [
            'name' => $this->name,
            'wardName' => $this->wardName,
            'selected' => $this->selected,
            'selectedWard' => $this->selectedWard,
            'showWard' => $this->showWard,
            'provinceLabel' => $this->provinceLabel,
            'districtLabel' => $this->districtLabel,
            'municipalityLabel' => $this->municipalityLabel,
            'wardLabel' => $this->wardLabel,
            'placeholder' => $this->placeholder,
            'columns' => $this->columns,
        ]);
    }
}
