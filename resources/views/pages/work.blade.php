@extends('layouts.app')

@section('content')
  <section class="page-hero container">
    <nav class="breadcrumbs" aria-label="Breadcrumb">
      <a href="{{ route('home') }}">Home</a>
      <span aria-hidden="true">/</span>
      <span>Portfolio</span>
    </nav>
    <span class="section-label">Website Development &amp; Custom Business Solutions</span>
    <h1>Client websites, SaaS platforms &amp; custom business automation work.</h1>
    <p style="max-width:660px;font-size:16px;">Every project below includes real visual previews, architectural notes on what was built, and verified live or GitHub repository links across legal-tech, edtech, wellness, healthcare, manufacturing, and AI automation.</p>
    <div style="display:flex;gap:12px;flex-wrap:wrap;margin-top:20px;">
      <a href="{{ $site['social']['github'] }}" target="_blank" rel="noopener noreferrer" class="button button-small"><x-icon name="github" /> GitHub (26 Repos)</a>
      <a href="{{ $site['social']['linkedin'] }}" target="_blank" rel="noopener noreferrer" class="button button-small button-outline"><x-icon name="linkedin" /> LinkedIn Profile</a>
    </div>
  </section>

  <section class="section" style="padding-top:12px;">
    <div class="container">
      <div class="section-heading" style="margin-bottom:24px;">
        <div>
          <span class="section-label">Browse by Category</span>
          <h2>Shipped Websites, SaaS &amp; Business Automation Builds</h2>
        </div>
        <div class="section-heading-aside">
          <p>Filter all {{ count($projects) }} production projects by discipline or open any case study for architecture details.</p>
        </div>
      </div>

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

  <section class="section section-alt" aria-labelledby="work-geo-heading">
    <div class="container">
      <div class="section-heading" style="margin-bottom:28px;">
        <div>
          <span class="section-label">Quick Answers</span>
          <h2 id="work-geo-heading">How we build websites &amp; custom business solutions</h2>
        </div>
      </div>

      <div class="industries-grid">
        <div class="industry-card">
          <h3>What types of websites and business software do you build?</h3>
          <p>NeuraCraft builds conversion-focused business websites, multi-portal Laravel and Next.js SaaS marketplaces (with Razorpay and Stripe), headless CMS portals, Chrome extensions, CRM API bridges, and Python automation bots.</p>
        </div>
        <div class="industry-card">
          <h3>How quickly can a new website launch and what does it cost?</h3>
          <p>Our India Starter website package launches in 7 days starting at ₹14,999 with responsive UI, technical SEO, Schema.org, and WhatsApp lead capture. Full multi-page Growth (₹34,999) and Business/SaaS systems (₹64,999+) follow clear milestone schedules.</p>
        </div>
        <div class="industry-card">
          <h3>Who leads engineering and how are projects maintained?</h3>
          <p>All architecture is led by Kamar Alam Khan (IIT NPTEL, IBM SkillsBuild, and 5★ HackerRank Python certified) using centralized configs, clean Laravel/Next.js codebases, and GitHub version control with post-launch support.</p>
        </div>
      </div>
    </div>
  </section>

  <x-cta-band />
@endsection
