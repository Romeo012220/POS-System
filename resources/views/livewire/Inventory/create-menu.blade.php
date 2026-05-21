<div class="p-6 space-y-6 font-sans antialiased text-sm text-gray-800">

    <!-- HEADER -->
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-xl font-semibold tracking-tight text-gray-900">Create Menu</h2>
            <p class="text-gray-500 text-sm">Build menu using ingredients</p>
        </div>

        <button wire:click="openIngredientModal"
            class="inline-flex items-center justify-center gap-2 rounded-xl bg-red-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-red-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-red-500/40">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m7-7H5" />
            </svg>
            Create Menu
        </button>
    </div>

    <!-- MENU LIST -->
    <div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-200 space-y-3">

        <!-- SEARCH MENU FILTER -->
<div class="mb-3">

    <input type="text"
        wire:model.live.debounce.300ms="menuSearch"
        placeholder="Search menu name..."
        class="w-full md:w-1/2 rounded-xl border border-gray-200 bg-white p-2.5 text-sm outline-none transition focus:border-red-300 focus:ring-2 focus:ring-red-500/30">

</div>

 <!-- HEADER LABEL -->
<div class="hidden md:grid grid-cols-3 px-2 py-2 text-[11px] font-semibold text-gray-500 uppercase tracking-wider border-b border-gray-100 bg-gray-50 rounded-xl">

    <div>Item Name</div>

    <div class="text-center">Used Ingredients</div>

    <div class="text-right">Actions</div>

</div>

        @forelse($menus as $menu)
            <div class="flex justify-between items-center border-b border-gray-100 py-3 px-2 rounded-xl hover:bg-gray-50 transition">

             <div>
    <div class="flex items-center gap-3">
        <button type="button" wire:click="viewMenuIngredients({{ $menu->id }})"
            class="h-10 w-10 rounded-xl border border-gray-200 bg-gray-50 overflow-hidden flex items-center justify-center shrink-0 hover:border-gray-300 transition"
            aria-label="View menu">
            @if(!empty($menu->image_path))
                <img src="{{ asset('storage/' . $menu->image_path) }}" alt="{{ $menu->name }}" class="h-full w-full object-cover">
            @else
                <svg class="h-5 w-5 text-gray-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h10" />
                </svg>
            @endif
        </button>

        <div class="min-w-0">
            <p class="font-semibold text-gray-900 cursor-pointer hover:text-red-700 truncate"
                wire:click="viewMenuIngredients({{ $menu->id }})">
                {{ $menu->name }}
            </p>

            <p class="text-sm text-gray-500">
                ₱ {{ number_format($menu->price, 2) }}
            </p>
        </div>
    </div>
</div>

                <div class="text-[13px] text-gray-600 font-medium">
                    {{ $menu->ingredients->count() }} ingredients
                </div>


                  <button wire:click="editMenu({{ $menu->id }})"
            class="inline-flex items-center gap-2 text-[13px] font-semibold text-blue-600 hover:text-blue-800 transition focus:outline-none focus-visible:ring-2 focus-visible:ring-red-500/30 rounded-lg px-2 py-1">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 20h9" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4 12.5-12.5z" />
            </svg>
            Edit
        </button>

            </div>
        @empty
            <p class="text-gray-500 text-sm">No menus created yet.</p>
        @endforelse


        <!-- PAGINATION -->
<div class="p-4 flex items-center justify-between border-t border-gray-100">

    <!-- LEFT: PAGE INFO -->
    <div class="text-[13px] text-gray-500">
        Page {{ $menus->currentPage() }} of {{ $menus->lastPage() }}
    </div>

    <!-- RIGHT: PREV / NEXT -->
    <div class="flex gap-2">

        @if ($menus->onFirstPage())
            <span class="px-3 py-1.5 text-[13px] font-medium text-gray-400 bg-gray-100 rounded-xl cursor-not-allowed">
                Prev
            </span>
        @else
            <button wire:click="previousPage"
                class="px-3 py-1.5 text-[13px] font-medium border border-gray-200 rounded-xl hover:bg-gray-50 transition focus:outline-none focus-visible:ring-2 focus-visible:ring-red-500/30">
                Prev
            </button>
        @endif

        @if ($menus->hasMorePages())
            <button wire:click="nextPage"
                class="px-3 py-1.5 text-[13px] font-medium border border-gray-200 rounded-xl hover:bg-gray-50 transition focus:outline-none focus-visible:ring-2 focus-visible:ring-red-500/30">
                Next
            </button>
        @else
            <span class="px-3 py-1.5 text-[13px] font-medium text-gray-400 bg-gray-100 rounded-xl cursor-not-allowed">
                Next
            </span>
        @endif

    </div>

