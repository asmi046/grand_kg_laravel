<section class="services section" id="services" aria-labelledby="services-title">
    <div class="container">
        <div class="section-heading">
            <p class="eyebrow">{{ __('Практики') }}</p>
            <h2 id="services-title">{{ __('Услуги юридическим лицам') }}</h2>
        </div>
        <div class="services-grid">
            @foreach ($services as $index => $service)
                <x-service-card :title="$service->translated('title')" :slug="localized_route('services.show', $service->slug)" :icon="$service->icon" :description="$service->translated('short_description')"
                    :number="$index + 1" />
            @endforeach
            <x-service-card title="{{ __('Авторское право') }}" :slug="localized_route('author-rights.index')" icon="law-52"
                description="{{ __('Комплексная защита авторских прав, включая консультации и сопровождение в судах.') }}"
                number="5" />
        </div>
    </div>
</section>
