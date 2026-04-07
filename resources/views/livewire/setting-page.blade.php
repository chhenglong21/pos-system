<div>
    <div class="p-6">
        <x-page-title title="Settings" description="Manage your system setting" />
        
        @if (session()->has('success'))
            <div class="bg-green-200 px-4 py-2 rounded-lg mb-4 text-green-800 font-medium text-sm">
               {{ session('success') }}
            </div>
        @endif
        <div class="flex max-md:flex-col gap-6 w-full">           
            <div class="bg-gray-50 rounded-xl w-full p-4">
                <div class="flex gap-8 items-center">
                    <div>
                        Exchange Rate
                    </div>
                    <div>
                        <input wire:model.live.blur="exchange_rate" type="number" class="block w-full p-3 bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-lg focus:ring-brand focus:border-brand placeholder:text-body">
                    </div>
                </div>

                <div class="flex gap-8 mt-3 items-center">
                    <div>
                         Discount rate
                    </div>
                    <div>
                        <input wire:model.live.blur="discount" type="number" class="block w-full p-3 bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-lg focus:ring-brand focus:border-brand placeholder:text-body">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