</div>
    </div>


    <!-- ADD MENU MODAL -->
@if($showMenuModal)
<div class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center">

    <div class="bg-white w-full max-w-lg mx-4 max-h-[90vh] overflow-y-auto p-6 rounded-2xl shadow-lg space-y-5 border border-gray-200">

        <!-- TITLE -->
        <h2 class="text-lg font-semibold tracking-tight text-gray-900">Create Menu</h2>

        <!-- MENU DETAILS -->
        <input type="text"
            wire:model="name"
            placeholder="Menu Name"
            class="w-full rounded-xl border border-gray-200 bg-white p-3 text-sm outline-none transition focus:border-red-300 focus:ring-2 focus:ring-red-500/30">

        <input type="number"
            wire:model="price"
            placeholder="Price"
            class="w-full rounded-xl border border-gray-200 bg-white p-3 text-sm outline-none transition focus:border-red-300 focus:ring-2 focus:ring-red-500/30">

        <!-- MENU IMAGE -->
        <div class="space-y-2">
            <div class="flex items-center justify-between">
                <label class="text-xs font-semibold uppercase tracking-wider text-gray-500">
                    Menu photo
                </label>
                <span class="text-xs text-gray-400">PNG/JPG up to 2MB</span>
            </div>

            <div class="flex items-start gap-3">
                <div class="h-20 w-20 rounded-2xl border border-gray-200 bg-gray-50 overflow-hidden flex items-center justify-center shrink-0">
                    @if($photo)
                        <img src="{{ $photo->temporaryUrl() }}" alt="Menu photo preview" class="h-full w-full object-cover">
                    @elseif($existingImagePath)
                        <img src="{{ asset('storage/' . $existingImagePath) }}" alt="Menu photo" class="h-full w-full object-cover">
                    @else
                        <svg class="h-8 w-8 text-gray-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4-4a3 3 0 0 1 4 0l4 4" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14 14l1-1a3 3 0 0 1 4 0l1 1" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2 20a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v14z" />
                        </svg>
                    @endif
                </div>

                <div class="flex-1 space-y-2">
                    <input type="file"
                        wire:model="photo"
                        accept="image/*"
                        class="block w-full text-sm text-gray-600 file:mr-3 file:rounded-xl file:border-0 file:bg-gray-100 file:px-3 file:py-2 file:text-sm file:font-semibold file:text-gray-700 hover:file:bg-gray-200">

                    @error('photo')
                        <p class="text-xs text-red-600">{{ $message }}</p>
                    @enderror

                    <p class="text-xs text-gray-500">
                        This will be shown for the menu item (optional).
                    </p>
                </div>
            </div>
        </div>

        <!-- INGREDIENT HEADER -->
        <div class="flex justify-between items-center pt-2">
            <h3 class="font-semibold text-gray-900">Ingredients</h3>

            <button type="button"
                wire:click="addIngredientRow"
                class="inline-flex items-center gap-2 rounded-xl bg-red-600 px-3 py-1.5 text-sm font-semibold text-white shadow-sm transition hover:bg-red-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-red-500/40">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m7-7H5" />
                </svg>
                 Add Ingredient
            </button>
        </div>

       <!-- INGREDIENT ROWS -->
@foreach($ingredientRows as $index => $row)

    <div class="border border-gray-200 rounded-2xl p-3 relative bg-gray-50/40">

        <!-- ❌ REMOVE BUTTON -->
        <button type="button"
            wire:click="removeIngredientRow({{ $index }})"
            class="absolute top-2 right-2 text-red-500 hover:text-red-700 text-lg font-bold">
            ×
        </button>

        <div class="flex items-center gap-2 pr-6">

            <!-- SELECT INGREDIENT -->
            <select wire:model="ingredientRows.{{ $index }}.ingredient_id"
                class="w-full rounded-xl border border-gray-200 bg-white p-2.5 pr-10 text-sm outline-none transition focus:border-red-300 focus:ring-2 focus:ring-red-500/30">

                <option value="">Select Ingredient</option>

                @foreach($ingredients as $ingredient)
                    <option value="{{ $ingredient->id }}">
                        {{ $ingredient->name }}
                    </option>
                @endforeach

            </select>

            <!-- AMOUNT -->
            <input type="number"
                step="0.01"
                wire:model="ingredientRows.{{ $index }}.amount"
                placeholder="Amount"
                class="w-28 rounded-xl border border-gray-200 bg-white p-2.5 text-sm outline-none transition focus:border-red-300 focus:ring-2 focus:ring-red-500/30">

            <!-- UNIT -->
            <select wire:model="ingredientRows.{{ $index }}.unit"
                class="rounded-xl border border-gray-200 bg-white p-2.5 pr-10 text-sm outline-none transition focus:border-red-300 focus:ring-2 focus:ring-red-500/30">

                <option value="grams">g</option>
                <option value="kg">kg</option>
                <option value="ml">ml</option>
                <option value="pcs">pcs</option>

            </select>

        </div>

    </div>

