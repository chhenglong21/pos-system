<div>
  <div class="p-6">

    <a class="text-gray-900 m-4" href="{{ url()->route('products') }}">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5">
        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
        </svg>

    </a>

   <form wire:submit="update" action="" enctype="multipart/form-data">

    <div class="grid grid-cols-2 gap-4">
                    {{-- Product --}}
      <div class="bg-white rounded-xl p-6">
         <h1 class="text-xl font-bold mb-4">General Info</h1>
         <div class="">
            <label for="" class="text-gray-600 mb-4">Product Name</label>
            <input wire:model="name" type="text" class="bg-gray-100 w-full border border-gray-200 px-4 py-2  m-2 rounded-xl" placeholder="name">
            <label for="">Description</label>
            <input wire:model="description" type="text" class="bg-gray-100 w-full border border-gray-200 px-4 py-2  m-2 rounded-xl" placeholder="descrption">
         </div>
                {{-- Photo --}}
      </div>
       <div class="bg-white rounded-xl p-6 ">
            <h1 class="text-xl font-bold mb-4">Product media</h1>
             <label class="text-gray-600 mb-4" for="">Photos Product</label>
             <div class=" flex justify-center flex-col items-start gap-8 mt-4">
                @if ($image)
                    <img src="{{ $image->temporaryUrl() }}" alt="preview" class="w-32 h-32 object-cover rounded-lg">
                @elseif ($existingImage)
                    <img src="{{ asset($existingImage) }}" alt="product image" class="w-32 h-32 object-cover rounded-lg">
                @else
                    <img src="{{ asset('images/placeholder.jpg') }}" alt="placeholder" class="w-32 h-32 object-cover rounded-lg">
                @endif

                <div wire:loading wire:target="image" class="text-blue-500 text-sm">Uploading...</div>
                
                <input type="file" wire:model="image">
                @error('image') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror

                @if ($image || $existingImage)
                    <button class="px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600 transition" type="button" wire:click="deleteImage">Remove</button>
                @endif
             </div>
         </div>
                {{--Pricing --}}
         <div class="bg-white rounded-xl p-6 ">
            <h1 class="text-xl font-bold mb-4">Pricing</h1>
            <div>
               <label class="text-gray-600 mb-4" for="">Base price</label>
               <input wire:model='base_price' type="text" value="$" class="bg-gray-100 w-full border border-gray-200 px-4 py-2  m-2 rounded-xl">
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-2">Selling Price</label>
                    <input wire:model='selling_price' type="text"  class="w-full px-4 py-2  m-2 bg-gray-50 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>      
            </div>
         </div>
                {{-- Category --}}
          <div class="bg-white rounded-xl p-6 mb-4">
                <h1 class="text-xl font-bold mb-4">Category</h1>
               <div>
                  <label class=" text-gray-600 mb-4" for="">Product Category</label>
                   <select wire:model='category_id' class="w-full px-4 py-2  m-2 bg-gray-50 border border-gray-200 rounded-lg appearance-none focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-gray-500">
                    
                        <option>--Select a category-- </option>
                        @foreach ($categories as $item)
                            <option value="{{ $item->id }}">{{ $item->name }}</option>
                        @endforeach
                    </select>
                  <label class=" text-gray-600 mb-4" for="">Product Tags</label>
                   <select class="w-full px-4 py-2  m-2 bg-gray-50 border border-gray-200 rounded-lg appearance-none focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-gray-500">
                        <option>Select tag</option>
                    </select>
               </div>
         </div>
                    {{-- Inventory --}}
          <div class="bg-white rounded-lg shadow-sm p-6 mb-4">
            <h2 class="text-xl font-semibold text-gray-900 mb-6">Inventory</h2>
        
            <div class="grid grid-cols-3 gap-4 mb-4">
                <div>
                    <label class=" text-gray-600 ">SKU</label>
                    <input wire:model='SKU' type="text"  class="w-full px-4 py-3  m-2 bg-gray-50 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>
                <div>
                    <label class=" text-gray-600 mb-2">Barcode</label>
                    <input wire:model='barcode' type="text"  class="w-full px-4 py-3 m-2 bg-gray-50 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>
                <div>
                    <label class=" text-gray-600 mb-2">Quantity</label>
                    <input wire:model='quantity' type="number" placeholder="Type product quantity" class="w-full px-4 py-3  mt-2 bg-gray-50 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent placeholder-gray-400">
                </div>
            </div>
        </div>
   </div>
        <div class="flex mb-5">
            <button type="submit" class="btn-green">Update</button>
        </div>
   </form>
</div>

</div>
