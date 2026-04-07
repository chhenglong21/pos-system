<div>
    <div class="p-6">
        <x-page-title title="Company" description="Manage your comapny" />

        @if (session()->has('success'))
        <div class="bg-green-200 px-4 py-2 rounded-lg mb-4 text-green-800 font-medium text-sm">
            {{ session('success') }}
        </div>
        @endif

        <form wire:submit="SaveData" action="">

            <div class="flex max-md:flex-col gap-6 w-full">
                <div class="bg-gray-50 rounded-xl w-full p-4">
                    <div class="flex gap-8 items-center">
                        <div>
                            Company Name
                        </div>
                        <div>
                            <input  wire:model="comp_name" type="text" class="block w-full p-3 bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-lg focus:ring-brand focus:border-brand placeholder:text-body">
                        </div>
                        <div>
                            Company Address
                        </div>
                        <div>
                            <input wire:model.="comp_address" type="text" class="block w-full p-3 bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-lg focus:ring-brand focus:border-brand placeholder:text-body">
                        </div>
                        <div>
                            Company Phone
                        </div>
                        <div>
                            <input wire:model="comp_phone" type="text" class="block w-full p-3 bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-lg focus:ring-brand focus:border-brand placeholder:text-body">
                        </div>

                        <div class="">
                        <button type="submit" class="btn-green">Save</button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
