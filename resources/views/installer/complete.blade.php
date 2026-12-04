@extends('installer.layout')

@section('title', 'Setup complete')

@section('content')
    <p>Vertscend CRM has been installed. The setup page is now disabled.</p>
    <div class="actions"><a class="button" href="{{ route('login') }}">Go to sign in</a></div>
@endsection
