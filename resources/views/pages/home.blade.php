@extends('layouts.app')

@section('content')
  {{-- 1. HERO (NeuraCraft Interactive Live-Work Studio Stage) --}}
  <section class="hero-band" aria-labelledby="hero-heading">
    <div class="hero container">
      <div class="hero-copy">
        <div class="intro-pill">
          <span class="intro-dot" aria-hidden="true"></span>
          <span>NeuraCraft Studio · Led by Kamar Alam Khan</span>
        </div>

        <h1 id="hero-heading">Websites that convert.<br><span class="hero-highlight">SaaS &amp; AI</span> that scale.</h1>

        <p>
          We engineer high-converting websites, multi-portal Laravel &amp; Next.js SaaS platforms, Python/Telegram automations, and RankSEO architectures—built for founders across India and 6+ countries.
        </p>

        <div class="hero-actions">
          <a href="{{ route('contact') }}" class="button">
            Start a Project <x-icon name="arrow-up-right" />
          </a>
          <a href="#work" class="button button-outline">
            Explore {{ count($projects) }} Live Builds <x-icon name="arrow-right" />
          </a>
        </div>

        <div class="hero-dialer-row">
          <x-connect-dialer />
        </div>

        <div class="hero-metrics-bar">
          <div class="hero-metric-item">
            <strong>7 Days</strong>
            <span>Starter launch (₹14,999)</span>
          </div>
          <div class="hero-metric-item">
            <strong>{{ count($projects) }}+</strong>
            <span>Web, SaaS &amp; Python builds</span>
          </div>
          <div class="hero-metric-item">
            <strong>4 Hours</strong>
            <span>Direct engineering reply</span>
          </div>
        </div>
      </div>

      <div class="hero-showcase" data-hero-stage data-mode="web">
        <div class="showcase-frame" data-tilt>
          <div class="showcase-chrome">
            <div class="chrome-dots" aria-hidden="true"><span></span><span></span><span></span></div>
            <span class="chrome-url" id="hero-stage-url">tabishsaroshassociates.org</span>
            <span class="chrome-pill" id="hero-stage-badge">Live Production</span>
          </div>

          <div class="showcase-viewport">
            <img
              id="hero-stage-img"
              src="{{ asset('images/projects/tabish-sarosh.webp') }}"
              alt="Featured client project preview built by NeuraCraft"
              width="960"
              height="600"
              fetchpriority="high"
            >
            <div class="showcase-overlay-card">
              <strong id="hero-stage-title">Tabish Sarosh &amp; Associates</strong>
              <span id="hero-stage-caption">Next.js SSR · Headless CMS · 100/100 Technical SEO</span>
            </div>
          </div>

          <div class="showcase-footer">
            <div class="showcase-tags" id="hero-stage-tags">
              <span>Next.js</span><span>MySQL CMS</span><span>RankSEO</span>
            </div>
            <a id="hero-stage-link" href="{{ route('work.show', 'tabish-sarosh-associates') }}" class="text-link" style="font-size:12px;">
              Inspect case study <x-icon name="arrow-up-right" />
            </a>
          </div>
        </div>

        <div class="showcase-float float-top-right">
          <x-icon name="spark" />
          <div>
            <strong>Laravel 13 + Next.js</strong>
            <span>Zero template bloat</span>
          </div>
        </div>

        <div class="hero-controls" role="group" aria-label="Switch featured project discipline">
          <button type="button" data-hero-mode="web" aria-pressed="true">01 Web &amp; Legal</button>
          <button type="button" data-hero-mode="saas" aria-pressed="false">02 SaaS &amp; CX</button>
          <button type="button" data-hero-mode="automation" aria-pressed="false">03 AI &amp; Bots</button>
        </div>
      </div>
    </div>
  </section>

  {{-- 2. HIGH-AUTHORITY BELOW-HERO CREDENTIALS & AI TRUST RIBBON --}}
  <section class="container authority-strip reveal" aria-label="Verified certifications and AI engineering credentials">
    <div class="authority-head">
      <div>
        <span class="authority-eyebrow">Verified Credentials &amp; AI Authority</span>
        <h2>Backed by IIT NPTEL, IBM, HackerRank 5★ &amp; shipped AI systems.</h2>
      </div>
      <a href="#credentials" class="text-link">View all {{ count(config('credentials_data.certificates')) }} credentials <x-icon name="arrow-right" /></a>
    </div>

    <div class="authority-grid">
      @foreach(config('credentials_data.authority_badges') as $badge)
        <a href="#credentials" class="authority-pill" data-jump-cred="{{ $badge['target'] }}">
          <span class="authority-thumb">
            <img src="{{ asset($badge['image']) }}" alt="{{ $badge['issuer'] }} — {{ $badge['title'] }}" width="72" height="54" loading="eager">
          </span>
          <span class="authority-copy">
            <strong>{{ $badge['issuer'] }}</strong>
            <span>{{ $badge['title'] }}</span>
            <small>{{ $badge['meta'] }}</small>
          </span>
        </a>
      @endforeach
    </div>
  </section>

  {{-- 3. DISCIPLINE BAND --}}
  <div class="discipline-band">
    <span>High-converting websites</span>
    <span class="band-plus" aria-hidden="true">+</span>
    <span>Multi-portal SaaS &amp; payments</span>
    <span class="band-plus" aria-hidden="true">+</span>
    <span>Python, AI &amp; SEO automation</span>
    <a href="{{ route('pricing') }}">7-day Starter from ₹14,999 <x-icon name="arrow-up-right" /></a>
  </div>

  {{-- 3. CLIENT PROOF STRIP --}}
  <section class="container client-proof reveal" aria-labelledby="clients-heading">
    <div class="client-proof-heading">
      <h2 id="clients-heading">Organizations &amp; platforms we’ve engineered for.</h2>
      <span>Verified live deployments</span>
    </div>
    <div class="client-name-grid">
      @foreach($site['clients_strip'] as $client)
        <a class="client-name" href="{{ $client['url'] }}" target="_blank" rel="noopener noreferrer">
          <strong>{{ $client['short'] }}</strong>
          <span>{{ $client['sub'] }}</span>
          <small>{{ $client['tag'] }} ↗</small>
        </a>
      @endforeach
    </div>
    <p class="client-proof-note">Across legal-tech, forensic academies, film studios, wellness marketplaces, healthcare clinics, B2B manufacturing, and enterprise AI.</p>
  </section>

  {{-- 4. WHAT WE DO (3 COMMERCIAL SOLUTION CARDS) --}}
  <section class="section container" aria-labelledby="what-we-do-heading">
    <div class="section-heading reveal">
      <div>
        <span class="section-label">What We Solve</span>
        <h2 id="what-we-do-heading">Your next commercial bottleneck. Our starting point.</h2>
      </div>
      <div class="section-heading-aside">
        <p>Launch faster, replace manual operations with software, or turn organic and paid traffic into qualified enquiries.</p>
      </div>
    </div>

    <div class="solution-grid">
      <a class="solution-card reveal" href="{{ route('service.show', 'web-development') }}">
        <span class="solution-icon"><x-icon name="code" /></span>
        <span class="solution-eyebrow">Websites &amp; Conversion</span>
        <h3>“I need a website that actually wins clients.”</h3>
        <p>Fast, server-rendered websites and 7-day starter launches designed around trust, search visibility, and WhatsApp/form enquiries.</p>
        <div class="expertise-tags"><span>Laravel</span><span>Next.js</span><span>7-Day Launch</span></div>
        <span class="solution-link">Explore Web Development <x-icon name="arrow-up-right" /></span>
      </a>

      <a class="solution-card reveal" href="{{ route('service.show', 'saas-platforms') }}">
        <span class="solution-icon"><x-icon name="layers" /></span>
        <span class="solution-eyebrow">SaaS, Portals &amp; Bots</span>
        <h3>“We need custom software or automation.”</h3>
        <p>Multi-portal marketplaces, Razorpay/Stripe billing, Chrome extensions, Python scrapers, Telegram alert bots, and CRM bridges.</p>
        <div class="expertise-tags"><span>Multi-Portal SaaS</span><span>Python</span><span>APIs</span></div>
        <span class="solution-link">Explore SaaS &amp; Automation <x-icon name="arrow-up-right" /></span>
      </a>

      <a class="solution-card reveal" href="{{ route('service.show', 'seo-indexing') }}">
        <span class="solution-icon"><x-icon name="chart" /></span>
        <span class="solution-eyebrow">RankSEO, GEO &amp; Growth</span>
        <h3>“I want qualified buyers finding us first.”</h3>
        <p>LaraSEO technical architecture, Schema.org knowledge graphs, bulk URL indexing tools, and tracked Meta Ads landing funnels.</p>
        <div class="expertise-tags"><span>Technical SEO</span><span>Schema.org</span><span>Meta Ads</span></div>
        <span class="solution-link">Explore SEO &amp; Growth <x-icon name="arrow-up-right" /></span>
      </a>
    </div>

    <div class="support-strip reveal">
      <span class="support-strip-icon"><x-icon name="shield" /></span>
      <div>
        <strong>Already have an existing site that feels slow or outdated?</strong>
        <p>We migrate legacy sites onto clean Laravel or Next.js with 301 redirect protection, speed tuning, and modern UI—zero ranking loss.</p>
      </div>
      <a class="text-link" href="{{ route('contact') }}">Request a site audit <x-icon name="arrow-up-right" /></a>
    </div>
  </section>

  {{-- 5. CORE SERVICES GRID (Vovty Art Cards) --}}
  <section class="section section-alt" id="services" aria-labelledby="services-heading">
    <div class="container">
      <div class="section-heading reveal">
        <div>
          <span class="section-label">Agency Capabilities</span>
          <h2 id="services-heading">Six disciplines under one engineering roof.</h2>
        </div>
        <div class="section-heading-aside">
          <p>Every service is backed by shipped production systems—click any discipline for full capabilities, process, and deliverables.</p>
          <a class="text-link" href="{{ route('services') }}">Browse service directory <x-icon name="arrow-right" /></a>
        </div>
      </div>

      <div class="family-grid">
        @foreach($services as $svc)
          <a href="{{ route('service.show', $svc['slug']) }}" class="family-card reveal">
            <x-service-art :variant="$loop->index" :label="$svc['eyebrow']" />
            <span class="family-number">{{ $svc['number'] }}</span>
            <h3>{{ $svc['title'] }}</h3>
            <p>{{ $svc['summary'] }}</p>
            <span class="card-bottom">View service scope <x-icon name="arrow-up-right" /></span>
          </a>
        @endforeach
      </div>
    </div>
  </section>

  {{-- 6. COMPLETE PORTFOLIO & CASE STUDIES (With Real WebP Thumbnails) --}}
  <section class="section section-work-tint" id="work" aria-labelledby="work-heading">
    <div class="container">
      <div class="section-heading reveal">
        <div>
          <span class="section-label">Portfolio &amp; Engineering Archive</span>
          <h2 id="work-heading">Real websites, SaaS builds, Python automations &amp; GitHub repos.</h2>
        </div>
        <div class="section-heading-aside">
          <p>Filter by discipline to inspect real thumbnails, what was engineered, tech stack, and verified live or GitHub links.</p>
          <a class="text-link" href="{{ route('work') }}">Open dedicated portfolio view <x-icon name="arrow-right" /></a>
        </div>
      </div>

      <div class="filter-bar" data-filter-group role="group" aria-label="Filter projects by category">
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

  {{-- 7. CONTRAST CAPABILITY BAND (Vovty Pattern) --}}
  <section class="capability-section" aria-labelledby="capability-heading">
    <div class="container capability-grid">
      <div class="capability-art reveal" aria-hidden="true">
        <div class="capability-orbit"></div>
        <div class="capability-word">Design,<br>code &amp; growth<span>.</span></div>
        <small>Built by engineers who understand conversion and search.</small>
      </div>

      <div class="capability-copy reveal">
        <span class="section-label">Why Founders &amp; Firms Stay With Us</span>
        <h2 id="capability-heading">Your website is only the front door. We wire the engine behind it.</h2>
        <p>Instead of splitting design, backend development, SEO, and CRM automation across disconnected freelancers, NeuraCraft owns the entire system end to end.</p>

        <div class="capability-row">
          <x-icon name="code" />
          <div>
            <h3>Commercial + Full-Stack Rigor</h3>
            <p>From Laravel 13 + LaraSEO and Next.js SSR to Python scrapers, Chrome extensions, and Razorpay/Stripe payments.</p>
          </div>
        </div>
        <div class="capability-row">
          <x-icon name="chart" />
          <div>
            <h3>Technical SEO &amp; Speed From Day One</h3>
            <p>Semantic HTML5, compressed WebP imagery, clean canonicals, Schema.org JSON-LD, and sub-second server-rendered pages.</p>
          </div>
        </div>
        <div class="capability-row">
          <x-icon name="shield" />
          <div>
            <h3>Transparent Code Ownership &amp; GitHub Backups</h3>
            <p>No vendor lock-in. Centralized theme tokens, clean codebases, documented deployment pipelines, and direct WhatsApp access.</p>
          </div>
        </div>

        <a href="{{ route('about') }}" class="text-link">Meet Kamar Alam Khan &amp; NeuraCraft <x-icon name="arrow-up-right" /></a>
      </div>
    </div>
  </section>

  {{-- 8. INTERACTIVE 4-STEP PROCESS --}}
  <section class="process-story" id="process" data-process-story aria-labelledby="process-heading">
    <div class="container">
      <div class="section-heading reveal">
        <div>
          <span class="section-label">Delivery Method</span>
          <h2 id="process-heading">Clear milestones. Zero guesswork.</h2>
        </div>
        <div class="section-heading-aside">
          <p>Know what happens at each step, what deliverables you review, and when you launch.</p>
        </div>
      </div>

      <div class="process-tabs" role="tablist" aria-label="Project delivery stages">
        @foreach($site['process'] as $step)
          <button type="button" data-step="{{ $loop->index }}" class="{{ $loop->first ? 'is-active' : '' }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}">
            <span>{{ $step['step'] }}</span> {{ $step['tab'] }}
          </button>
        @endforeach
      </div>

      <div class="process-panels">
        @foreach($site['process'] as $step)
          <article class="process-panel" data-panel="{{ $loop->index }}" @if(!$loop->first) hidden @endif>
            <div class="process-copy">
              <span class="process-kicker">STEP {{ $step['step'] }} / 04</span>
              <h3>{{ $step['title'] }}</h3>
              <p>{{ $step['description'] }}</p>
            </div>
            <div class="process-delivery">
              <h4>{{ $step['card_title'] }}</h4>
              <p>{{ $step['card_desc'] }}</p>
              <ul>
                @foreach($step['deliverables'] as $item)
                  <li><x-icon name="check" /> {{ $item }}</li>
                @endforeach
              </ul>
            </div>
          </article>
        @endforeach
      </div>
    </div>
  </section>

  {{-- 9. INDIA PRICING PACKAGES (7-DAY STARTER + GROWTH + BUSINESS + SAAS) --}}
  <section class="section" id="pricing" aria-labelledby="pricing-heading">
    <div class="container">
      <div class="section-heading reveal">
        <div>
          <span class="section-label">Transparent India Pricing</span>
          <h2 id="pricing-heading">Fast 7-day launches &amp; full-scale builds.</h2>
        </div>
        <div class="section-heading-aside">
          <p>Clear starting investment in INR with zero hidden lock-ins. International USD/EUR billing also supported.</p>
          <a class="text-link" href="{{ route('pricing') }}">Full pricing breakdown <x-icon name="arrow-right" /></a>
        </div>
      </div>

      <div class="package-grid">
        @foreach($site['pricing'] as $tier)
          <article class="package-card reveal {{ $tier['featured'] ? 'is-featured' : '' }}">
            <span class="package-badge">{{ $tier['badge'] }}</span>
            <h3>{{ $tier['name'] }}</h3>
            <div class="package-price">{{ $tier['price'] }}</div>
            <span class="package-unit">{{ $tier['unit'] }}</span>
            <p>{{ $tier['description'] }}</p>
            <ul>
              @foreach($tier['features'] as $feat)
                <li><x-icon name="check" /> <span>{{ $feat }}</span></li>
              @endforeach
            </ul>
            <a href="{{ route('contact') }}?plan={{ urlencode($tier['name']) }}" class="button {{ $tier['featured'] ? '' : 'button-outline' }}">
              {{ $tier['cta'] }} <x-icon name="arrow-up-right" />
            </a>
          </article>
        @endforeach
      </div>
    </div>
  </section>

  {{-- 10. INDUSTRIES & TECHNOLOGIES --}}
  <section class="section section-alt" aria-labelledby="industries-heading">
    <div class="container">
      <div class="section-heading reveal">
        <div>
          <span class="section-label">Domain Experience</span>
          <h2 id="industries-heading">Industries we’ve shipped production systems for.</h2>
        </div>
        <div class="section-heading-aside">
          <p>Only verticals backed by real deployed websites, SaaS portals, or engineering projects.</p>
        </div>
      </div>

      <div class="industries-grid" style="margin-bottom:58px;">
        @foreach($site['industries'] as $ind)
          <div class="industry-card reveal">
            <h3>{{ $ind['name'] }}</h3>
            <p>{{ $ind['summary'] }}</p>
            <small>{{ $ind['examples'] }}</small>
          </div>
        @endforeach
      </div>

      <div class="section-heading reveal">
        <div>
          <span class="section-label">Production Stack</span>
          <h2>Technologies used across live builds.</h2>
        </div>
      </div>

      <div class="tech-matrix">
        @foreach($site['technologies'] as $group => $items)
          <div class="tech-group reveal">
            <h3>{{ $group }}</h3>
            <div class="tech-pills">
              @foreach($items as $item)
                <span>{{ $item }}</span>
              @endforeach
            </div>
          </div>
        @endforeach
      </div>
    </div>
  </section>

  {{-- 11. FOUNDER & AGENCY PROFILE (KAMAR ALAM KHAN + GITHUB + LINKEDIN) --}}
  <section class="section" aria-labelledby="founder-heading">
    <div class="container">
      <div class="founder-card reveal">
        <div>
          <span class="section-label">Founder &amp; Lead Architect</span>
          <h2 id="founder-heading" style="margin-bottom:14px;">{{ $site['founder']['name'] }}</h2>
          <p style="font-size:15px;color:var(--color-text);line-height:1.8;">{{ $site['founder']['bio'] }}</p>
          <p style="font-size:13px;"><strong>Education:</strong> {{ $site['founder']['education'][0]['degree'] }} — {{ $site['founder']['education'][0]['institution'] }} ({{ $site['founder']['education'][0]['period'] }})</p>
          <div class="founder-links">
            <a href="{{ $site['social']['github'] }}" target="_blank" rel="noopener noreferrer" class="button button-small">
              <x-icon name="github" /> GitHub (26 Repos)
            </a>
            <a href="{{ $site['social']['linkedin'] }}" target="_blank" rel="noopener noreferrer" class="button button-small button-outline">
              <x-icon name="linkedin" /> LinkedIn Profile
            </a>
            <a href="{{ $site['social']['portfolio'] }}" target="_blank" rel="noopener noreferrer" class="button button-small button-outline">
              Portfolio Site ↗
            </a>
            <a href="{{ route('about') }}" class="text-link" style="padding-left:6px;">Full story &amp; credentials <x-icon name="arrow-right" /></a>
          </div>
        </div>

        <div class="founder-exp-list">
          @foreach(array_slice($site['founder']['experience'], 0, 3) as $exp)
            <div class="founder-exp-item">
              <strong>{{ $exp['company'] }}</strong>
              <span>{{ $exp['role'] }} · {{ $exp['period'] }}</span>
              <p>{{ $exp['points'][0] }}</p>
            </div>
          @endforeach
        </div>
      </div>
    </div>
  </section>

  {{-- 12. VERIFIED CERTIFICATES, BADGES & AI-ERA AUTHORITY --}}
  <x-credentials-section />

  {{-- 13. AUTHENTIC TESTIMONIALS --}}
  <section class="section section-alt" id="testimonials" aria-labelledby="testimonials-heading">
    <div class="container">
      <div class="section-heading reveal">
        <div>
          <span class="section-label">Client Feedback</span>
          <h2 id="testimonials-heading">Trusted by founders &amp; operations teams.</h2>
        </div>
      </div>

      <div class="testimonial-grid">
        @foreach($site['testimonials'] as $t)
          <article class="testimonial-card reveal">
            <blockquote>“{{ $t['quote'] }}”</blockquote>
            <div class="testimonial-author">
              <span class="avatar-badge" aria-hidden="true">{{ $t['initials'] }}</span>
              <div>
                <strong>{{ $t['author'] }}</strong>
                <span>{{ $t['company'] }}</span>
              </div>
            </div>
          </article>
        @endforeach
      </div>
    </div>
  </section>

  {{-- 13. COMMERCIAL FAQ --}}
  <section class="section" id="faq" aria-labelledby="faq-heading">
    <div class="container faq-layout">
      <div class="faq-intro reveal">
        <span class="section-label">Common Questions</span>
        <h2 id="faq-heading" style="margin-bottom:14px;">Clear answers before we start.</h2>
        <p style="font-size:14px;margin-bottom:22px;">Need clarity on timelines, 7-day starter scope, migrations, or custom automation? Reach us directly on WhatsApp.</p>
        <a href="{{ $site['contact']['whatsapp_url'] }}" target="_blank" rel="noopener noreferrer" class="button button-small">
          Ask on WhatsApp <x-icon name="arrow-up-right" />
        </a>
      </div>

      <div class="faq-list reveal">
        @foreach($site['faqs'] as $faq)
          <details @if($loop->first) open @endif>
            <summary>{{ $faq['q'] }} <span class="faq-plus" aria-hidden="true">+</span></summary>
            <p>{{ $faq['a'] }}</p>
          </details>
        @endforeach
      </div>
    </div>
  </section>

  {{-- 14. CTA + CONTACT FORM --}}
  <x-cta-band />
  <x-contact-section />
@endsection
