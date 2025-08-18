<?php

namespace App\Livewire\Admin\PriceOffers;

use App\Models\PriceOffer;
use Livewire\Component;

class DeletePriceOfferModal extends Component
{
    public $offer;
    public $show = false;

    public function mount(PriceOffer $offer)
    {
        $this->offer = $offer;
    }

    public function openModal()
    {
        $this->show = true;
    }

    public function closeModal()
    {
        $this->show = false;
    }

    public function delete()
    {
        $this->offer->delete();

        $this->dispatch('priceOfferDeleted');
        $this->dispatch('toast', 'تم حذف عرض السعر بنجاح', 'success');
        $this->closeModal();
    }

    public function render()
    {
        return view('livewire.admin.price-offers.delete-price-offer-modal');
    }
}
