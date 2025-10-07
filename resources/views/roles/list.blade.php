<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Roles List') }}
            </h2>
            <a href="{{ route('roles.create') }}"
                class="text-white bg-black border py-2 px-2 rounded-lg text-md">Create</a>
        </div>
    </x-slot>
    <div class="mt-4">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <x-message></x-message>
        </div>
    </div>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <table class="border w-full">
                <thead class="bg-gray-100 shadow">
                    <tr>
                        <th class="py-2 px-2 border-b border-gray-300">#</th>
                        <th class="py-2 px-2 border-b border-gray-300">Name</th>
                        <th class="py-2 px-2 text-start border-b border-gray-300">Permission</th>
                        <th class="py-2 px-2 border-b border-gray-300">Create At</th>
                        <th class="py-2 px-2 border-b border-gray-300">Action</th>
                    </tr>
                </thead>
                <tbody class="bg-white">
                    @foreach ($roles as $role)
                        <tr>
                            <td class="py-2 px-2 border-b border-gray-300 text-center">{{ $role->id }}</td>
                            <td class="py-2 px-2 border-b border-gray-300 text-center">{{ $role->name }}</td>
                            <td class="py-2 px-2 border-b text-start border-gray-300 text-center">{{ $role->permissions->pluck('name')->implode(' , ') }}</td>
                            <td class="py-2 px-2 border-b border-gray-300 text-center">
                                {{ $role->created_at->format('d-Y') }}</td>
                           @can('edit roles')
                            <td class="py-2 px-2 flex gap-1 border-b border-gray-300 text-center">
                                <a href="{{ route('roles.edit',$role->id) }}"
                                    class="bg-gray-500 hover:bg-gray-600 text-white py-2 px-2 rounded-md">Edit</a>
                                <a href="javascript:void(0);" onclick="deleteRole({{ $role->id }})"
                                    class="bg-red-500 hover:bg-red-600 text-white py-2 px-2 rounded-md">Delete</a>
                            </td>
                           @endcan
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="my-3">
                {{ $roles->links() }}
            </div>
        </div>
    </div>
    <x-slot name="script">
        <script type="text/javascript">
            function deleteRole(id) {
                if (confirm('Are you sure you want to delete this permission?')) {
                    $.ajax({
                        url: '{{ route('roles.destroy') }}',
                        type: 'DELETE',
                        data: {
                            id: id
                        },
                        dataType: 'json',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            if (response.status) {
                                window.location.href = '{{ route('roles.index') }}';
                            } else {
                                alert("Permission not found!");
                            }
                        },
                        error: function(xhr) {
                            console.log(xhr.responseText);
                            alert("Something went wrong!");
                        }
                    });
                }
            }
        </script>

    </x-slot>

</x-app-layout>
