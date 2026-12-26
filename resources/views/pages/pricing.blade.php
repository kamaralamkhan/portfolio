@extends('layouts.app')

@section('content')
  <section class="page-hero container">
    <nav class="breadcrumbs" aria-label="Breadcrumb">
      <a href="{{ route('home') }}">Home</a>
      <span aria-hidden="true">/</span>
      <span>Pricing</span>
    </nav>
    <span class="section-label">India &amp; Global Pricing</span>
    <h1>Transparent packages starting at ₹14,999 with 7-day Starter delivery.</h1>
    <p style="max-width:640px;font-size:16px;">Every build includes responsive layout QA, semantic HTML, technical SEO metadata, clean code ownership, and post-launch support.</p>
  </section>

  <section class="section" style="padding-top:16px;">
    <div class="container">
      <div class="package-grid">
        @foreach($site['pricing'] as $tier)
          <article class="package-card {{ $tier['featured'] ? 'is-featured' : '' }}">
            <span class="package-badge">{{ $tier['badge'] }}</span>
            <h2>{{ $tier['name'] }}</h2>
            <div class="package-price">{{ $tier['price'] }}</div>
            <span class="package-unit">{{ $tier['unit'] }}</span>
            <p>{{ $tier['description'] }}</p>
            <ul>
              @foreach($tier['features'] as $feat)
                <li><x-icon name="check" /> <span>{{ $feat }}</span></li>
              @endforeach
            </ul>
            <a href="{{ route('contact') }}?plan={{ urlencode($tier['name']) }}" class="button {{ $tier['featured'] ? '' : 'button-outline' }}">
              {{ $tier['cta'] }} <x-icon name="arrow-up-right" />
            </a>
          </article>
        @endforeach
      </div>
    </div>
  </section>

  <x-cta-band />
  <x-contact-section />
@endsection
