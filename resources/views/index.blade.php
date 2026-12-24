@extends('layouts.all')

@php
    $title = "";
    $description = "";
@endphp

@section('title', $title ?? '')
@section('description', $description ?? '')

@section('main')
    <x-hero :block="$blocks['hero'] ?? null" />
    <x-advantages :block="$blocks['advantages'] ?? null" />
    <x-about :block="$blocks['about'] ?? null" />
    <x-services />
    <x-cases />
    <x-services-cta :block="$blocks['cta'] ?? null" />
@endsection

