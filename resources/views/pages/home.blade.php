@extends('layouts.app')

@section('content')
<div class="text-center">
    <h1 class="display-4">Welcome to Our Website</h1>
    <p class="lead">Professional  aLaravel Landing Page</p>
    <a href="{{ route('services') }}" class="btn btn-primary">Explore Services</a>
</div>
@endsection
