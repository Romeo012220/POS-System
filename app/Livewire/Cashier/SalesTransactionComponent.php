<?php

namespace App\Livewire\Cashier;

use Livewire\Component;
use App\Models\Menu;

class SalesTransactionComponent extends Component
{
    public $menus = [];
    public $cart = [];

    public $showMenuModal = false;
    public $selectedMenu = null;
    public $selectedAddOns = [];
    public $addOns = [];

    public function mount()
    {
        $this->menus = Menu::all();
    }

    // ✅ OPEN MODAL INSTEAD OF DIRECT ADD
    public function selectMenu($menuId)
    {
        $this->selectedMenu = Menu::findOrFail($menuId);

        // TEMP STATIC ADD-ONS (later DB)
        $this->addOns = [
            ['id' => 1, 'name' => 'Extra Cheese', 'price' => 30],
            ['id' => 2, 'name' => 'Stuffed Crust', 'price' => 50],
            ['id' => 3, 'name' => 'Extra Sauce', 'price' => 20],
        ];

        $this->selectedAddOns = [];
        $this->showMenuModal = true;
    }

   public function confirmAddToCart()
{
    $menu = $this->selectedMenu;

    $selectedAddOns = collect($this->addOns)
        ->whereIn('id', $this->selectedAddOns)
        ->values();

    // unique key per combo
    $key = $menu->id . '-' . implode(',', $this->selectedAddOns);

    if (isset($this->cart[$key])) {
        $this->cart[$key]['qty']++;
    } else {
        $this->cart[$key] = [
            'id' => $menu->id,
            'name' => $menu->name,

            // ✅ ONLY BASE PRICE
            'base_price' => $menu->price,

            // ✅ ADDONS STORED SEPARATELY
            'addons' => $selectedAddOns->toArray(),

            'qty' => 1,
        ];
    }

    $this->showMenuModal = false;
}

    // 🔼
    public function increaseQty($key)
    {
        $this->cart[$key]['qty']++;
    }

    // 🔽
    public function decreaseQty($key)
    {
        if ($this->cart[$key]['qty'] > 1) {
            $this->cart[$key]['qty']--;
        } else {
            unset($this->cart[$key]);
        }
    }

  public function removeItem($key)
{
    if (isset($this->cart[$key])) {
        unset($this->cart[$key]);
        $this->cart = array_values($this->cart);
    }
}



public function getTotalProperty()
{
    return collect($this->cart)->sum(function ($item) {

        $addonTotal = collect($item['addons'] ?? [])->sum('price');

        $unitPrice = $item['base_price'] + $addonTotal;

        return $unitPrice * $item['qty'];
    });
}

    public function render()
    {
        return view('livewire.cashier.salestransaction');
    }


public function getModalTotalProperty()
{
    if (!$this->selectedMenu) {
        return 0;
    }

    $addonsTotal = collect($this->addOns)
        ->whereIn('id', $this->selectedAddOns)
        ->sum('price');

    return $this->selectedMenu->price + $addonsTotal;
}

public function updatedSelectedAddOns()
{
    // just forces re-render
}
}