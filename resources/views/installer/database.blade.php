@extends('installer.layout')

@section('title', 'Install application')

@section('content')
    <p>Vertscend CRM will run database migrations and seed the initial application records. Existing tables are not dropped.</p>
    <form method="post" action="{{ route('installer.install') }}">
        @csrf
        <div class="actions"><button type="submit">Install Vertscend CRM</button></div>
    </form>
@endsection
