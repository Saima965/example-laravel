<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Event</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('events.update', $event) }}" enctype="multipart/form-data" novalidate>
                    @csrf
                    @method('PUT')
                    @include('events.partials.form', ['event' => $event, 'submitLabel' => 'Update Event'])
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
