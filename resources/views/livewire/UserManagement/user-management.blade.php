<div class="p-6 space-y-6 font-sans antialiased text-sm text-gray-800">

    <!-- HEADER -->
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-xl font-semibold tracking-tight text-gray-900">User Management</h1>
            <p class="text-gray-500 text-sm">Create and manage system users</p>
        </div>
    </div>

    <!-- SUCCESS MESSAGE -->
    @if (session()->has('success'))
        <div class="rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-red-800">
            {{ session('success') }}
        </div>
    @endif

    <!-- ERROR MESSAGE -->
    @if ($errors->any())
        <div class="rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-red-800">
            <ul class="text-sm space-y-1">
                @foreach ($errors->all() as $error)
                    <li>• {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif


    <!-- CREATE BUTTON -->
    <button type="button" wire:click.prevent="$set('showCreateUserModal', true)"
            class="inline-flex items-center justify-center gap-2 rounded-xl bg-red-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-red-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-red-500/40">
        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m7-7H5" />
        </svg>
        Create User
    </button>


    <!-- CREATE USER MODAL -->
    @if($showCreateUserModal)
    <div class="fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-50 p-4">

        <div class="bg-white w-full max-w-2xl rounded-2xl shadow-lg border border-gray-200 p-6 relative">

            <!-- CLOSE BUTTON -->
            <button wire:click="$set('showCreateUserModal', false)"
                    class="absolute top-3 right-3 inline-flex h-10 w-10 items-center justify-center rounded-xl text-gray-500 hover:text-gray-700 hover:bg-gray-50 transition focus:outline-none focus-visible:ring-2 focus-visible:ring-red-500/30"
                    aria-label="Close">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>

            <div class="mb-4">
                <h2 class="text-lg font-semibold tracking-tight text-gray-900">Create User</h2>
                <p class="text-sm text-gray-500">Fill in the user details below.</p>
            </div>

            <form wire:submit.prevent="saveUser" class="space-y-4">

                <div class="grid grid-cols-2 gap-4">

                    <!-- NAME -->
                    <div>
                        <label class="text-sm font-medium text-gray-700">Name</label>
                        <input type="text" wire:model.defer="name"
                               class="mt-1 w-full rounded-xl border border-gray-200 bg-white p-3 text-sm outline-none transition focus:border-red-300 focus:ring-2 focus:ring-red-500/30">
                        @error('name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <!-- EMAIL -->
                    <div>
                        <label class="text-sm font-medium text-gray-700">Email</label>
                        <input type="email" wire:model.defer="email"
                               class="mt-1 w-full rounded-xl border border-gray-200 bg-white p-3 text-sm outline-none transition focus:border-red-300 focus:ring-2 focus:ring-red-500/30">
                        @error('email') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <!-- PASSWORD -->
                    <div>
                        <label class="text-sm font-medium text-gray-700">Password</label>
                        <input type="password" wire:model.defer="password"
                               class="mt-1 w-full rounded-xl border border-gray-200 bg-white p-3 text-sm outline-none transition focus:border-red-300 focus:ring-2 focus:ring-red-500/30">
                        @error('password') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <!-- ROLE -->
                    <div>
                        <label class="text-sm font-medium text-gray-700">Role</label>

                        <select wire:model.defer="role"
                                class="mt-1 w-full rounded-xl border border-gray-200 bg-white p-3 pr-10 text-sm outline-none transition focus:border-red-300 focus:ring-2 focus:ring-red-500/30">
                            <option value="">Select Role</option>

                            @foreach (\App\Models\User::roleOptions() as $value => $label)
                                <option value="{{ $value }}">{{ $label }}</option>
                            @endforeach
                        </select>

                        @error('role') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <!-- BRANCH -->
                    <div>
                        <label class="text-sm font-medium text-gray-700">Branch</label>

                        <select wire:model.defer="branch_id"
                                class="mt-1 w-full rounded-xl border border-gray-200 bg-white p-3 pr-10 text-sm outline-none transition focus:border-red-300 focus:ring-2 focus:ring-red-500/30">

                            <option value="">Select Branch</option>

                            @foreach ($branches as $branch)
                                <option value="{{ $branch->id }}">
                                    {{ $branch->name }}
                                </option>
                            @endforeach

                        </select>

                        @error('branch_id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                </div>

                <!-- ACTION BUTTONS -->
                <div class="flex justify-end gap-2">

                    <button type="button"
                            wire:click="$set('showCreateUserModal', false)"
                            class="px-4 py-2 rounded-xl bg-white border border-gray-200 text-gray-700 font-medium hover:bg-gray-50 transition focus:outline-none focus-visible:ring-2 focus-visible:ring-red-500/30">
                        Cancel
                    </button>

                    <button type="submit"
                            wire:loading.attr="disabled"
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-red-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-red-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-red-500/40 disabled:opacity-60">

                        <span wire:loading.remove>Save</span>
                        <span wire:loading>Saving...</span>

                    </button>

                </div>

            </form>

        </div>
    </div>
    @endif


    <!-- USERS TABLE -->
    <div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-200">

        <div class="flex items-center justify-between gap-3 mb-4">
            <h2 class="font-semibold text-gray-900">User List</h2>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-[13px] leading-5">

         <thead class="bg-gray-50 text-gray-600 uppercase text-[11px] font-semibold tracking-wider">
    <tr>
        <th class="p-4 text-left">Name</th>
        <th class="p-4 text-left">Email</th>
        <th class="p-4 text-left">Role</th>
        <th class="p-4 text-left">Branch</th>
        <th class="p-4 text-left">Status</th>
        <th class="p-4 text-left">Action</th>
    </tr>
</thead>

<tbody class="divide-y divide-gray-100">
@foreach ($users as $user)
<tr wire:key="user-{{ $user->id }}" class="hover:bg-gray-50 transition">
    <td class="p-4 font-medium text-gray-900">{{ $user->name }}</td>
    <td class="p-4 text-gray-600">{{ $user->email }}</td>
    <td class="p-4 text-gray-700 font-medium">{{ $user->getRoleLabel() }}</td>
    <td class="p-4 text-gray-600">{{ $user->branch->name ?? 'N/A' }}</td>

    <!-- STATUS -->
    <td class="p-4">
        @if($user->is_active)
            <span class="inline-flex items-center rounded-full bg-gray-100 px-2 py-1 text-xs font-semibold text-gray-700">Active</span>
        @else
            <span class="inline-flex items-center rounded-full bg-red-50 px-2 py-1 text-xs font-semibold text-red-700">Disabled</span>
        @endif
    </td>

    <!-- ACTION -->
    <td class="p-4">
        <button type="button" wire:click.prevent="editUser({{ $user->id }})"
                class="inline-flex items-center gap-2 text-[13px] font-semibold text-blue-600 hover:text-blue-800 transition focus:outline-none focus-visible:ring-2 focus-visible:ring-red-500/30 rounded-lg px-2 py-1">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 20h9" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4 12.5-12.5z" />
            </svg>
            Edit
        </button>
@if($user->is_active)
    <button type="button" wire:click.prevent="disableUser({{ $user->id }})"
            class="ml-2 inline-flex items-center gap-2 text-[13px] font-semibold text-red-600 hover:text-red-700 transition focus:outline-none focus-visible:ring-2 focus-visible:ring-red-500/30 rounded-lg px-2 py-1">
        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 1 1-18 0 9 9 0 0 1 18 0z" />
        </svg>
        Disable
    </button>
@else
    <button type="button" wire:click.prevent="disableUser({{ $user->id }})"
            class="ml-2 inline-flex items-center gap-2 text-[13px] font-semibold text-red-600 hover:text-red-700 transition focus:outline-none focus-visible:ring-2 focus-visible:ring-red-500/30 rounded-lg px-2 py-1">
        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 1 1-18 0 9 9 0 0 1 18 0z" />
        </svg>
        Enable
    </button>
@endif
    </td>
</tr>
@endforeach
</tbody>

            </table>
        </div>

    </div>

</div>