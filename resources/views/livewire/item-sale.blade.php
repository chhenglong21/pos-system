<div class="p-6">
    <div>
        <x-page-title title="ItemSale" description="View your Item" />
    </div>

      <div class="relative overflow-x-auto bg-white shadow-xs p-6 rounded-lg border border-default">

      <div class="mb-4">
         <form class="max-w-md">
         <label for="search" class="block mb-2.5 text-sm font-medium text-heading sr-only ">Search</label>
            <div class="relative">
               <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
               <svg class="w-4 h-4 text-body" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-width="2" d="m21 21-3.5-3.5M17 10a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z"/></svg>
               </div>
               <input wire:model.live.debounce.500ms="search" type="search" id="search" class="block w-full p-3 ps-9 bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-lg focus:ring-brand focus:border-brand placeholder:text-body" placeholder="Search" />
            </div>
         </form>
      </div>

      <table class="w-full text-sm text-left rtl:text-right text-body">
         <thead class="text-base text-body bg-blue-50-medium border-b border-default-medium">
            <tr class="bg-white">
                <th scope="col" class="px-6 py-3 font-medium">
                  Create_at
               </th>
               <th scope="col" class="px-6 py-3 font-medium">
                  user_id
               </th>
               <th scope="col" class="px-6 py-3 font-medium">
                  product_name
               </th>
               <th scope="col" class="px-6 py-3 font-medium">
                  Qty
               </th>
               <th scope="col" class="px-6 py-3 font-medium">
                  Transaction_id
               </th>
               <th scope="col" class="px-8 py-3 font-medium">
                  Action
               </th>
            </tr>
         </thead>
         <tbody>
            @forelse ($itemsale as $item)
                <tr class="bg-neutral-primary-soft border-b border-default hover:bg-neutral-secondary-medium">
                <td class="px-6 py-2 text-heading">
                  {{ $item->created_at->format('d M y H:m A') }}
               </td>
                <td class="px-6 py-2 text-heading">
                 {{App\Models\User::find($item->user_id)->name}}
               </td>
               <td class="px-6 py-2 text-heading">
                 {{ App\Models\Product::find($item->product_id)->name }}
               </td>
               <td class="px-6 py-2 text-heading">
                 {{$item->qty}}
               </td>
               <td class="px-6 py-2 text-heading">
                  {{$item->transaction_id}}
               </td>
               <td class="px-6 py-4 ">
                <div class="flex gap-4">
                  {{-- <a href="" class="font-medium text-fg-danger hover: text-blue-500 underline"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
               <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
               </svg>Edit</a> --}}
                  <a href="{{ route('historypage', ['transaction_id' => $item->transaction_id]) }}" class="text-blue-500 underline">View transaction</a>
               </div> 
               </td>

            </tr>
            @empty
                Empty
            @endforelse
         </tbody>
      </table>
      </div>

    <div class="mt-4">
      {{ $itemsale->links() }}
   </div> 
   </div>
</div>
