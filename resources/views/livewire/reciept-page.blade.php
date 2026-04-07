<div class="p-6">

    <a class="text-gray-900 m-4" href="{{ url()->route('historypage') }}">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
            class="size-5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
        </svg>

    </a>

    <div id="receipt" class="w-[85mm] bg-white p-4 text-xs">
        <p class="text-center font-bold">shop name</p>

        <br>
        <p class="text-center font-bold font-family: Battambang"> ក្រុង​ ព្រះសីហានុ </p>

        <p class="text-center font-bold"> 0123456789 </p>
        <br>
        <p class="text-center font-family: Battambang font-bold"> វិក្កយបត្រ៊/COMMERICAL INVOICE </p>
        <br>
        <div class="grid grid-cols-2">
            <span class="font-family: Battambang">សាខា/Store</span>
            <span>: SHV</span>
        </div>
        <div class="grid grid-cols-2">
            <span class="font-family: Battambang">កាលបរិច្ឆេទ/Date</span>
            <span> : {{ $transaction->created_at }}</span>
        </div>
        <div class="grid grid-cols-2">
            <span class="font-family: Battambang">អ្នកគិតលុយ/Cashire</span>
            <span>: {{ App\Models\User::find($transaction->user_id)->name }}</span>
        </div>
        <div class="grid grid-cols-2">
            <span style="" class="">វិក្កយបត្រ៊/Invoice Number</span>
            <span>: {{ $transaction->id }}</span>
        </div>
        <div class="grid grid-cols-2">
            {{-- <span class="">ប្រភេទកម្មង់</span>
        <span>: Dineln</span> --}}
        </div>
        <br>
        <div class="border-b border-1 border-dashed"></div>

        <table ​class="w-full text-sm text-left rtl:text-right text-body">
            <thead class=" text-body bg-blue-50-medium border-default-medium">
                <tr>
                    <th scope="col" class="px-4 text-left py-3 font-medium">មុខទំនិញ</th>
                    <th scope="col" class="px-4 py-3 font-medium ">តម្លៃ</th>
                    <th scope="col" class="px-4 py-3 font-medium">ចំនួន</th>
                    <th scope="col" class="px-2 py-3 text-right font-medium">សរុប</th>
                </tr>
                <tr>
                    <th scope="col" class="px-4 text-left font-medium"> Item Name</th>
                    <th scope="col" class="px-2  font-medium">price</th>
                    <th scope="col" class="px-2  font-medium">Qty</th>
                    <th scope="col" class="px-2 text-right font-medium">Total</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($saleitem as $item)
                    <tr class="bg-neutral-primary-soft border-b border-default hover:bg-neutral-secondary-medium">
                        <td class="px-4 py-2 text-left text-heading">
                            {{-- {{ $item->product_id }} --}}
                            {{ App\Models\Product::find($item->product_id)->name }}
                        </td>
                        <td class="px-4 py-2 text-heading">
                            $ {{ number_format(App\Models\Product::find($item->product_id)->selling_price, 2) }}
                        </td>
                        <td class="px-4 py-3 text-heading">
                            {{ $item->qty }}
                        </td>
                        <td class="px-2 py-2 text-heading">
                            $ {{ number_format(App\Models\Product::find($item->product_id)->selling_price * $item->qty, 2) }}
                        </td>
                @endforeach
                </tr>
            </tbody>
            <br>
        </table>
        <div class="border-b border-1 border-dashed"></div>
        <div>
            <div class="grid grid-cols-2">
                <span>សរុបបឋម/ SUB TOTAL</span>
                <span class="text-right">: $ {{ number_format($transaction->sub_total, 2) }}</span>
            </div>
            <div class="grid grid-cols-2">
                <span> DISCOUNT</span>
                <span class="text-right">: % {{ $transaction->discount }}</span>
            </div>
            <div class="grid grid-cols-2">
                <span>សរុប/ TOTAL (USD)</span>
                <span class="text-right">: $ {{ number_format($transaction->grand_total, 2) }}</span>
            </div>
            <div class="grid grid-cols-2">
                <span>សរុប/ TOTAL (KH)</span>
                <span class="text-right">: ៛ {{ number_format($transaction->grand_total * 4000, 2) }}</span>
            </div>
        </div>
        <br>
    </div>
    <div class="flex mt-5">
        <button class="btn-blue" onclick="window.print()">Print</button>
    </div>
</div>
