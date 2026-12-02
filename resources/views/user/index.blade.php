<x-app>

    <x-slot:title>{{ $title }}</x-slot>

    <div class="card shadow p-3">
        <h4 class="fw-bold">{{ $title }}</h4>
    </div>
    
    @push('modals')
    @endpush

    @push('scripts')
    @endpush

</x-app>