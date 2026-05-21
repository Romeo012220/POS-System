<div class="space-y-6 font-sans antialiased text-sm text-gray-800">

    <!-- ================= HEADER ================= -->
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-xl font-semibold tracking-tight text-gray-900">Ingredient Inventory</h2>
            <p class="text-sm text-gray-500">Manage your raw ingredients and stock levels</p>
        </div>

        <button wire:click="openIngredientModal"
            class="inline-flex items-center justify-center gap-2 rounded-xl bg-red-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-red-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-red-500/40">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m7-7H5" />
            </svg>
            Add Ingredient
        </button>
    </div>

    <!-- ================= FILTERS ================= -->
<div class="rounded-2xl border bg-white p-4 shadow-sm flex flex-col md:flex-row md:items-center gap-3">

    <!-- SEARCH NAME -->
    <div class="w-full md:w-1/3 relative">

        <input type="text"
            wire:model.live="search"
            placeholder="Search ingredient..."
            class="w-full rounded-xl border border-gray-200 bg-white p-2.5 pr-10 text-sm outline-none transition focus:border-red-300 focus:ring-2 focus:ring-red-500/30">

        <!-- CLEAR SEARCH -->
        @if($search)
            <button wire:click="$set('search', '')"
                class="absolute right-2 top-2.5 text-gray-400 hover:text-red-600 text-lg">
                ✕
            </button>
        @endif

    </div>

   <!-- STATUS FILTER -->
<div class="w-full md:w-1/5 relative">

    <select wire:model.live="statusFilter"
        class="w-full rounded-xl border border-gray-200 bg-white p-2.5 pr-12 text-sm outline-none transition focus:border-red-300 focus:ring-2 focus:ring-red-500/30">

        <option value="">All Status</option>
        <option value="Good">Good</option>
        <option value="Expiring Soon">Expiring Soon</option>
        <option value="Expired">Expired</option>

    </select>

    <!-- CLEAR STATUS -->
    @if($statusFilter)
        <button wire:click="$set('statusFilter', '')"
            class="absolute right-7 top-1/2 -translate-y-1/2 text-gray-400 hover:text-red-600 text-sm">
            ✕
        </button>
    @endif

</div>
</div>

  <!-- ================= TABLE CARD ================= -->
<div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">

    <table class="w-full text-[13px] leading-5">

        <thead class="bg-gray-50 text-gray-600 uppercase text-[11px] font-semibold tracking-wider">
            <tr>
                <th class="text-left p-4">Name</th>
                <th class="text-left p-4">Unit</th>
                <th class="text-left p-4">Available Stock</th>
                <th class="text-left p-4">Batch Date</th>
                <th class="text-left p-4">Expiration Date</th>
                <th class="text-left p-4">Status</th>
            </tr>
        </thead>

        <tbody class="divide-y divide-gray-100">

@foreach($ingredients as $item)

    @php
        $status = $item->computed_status;

        $statusColor = 'bg-gray-100 text-gray-700';

        if ($status === 'Expired') {
            $statusColor = 'bg-red-50 text-red-600';
        } elseif ($status === 'Expiring Soon') {
            $statusColor = 'bg-yellow-50 text-yellow-600';
        }
    @endphp

    <tr class="transition hover:bg-gray-50">

        <!-- NAME -->
        <td class="p-4 font-medium text-gray-900">
            {{ $item->name }}
        </td>

        <!-- UNIT -->
        <td class="p-4 text-gray-600">
            <span class="inline-flex items-center rounded-full bg-blue-50 px-2 py-1 text-xs font-medium text-blue-700">
                {{ $unitLabels[$item->unit] ?? $item->unit }}
            </span>
        </td>

        <!-- STOCK -->
        <td class="p-4 font-medium text-gray-800">
            <div class="flex items-center gap-2">
                <span class="font-semibold">
                    {{ number_format($item->stock, 0) }} pcs
                </span>

                @if($item->unit !== 'pcs')
                    <span class="text-gray-500 text-xs">
                        ({{ number_format($item->stock * $item->unit_quantity) }} {{ $item->unit }})
                    </span>
                @endif
            </div>
        </td>

        <!-- BATCH DATE -->
        <td class="p-4 text-gray-600 text-[13px]">
            {{ $item->purchase_date ?? '-' }}
        </td>

        <!-- EXPIRATION -->
        <td class="p-4 text-gray-600 text-[13px]">
            {{ $item->expiration_date ?? '-' }}
        </td>

        <!-- STATUS -->
        <td class="p-4">
            <span class="inline-flex items-center rounded-full px-2 py-1 text-xs font-semibold {{ $statusColor }}">
                {{ $status }}
            </span>
        </td>

    </tr>

