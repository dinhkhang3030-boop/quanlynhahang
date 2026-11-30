@extends('layouts.frontend')

@section('title', 'Trang chủ')

@section('content')
    <!-- HERO SECTION -->
    <x-frontend.hero />

    <!-- BESTSELLER SECTION -->
    <x-frontend.bestseller />

    <!-- ABOUT SECTION -->
    <x-frontend.about />

    <!-- GALLERY SECTION -->
    <x-frontend.gallery />

    <!-- BOOKING CTA SECTION -->
    <x-frontend.booking-cta />
@endsection
