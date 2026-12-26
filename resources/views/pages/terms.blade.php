@extends('layouts.app')

@section('content')
  <section class="page-hero container">
    <nav class="breadcrumbs" aria-label="Breadcrumb">
      <a href="{{ route('home') }}">Home</a>
      <span aria-hidden="true">/</span>
      <span>Terms of Service</span>
    </nav>
    <h1>Terms of Service</h1>
    <p>Effective {{ date('F Y') }} · {{ $site['legal_name'] }}</p>
  </section>

  <section class="section" style="padding-top:10px;">
    <div class="container">
      <div class="detail-card" style="max-width:820px;">
        <h2>Project Scope &amp; Delivery</h2>
        <p>All deliverables, timelines (including 7-day Starter launches), and payment milestones are confirmed in writing prior to project kickoff.</p>
        <h2>Code &amp; Asset Ownership</h2>
        <p>Upon completion of agreed milestones, clients receive full ownership and repository access for custom source code developed specifically for their project.</p>
        <h2>Contact</h2>
        <p>Questions regarding terms can be sent to <a href="mailto:{{ $site['contact']['email'] }}" style="color:var(--color-primary);">{{ $site['contact']['email'] }}</a>.</p>
      </div>
    </div>
  </section>
@endsection
