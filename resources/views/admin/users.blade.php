<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Users List') }}
        </h2>
    </x-slot>
    <div class="max-w-6xl mx-auto mt-6 px-4">
    <a href="{{ route('admin.dashboard') }}" 
       class="inline-block px-6 py-2 bg-blue-600 text-black font-semibold rounded-lg shadow-md hover:bg-blue-700 transition">
        ← Back to Admin Dashboard
    </a>
</div>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Users Table --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-8">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-bold mb-4">All Users</h3>

                    @if($users->count() > 0)
                        <table class="min-w-full border border-gray-200">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="px-4 py-2 border">ID</th>
                                    <th class="px-4 py-2 border">Name</th>
                                    <th class="px-4 py-2 border">Email</th>
                                    <th class="px-4 py-2 border">User Type</th>
                                    <th class="px-4 py-2 border">Created At</th>
                                    <th class="px-4 py-2 border">Updated At</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($users as $user)
                                <tr>
                                    <td class="px-4 py-2 border">{{ $user->id }}</td>
                                    <td class="px-4 py-2 border">{{ $user->name }}</td>
                                    <td class="px-4 py-2 border">{{ $user->email }}</td>
                                    <td class="px-4 py-2 border">
                                        {{ $user->user_type }}
                                            <!-- @if($user->user_type == \App\Models\User::ROLE_ADMIN)
        <span class="px-2 py-1 bg-red-500 text-white rounded">Admin</span>
    @elseif($user->user_type == \App\Models\User::ROLE_CREATOR)
        <span class="px-2 py-1 bg-yellow-500 text-white rounded">Creator</span>
    @elseif($user->user_type == \App\Models\User::ROLE_USER)
        <span class="px-2 py-1 bg-blue-500 text-white rounded">User</span>
    @else
        <span class="px-2 py-1 bg-gray-500 text-white rounded">Unknown</span>
    @endif -->
                                    </td>
                                    <td class="px-4 py-2 border">{{ $user->created_at }}</td>
                                    <td class="px-4 py-2 border">{{ $user->updated_at }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <p>No Users found.</p>
                    @endif
                </div>
            </div>

          </div>
    </div>
</x-app-layout>
