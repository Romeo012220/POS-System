<?php

namespace App\Livewire\Inventory;

use Livewire\Component;
use App\Models\Menu;
use App\Models\Ingredient;
use Livewire\WithPagination;
use Livewire\WithFileUploads;


class CreateMenu extends Component
{
        use WithPagination;
        use WithFileUploads;
            protected $paginationTheme = 'tailwind';


    public $name;
    public $price;
    public $photo;
    public $existingImagePath;

    public $ingredients = [];
    public $ingredientRows = [];

    public $showMenuModal = false;
    public $showViewModal = false;
    public $selectedMenu;
    public $menuSearch = '';
    public $editMode = false;
    public $editingMenuId = null;

    // ================= MOUNT =================
    public function mount()
    {
        $this->ingredients = Ingredient::all();

        $this->ingredientRows = [
            [
                'ingredient_id' => null,
                'amount' => null,
                'unit' => 'grams'
            ]
        ];
    }

public function updatedMenuSearch()
{
    $this->resetPage();
}

    // ================= OPEN MODAL =================
    public function openIngredientModal()
    {
        $this->showMenuModal = true;
    }

    // ================= CLOSE MODAL =================
    public function closeIngredientModal()
    {
        $this->showMenuModal = false;

        $this->reset([
            'name',
            'price',
            'photo',
            'existingImagePath',
            'ingredientRows'
        ]);

        $this->ingredientRows = [
            [
                'ingredient_id' => null,
                'amount' => null,
                'unit' => 'grams'
            ]
        ];
    }

    // ================= ADD ROW =================
    public function addIngredientRow()
    {
        $this->ingredientRows[] = [
            'ingredient_id' => null,
            'amount' => null,
            'unit' => 'grams'
        ];
    }

    // ================= REMOVE ROW =================
    public function removeIngredientRow($index)
    {
        unset($this->ingredientRows[$index]);
        $this->ingredientRows = array_values($this->ingredientRows);
    }

    // ================= SAVE MENU =================
  public function saveMenu()
{
    // ================= SAFETY CHECK =================
    $hasValidIngredient = collect($this->ingredientRows)
        ->filter(fn ($row) =>
            !empty($row['ingredient_id']) &&
            !empty($row['amount'])
        )
        ->isNotEmpty();

    if (!$hasValidIngredient) {
        $this->addError('ingredientRows', 'Please add at least one ingredient.');
        return;
    }

    // ================= VALIDATION =================
    $this->validate([
        'name' => 'required|string|max:255',
        'price' => 'required|numeric|min:0',
        'photo' => 'nullable|image|max:2048',

        'ingredientRows' => 'required|array|min:1',
        'ingredientRows.*.ingredient_id' => 'required',
        'ingredientRows.*.amount' => 'required|numeric|min:0.01',
        'ingredientRows.*.unit' => 'required|string',
    ]);

    $menuImagePath = null;
    if ($this->photo) {
        $menuImagePath = $this->photo->store('menu-images', 'public');
    }

    // ================= CREATE OR UPDATE MENU =================
    $menuData = [
        'name' => $this->name,
        'price' => $this->price,
    ];

    if ($menuImagePath) {
        $menuData['image_path'] = $menuImagePath;
    }

    $menu = Menu::updateOrCreate(
        ['id' => $this->editingMenuId],
        $menuData
    );

    // ================= CLEAR OLD INGREDIENTS (IMPORTANT) =================
    $menu->ingredients()->detach();

    // ================= ATTACH NEW INGREDIENTS =================
    foreach ($this->ingredientRows as $row) {

        if (empty($row['ingredient_id']) || empty($row['amount'])) {
            continue;
        }

        $ingredient = Ingredient::find($row['ingredient_id']);
        if (!$ingredient) continue;

        $amountUsed = $row['amount'];
        $unit = $row['unit'];

        // ================= STOCK VALIDATION =================
        $totalAvailable = ($ingredient->stock ?? 0) * ($ingredient->unit_quantity ?? 0);

        if ($ingredient->unit === 'pcs') {
            $totalAvailable = $ingredient->stock;
        }

        if ($amountUsed > $totalAvailable) {
            $this->addError(
                'ingredientRows',
                "Not enough stock for {$ingredient->name}"
            );
            return;
        }

        // ================= SAVE PIVOT =================
        $menu->ingredients()->attach($ingredient->id, [
            'quantity' => $amountUsed,
            'unit' => $unit,
        ]);
    }

    session()->flash(
        'success',
        $this->editMode ? 'Menu updated successfully!' : 'Menu created successfully!'
    );

    $this->resetForm();
}
    // ================= VIEW MENU =================
    public function viewMenuIngredients($menuId)
    {
        $this->selectedMenu = Menu::with('ingredients')->find($menuId);
        $this->showViewModal = true;
    }

    public function closeViewModal()
    {
        $this->showViewModal = false;
        $this->selectedMenu = null;
    }

    // ================= RENDER =================
public function render()
{
    $menus = Menu::with('ingredients')
        ->when($this->menuSearch, function ($query) {
            $query->where('name', 'like', '%' . $this->menuSearch . '%');
        })
        ->latest()
        ->paginate(5); // 👈 5 PER PAGE

    return view('livewire.inventory.create-menu', [
        'menus' => $menus,
        'ingredients' => Ingredient::all()
    ])->layout('layouts.app');
}

public function editMenu($menuId)
{
    $menu = Menu::with('ingredients')->findOrFail($menuId);

    $this->editingMenuId = $menu->id;
    $this->name = $menu->name;
    $this->price = $menu->price;
    $this->existingImagePath = $menu->image_path;
    $this->photo = null;

    $this->ingredientRows = [];

    foreach ($menu->ingredients as $ingredient) {
        $this->ingredientRows[] = [
            'ingredient_id' => $ingredient->id,
            'amount' => $ingredient->pivot->quantity,
            'unit' => $ingredient->pivot->unit,
        ];
    }

    $this->editMode = true;
    $this->showMenuModal = true;
}

public function resetForm()
{
    $this->reset([
        'name',
        'price',
        'photo',
        'existingImagePath',
        'ingredientRows',
        'editingMenuId',
        'editMode',
        'showMenuModal',
    ]);

    $this->ingredientRows = [
        [
            'ingredient_id' => null,
            'amount' => null,
            'unit' => 'grams'
        ]
    ];
}

}