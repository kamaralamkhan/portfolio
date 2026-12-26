@extends('layouts.app')

@section('content')
  <section class="page-hero container">
    <nav class="breadcrumbs" aria-label="Breadcrumb">
      <a href="{{ route('home') }}">Home</a>
      <span aria-hidden="true">/</span>
      <span>Portfolio</span>
    </nav>
    <span class="section-label">Verified Shipped Projects</span>
    <h1>Client websites, SaaS platforms, Python bots &amp; GitHub repositories.</h1>
    <p style="max-width:650px;font-size:16px;">Every project below includes real visual previews, architectural notes on what was built, and verified live or GitHub repository links.</p>
    <div style="display:flex;gap:12px;flex-wrap:wrap;margin-top:20px;">
      <a href="{{ $site['social']['github'] }}" target="_blank" rel="noopener noreferrer" class="button button-small"><x-icon name="github" /> GitHub (26 Repos)</a>
      <a href="{{ $site['social']['linkedin'] }}" target="_blank" rel="noopener noreferrer" class="button button-small button-outline"><x-icon name="linkedin" /> LinkedIn Profile</a>
    </div>
  </section>

  <section class="section" style="padding-top:12px;">
    <div class="container">
      <div class="filter-bar" data-filter-group role="group" aria-label="Filter projects">
        <button type="button" class="filter-btn" data-filter="all" aria-pressed="true">All Work ({{ count($projects) }})</button>
        <button type="button" class="filter-btn" data-filter="websites" aria-pressed="false">Websites &amp; Portals</button>
        <button type="button" class="filter-btn" data-filter="saas" aria-pressed="false">SaaS Platforms</button>
        <button type="button" class="filter-btn" data-filter="automation" aria-pressed="false">AI, Python &amp; Automation</button>
        <button type="button" class="filter-btn" data-filter="opensource" aria-pressed="false">GitHub &amp; Open Source</button>
      </div>

      <div class="work-grid">
        @foreach($projects as $project)
          <x-project-card :project="$project" />
        @endforeach
      </div>
    </div>
  </section>

  <x-cta-band />
@endsection
