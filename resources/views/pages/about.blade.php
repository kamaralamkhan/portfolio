@extends('layouts.app')

@section('content')
  <section class="page-hero container">
    <nav class="breadcrumbs" aria-label="Breadcrumb">
      <a href="{{ route('home') }}">Home</a>
      <span aria-hidden="true">/</span>
      <span>About</span>
    </nav>
    <span class="section-label">Agency + Founder Story</span>
    <h1>NeuraCraft &amp; {{ $site['founder']['name'] }}</h1>
    <p style="max-width:680px;font-size:16px;">{{ $site['founder']['bio'] }}</p>
    <div style="display:flex;gap:12px;flex-wrap:wrap;margin-top:22px;">
      <a href="{{ $site['social']['github'] }}" target="_blank" rel="noopener noreferrer" class="button button-small"><x-icon name="github" /> GitHub</a>
      <a href="{{ $site['social']['linkedin'] }}" target="_blank" rel="noopener noreferrer" class="button button-small button-outline"><x-icon name="linkedin" /> LinkedIn</a>
      <a href="{{ $site['social']['portfolio'] }}" target="_blank" rel="noopener noreferrer" class="button button-small button-outline">Personal Portfolio ↗</a>
    </div>
  </section>

  <section class="section" style="padding-top:10px;">
    <div class="container detail-layout">
      <div style="display:grid;gap:24px;">
        <div class="detail-card">
          <h2 style="font-size:26px;margin-bottom:18px;">Professional Experience</h2>
          <div class="founder-exp-list">
            @foreach($site['founder']['experience'] as $exp)
              <div class="founder-exp-item">
                <strong>{{ $exp['company'] }}</strong>
                <span>{{ $exp['role'] }} · {{ $exp['period'] }}</span>
                <ul class="work-points" style="margin-top:8px;margin-bottom:0;">
                  @foreach($exp['points'] as $pt)
                    <li>{{ $pt }}</li>
                  @endforeach
                </ul>
              </div>
            @endforeach
          </div>
        </div>

        <div class="detail-card">
          <h2 style="font-size:24px;margin-bottom:14px;">Education</h2>
          @foreach($site['founder']['education'] as $edu)
            <div>
              <strong style="display:block;font-size:15px;">{{ $edu['degree'] }}</strong>
              <span style="color:var(--color-primary);font-size:13px;font-weight:600;">{{ $edu['institution'] }}</span>
              <p style="font-size:13px;margin:4px 0 0;">{{ $edu['period'] }}</p>
            </div>
          @endforeach
        </div>
      </div>

      <aside class="detail-sidebar">
        <div class="detail-card" style="border-color:color-mix(in srgb, var(--color-primary) 28%, var(--color-border));">
          <h2 style="font-size:20px;margin-bottom:14px;">Verified Certifications</h2>
          <ul class="work-points" style="gap:10px;margin-bottom:22px;">
            @foreach($site['founder']['certifications'] as $cert)
              <li>{{ $cert }}</li>
            @endforeach
          </ul>
          <a href="{{ route('work') }}" class="button" style="width:100%;">Explore Shipped Work <x-icon name="arrow-right" /></a>
        </div>
      </aside>
    </div>
  </section>

  <x-credentials-section />
  <x-cta-band />
@endsection
