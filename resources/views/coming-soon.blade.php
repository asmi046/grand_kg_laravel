@extends('layouts.all')

@section('main')
    <div class="placeholder">
        <img class="placeholder__logo" src="{{ asset('/img/logo.png') }}" alt="{{ __('Логотип') }}">
        <h1 class="placeholder__title">{{ __('Сайт находится в разработке') }}</h1>
    </div>
@endsection
