@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<h3>Welcome, {{ auth()->user()->name }}</h3>
<a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>
<form id="logout-form" method="POST" action="{{ route('logout') }}" class="d-none">@csrf</form>
@endsection