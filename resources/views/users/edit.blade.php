<x-app-layout>
    <x-slot name="header">
       <div class="flex justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('User Edit') }}
            </h2>
            <a href="{{ route('users.index') }}"
                class="text-white bg-black border py-2 px-2 rounded-lg text-md">Back List</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <form action="{{ route('users.update',$user->id) }}" method="post">
                        @csrf
                        <div class="flex flex-col ">
                            <label for="" class="text-md font-semibold">Name</label>
                            <input type="text" value="{{ old('name',$user->name) }}" placeholder="Enter User Name" name="name" class="border rounded-lg w-[50%] py-2 px-4 ">
                            @error('name')
                            <p class="text-red-600 font-semibold">{{$message}}</p>
                                
                            @enderror
                        </div>
                         <div class="flex flex-col ">
                            <label for="" class="text-md font-semibold">Email</label>
                            <input type="text" value="{{ old('email',$user->email) }}" placeholder="Enter User Email" name="email" class="border rounded-lg w-[50%] py-2 px-4 ">
                            @error('email')
                            <p class="text-red-600 font-semibold">{{$message}}</p>
                                
                            @enderror
                        </div>
                        <div class="grid grid-cols-4 mb-3">
                            @if ($roles->isNotEmpty())
                            @foreach ($roles as $role)
                             <div class="mt-3">
                                 
                                <input {{ ($hasrole->contains($role->id)) ? 'checked' : '' }} type="checkbox" class="rounded" id="role-{{ $role->id }}" name="role[]" value="{{ $role->name }}">
                                <label for="role-{{ $role->id }}">{{ $role->name }}</label>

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
