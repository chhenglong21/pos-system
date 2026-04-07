<div class="p-6">
    <x-page-title title="SalePage" description="Manage and track your products" />

   {{-- @if (session()->has('success'))
            <div class="bg-green-200 px-4 py-2 flex justify-between rounded-lg mb-4 text-green-800 font-medium text-sm">
               {{ session('success') }}
               <a class="text-black underline flex gap-2" href="{{ route('receipt', $newTransactionId) }}">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 8.25H7.5a2.25 2.25 0 0 0-2.25 2.25v9a2.25 2.25 0 0 0 2.25 2.25h9a2.25 2.25 0 0 0 2.25-2.25v-9a2.25 2.25 0 0 0-2.25-2.25H15M9 12l3 3m0 0 3-3m-3 3V2.25" />
                </svg>Print Reciept</a>
            </div> --}}

    @if (session()->has('success'))
   <div class="fixed top-0 left-0 bg-black/30  w-full h-screen flex justify-center items-center">
        <div class=" bg-white rounded-lg p-6 w-[500px] ">            
            <div>
                <p class="flex justify-center rounded-lg mb-4 text-green-800 font-medium text-xl"> {{ session('success') }} </p>                
            </div>
            <div class="flex gap-2 justify-center">
                <a class="text-white flex gap-2 btn-blue" href="{{ route('receipt', $newTransactionId) }}">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 8.25H7.5a2.25 2.25 0 0 0-2.25 2.25v9a2.25 2.25 0 0 0 2.25 2.25h9a2.25 2.25 0 0 0 2.25-2.25v-9a2.25 2.25 0 0 0-2.25-2.25H15M9 12l3 3m0 0 3-3m-3 3V2.25" />
                </svg>Print Reciept</a>
                <button onclick="window.location.reload()" class="text-white flex gap-2 btn-red">Close</button>
            </div>
        </div>
    </div>
    @elseif(session()->has('error'))
              <div class="bg-red-200 px-4 py-2 rounded-lg mb-4 text-red-800 font-medium text-sm">
               {{ session('error') }}
            </div>
    @endif

    <div class="flex max-md:flex-col gap-6 w-full">
        <div class="bg-gray-50 rounded-xl w-full">

            <div class="bg-gray-50">
                <div class="container mx-auto p-4">
                    <!-- Search and Filters -->
                    <div class="bg-gray-50 p-4 mb-6">
                        <div class="flex flex-col md:flex-row gap-4">
                            <div class="flex-1 relative">
                                <input
                                type="text"
                                wire:model.live ="search"
                                placeholder="Search in products"
                                class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500"
                                >
                                <svg class="absolute left-3 top-3 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>

                                    @if ($search)
                                        <div class="bg-white h-100 overflow-y-auto p-4 w-full absolute rounded-xl mt-4 shadow-sm">
                                         @foreach ($products as $product)
                                            <div wire:click="selectProduct({{ $product->id }})" class="border-b p-4 cursor-pointer rounded-b-lg hover:bg-gray-50 border-gray-400 py-4">
                                                <div class="text-lg font-medium" >
                                                {{$product->name}}
                                                </div>

                                                <div class="flex gap-6 text-sm text-gray-500">
                                                <span>Barcode:{{$product->barcode}}</span> <span>Price: ${{number_format( $product->selling_price,2 )}}</span>
                                                </div>
                                            </div>  
                                         @endforeach
                                    </div>
                                    @endif                    
                            </div>
                        </div>
                    </div>

                    <table class="w-full text-sm text-left rtl:text-right text-body">
                        <thead class="text-base text-body bg-blue-50-medium border-b border-default-medium">
                            <tr class="bg-gray-50">
                                <th scope="col" class="px-6 py-3 font-medium">
                                    No
                                </th>
                                <th scope="col" class="px-6 py-3 font-medium">
                                    Product
                                </th>
                                <th scope="col" class="px-6 py-3 font-medium">
                                    Qty
                                </th>
                                <th scope="col" class="px-6 py-3 font-medium">
                                    Price
                                </th>
                                <th scope="col" class="px-6 py-3 font-medium">
                                    Action
                                </th>
                                
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($carts as $index => $item)
                            <tr class="bg-neutral-primary-soft border-b border-default hover:bg-neutral-secondary-medium">
                                <td class="px-6 py-2 text-heading">
                                    {{ $index + 1 }}
                                </td>
                                <td class="px-6 py-2 text-heading">                                  
                                    {{ $item["name"] }}
                                </td>
                                <td class="px-6 py-2">
                                    <div class="flex items-center gap-2">
                                    <button wire:click="decreaseQty({{ $index }})" class="p-4 cursor-pointer hover:bg-gray-400 w-6 h-6 flex items-center justify-center rounded-full bg-gray-200">-</button>
                                    {{$item["qty"]}}
                                    <button wire:click="increaseQty({{ $index }})" class="p-4 cursor-pointer hover:bg-gray-400 w-6 h-6 flex items-center justify-center rounded-full bg-gray-200">+</button>                                   
                                   </div>
                                </td>
                                <td class="px-6 py-2 text-heading">
                                    {{$item["price"]}}
                                </td>

                                <td class="px-6 py-4 ">
                                    <div class="flex gap-4">
                                        <button wire:click="removeCart({{ $index }})" class="cursor-pointer font-medium text-fg-danger hover: text-red-500 underline"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                        </svg></button>
                                    </div>
                                </td>
                              
                            </tr>
                            @empty
                            <tr>
                                <td class="px-6 py-4 text-center text-gray-400" colspan="4">Empty.</td>
                            </tr>
                            @endforelse

                        </tbody>
                    </table>

                </div>
            </div>
        </div>
        <div class="bg-gray-50 rounded-xl  p-6 w-[600px] max-md:w-full">
        <h1 class="font-bold">Order Details</h1>
            <div>
                <div class="bg-gray-50 rounded-xl p-6">
                    <div class="flex justify-between items-center mt-4">
                    <span class="">Sub total</span>
                    <span class="font-bold">{{ $sub_total }}</span>

                    </div>
                    <div class="flex justify-between items-center mt-4">
                    <span class="">Discount</span>
                    <span class="font-bold">{{ $discount }}%</span>

                    </div>
                    <div class="flex justify-between items-start mt-4">
                    <span class="">Grand Total</span>
                    <div class="text-right">
                        <span class="font-bold">$ {{ number_format($grand_total, 2) }}</span>
                        <br>
                        <span class="font-bold text-sm text-gray-500"> = {{ number_format($grand_total_kh) }} ៛</span>
                    </div>
                    </div>

                </div>                   
                </div>
                 <div class=" mb-5">

            <button type="button" wire:click="checkout" class="rounded-xl bg-green-800 hover:bg-green-900 cursor-pointer text-white items-center p-4 mt-4 w-full" >Checked Out</button>
            </div>
            </div>
           
        </div>
    </div>
</div>