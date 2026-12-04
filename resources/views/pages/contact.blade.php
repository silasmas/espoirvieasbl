@extends('layouts.public')

@section('title', 'Nous contacter - Espoir Vie ASBL')

@section('content')

    <x-breadcrumb
        title="Nous contacter"
        :items="[
            ['route' => 'home', 'label' => 'Accueil'],
            ['label' => 'Nous contacter']
        ]"
    />


<!-- CONTACT INFOS SECTION START -->
<div class="ul-contact-infos">
    <div class="ul-section-spacing ul-container">
        <div class="row row-cols-md-3 row-cols-2 row-cols-xxs-1 ul-bs-row">
            <!-- single info -->
            @if(site_whatsapp_number() !== '')
            <div class="col">
                <div class="ul-contact-info">
                    <div class="icon"><i class="flaticon-phone-call"></i></div>
                    <div class="txt">
                        <span class="title">WhatsApp</span>
                        <a href="{{ site_whatsapp_url() }}" target="_blank" rel="noopener noreferrer">{{ site_whatsapp_display() }}</a>
                    </div>
                </div>
            </div>
            @elseif(site_phone() !== '')
            <div class="col">
                <div class="ul-contact-info">
                    <div class="icon"><i class="flaticon-phone-call"></i></div>
                    <div class="txt">
                        <span class="title">Numéro de téléphone</span>
                        <a href="tel:{{ preg_replace('/\s+/', '', site_phone()) }}">{{ site_phone() }}</a>
                    </div>
                </div>
            </div>
            @endif
            <div class="col">
                <div class="ul-contact-info">
                    <div class="icon"><i class="flaticon-comment"></i></div>
                    <div class="txt">
                        <span class="title">Adresse email</span>
                        <a href="mailto:{{ site_email() }}">{{ site_email() }}</a>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="ul-contact-info">
                    <div class="icon"><i class="flaticon-location"></i></div>
                    <div class="txt">
                        <span class="title">Adresse</span>
                        <span class="descr">{{ site_address() }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- CONTACT INFOS SECTION END -->


<!-- MAPS SECTION START -->
@if(site_visible('contact.map'))
<div class="ul-contact-map">
    <iframe src="{{ site_map_embed() }}" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
</div>
@endif
<!-- MAPS SECTION END -->


<!-- CONTACT SECTION START -->
<section class="ul-inner-contact ul-section-spacing">
    @include('parties.page-intro', ['key' => 'contact.intro'])

    <div class="ul-inner-contact-container">
        @include('parties.whatsapp-contact-button')
    </div>
</section>
<!-- CONTACT SECTION END -->

@endsection
