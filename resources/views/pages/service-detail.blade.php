@extends('layouts.app')

@section('content')
  <section class="page-hero container">
    <nav class="breadcrumbs" aria-label="Breadcrumb">
      <a href="{{ route('home') }}">Home</a>
      <span aria-hidden="true">/</span>
      <a href="{{ route('services') }}">Services</a>
      <span aria-hidden="true">/</span>
      <span>{{ $service['title'] }}</span>
    </nav>
    <span class="section-label">{{ $service['eyebrow'] }} · Service {{ $service['number'] }}</span>
    <h1>{{ $service['title'] }}</h1>
    <p style="max-width:650px;font-size:16px;">{{ $service['summary'] }}</p>
  </section>

  <section class="section" style="padding-top:16px;">
    <div class="container detail-layout">
      <div style="display:grid;gap:24px;">
        <div class="detail-card">
          <h2 style="font-size:26px;margin-bottom:10px;">The Problem We Solve</h2>
          <p style="margin-bottom:22px;">{{ $service['problem'] }}</p>
          <h2 style="font-size:26px;margin-bottom:10px;">Our Engineering Solution</h2>
          <p style="margin-bottom:0;">{{ $service['solution'] }}</p>
        </div>

        <div class="detail-card">
          <h2 style="font-size:24px;margin-bottom:16px;">Core Capabilities</h2>
          <ul class="work-points" style="gap:10px;">
            @foreach($service['capabilities'] as $cap)
              <li style="font-size:14px;">{{ $cap }}</li>
            @endforeach
          </ul>
          <div class="work-stack" style="margin-top:20px;margin-bottom:0;">
            @foreach($service['stack'] as $tech)
              <span>{{ $tech }}</span>
            @endforeach
          </div>
        </div>

        @if(!empty($service['faqs']))
          <div class="detail-card">
            <h2 style="font-size:24px;margin-bottom:16px;">Service FAQs</h2>
            <div class="faq-list">
              @foreach($service['faqs'] as $faq)
                <details open>
                  <summary>{{ $faq['q'] }} <span class="faq-plus" aria-hidden="true">+</span></summary>
                  <p>{{ $faq['a'] }}</p>
                </details>
              @endforeach
            </div>
          </div>
        @endif
      </div>

      <aside class="detail-sidebar">
        <div class="detail-card" style="border-color:color-mix(in srgb, var(--color-primary) 28%, var(--color-border));">
          <h2 style="font-size:22px;margin-bottom:14px;">Key Deliverables</h2>
          <ul class="work-points" style="gap:10px;margin-bottom:22px;">
            @foreach($service['deliverables'] as $del)
              <li>{{ $del }}</li>
            @endforeach
          </ul>
          <a href="{{ route('contact') }}?service={{ urlencode($service['title']) }}" class="button" style="width:100%;">
            Scope This Service <x-icon name="arrow-up-right" />
          </a>
        </div>

        <div class="detail-card">
          <h3 style="font-size:17px;margin-bottom:12px;">Other Services</h3>
          <div style="display:grid;gap:10px;">
            @foreach($otherServices as $other)
              <a href="{{ route('service.show', $other['slug']) }}" class="text-link">{{ $other['title'] }} <x-icon name="arrow-right" /></a>
            @endforeach
          </div>
        </div>
      </aside>
    </div>
  </section>

  @if($relatedProjects->isNotEmpty())
    <section class="section section-alt">
      <div class="container">
        <div class="section-heading">
          <div>
            <span class="section-label">Proven Work</span>
            <h2>Related Case Studies</h2>
          </div>
          <a href="{{ route('work') }}" class="text-link">All projects <x-icon name="arrow-right" /></a>
        </div>
        <div class="work-grid">
          @foreach($relatedProjects as $project)
            <x-project-card :project="$project" :showCategoryFilter="false" />
          @endforeach
        </div>
      </div>
    </section>
  @endif

  <x-cta-band />
@endsection
