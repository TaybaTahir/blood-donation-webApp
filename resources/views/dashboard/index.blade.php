@php use App\Models\Donation; @endphp
@extends('layouts.app')
@section('content')
    @include('components.errorMsg')
    @if(Auth::user() && Auth::user()->role == '0')
        @include('dashboard.admin')
    @elseif(Auth::user() && Auth::user()->role == '1')
        @include('dashboard.donor')
    @elseif(Auth::user() && Auth::user()->role == '2')
        @include('dashboard.recipient')
    @endif
@endsection