@endforeach



</tbody>

    </table>


     <!-- PAGINATION -->
<div class="p-4 flex items-center justify-between border-t border-gray-100">

    <!-- LEFT: PAGE INFO -->
    <div class="text-[13px] text-gray-500">
        Page {{ $ingredients->currentPage() }} of {{ $ingredients->lastPage() }}
    </div>

    <!-- RIGHT: CONTROLS -->
    <div class="flex items-center gap-2">

        <!-- PREVIOUS -->
        @if ($ingredients->onFirstPage())
            <span class="px-4 py-2 text-sm font-medium text-gray-400 bg-gray-100 rounded-xl cursor-not-allowed">
                Prev
            </span>
        @else
            <button wire:click="previousPage"
                class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-200 rounded-xl hover:bg-gray-50 transition focus:outline-none focus-visible:ring-2 focus-visible:ring-red-500/30">
                Prev
            </button>
        @endif

        <!-- NEXT -->
        @if ($ingredients->hasMorePages())
            <button wire:click="nextPage"
                class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-200 rounded-xl hover:bg-gray-50 transition focus:outline-none focus-visible:ring-2 focus-visible:ring-red-500/30">
                Next
            </button>
        @else
            <span class="px-4 py-2 text-sm font-medium text-gray-400 bg-gray-100 rounded-xl cursor-not-allowed">
                Next
            </span>
        @endif

    </div>

</div>
</div>





<!-- ================= MODAL ================= -->
@if($showIngredientModal)
<div class="fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-50 p-4">

   <div class="bg-white w-full max-w-md max-h-[90vh] overflow-y-auto rounded-2xl shadow-lg p-6 space-y-5 border border-gray-200">

        <!-- HEADER -->
        <div>
            <h2 class="text-lg font-semibold tracking-tight text-gray-900">Add Ingredient</h2>
            <p class="text-sm text-gray-500">Fill in ingredient details</p>
        </div>

        <!-- INPUTS -->
        <div class="space-y-4">

            <!-- NAME -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Ingredient Name
                </label>
                <input type="text"
                    wire:model.live="name"
                     required
                    placeholder="e.g. Flour, Cheese"
                    class="w-full rounded-xl border border-gray-200 bg-white p-3 text-sm outline-none transition focus:border-red-300 focus:ring-2 focus:ring-red-500/30">
                        @error('name')
        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
    @enderror
            </div>

           <!-- UNIT + QUANTITY (1 ROW) -->
<div>
    <label class="block text-sm font-medium text-gray-700 mb-1">
        Measurement Per Piece/Unit
    </label>


<!-- UNIT + QUANTITY (1 ROW) -->
<div>

    <div class="grid grid-cols-3 gap-2">

        <!-- QUANTITY -->
  <input type="number"
    wire:model.live="unit_quantity"
    placeholder="Qty per unit (e.g. 100)"
    onwheel="event.target.blur()"
    class="col-span-2 rounded-xl border border-gray-200 bg-white p-3 text-sm outline-none transition focus:border-red-300 focus:ring-2 focus:ring-red-500/30 disabled:bg-gray-100 disabled:cursor-not-allowed"
    {{ $unit === 'pcs' ? 'disabled' : '' }}
