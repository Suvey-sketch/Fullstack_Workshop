@props(['type' => 'success'])
@if(session($type))
    <div role="alert" class="mb-6 px-4 py-3 rounded-lg border border-green-300 bg-green-50 text-green-800 text-sm font-medium">
        {{ session($type) }}
    </div>
@endif