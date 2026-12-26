@extends('layouts.app')

@section('content')
  <section class="page-hero container">
    <nav class="breadcrumbs" aria-label="Breadcrumb">
      <a href="{{ route('home') }}">Home</a>
      <span aria-hidden="true">/</span>
      <span>Services</span>
    </nav>
    <span class="section-label">Commercial Capabilities</span>
    <h1>Web engineering, SaaS, Python automation &amp; SEO under one roof.</h1>
    <p style="max-width:640px;font-size:16px;">Every service is designed to ship cleanly, stay maintainable via centralized configuration, and generate measurable client enquiries or operational leverage.</p>
  </section>

  <section class="section" style="padding-top:20px;">
    <div class="container">
      <div class="family-grid">
        @foreach($services as $svc)
          <a href="{{ route('service.show', $svc['slug']) }}" class="family-card reveal">
            <x-service-art :variant="$loop->index" :label="$svc['eyebrow']" />
            <span class="family-number">{{ $svc['number'] }}</span>
            <h2>{{ $svc['title'] }}</h2>
            <p>{{ $svc['summary'] }}</p>
            <span class="card-bottom">Explore service <x-icon name="arrow-up-right" /></span>
          </a>
        @endforeach
      </div>
    </div>
  </section>

  <x-cta-band />
  <x-contact-section />
@endsection
