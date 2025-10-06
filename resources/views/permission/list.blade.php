<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Permission List') }}
            </h2>
            <a href="{{ route('permission.create') }}"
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
                        <th class="py-2 px-2 border-b border-gray-300">Create At</th>
                        <th class="py-2 px-2 border-b border-gray-300">Action</th>
                    </tr>
                </thead>
                <tbody class="bg-white">
                    @foreach ($permissions as $permission)
                        <tr>
                            <td class="py-2 px-2 border-b border-gray-300 text-center">{{ $permission->id }}</td>
                            <td class="py-2 px-2 border-b border-gray-300 text-center">{{ $permission->name }}</td>
                            <td class="py-2 px-2 border-b border-gray-300 text-center">
                                {{ $permission->created_at->format('d-M-Y') }}</td>
                            <td class="py-2 px-2 border-b border-gray-300 text-center">
                                <a href="{{ route('permission.edit', $permission->id) }}"
                                    class="bg-gray-500 hover:bg-gray-600 text-white py-2 px-2 rounded-md">Edit</a>
                                <a href="javascript:void(0);" onclick="deletePermission({{ $permission->id }})"
                                    class="bg-red-500 hover:bg-red-600 text-white py-2 px-2 rounded-md">Delete</a>

                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="my-3">
                {{ $permissions->links() }}

            </div>


        </div>
    </div>
    <x-slot name="script">
        <script type="text/javascript">
            function deletePermission(id) {
                if (confirm('Are you sure you want to delete this permission?')) {
                    $.ajax({
                        url: '{{ route('permission.destroy') }}',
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
                                window.location.href = '{{ route('permission.index') }}';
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
