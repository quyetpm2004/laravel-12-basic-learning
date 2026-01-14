@extends('layouts.app')

@section('content')
<h1 class="text-3xl font-semibold mb-6">List user</h1>
@if (session('success'))
    <div class="mb-4 px-4 py-3 rounded bg-green-100 border border-green-400 text-green-700">
        {{ session('success') }}
    </div>
@endif
<a href="{{route('users.create')}}" class="px-4 py-2 text-base text-white bg-[#3b92f8] rounded mb-6 inline-block">Create a new user</a>
<table class="min-w-full bg-white rounded shadow">
  <thead>
    <tr>
      <th class="px-4 py-2 border-b text-left">Name</th>
      <th class="px-4 py-2 border-b text-left">Email</th>
      <th class="px-4 py-2 border-b text-left">Update At</th>
      <th class="px-4 py-2 border-b text-left">Action</th>
    </tr>
  </thead>
  <tbody>
    @foreach ( $users as $user )
      <tr class="hover:bg-gray-100">
        <td class="px-4 py-2 border-b">{{$user->name}}</td>
        <td class="px-4 py-2 border-b">{{$user->email}}</td>
        <td class="px-4 py-2 border-b">{{$user->updated_at}}</td>
        <td class="px-4 py-2 border-b">
          <div class="flex items-center gap-3">
              <a href="{{ route('users.edit', $user->id) }}"
                class="text-yellow-500 hover:underline">
                  Edit
              </a>

              <form action="{{ route('users.destroy', $user->id) }}"
                    method="POST"
                    onsubmit="return confirm('Are you sure want to delete this user??')">
                  @csrf
                  @method('DELETE')

                  <button type="submit"
                      class="text-red-500 hover:underline">
                      Delete
                  </button>
              </form>
          </div>
      </td>
      </tr>
    @endforeach
  </tbody>
</table>
@endsection