@php
  $theme = config('theme');
  $site  = $site ?? config('site');
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="referrer" content="strict-origin-when-cross-origin">
  {!! SEOMeta::generate() !!}
  {!! OpenGraph::generate() !!}
  {!! Twitter::generate() !!}
  {!! JsonLd::generate() !!}
  @stack('schema')
  <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}?v=20261227">
  <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}?v=20261227">
  <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}?v=20261227">
  <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}?v=20261227">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
  <style>
    :root {
      --color-primary: {{ $theme['primary'] }};
      --color-primary-dark: {{ $theme['primary_dark'] }};
      --color-primary-light: {{ $theme['primary_light'] }};
      --color-secondary: {{ $theme['secondary'] }};
      --color-accent: {{ $theme['accent'] }};
      --color-gold: {{ $theme['gold'] }};
      --color-heading: {{ $theme['heading'] }};
      --color-text: {{ $theme['text'] }};
      --color-muted: {{ $theme['muted'] }};
      --color-background: {{ $theme['background'] }};
      --color-surface: {{ $theme['surface'] }};
      --color-surface-alt: {{ $theme['surface_alt'] }};
      --color-surface-mint: {{ $theme['surface_mint'] ?? '#EFF6F5' }};
      --color-border: {{ $theme['border'] }};
      --color-success: {{ $theme['success'] }};
      --color-error: {{ $theme['error'] }};
      --theme-font-heading: '{{ $theme['font_heading'] }}';
      --theme-font-body: '{{ $theme['font_body'] }}';
      --radius: {{ $theme['radius'] }};
      --motion-ms: {{ $theme['motion_ms'] }};
      --theme-shadow: {{ $theme['shadow'] }};
      --theme-shadow-hover: {{ $theme['shadow_hover'] }};
    }
  </style>
  <link rel="stylesheet" href="{{ asset('css/app.css') }}?v=20261227">
  @stack('head')
