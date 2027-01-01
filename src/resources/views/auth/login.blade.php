@extends('layouts.cms')

@section('title', 'Sign in')

@section('content')
    <div class="mx-auto mt-12 max-w-md rounded-xl border border-slate-200 bg-white p-8 shadow-sm">
        <p class="mb-2 font-semibold text-sea-ocean">beachCMS</p>
        <h1 class="mb-6 text-3xl font-bold">Sign in</h1>
        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf
            <div>
                <label for="email" class="mb-1 block font-medium">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required autofocus
                    class="w-full rounded border border-slate-400 px-3 py-2 focus:outline-2 focus:outline-sea-ocean">
                @error('email') <p role="alert" class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="password" class="mb-1 block font-medium">Password</label>
                <input id="password" name="password" type="password" autocomplete="current-password" required
                    class="w-full rounded border border-slate-400 px-3 py-2 focus:outline-2 focus:outline-sea-ocean">
                @error('password') <p role="alert" class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
            </div>
            <label class="flex items-center gap-2">
                <input type="checkbox" name="remember" value="1" class="accent-sea-ocean"> Remember me
            </label>
            <button type="submit" class="w-full cursor-pointer rounded bg-sea-ocean px-4 py-2 font-semibold text-white focus-visible:outline-2 focus-visible:outline-offset-2">Sign in</button>
        </form>
    </div>
@endsection
