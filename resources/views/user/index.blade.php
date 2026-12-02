<x-app>


    <x-slot:title>{{ $title }} </x-slot:title>

    <div class="card shadow p-3-">
        <h3 class="fw-bold">{{ $title }}</h3>
    </div>
    @push('modals')
    @endpush

    @push('scripts')
    @endpush

</x-app>
