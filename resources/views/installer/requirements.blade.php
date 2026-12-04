@extends('installer.layout')

@section('title', 'Server requirements')

@section('content')
    <ul class="checks">
        <li class="{{ $phpSupported ? 'ok' : 'fail' }}">PHP 8.1 or newer {{ $phpSupported ? 'OK' : 'required' }}</li>
        @foreach ($extensions as $extension => $loaded)
            <li class="{{ $loaded ? 'ok' : 'fail' }}">{{ $extension }} {{ $loaded ? 'enabled' : 'missing' }}</li>
        @endforeach
    </ul>
    <div class="actions">
        @if ($requirementsMet)
            <a class="button" href="{{ route('installer.permissions') }}">Continue</a>
        @else
            <a class="button" href="{{ route('installer.requirements') }}">Check again</a>
        @endif
    </div>
@endsection
