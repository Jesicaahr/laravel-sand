<div>
    {{-- It always seems impossible until it is done. - Nelson Mandela --}}
    <label class="inline-flex items-center">
        <input name="category" type="text" required>
    </label>
    <form wire:submit="createEvent" class="mt-4 space-y-4">
        <div class="flex items-center gap-4">
            <flux:input wire:model="title" :label="__('Title')" type="text" required autocomplete="title" />
        </div>
        <div class="flex items-center gap-4">
            <flux:input wire:model="slug" :label="__('Slug')" type="text" required />
        </div>
        <div class="flex items-center gap-4">
            <flux:input wire:model="description" :label="__('Description')" type="text" required
                autocomplete="description" />
        </div>
        <div class="flex items-center gap-4">
            <flux:input wire:model="starts_at" :label="__('Starts At')" type="date" required />
        </div>
        <div class="flex items-center gap-4">
            <flux:input wire:model="ends_at" :label="__('Ends At')" type="date" required />
        </div>
        <div class="flex items-center justify-end">
            <flux:button variant="primary" type="submit" class="w-full">{{ __('Create') }}</flux:button>
        </div>
    </form>

    @if (session()->has('success'))
        <div class="mt-4 p-4 bg-green-100 text-green-700 rounded">
            {{ session('success') }}
        </div>
    @endif

    @if (session()->has('error'))
        <div class="mt-4 p-4 bg-red-100 text-red-700 rounded">
            {{ session('error') }}
        </div>
    @endif
</div>
