@extends('layouts.all')

@section('main')
    <x-page-header title="{{ __('О компании') }}" />
    <section class="breadcrumbs_section">
        <div class="container">
            <x-breadcrumbs.main title="{{ __('О компании') }}"></x-breadcrumbs.main>
        </div>
    </section>

    <x-about-section :block="$blocks['intro'] ?? null" />
@endsection
