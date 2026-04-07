<div class="p-6">
    <div>
        <x-page-title title="History" description="View your history" />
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
                  Seller
               </th>
               <th scope="col" class="px-6 py-3 font-medium">
                  Transaction id
               </th>
               <th scope="col" class="px-6 py-3 font-medium">
                  Date
               </th>
               <th scope="col" class="px-6 py-3 font-medium">
                 Sub Total
               </th>
               <th scope="col" class="px-6 py-3 font-medium">
                  Grand total
               </th>
       
               <th scope="col" class="px-8 py-3 font-medium">
                  Action
               </th>
            </tr>
         </thead>
         <tbody>
            @forelse ($transactions as $transaction)
                <tr class="bg-neutral-primary-soft border-b border-default hover:bg-neutral-secondary-medium">
                  
               <td class="px-6 py-2 text-heading">
                  {{App\Models\User::find($transaction->user_id)->name}}
               </td>
                <td class="px-6 py-2 text-heading">
                 {{ $transaction->id}}
               </td>
               <td class="px-6 py-2 text-heading">
                 {{ $transaction->created_at->format('d M y H:m A') }}
               </td>
               <td class="px-6 py-2 text-heading">
                 $ {{number_format($transaction->sub_total, 2)}}
               </td>
               <td class="px-6 py-2 text-heading">
                $ {{number_format($transaction->grand_total, 2)}}
               </td>
          
               <td class="px-6 py-4 ">
               <div class="flex gap-4">
                  {{-- <a href="" class="font-medium text-fg-danger hover: text-blue-500 underline"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
               <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
               </svg>Edit</a> --}}

               <a href="{{ route('receipt', $transaction->id) }}">View Receipt</a>

               <button  wire:click="delete({{ $transaction->id }})" wire:confirm="Are you sure?" class="cursor-pointer font-medium text-fg-danger hover: text-red-500 underline"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
               <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
               </svg>Remove</button>
               </div>
               </td>

            </tr> 
            @empty
              No Data  
            @endforelse
            
         </tbody>
      </table>
      </div>

    <div class="mt-4">
      {{ $transactions->links() }}
   </div> 
   </div>
</div>
