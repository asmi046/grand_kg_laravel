@extends('layouts.all')

@php
    $title = "";
    $description = "";
@endphp

@section('title', $title)
@section('description', $description)

@section('main')
    <x-hero />
    <x-advantages />
    <x-about />
    <x-services />
    <x-cases />
    <x-services-cta />
@endsection

