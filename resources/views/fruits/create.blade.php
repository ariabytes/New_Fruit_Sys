<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Add Fruit') }}
            </h2>
            <a href="{{ route('fruits.index') }}">Back to Fruits List</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-lg font-bold text-gray-900">
                    {{ __("Fruit Information") }}
                </div>
                <hr>
                <div class="p-6">
                    <form method="POST" action="{{ route('fruits.store') }}">
                        @csrf
                        <div class="py-2">
                            <label>Fruit Name</label>
                            <input name="fruit_name" type="text">
                        </div>
                        <div class="py-2">
                            <label>Category</label>
                            <select name="category">
                                <option value="Citrus" {{ old('category') == 'Citrus' ? 'selected' : '' }}>Citrus</option>
                                <option value="Berry" {{ old('category') == 'Berry' ? 'selected' : '' }}>Berry</option>
                                <option value="Drupes" {{ old('category') == 'Drupes' ? 'selected' : '' }}>Drupes</option>
                                <option value="Pomes" {{ old('category') == 'Pomes' ? 'selected' : '' }}>Pomes</option>
                                <option value="Aggregate" {{ old('category') == 'Aggregate' ? 'selected' : '' }}>Aggregate</option>
                                <option value="Multiple" {{ old('category') == 'Multiple' ? 'selected' : '' }}>Multiple</option>
                                <option value="Tropical" {{ old('category') == 'Tropical' ? 'selected' : '' }}>Tropical</option>
                            </select>
                        </div>
                        <div class="py-2">
                            <label>Price</label>
                            <input name="price" type="number">
                        </div>
                        <div class="py-2">
                            <label>Stock</label>
                            <input name="stock" type="number">
                        </div>
                        <div class="py-2">
                            <label>Description</label>
                            <input name="description" type="text" class="w-full">
                        </div>
                        {{-- Buttons --}}
                        <div>
                            <button type="reset">Reset</button>
                            <button type="submit">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