>

        <!-- UNIT -->
        <select wire:model.live="unit"
            class="col-span-1 rounded-xl border border-gray-200 bg-white p-3 text-sm outline-none transition focus:border-red-300 focus:ring-2 focus:ring-red-500/30">

            <option value="grams">Grams</option>
            <option value="kg">Kilograms (kg)</option>
            <option value="ml">Milliliters (ml)</option>
              <option value="pcs">Pieces</option>

        </select>

        

    </div>

    <!-- 👇 DYNAMIC LABEL -->
 @if($unit === 'pcs')
    <p class="text-xs text-gray-500 mt-1">
        1 piece
    </p>
@elseif($unit_quantity && $unit)
    <p class="text-xs text-gray-500 mt-1">
        {{ $unit_quantity }} {{ $unit }} per piece
    </p>
@endif

</div>


       <!-- STOCK -->
<div>
    <label class="block text-sm font-medium text-gray-700 mb-1 mt-3">
        Stock Quantity
    </label>

    <input type="number"
        wire:model.live="stock"
        required
        placeholder="e.g. 10, 50, 100"
        onwheel="this.blur()"
        class="w-full rounded-xl border border-gray-200 bg-white p-3 text-sm outline-none transition focus:border-red-300 focus:ring-2 focus:ring-red-500/30">

    @error('stock')
        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
    @enderror
</div>


         <!-- PURCHASE DATE -->
<div>
    <label class="block text-sm font-medium text-gray-700 mb-1">
        Batch Date
    </label>

    <input type="date"
        wire:model.live="purchase_date"
        required
        class="w-full rounded-xl border border-gray-200 bg-white p-3 text-sm outline-none transition focus:border-red-300 focus:ring-2 focus:ring-red-500/30">

    @error('purchase_date')
        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
    @enderror
</div>

<!-- EXPIRATION DATE -->
<div>
    <label class="block text-sm font-medium text-gray-700 mb-1">
        Expiration Date
    </label>

    <input type="date"
        wire:model.live="expiration_date"
        required
        class="w-full rounded-xl border border-gray-200 bg-white p-3 text-sm outline-none transition focus:border-red-300 focus:ring-2 focus:ring-red-500/30">

    @error('expiration_date')
        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
    @enderror
</div>

       <!-- ================= TOTAL COMPUTATION ================= -->
<div class="bg-gray-50 border border-gray-200 rounded-xl p-4 space-y-2">

    <label class="block text-sm font-semibold text-gray-700">
        Total Available Stock
    </label>

    <!-- TOTAL -->
    <div class="text-lg font-bold text-red-700">
    {{ $this->totalStock }} {{ $unit }}
    </div>

    <!-- BREAKDOWN -->
    <div class="text-xs text-gray-600 space-y-1">

        <p>
             Stock Quantity: <span class="font-semibold text-gray-900">{{ $stock ?? 0 }}</span>
        </p>

        <p>
             Measurement Per Unit: <span class="font-semibold text-gray-900">
                {{ $unit_quantity ?? 0 }} {{ $unit }}
            </span>
        </p>

        <p>
             Formula: {{ $stock ?? 0 }} × {{ $unit_quantity ?? 0 }} = 
            <span class="font-semibold text-gray-900">
             {{ $this->totalStock }} {{ $unit }}
            </span>
        </p>

    </div>

</div>

        <!-- ACTIONS -->
        <div class="flex justify-end gap-2 pt-2">

            <button wire:click="closeIngredientModal"
                class="px-4 py-2 rounded-xl bg-white border border-gray-200 text-gray-700 font-medium hover:bg-gray-50 transition focus:outline-none focus-visible:ring-2 focus-visible:ring-red-500/30">
                Cancel
            </button>

            <button wire:click="saveIngredient"
                class="px-4 py-2 rounded-xl bg-red-600 hover:bg-red-700 text-white font-semibold shadow-sm transition focus:outline-none focus-visible:ring-2 focus-visible:ring-red-500/40">
                Save Ingredient
            </button>

        </div>

    </div>
</div>
@endif
</div>