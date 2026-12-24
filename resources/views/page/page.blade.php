@extends('layouts.all')

@section('main')
    <x-page-header :title="$page->translated('title')" />

    <section class="breadcrumbs_section">
        <div class="container">
            <x-breadcrumbs.main :title="$page->translated('title')"></x-breadcrumbs.main>
        </div>
    </section>

    <section>
        <div class="container text_styles">
            {!! $page->translated('description') !!}
        </div>
    </section>
@endsection
