<x-app-layout>
    <x-slot name="header">
       <div class="flex justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Role Edit') }}
            </h2>
            <a href="{{ route('roles.index') }}"
                class="text-white bg-black border py-2 px-2 rounded-lg text-md">Back List</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <form action="{{ route('roles.update',$role->id) }}" method="post">
                        @csrf
                        <div class="flex flex-col ">
                            <label for="" class="text-md font-semibold">Name</label>
                            <input type="text" value="{{ old('name',$role->name) }}" placeholder="Enter Permission" name="name" class="border rounded-lg w-[50%] py-2 px-4 ">
                            @error('name')
                            <p class="text-red-600 font-semibold">{{$message}}</p>
                                
                            @enderror
                        </div>
                        <div class="grid grid-cols-4 mb-3">
                            @if ($permissions->isNotEmpty())
                            @foreach ($permissions as $permission)
                             <div class="mt-3">
                                <input {{ ($hasPermissions->contains($permission->name)) ? 'checked' : '' }} type="checkbox" class="rounded" id="permission-{{ $permission->id }}" name="permission[]" value="{{ $permission->name }}">
                                <label for="permission-{{ $permission->id }}">{{ $permission->name }}</label>

                             </div>
                                
                            @endforeach
                                
                            @endif
                        </div>
                        <div class="mt-2">
                            <button  class="bg-blue-500 text-white py-2 px-4 text-md hover:bg-blue-700 rounded font-semibold">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
