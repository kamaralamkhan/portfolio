@extends('layouts.app')

@section('content')
  <section class="page-hero container">
    <nav class="breadcrumbs" aria-label="Breadcrumb">
      <a href="{{ route('home') }}">Home</a>
      <span aria-hidden="true">/</span>
      <span>Privacy Policy</span>
    </nav>
    <h1>Privacy Policy</h1>
    <p>Effective {{ date('F Y') }} · {{ $site['legal_name'] }}</p>
  </section>

  <section class="section" style="padding-top:10px;">
    <div class="container">
      <div class="detail-card" style="max-width:820px;">
        <h2>Information We Collect</h2>
        <p>When you submit our project enquiry form, we collect only the details you provide (name, email, phone/WhatsApp, company, requested service, budget, and project brief) so we can respond to your inquiry.</p>
        <h2>How We Use Your Details</h2>
        <p>Submitted information is used solely to communicate about your project and prepare a technical scope or proposal. We never sell, rent, or distribute contact details to third parties.</p>
        <h2>Contact</h2>
        <p>For privacy requests or data removal, email <a href="mailto:{{ $site['contact']['email'] }}" style="color:var(--color-primary);">{{ $site['contact']['email'] }}</a>.</p>
      </div>
    </div>
  </section>
@endsection
