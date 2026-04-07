<div class="bg-white rounded-lg shadow p-6">
    <div class="flex items-center justify-between">
        <div>
            <p class="text-sm font-medium text-gray-600">{{$title}}</p>
            <p class="text-2xl font-bold text-gray-900 mt-2">{{$number}}</p>
            <p class="text-sm text-green-600 mt-2">{{$description}}</p>
        </div>
        <div class="w-12 h-12 bg-{{$color}}-100 text-{{$color}}-800 rounded-lg flex items-center justify-center">
            {{$slot}}
        </div>
    </div>
</div>