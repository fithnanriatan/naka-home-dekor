@extends('layouts.frontend')

@section('title','NAKA Home Dekor')

@section('description','Premium Interior Design & Custom Furniture')

@section('content')

<x-frontend.hero />

<x-frontend.trusted />

<x-frontend.about />

<x-frontend.stats />

<x-frontend.services :services="$services ?? collect()" />

<x-frontend.portfolio />

<x-frontend.testimonial />

<x-frontend.cta />

<x-frontend.contact :services="$services ?? collect()" />

@endsection