</head>
<body>
  <div class="scroll-progress" aria-hidden="true"></div>
  <a href="#main" class="skip-link">Skip to main content</a>

  <header class="island-wrap">
    <div class="island">
      <a class="wordmark" href="{{ route('home') }}" aria-label="{{ $site['name'] }} home">
        <span class="brand-symbol-svg" aria-hidden="true">
          <x-brand-logo :size="36" uid="hdr" />
        </span>
        <span>NeuraCraft<span class="wordmark-dot">.</span></span>
      </a>

      <nav class="desktop-nav" aria-label="Main navigation">
        <button type="button" data-menu-toggle="services" aria-expanded="false" aria-controls="services-menu">
          Services <x-icon name="chevron-down" class="nav-chevron" />
        </button>
        <button type="button" data-menu-toggle="work" aria-expanded="false" aria-controls="work-menu">
          Work &amp; Pricing <x-icon name="chevron-down" class="nav-chevron" />
        </button>
        <a href="{{ route('work') }}" @if(request()->routeIs('work*')) aria-current="page" @endif>Portfolio</a>
        <a href="{{ route('pricing') }}" @if(request()->routeIs('pricing')) aria-current="page" @endif>Pricing</a>
        <a href="{{ route('about') }}" @if(request()->routeIs('about')) aria-current="page" @endif>About</a>
        <a href="{{ route('contact') }}" @if(request()->routeIs('contact')) aria-current="page" @endif>Contact</a>
      </nav>

      <div class="header-actions">
        <a class="header-social" href="{{ $site['social']['github'] }}" target="_blank" rel="noopener noreferrer" aria-label="GitHub profile (opens in new tab)" title="GitHub">
          <x-icon name="github" />
        </a>
        <a class="header-social" href="{{ $site['social']['linkedin'] }}" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn profile (opens in new tab)" title="LinkedIn">
          <x-icon name="linkedin" />
        </a>
        <a class="button button-small" href="{{ route('contact') }}">
          Start a Project <x-icon name="arrow-up-right" />
        </a>
        <button type="button" class="mobile-toggle" data-menu-toggle="mobile" aria-expanded="false" aria-controls="mobile-menu" aria-label="Toggle navigation">
          <x-icon name="menu" />
        </button>
      </div>
    </div>

    {{-- Services Mega Menu --}}
    <div id="services-menu" class="mega-menu" hidden>
      <div class="mega-intro">
        <div>
          <span class="section-label">Engineering &amp; Growth</span>
          <p class="mega-title">One focused team. Every layer connected.</p>
        </div>
        <a class="text-link" href="{{ route('services') }}">All services <x-icon name="arrow-up-right" /></a>
      </div>
      <div class="mega-links">
        @foreach(config('services_data') as $svc)
          <a class="mega-link-card" href="{{ route('service.show', $svc['slug']) }}">
            <strong>{{ $svc['title'] }}</strong>
            <span>{{ Str::limit($svc['summary'], 78) }}</span>
          </a>
        @endforeach
      </div>
    </div>

    {{-- Work & Pricing Mega Menu --}}
    <div id="work-menu" class="mega-menu" hidden>
      <div class="mega-intro">
        <div>
          <span class="section-label">Proven Ship Record</span>
          <p class="mega-title">Live websites, SaaS portals &amp; Python bots.</p>
        </div>
        <a class="text-link" href="{{ route('work') }}">View all {{ count(config('projects_data')) }} projects <x-icon name="arrow-up-right" /></a>
      </div>
      <div class="mega-links">
        <a class="mega-link-card" href="{{ route('work') }}">
          <strong>All Client &amp; SaaS Work</strong>
          <span>Filter live websites, SaaS apps, Python automation &amp; GitHub repos.</span>
        </a>
        <a class="mega-link-card" href="{{ route('pricing') }}">
          <strong>India Pricing (from ₹14,999)</strong>
          <span>7-day express Starter launch, Growth, Business &amp; custom SaaS.</span>
        </a>
        <a class="mega-link-card" href="{{ route('about') }}">
          <strong>Founder &amp; Experience</strong>
          <span>Kamar Alam Khan — TSA, Onelogica, IBM &amp; NeuraCraft builds.</span>
        </a>
        <a class="mega-link-card" href="{{ $site['social']['github'] }}" target="_blank" rel="noopener noreferrer">
          <strong>GitHub Repositories ↗</strong>
          <span>26 public repos across Next.js, Laravel, Django &amp; Python.</span>
        </a>
        <a class="mega-link-card" href="{{ $site['social']['linkedin'] }}" target="_blank" rel="noopener noreferrer">
          <strong>LinkedIn Profile ↗</strong>
          <span>Connect directly for agency partnerships or engineering roles.</span>
        </a>
        <a class="mega-link-card" href="{{ $site['social']['portfolio'] }}" target="_blank" rel="noopener noreferrer">
          <strong>Developer Portfolio ↗</strong>
          <span>Original personal engineering showcase &amp; credentials.</span>
        </a>
      </div>
    </div>

    {{-- Mobile Navigation Drawer --}}
    <nav id="mobile-menu" class="mobile-menu" hidden aria-label="Mobile navigation">
      <a href="{{ route('home') }}">Home <x-icon name="arrow-right" /></a>
      <a href="{{ route('services') }}">Services <x-icon name="arrow-right" /></a>
      <a href="{{ route('work') }}">Portfolio &amp; Case Studies <x-icon name="arrow-right" /></a>
      <a href="{{ route('pricing') }}">Pricing (7-Day Starter) <x-icon name="arrow-right" /></a>
      <a href="{{ route('about') }}">About &amp; Founder <x-icon name="arrow-right" /></a>
      <a href="{{ route('contact') }}">Contact <x-icon name="arrow-right" /></a>
      <a href="{{ $site['social']['github'] }}" target="_blank" rel="noopener noreferrer">GitHub ↗</a>
      <a href="{{ $site['social']['linkedin'] }}" target="_blank" rel="noopener noreferrer">LinkedIn ↗</a>
      <div class="mobile-menu-cta">
        <a class="button" href="{{ route('contact') }}">Start a Project <x-icon name="arrow-up-right" /></a>
        <a class="button button-outline" href="{{ $site['contact']['whatsapp_url'] }}" target="_blank" rel="noopener noreferrer">WhatsApp: {{ $site['contact']['phone'] }}</a>
      </div>
    </nav>
  </header>

  <main id="main">
    @yield('content')
  </main>

  <footer class="footer" role="contentinfo">
    <div class="container">
      <div class="footer-top">
        <div>
          <a class="wordmark" href="{{ route('home') }}">
            <span class="brand-symbol-svg" aria-hidden="true">
              <x-brand-logo :size="36" uid="ftr" />
            </span>
            <span>NeuraCraft<span class="wordmark-dot">.</span></span>
          </a>
          <p>{{ $site['description'] }}</p>
          <div class="footer-social">
            <a class="footer-social-btn" href="{{ $site['social']['github'] }}" target="_blank" rel="noopener noreferrer">GitHub ↗</a>
            <a class="footer-social-btn" href="{{ $site['social']['linkedin'] }}" target="_blank" rel="noopener noreferrer">LinkedIn ↗</a>
            <a class="footer-social-btn" href="{{ $site['social']['portfolio'] }}" target="_blank" rel="noopener noreferrer">Portfolio ↗</a>
          </div>
        </div>

        <div>
          <h2>Services</h2>
          @foreach(config('services_data') as $svc)
            <a href="{{ route('service.show', $svc['slug']) }}">{{ $svc['title'] }}</a>
          @endforeach
        </div>

        <div>
          <h2>Explore</h2>
          <a href="{{ route('work') }}">Client Portfolio</a>
          <a href="{{ route('pricing') }}">India Pricing &amp; 7-Day Starter</a>
          <a href="{{ route('about') }}">About &amp; Kamar Alam Khan</a>
          <a href="{{ route('contact') }}">Start a Project</a>
          <a href="{{ route('sitemap') }}">XML Sitemap</a>
        </div>

        <div>
          <h2>Contact</h2>
          <a href="mailto:{{ $site['contact']['email'] }}">{{ $site['contact']['email'] }}</a>
          <a href="tel:{{ $site['contact']['phone_raw'] }}">{{ $site['contact']['phone'] }}</a>
          <a href="{{ $site['contact']['whatsapp_url'] }}" target="_blank" rel="noopener noreferrer">WhatsApp Chat ↗</a>
          <p style="margin-top:12px;">{{ $site['location'] }}</p>
        </div>
      </div>

      <div class="footer-bottom">
        <span>&copy; {{ date('Y') }} {{ $site['legal_name'] }}. Built with Laravel + LaraSEO.</span>
        <div class="footer-bottom-links">
          <a href="{{ route('privacy') }}">Privacy Policy</a>
          <a href="{{ route('terms') }}">Terms of Service</a>
          <a href="{{ route('sitemap') }}">Sitemap</a>
        </div>
      </div>
    </div>
  </footer>

  <a href="{{ $site['contact']['whatsapp_url'] }}" class="whatsapp-float" target="_blank" rel="noopener noreferrer" aria-label="Chat with NeuraCraft on WhatsApp">
    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86s.274.072.376-.043c.101-.116.433-.506.549-.68.116-.173.231-.145.39-.087s1.011.477 1.184.564.289.13.332.202c.045.072.045.419-.1.824zm-3.423-14.416c-6.627 0-12 5.373-12 12s5.373 12 12 12 12-5.373 12-12-5.373-12-12-12zm.029 18.88c-1.161 0-2.305-.292-3.318-.844l-3.677.964.984-3.595c-.607-1.052-.927-2.246-.926-3.468.001-3.825 3.113-6.937 6.937-6.937 1.856.001 3.598.723 4.907 2.034 1.31 1.311 2.031 3.054 2.03 4.908-.001 3.825-3.113 6.938-6.937 6.938z"/></svg>
  </a>

  <nav class="mobile-sticky-bar" aria-label="Quick mobile actions">
    <a href="tel:{{ $site['contact']['phone_raw'] }}" class="sticky-call" aria-label="Call {{ $site['contact']['phone'] }}">
      <x-icon name="phone" /> Call
    </a>
    <a href="{{ $site['contact']['whatsapp_url'] }}" target="_blank" rel="noopener noreferrer" class="sticky-wa">
      <x-icon name="whatsapp" /> WhatsApp
    </a>
    <a href="{{ route('contact') }}" class="sticky-cta">
      Start Project <x-icon name="arrow-up-right" />
    </a>
  </nav>

  <script src="{{ asset('js/app.js') }}?v=20261226-7" defer></script>
</body>
</html>
