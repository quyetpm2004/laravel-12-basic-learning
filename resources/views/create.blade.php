@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-100 flex flex-col items-center justify-center">

    <h1 class="text-3xl font-semibold my-6 text-center">
        Create a new user
    </h1>

    {{-- Error messages --}}
    @if ($errors->any())
        <ul class="mb-4 w-full max-w-sm">
            @foreach ($errors->all() as $error)
                <li class="mb-2">
                    <div
                        class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded"
                        role="alert"
                    >
                        {{ $error }}
                    </div>
                </li>
            @endforeach
        </ul>
    @endif

    <form
        class="bg-white p-6 rounded-lg shadow-md w-full max-w-sm"
        action="{{ route('users.store') }}"
        method="POST"
        novalidate
    >
        @csrf

        <div class="mb-4">
            <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                Name
            </label>
            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name') }}"
                placeholder="Enter your name..."
                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
            />
        </div>

        <div class="mb-4">
            <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                Email Address
            </label>
            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email') }}"
                placeholder="you@example.com"
                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
            />
        </div>

        <div class="mb-4">
            <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                Password
            </label>
            <input
                type="password"
                id="password"
                name="password"
                placeholder="Enter your password..."
                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
            />
        </div>

        <div class="mb-6">
            <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">
                Confirm password
            </label>
            <input
                type="password"
                id="password_confirmation"
                name="password_confirmation"
                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
            />
        </div>

        <button
            type="submit"
            class="w-full py-2 px-4 rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:ring-2 focus:ring-indigo-500"
        >
            Create
        </button>
    </form>
</div>
@endsection
