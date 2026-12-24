@extends('layouts.all')

@section('main')
    <x-page-header title="{{ __('Услуги') }}" />
    <section class="breadcrumbs_section">
        <div class="container">
            <x-breadcrumbs.main title="{{ __('Услуги') }}"></x-breadcrumbs.main>
        </div>
    </section>

    <x-services />

    <x-services-cta />
@endsection
