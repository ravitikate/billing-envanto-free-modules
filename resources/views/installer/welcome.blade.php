@extends('installer.layout')

@section('title', 'Set up Vertscend CRM')

@section('content')
    <p>This setup will check the server, configure the database, and run application migrations and seeders.</p>
    <div class="actions">
        <a class="button" href="{{ route('installer.requirements') }}">Start setup</a>
    </div>
@endsection
