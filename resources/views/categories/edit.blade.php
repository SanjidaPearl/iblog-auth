<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Category') }}
        </h2>
    </x-slot>
@if(session('success'))
    <div class="max-w-6xl mx-auto mt-4 px-4">
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
            <strong class="font-bold">Success!</strong>
            <span class="block sm:inline">{{ session('success') }}</span>
            <span class="absolute top-0 bottom-0 right-0 px-4 py-3">
                <button onclick="this.parentElement.parentElement.remove();" class="text-green-500 font-bold">&times;</button>
            </span>
        </div>
    </div>
@endif
    <div class="py-12 min-h-screen bg-gray-100 flex flex-col">
        <div class="max-w-2xl mx-auto w-full sm:px-6 lg:px-8 flex-1">
            <div class="bg-white shadow-md sm:rounded-lg p-8">


                {{-- Validation Errors --}}
                @if($errors->any())
                    <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                        <ul class="list-disc list-inside">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Create Category Form --}}
                <form action="{{ route('category.update',$category->id) }}" method="POST" class="space-y-6">
                    @csrf

                    {{-- Category Name --}}
                    <div>
                        <label for="name" class="block text-gray-700 font-medium mb-2">Category Name</label>
                        <input type="text" name="name" id="name" 
                               class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                               value="{{ old('name',$category->name) }}" required> 
                    </div>

                    {{-- Status --}}
                    <div>
                        <label for="status" class="block text-gray-700 font-medium mb-2">Description</label>
                       <input type="text" name="description" id="description" 
                               class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                               value="{{ old('description',$category->description) }}" required>
                    </div>
    <div class="max-w-6xl mx-auto mt-6 px-4">
    <a href="{{ route('category.index') }}" 
       class="inline-block px-6 py-2 bg-blue-600 text-black font-semibold rounded-lg shadow-md hover:bg-blue-700 transition">
        ← Back to Category List
    </a>
</div>
                    {{-- Submit Button --}}
                    <div class="mt-8 flex justify-center">
                        
                <button type="submit" 
        style="background-color: #2563eb; color: white; padding: 0.75rem 1.5rem; border-radius: 0.5rem; border: none;">
                Submit
                </button>

                    </div>
                </form>

            </div>
        </div>

        {{-- Footer --}}
        <footer class="bg-gray-200 text-gray-700 py-4 mt-6 text-center rounded-lg">
            &copy; {{ date('Y') }} Your Company. All rights reserved.
        </footer>
    </div>
</x-app-layout>