@endforeach

        <!-- ACTIONS -->
        <div class="flex justify-end gap-2 pt-3">

            <button wire:click="closeIngredientModal"
                class="px-4 py-2 rounded-xl bg-white border border-gray-200 text-gray-700 font-medium hover:bg-gray-50 transition focus:outline-none focus-visible:ring-2 focus-visible:ring-red-500/30">
                Cancel
            </button>

            <button wire:click="saveMenu"
                class="px-4 py-2 rounded-xl bg-red-600 hover:bg-red-700 text-white font-semibold shadow-sm transition focus:outline-none focus-visible:ring-2 focus-visible:ring-red-500/40">
                Save Menu
            </button>

        </div>



    </div>

</div>
@endif


<!-- VIEW SAVE MENU MODAL -->
@if($showViewModal)
<div class="fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-center justify-center p-4">

    <div class="bg-white w-full max-w-md rounded-2xl shadow-lg border border-gray-200 overflow-hidden">

        <!-- HEADER -->
        <div class="px-6 py-5 bg-gradient-to-b from-white to-gray-50/60 border-b border-gray-100">
            <div class="flex items-start justify-between gap-4">
                <div class="min-w-0">
                    <div class="flex items-center gap-3">
                        <div class="h-10 w-10 rounded-xl border border-gray-200 bg-gray-50 overflow-hidden flex items-center justify-center shadow-sm shrink-0">
                            @if(!empty($selectedMenu?->image_path))
                                <img src="{{ asset('storage/' . $selectedMenu->image_path) }}" alt="{{ $selectedMenu?->name }}" class="h-full w-full object-cover">
                            @else
                                <div class="h-full w-full bg-red-600 text-white flex items-center justify-center">
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h10" />
                                    </svg>
                                </div>
                            @endif
                        </div>
                        <div class="min-w-0">
                            <h2 class="text-lg font-semibold tracking-tight text-gray-900 truncate">
                                {{ $selectedMenu?->name }}
                            </h2>
                            <p class="text-sm text-gray-600">
                                ₱ {{ number_format($selectedMenu?->price, 2) }}
                            </p>
                        </div>
                    </div>
                </div>

                <button wire:click="closeViewModal"
                    class="inline-flex h-10 w-10 items-center justify-center rounded-xl text-gray-500 hover:text-gray-700 hover:bg-white/70 transition focus:outline-none focus-visible:ring-2 focus-visible:ring-red-500/30"
                    aria-label="Close">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>

        <!-- BODY -->
        <div class="px-6 py-5 space-y-3">
            <div class="flex items-center justify-between">
                <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">
                    Ingredients used
                </p>
                <p class="text-xs font-semibold text-gray-600">
                    {{ ($selectedMenu?->ingredients?->count()) ?? 0 }} items
                </p>
            </div>

            <!-- INGREDIENT LIST -->
            <div class="max-h-72 overflow-y-auto pr-1 space-y-2">

                @forelse($selectedMenu?->ingredients ?? [] as $ingredient)
                    <div class="flex items-center justify-between gap-3 rounded-xl border border-gray-200 bg-white px-3 py-2.5">

                        <!-- NAME -->
                        <span class="font-medium text-gray-900 truncate">
                            {{ $ingredient->name }}
                        </span>

                        <!-- QUANTITY + UNIT -->
                        <span class="shrink-0 inline-flex items-center rounded-full bg-gray-100 px-2 py-1 text-xs font-semibold text-gray-700">
                            {{ number_format($ingredient->pivot->quantity, 0) }} {{ $ingredient->pivot->unit }}
                        </span>

                    </div>
                @empty
                    <div class="rounded-2xl border border-dashed border-gray-200 bg-gray-50 px-4 py-6 text-center">
                        <p class="text-sm font-medium text-gray-700">No ingredients found</p>
                        <p class="text-xs text-gray-500 mt-1">Add ingredients to this menu to see them here.</p>
                    </div>
                @endforelse

            </div>
        </div>

        <!-- FOOTER -->
        <div class="px-6 py-4 border-t border-gray-100 bg-white flex items-center justify-end gap-2">
            <button wire:click="closeViewModal"
                class="px-4 py-2 rounded-xl bg-white border border-gray-200 text-gray-700 font-medium hover:bg-gray-50 transition focus:outline-none focus-visible:ring-2 focus-visible:ring-red-500/30">
                Done
            </button>
        </div>

    </div>

</div>
@endif

</div>