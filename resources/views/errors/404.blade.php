@extends('layouts.app')

@section('content')
<div style="text-align: center; padding: 100px;">
    <h1 style="font-size: 72px;">404</h1>
    <p style="font-size: 24px;">Page not found.</p>
    <a href="{{ url('/') }}">Back to Home</a>
</div>
@endsection
