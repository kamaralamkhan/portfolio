@extends('layouts.app')

@section('content')
  <section class="page-hero container" style="padding-bottom:96px;min-height:65vh;">
    <span class="section-label">Error 404</span>
    <h1>Page not found.</h1>
    <p style="max-width:520px;font-size:16px;margin-bottom:28px;">The page you requested may have moved during our site upgrade. Explore our services, live portfolio, or get in touch below.</p>
    <div style="display:flex;gap:14px;flex-wrap:wrap;">
      <a href="{{ route('home') }}" class="button">Return Home <x-icon name="arrow-right" /></a>
      <a href="{{ route('work') }}" class="button button-outline">View Portfolio</a>
      <a href="{{ route('contact') }}" class="button button-outline">Contact Us</a>
    </div>
  </section>
@endsection
