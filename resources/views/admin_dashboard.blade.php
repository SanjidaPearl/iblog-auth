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
        <a href="{{ route('post.create') }}" 
           class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 block">
           ➕
        </a>
        <span class="text-sm text-gray-700">Add Post</span>
    </div>
    <div>
        <a href="{{ route('category.index') }}" 
           class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700 block">
           ➕
        </a>
        <span class="text-sm text-gray-700">Category Management</span>
    </div>
    <div>
        <a href="{{ route('admin.users') }}" 
           class="px-4 py-2 bg-purple-600 text-white rounded hover:bg-purple-700 block">
           👥
        </a>
        <span class="text-sm text-gray-700">User Management</span>
    </div>
</div>


            {{-- Posts Table --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-bold mb-4">All Posts</h3>

                    @if($posts->count() > 0)
                        <table class="min-w-full border border-gray-200">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="px-4 py-2 border">ID</th>
                                    <th class="px-4 py-2 border">Title</th>
                                    <th class="px-4 py-2 border">Category</th>
                                    <th class="px-4 py-2 border">Content</th>
                                    <th class="px-4 py-2 border">Status</th>
                                     <th class="px-4 py-2 border">Created At</th>
                                         <th class="px-4 py-2 border">Updated At</th>
                                    <th class="px-4 py-2 border">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($posts as $post)
                                <tr>
                                    <td class="px-4 py-2 border">{{ $post->id }}</td>
                                    <td class="px-4 py-2 border">{{ $post->title }}</td>
                                    <td class="px-4 py-2 border">{{ $post->category->name ?? 'Uncategorized' }}</td>
                                     <td class="px-4 py-2 border">{{ $post->content}}</td>
                                    
                                    <td class="px-4 py-2 border">
                    
                                       {{ ($post->is_published == 1) ? 'Published' : 'Not published' }}
                                    </td>
                                    <td class="px-4 py-2 border">{{ $post->created_at}}</td>
                                    <td class="px-4 py-2 border">{{ $post->updated_at}}</td>
<td class="px-4 py-2 border" style="white-space: nowrap;">
    {{-- Edit Link --}}
    <a href="{{ route('post.edit', $post->id) }}" 
       style="display: inline-block; padding: 6px 12px; background-color: #2563eb; color: white; border-radius: 6px; text-decoration: none; margin-right: 8px;">
       Edit
    </a>

    {{-- Delete Form --}}
    <form action="{{ route('post.destroy', $post->id) }}" method="POST" class="inline">
        @csrf
        @method('DELETE')
        <button type="submit" 
                onclick="return confirm('Delete this post?')"
                style="padding: 6px 12px; background-color: #dc2626; color: white; border-radius: 6px; border: none; cursor: pointer;">
            Delete
        </button>
    </form>
    </form>
        <form action="{{ route('post.publish', $post->id) }}" method="POST" class="inline">
        @csrf
        <button type="submit" 
                onclick="return confirm('Publish this post?')"
                style="padding: 6px 12px; background-color: #4726dcff; color: white; border-radius: 6px; border: none; cursor: pointer;">
            Publish
        </button>
    </form>
</td>


                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <p>No posts found.</p>
                    @endif
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
