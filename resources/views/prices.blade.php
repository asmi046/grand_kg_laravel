@extends('layouts.all')

@section('main')
    <x-page-header title="{{ __('Цены на юридические услуги') }}" />
    <section class="breadcrumbs_section">
        <div class="container">
            <x-breadcrumbs.main title="{{ __('Прайс') }}"></x-breadcrumbs.main>
        </div>
    </section>

    <section class="prices_section section">
        <div class="container">
            <table class="price-table">
                <thead>
                    <tr>
                        <th>{{ __('Наименование услуги') }}</th>
                        <th>{{ __('Стоимость') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($priceOffers as $index => $offer)
                        <tr class="{{ $index % 2 === 0 ? 'even' : 'odd' }}">
                            <td>{{ $offer->translated('title') }}</td>
                            <td>{{ number_format($offer->price, 0, ',', ' ') }} {{ __('руб.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    <x-services-cta />
@endsection
