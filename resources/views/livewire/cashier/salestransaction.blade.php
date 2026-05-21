<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 p-6">

    <!-- ================= MENU LIST ================= -->
    <div class="lg:col-span-2 grid grid-cols-2 md:grid-cols-3 gap-4">

        @foreach($menus as $menu)
            <div wire:click="selectMenu({{ $menu->id }})"
                class="bg-white rounded-2xl border border-gray-200 shadow-sm p-3 hover:shadow-md transition cursor-pointer">

                <!-- IMAGE -->
                <div class="h-32 w-full rounded-xl overflow-hidden bg-gray-100 mb-2">
                    @if($menu->image_path)
                        <img src="{{ asset('storage/' . $menu->image_path) }}"
                             class="h-full w-full object-cover">
                    @endif
                </div>

                <!-- NAME -->
                <p class="font-semibold text-gray-900 truncate">
                    {{ $menu->name }}
                </p>

                <!-- PRICE -->
                <p class="text-sm text-gray-600">
                    ₱ {{ number_format($menu->price, 2) }}
                </p>

            </div>
        @endforeach

    </div>
<!-- ================= CART ================= -->
<div class="bg-white rounded-2xl border border-gray-200 p-4 shadow-sm">

    <h2 class="font-semibold text-gray-900 mb-3">Order Summary</h2>

    <div class="space-y-3 max-h-96 overflow-y-auto">

        @forelse($cart as $key => $item)

            @php
                $addonTotal = collect($item['addons'] ?? [])->sum('price');
                $unitPrice = $item['base_price'] + $addonTotal;
                $subtotal = $unitPrice * $item['qty'];
            @endphp

            <div wire:key="cart-item-{{ $key }}" class="border-b pb-2">

                <div class="flex justify-between items-start">

                    <!-- LEFT SIDE -->
                    <div>

                        <!-- NAME -->
                        <p class="font-medium text-sm">
                            {{ $item['name'] }}
                        </p>

                        <!-- BASE PRICE -->
                        <p class="text-xs text-gray-500">
                            Base: ₱{{ number_format($item['base_price'], 2) }}
                        </p>

                        <!-- ADD-ONS -->
                        @if(!empty($item['addons']))
                            <div class="text-xs text-gray-500 mt-1">
                                @foreach($item['addons'] as $addon)
                                    + {{ $addon['name'] }} (₱{{ number_format($addon['price'], 2) }})<br>
                                @endforeach
                            </div>
                        @endif

                        <!-- UNIT PRICE -->
                        <p class="text-xs text-gray-700 mt-1 font-semibold">
                            ₱{{ number_format($unitPrice, 2) }} × {{ $item['qty'] }}
                        </p>

                        <!-- SUBTOTAL -->
                        <p class="text-[11px] text-gray-400">
                            Subtotal: ₱{{ number_format($subtotal, 2) }}
                        </p>

                    </div>

                    <!-- CONTROLS -->
                    <div class="flex items-center gap-2">

                        <button wire:click="decreaseQty('{{ $key }}')"
                            class="px-2 py-1 bg-gray-100 rounded">-</button>

                        <span class="text-sm font-semibold">
                            {{ $item['qty'] }}
                        </span>

                        <button wire:click="increaseQty('{{ $key }}')"
                            class="px-2 py-1 bg-gray-100 rounded">+</button>

                        <button wire:click="removeItem('{{ $key }}')"
                            class="text-red-500 text-sm ml-2">
                            ✕
                        </button>

                    </div>

                </div>

            </div>

        @empty
            <p class="text-gray-500 text-sm">No items in cart</p>
        @endforelse

    </div>

    <!-- TOTAL -->
    <div class="mt-4 border-t pt-3 flex justify-between font-semibold">
        <span>Total</span>
        <span>₱ {{ number_format($this->total, 2) }}</span>
    </div>

    <!-- CHECKOUT -->
    <button
        class="w-full mt-4 bg-red-600 text-white py-2 rounded-xl font-semibold hover:bg-red-700">
        Checkout
    </button>

</div>


    @if($showMenuModal && $selectedMenu)
<div class="fixed inset-0 bg-black/50 flex items-center justify-center z-50">

    <div class="bg-white w-full max-w-md p-6 rounded-2xl space-y-4">

        <!-- IMAGE -->
        <div class="h-40 w-full rounded-xl overflow-hidden bg-gray-100">
            @if($selectedMenu->image_path)
                <img src="{{ asset('storage/' . $selectedMenu->image_path) }}"
                     class="w-full h-full object-cover">
            @endif
        </div>

        <!-- NAME + PRICE -->
        <div>
            <h2 class="text-lg font-semibold">{{ $selectedMenu->name }}</h2>
            <p class="text-gray-600">₱ {{ number_format($selectedMenu->price, 2) }}</p>
        </div>

        <!-- ADD ONS -->
        <div>
            <p class="font-semibold text-sm mb-2">Add-ons</p>

            @foreach($addOns as $addon)
                <label class="flex justify-between border p-2 rounded mb-2">
                    <div class="flex gap-2 items-center">
                        <input type="checkbox"
                            value="{{ $addon['id'] }}"
                       wire:model.live="selectedAddOns">
                        {{ $addon['name'] }}
                    </div>

                    <span>+₱{{ $addon['price'] }}</span>
                </label>
            @endforeach
        </div>


        <!-- TOTAL PREVIEW -->
<div class="border-t pt-3 flex justify-between items-center">
    <span class="font-semibold text-gray-700">Total</span>

    <span class="text-lg font-bold text-red-600">
        ₱ {{ number_format($this->modalTotal, 2) }}
    </span>
</div>

        <!-- ACTIONS -->
        <div class="flex justify-end gap-2">
            <button wire:click="$set('showMenuModal', false)"
                class="px-3 py-2 border rounded">
                Cancel
            </button>

            <button wire:click="confirmAddToCart"
                class="px-3 py-2 bg-red-600 text-white rounded">
                Add to Cart
            </button>
        </div>

    </div>
</div>
@endif

</div>