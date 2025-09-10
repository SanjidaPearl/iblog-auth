<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Admin Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Quick Actions --}}
<div class="bg-white shadow-sm sm:rounded-lg p-6 flex space-x-8 text-center">
    <div>
        <a href="{{ route('category.create') }}" 
           class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 block">
           ➕
        </a>
        <span class="text-sm text-gray-700">Add Category</span>
    </div>
    <div class="max-w-6xl mx-auto mt-6 px-4">
    <a href="{{ route('admin.dashboard') }}" 
       class="inline-block px-6 py-2 bg-blue-600 text-black font-semibold rounded-lg shadow-md hover:bg-blue-700 transition">
        ← Back to Admin Dashboard
    </a>
</div>
</div>


            {{-- Posts Table --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-bold mb-4">All Posts</h3>

                    @if($categories->count() > 0)
                        <table class="min-w-full border border-gray-200">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="px-4 py-2 border">ID</th>
                                    <th class="px-4 py-2 border">Name</th>
                                    <th class="px-4 py-2 border">Description</th>
                                    <th class="px-4 py-2 border">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($categories as $category)
                                <tr>
                                    <td class="px-4 py-2 border">{{ $category->id }}</td>
                                    <td class="px-4 py-2 border">{{ $category->name }}</td>
                                    <td class="px-4 py-2 border">{{ $category->description }}</td>
<td class="px-4 py-2 border" style="white-space: nowrap;">
    {{-- Edit Link --}}
    <a href="{{ route('category.edit', $category->id) }}" 
       style="display: inline-block; padding: 6px 12px; background-color: #2563eb; color: white; border-radius: 6px; text-decoration: none; margin-right: 8px;">
       Edit
    </a>

    {{-- Delete Form --}}
    <form action="{{ route('category.destroy', $category->id) }}" method="POST" class="inline">
        @csrf
        @method('DELETE')
        <button type="submit" 
                onclick="return confirm('Delete this post?')"
                style="padding: 6px 12px; background-color: #dc2626; color: white; border-radius: 6px; border: none; cursor: pointer;">
            Delete
        </button>
    </form>
</td>


                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <p>No Categories found.</p>
                    @endif
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
