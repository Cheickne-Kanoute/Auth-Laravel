@extends('base')

@section('title', 'Register')

@section('content')
    <div class="max-w-md mx-auto">
        @if ($errors->any())
            <div class="mb-4 p-3 rounded bg-red-50 border border-red-100 text-red-800">{{ $errors->first() }}</div>
        @endif

        <h1 class="text-2xl font-semibold mb-6">Inscription</h1>

        <form action="{{ route('register') }}" method="POST" class="space-y-4 bg-white p-6 rounded-lg shadow-sm">
            @csrf
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700">Nom</label>
                <input class="mt-1 block w-full border-gray-200 rounded-md shadow-sm p-2 border" type="text" name="name"
                    id="name" required>
                @error('name')
                    <span class="text-red text-xs-start">{{ $message }}</span>
                @enderror
            </div>
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                <input class="mt-1 block w-full border-gray-200 rounded-md shadow-sm p-2 border" type="email" name="email"
                    id="email" required>
                @error('email')
                    <span class="text-red text-xs-start">{{ $message }}</span>
                @enderror
            </div>
            <div>
                <label for="password" class="block text-sm font-medium text-gray-700">Mot de passe</label>
                <input class="mt-1 block w-full border-gray-200 rounded-md shadow-sm p-2 border" type="password"
                    name="password" id="password" required>
                @error('password')
                    <span class="text-red text-xs-start">{{ $message }}</span>
                @enderror
            </div>
            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Confirmer le mot de
                    passe</label>
                <input class="mt-1 block w-full border-gray-200 rounded-md shadow-sm p-2 border" type="password"
                    name="password_confirmation" id="password_confirmation" required>
                @error('password_confirmation')
                    <span class="text-red text-xs-start">{{ $message }}</span>
                @enderror
            </div>
            <div class="flex items-center justify-between">
                <a href="{{ route('login') }}" class="text-sm text-gray-600 hover:text-gray-900">Déjà un compte ?</a>
                <button type="submit"
                    class="px-4 py-2 rounded bg-indigo-600 text-white hover:bg-indigo-700">S'inscrire</button>
            </div>
        </form>
    </div>
@endsection