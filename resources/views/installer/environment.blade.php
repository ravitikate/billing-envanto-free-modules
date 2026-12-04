@extends('installer.layout')

@section('title', 'Database configuration')

@section('content')
    <form method="post" action="{{ route('installer.environment.save') }}">
        @csrf
        <div class="field">
            <label for="app_url">Application URL</label>
            <input id="app_url" name="app_url" type="url" required value="{{ old('app_url', config('app.url')) }}">
        </div>
        <div class="field">
            <label for="host">Database host</label>
            <input id="host" name="host" required value="{{ old('host', '127.0.0.1') }}">
        </div>
        <div class="field">
            <label for="port">Database port</label>
            <input id="port" name="port" type="number" min="1" max="65535" required value="{{ old('port', '3306') }}">
        </div>
        <div class="field">
            <label for="database">Database name</label>
            <input id="database" name="database" required value="{{ old('database') }}">
        </div>
        <div class="field">
            <label for="username">Database username</label>
            <input id="username" name="username" required value="{{ old('username') }}">
        </div>
        <div class="field">
            <label for="password">Database password</label>
            <input id="password" name="password" type="password">
        </div>
        <div class="actions"><button type="submit">Save and test connection</button></div>
    </form>
@endsection
