@extends('layouts.app')

@section('content')
  <section class="page-hero container">
    <nav class="breadcrumbs" aria-label="Breadcrumb">
      <a href="{{ route('home') }}">Home</a>
      <span aria-hidden="true">/</span>
      <a href="{{ route('work') }}">Portfolio</a>
      <span aria-hidden="true">/</span>
      <span>{{ $project['title'] }}</span>
    </nav>
    <span class="section-label">{{ $project['category_label'] }} · {{ $project['industry'] }}</span>
    <h1>{{ $project['title'] }}</h1>
    <p style="max-width:680px;font-size:16px;">{{ $project['summary'] }}</p>
    <div style="display:flex;gap:12px;flex-wrap:wrap;margin-top:22px;">
      @if(!empty($project['live_url']))
        <a href="{{ $project['live_url'] }}" target="_blank" rel="noopener noreferrer" class="button">
          Visit Live Site <x-icon name="arrow-up-right" />
        </a>
      @endif
      @if(!empty($project['secondary_url']))
        <a href="{{ $project['secondary_url'] }}" target="_blank" rel="noopener noreferrer" class="button button-outline">
          Companion Domain ↗
        </a>
      @endif
      @if(!empty($project['github_url']))
        <a href="{{ $project['github_url'] }}" target="_blank" rel="noopener noreferrer" class="button button-outline">
          <x-icon name="github" /> View on GitHub
        </a>
      @endif
    </div>
  </section>

  <section class="section" style="padding-top:10px;">
    <div class="container detail-layout">
      <div style="display:grid;gap:24px;">
        @if(!empty($project['thumbnail']))
          <div class="detail-card" style="padding:12px;">
            <img src="{{ asset($project['thumbnail']) }}" alt="{{ $project['title'] }} visual preview" width="960" height="600" style="width:100%;border-radius:14px;">
          </div>
        @endif

        <div class="detail-card">
          <h2 style="font-size:25px;margin-bottom:12px;">What Was Engineered</h2>
          <ul class="work-points" style="gap:10px;margin-bottom:24px;">
            @foreach($project['what_we_did'] as $point)
              <li style="font-size:14px;">{{ $point }}</li>
            @endforeach
          </ul>

          <h2 style="font-size:24px;margin-bottom:10px;">Challenge</h2>
          <p style="margin-bottom:20px;">{{ $project['challenge'] }}</p>

          <h2 style="font-size:24px;margin-bottom:10px;">Architecture &amp; Execution</h2>
          <p style="margin-bottom:0;">{{ $project['solution'] }}</p>
        </div>
      </div>

      <aside class="detail-sidebar">
        <div class="detail-card" style="border-color:color-mix(in srgb, var(--color-primary) 28%, var(--color-border));">
          <h2 style="font-size:20px;margin-bottom:14px;">Project Highlights</h2>
          <div class="work-stack" style="margin-bottom:18px;">
            @foreach($project['metrics'] as $metric)
              <span>{{ $metric }}</span>
            @endforeach
          </div>

          <h3 style="font-size:15px;margin-bottom:10px;">Technology Stack</h3>
          <div class="work-stack" style="margin-bottom:22px;">
            @foreach($project['stack'] as $tech)
              <span>{{ $tech }}</span>
            @endforeach
          </div>

          <a href="{{ route('contact') }}?service={{ urlencode($project['category_label']) }}" class="button" style="width:100%;">
            Build Something Similar <x-icon name="arrow-up-right" />
          </a>
        </div>
      </aside>
    </div>
  </section>

  @if($relatedProjects->isNotEmpty())
    <section class="section section-alt">
      <div class="container">
        <div class="section-heading">
          <div>
            <span class="section-label">More Work</span>
            <h2>Related Projects</h2>
          </div>
          <a href="{{ route('work') }}" class="text-link">All projects <x-icon name="arrow-right" /></a>
        </div>
        <div class="work-grid">
          @foreach($relatedProjects as $rel)
            <x-project-card :project="$rel" :showCategoryFilter="false" />
          @endforeach
        </div>
      </div>
    </section>
  @endif

  <x-cta-band />
@endsection
