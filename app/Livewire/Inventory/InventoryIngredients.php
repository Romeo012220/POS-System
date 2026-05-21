<?php

namespace App\Livewire\Inventory;

use Livewire\Component;
use App\Models\Ingredient;
use Livewire\WithPagination;

class InventoryIngredients extends Component
{

 use WithPagination;
    // ================= FIELDS =================
    protected $paginationTheme = 'tailwind';
    public $name;
    public $unit = 'grams';
    public $stock;
       public $purchase_date;
    public $expiration_date;
    public $search = '';
    public $statusFilter = '';

    public $showIngredientModal = false;
    public $unit_quantity = 1;
    public $unitLabels = [
    'grams' => 'Grams',
    'kg' => 'Kilogram',
    'ml' => 'Milliliter',
    'pcs' => 'Pieces',
];





  // ================= View Save Ingredient =================
public function openIngredientView($id)
{
    $this->selectedIngredient = Ingredient::find($id);
    $this->showIngredientModal = true;
}

    // ================= SAVE =================
   public function saveIngredient()
{
   $this->validate(
    [
        'name' => 'required|string|max:255',
        'unit' => 'required',
        'unit_quantity' => 'required|numeric|min:1',
        'stock' => 'required|numeric|min:1',
        'purchase_date' => 'required|date',
        'expiration_date' => 'required|date|after_or_equal:purchase_date',
    ],
    [
        'purchase_date.required' => 'Batch Date is required.',
        'expiration_date.required' => 'Expiration Date is required.',
        'expiration_date.after_or_equal' => 'Expiration Date must be after or equal to Batch Date.',
    ]
);

    Ingredient::create([
        'name' => $this->name,
        'unit' => $this->unit,
        'stock' => $this->stock,
         'unit_quantity' => $this->unit_quantity, 
        'purchase_date' => $this->purchase_date,
        'expiration_date' => $this->expiration_date,
    ]);

    $this->reset([
        'name',
        'unit',
        'unit_quantity',
        'stock',
        'purchase_date',
        'expiration_date'
    ]);

    $this->showIngredientModal = false;
}

    public function openIngredientModal()
    {
        $this->reset(['name', 'stock', 'purchase_date', 'expiration_date', 'unit_quantity']);
        $this->unit = 'grams';
        $this->showIngredientModal = true;
    }

    public function closeIngredientModal()
    {
        $this->showIngredientModal = false;
    }

    public function render()
{
    $today = now();

    $query = Ingredient::query()

        ->when($this->search, function ($query) {
            $query->where('name', 'like', '%' . $this->search . '%');
        })

        ->latest();

    $ingredients = $query->paginate(5);

    $ingredients->getCollection()->transform(function ($item) use ($today) {

        $expiry = $item->expiration_date
            ? \Carbon\Carbon::parse($item->expiration_date)
            : null;

        $status = 'Good';

        if ($expiry) {
            if ($expiry->isPast()) {
                $status = 'Expired';
            } elseif ($expiry->diffInDays($today) <= 7) {
                $status = 'Expiring Soon';
            }
        }

        $item->computed_status = $status;

        return $item;
    });

    // STATUS FILTER (SAFE VERSION)
    if ($this->statusFilter) {
        $filtered = $ingredients->getCollection()->filter(function ($item) {
            return $item->computed_status === $this->statusFilter;
        });

        $ingredients->setCollection($filtered);
    }

    return view('livewire.inventory.inventory-ingredients', [
        'ingredients' => $ingredients
    ])->layout('layouts.app');
}

public function getTotalStockProperty()
{
    return (float) $this->stock * (float) $this->unit_quantity;
}


public function updatedSearch()
{
    $this->resetPage();
}

public function updatedStatusFilter()
{
    $this->resetPage();
}

}