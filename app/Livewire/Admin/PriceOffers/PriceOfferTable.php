<?php

namespace App\Livewire\Admin\PriceOffers;

use App\Models\PriceOffer;
use Livewire\Component;
use Livewire\WithPagination;

class PriceOfferTable extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap';

    public $search = '';

    protected $listeners = [
        'priceOfferCreated' => '$refresh',
        'priceOfferUpdated' => '$refresh',
        'priceOfferDeleted' => '$refresh',
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $offers = PriceOffer::latest()
            ->where('offer_number', 'like', "%{$this->search}%")
            ->orWhere('client_name', 'like', "%{$this->search}%")
            ->paginate(10);

        return view('livewire.admin.price-offers.price-offer-table', [
            'offers' => $offers,
        ]);
    }
}
