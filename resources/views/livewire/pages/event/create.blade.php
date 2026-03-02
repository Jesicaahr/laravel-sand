<div class="flex flex-col bg-white text-zinc-900">
    {{-- Tampilan Default (Tanpa Banner) --}}
    <section class="bg-linear-to-b from-[#2B22A7]/10 to-white border-b border-zinc-100">
        <div class="mx-auto max-w-4xl px-6 py-16 text-center space-y-4">
            <flux:heading size="xl" class="text-blue-500 font-bold tracking-tight">
                JUDUL PRODUK
            </flux:heading>

            <flux:subheading class="max-w-2xl mx-auto text-zinc-600">
                LOREM IPSUM
            </flux:subheading>
        </div>
    </section>


    {{-- CONTENT --}}
    <main class="flex-1">
        <div class="mx-auto w-full max-w-4xl px-4 py-10 grid grid-cols-1 gap-10">

            {{-- LEFT --}}
            <div class="lg:col-span-2 space-y-10">

                <section class="rounded-2xl bg-white shadow-sm border border-zinc-100 overflow-hidden">
                    {{-- Header --}}
                    <div class="bg-zinc-100 px-6 py-4 border-b border-zinc-100">
                        <flux:heading size="lg">Customer Information</flux:heading>
                        <p class="text-sm text-zinc-500">Please complete the form</p>
                    </div>

                    <div class="p-6 md:p-8 space-y-6">
                        {{-- Form --}}
                        <form wire:submit="createEvent" class="space-y-4">
                            <div class="grid grid-cols-1 md:gap-8 gap-6">
                                {{-- Title --}}
                                <div class="mb-0">
                                    <flux:field>
                                        <flux:label required>Title</flux:label>
                                        <flux:input wire:model="title" :label="__('Title')" type="text" required
                                            autocomplete="title" />
                                        <flux:error name="title" />
                                    </flux:field>
                                </div>

                                {{-- Slug --}}
                                <div class="mb-0">
                                    <flux:field>
                                        <flux:label required>Slug</flux:label>
                                        <flux:input wire:model="slug" :label="__('Slug')" type="text" required />
                                        <flux:error name="slug" />
                                    </flux:field>
                                </div>

                                {{-- Description --}}
                                <div class="mb-0">
                                    <flux:field>
                                        <flux:label required>Description</flux:label>
                                        <flux:input wire:model="description" :label="__('Description')" type="text"
                                            required autocomplete="description" />
                                        <flux:error name="description" />
                                    </flux:field>
                                </div>

                                {{-- Starts At --}}
                                <div class="mb-0">
                                    <flux:field>
                                        <flux:label required>Starts At</flux:label>
                                        <flux:input wire:model="starts_at" :label="__('Starts At')" type="date"
                                            required />
                                        <flux:error name="starts_at" />
                                    </flux:field>
                                </div>

                                {{-- Ends At --}}
                                <div class="mb-0">
                                    <flux:field>
                                        <flux:label required>Ends At</flux:label>
                                        <flux:input wire:model="ends_at" :label="__('Ends At')" type="date"
                                            required />
                                        <flux:error name="ends_at" />
                                    </flux:field>
                                </div>

                                {{-- CTA --}}
                                <div class="flex items-center justify-end">
                                    <flux:button variant="primary" type="submit" class="w-full">{{ __('Create') }}
                                    </flux:button>
                                </div>
                            </div>
                        </form>

                        @if ($errors->any())
                            <div class="rounded-xl border border-red-300 bg-red-50 p-4 text-sm text-red-700">
                                <p class="font-medium">Data Incomplete</p>
                                <p class="mt-1">Fill in the form completely</p>
                            </div>
                        @endif
                    </div>
                </section>



                @if (session()->has('error'))
                    <div class="bg-red-500 text-white p-3 rounded-xl mt-4">
                        {{ session('error') }}
                    </div>
                @endif
            </div>
        </div>

    </main>
</div>
