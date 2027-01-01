@extends('layouts.cms')

@section('title', 'Dashboard')

@section('content')
    <h1 class="text-3xl font-bold">Dashboard</h1>
    <p class="mt-3">Signed in as {{ auth()->user()->name }} · {{ ucfirst(auth()->user()->role->value) }}</p>
    @can('manage-users')
        <a href="{{ route('cms.users.index') }}" class="mt-6 inline-block rounded bg-sea-ocean px-4 py-2 font-semibold text-white">Manage users</a>
    @endcan
@endsection
