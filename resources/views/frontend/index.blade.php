@extends('layouts.frontend')

@section('title', 'NAKA Home Dekor')

@section('description', 'Premium Interior Design & Custom Furniture')

@section('content')

<x-frontend.hero />

<x-frontend.trusted :services="$services" />

<x-frontend.about />

<x-frontend.stats />

<x-frontend.services :services="$services" />

<x-frontend.portfolio :portfolios="$portfolios" />

<x-frontend.testimonial :reviews="$reviews" />

<x-frontend.contact :services="$services" />

<x-frontend.cta />

@endsection
