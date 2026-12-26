@extends('layouts.app')

@section('content')
  <section class="page-hero container" style="padding-bottom:10px;">
    <nav class="breadcrumbs" aria-label="Breadcrumb">
      <a href="{{ route('home') }}">Home</a>
      <span aria-hidden="true">/</span>
      <span>Contact</span>
    </nav>
    <span class="section-label">Start a Project</span>
    <h1>Let’s scope your website, SaaS, or automation build.</h1>
    <p style="max-width:620px;font-size:16px;">Looking for a 7-day Starter website at ₹14,999 or a custom Laravel/Next.js/Python build? Send your brief below or message us directly on WhatsApp.</p>
  </section>

  <x-contact-section />
@endsection
