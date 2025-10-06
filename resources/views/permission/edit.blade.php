<x-app-layout>
    <x-slot name="header">
       <div class="flex justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Permission Edit') }}
            </h2>
            <a href="{{ route('permission.index') }}"
                class="text-white bg-black border py-2 px-2 rounded-lg text-md">Back List</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <form action="{{ route('permission.update',$permission->id) }}" method="post">
                        @csrf
                        <div class="flex flex-col ">
                            <label for="" class="text-md font-semibold">Name</label>
                            <input type="text" value="{{ old('name',$permission->name) }}" placeholder="Enter Permission" name="name" class="border rounded-lg w-[50%] py-2 px-4 ">
                            @error('name')
                            <p class="text-red-600 font-semibold">{{$message}}</p>
                                
                            @enderror
                        </div>
                        <div class="mt-2">
                            <button  class="bg-blue-500 text-white py-2 px-4 text-md hover:bg-blue-700 rounded font-semibold">update</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
