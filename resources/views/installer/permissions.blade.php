@extends('installer.layout')

@section('title', 'Directory permissions')

@section('content')
    <p>The following directories must be writable by the web server.</p>
    <ul class="checks">
        @foreach ($permissions as $path => $writable)
            <li class="{{ $writable ? 'ok' : 'fail' }}">{{ $path }} {{ $writable ? 'writable' : 'not writable' }}</li>
        @endforeach
    </ul>
    <div class="actions">
        @if ($permissionsMet)
            <a class="button" href="{{ route('installer.environment') }}">Continue</a>
        @else
            <a class="button" href="{{ route('installer.permissions') }}">Check again</a>
        @endif
    </div>
@endsection
