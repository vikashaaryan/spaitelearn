  @if (Session::has('success'))
      <div class="bg-green-300 text-gray-600 p-4 border-l-4 border-green-600 ">
          {{ Session::get('success') }}
      </div>
  @endif
  @if (Session::has('error'))
      <div class="bg-red-300 text-gray-600 p-4 border-l-4 border-green-700 ">
          {{ Session::get('error') }}
      </div>
  @endif
