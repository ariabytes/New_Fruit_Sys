<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Fruits') }}
            </h2>
            <a href="{{ route('fruits.create') }}">Add Fruit</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                {{-- FILTERS --}}
                <div class="p-6 flex gap-2">
                    <form method="GET" action="{{ route('fruits.index') }}">
                        {{-- CATEGORY --}}
                        <select name="category">
                            <option {{ request('category') == 'Citrus' ? 'selected' : '' }}>Citrus</option>
                            <option {{ request('category') == 'Berry' ? 'selected' : '' }}>Berry</option>
                            <option {{ request('category') == 'Drupes' ? 'selected' : '' }}>Drupes</option>
                            <option {{ request('category') == 'Pomes' ? 'selected' : '' }}>Pomes</option>
                            <option {{ request('category') == 'Aggregate' ? 'selected' : '' }}>Aggregate</option>
                            <option {{ request('category') == 'Multiple' ? 'selected' : '' }}>Multiple</option>
                            <option {{ request('category') == 'Tropical' ? 'selected' : '' }}>Tropical</option>
                        </select>
                        {{-- AVAILABILITY --}}
                        <select name="availability">
                            <option {{ request('availability') == 'Available' ? 'selected' : '' }}>Available</option>
                            <option {{ request('availability') == 'Out of Stock' ? 'selected' : '' }}>Out of Stock</option>
                        </select>

                        <button type="submit"> Filter</button>
                        <a href="{{ route('fruits.index') }}">Reset</a>
                    </form>
                </div>
                <hr>
            
                {{-- TABLE --}}
                <div class="p-6">
                    <table class="table-auto w-full border-b">
                        <head>
                            <tr class="border-b">
                                <th>ID</th>
                                <th>Fruit Name</th>
                                <th>Category</th>
                                <th>Price</th>
                                <th>Stock</th>
                                <th>Availability</th>
                                <th>Description</th>
                                <th>Action</th>
                            </tr>
                        </head>
                        <tbody>
                            @forelse ($fruits as $fruit)
                                <tr>
                                    <td>{{ $fruit->id }}</td>
                                    <td>{{ $fruit->fruit_name }}</td>
                                    <td>{{ $fruit->category }}</td>
                                    <td>{{ $fruit->price }}</td>
                                    <td>{{ $fruit->stock }}</td>
                                    <td>{{ $fruit->availability }}</td>
                                    <td>{{ $fruit->description }}</td>
                                    <td>
                                        <div>
                                            <a href="{{ route('fruits.edit', $fruit->id) }}">Edit</a>
                                            <form action="{{ route('fruits.destroy', $fruit->id) }}" method="POST" onsubmit="return confirm('Confirm fruit deletion.')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr class="text-center text-sm"><td colspan="8" class=" py-2 px-4">No data.</td></tr>
                            @endforelse
                        </tbody>
                    </table>

                    {{-- Exports --}}
                    <div>
                        <a href="{{ route('fruits.pdf', request()->only(['category', 'availability'])) }}"> Export Filters to PDF</a>
                        <a href="/fruits_exp">Export to Excel</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
