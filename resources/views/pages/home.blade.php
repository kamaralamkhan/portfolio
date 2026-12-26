@extends('layouts.app')

@section('content')
  {{-- 1. HERO (Vovty-inspired Light Editorial + Interactive 3-Mode Stage) --}}
  <section class="hero container" aria-labelledby="hero-heading">
    <div class="hero-copy">
      <div class="intro-pill">
        <span class="intro-rule" aria-hidden="true"></span>
        <span>Design · Full-Stack Engineering · Applied AI</span>
      </div>

      <h1 id="hero-heading">Websites that convert. Software &amp; AI that scale.</h1>

      <p>
        NeuraCraft is a Delhi-based digital agency &amp; engineering studio led by <strong>Kamar Alam Khan</strong>. We ship high-converting websites, Laravel &amp; Next.js SaaS platforms, Python/Telegram automations, and RankSEO systems—from 7-day starter launches to multi-portal marketplaces.
      </p>

      <div class="hero-actions">
        <a href="{{ route('contact') }}" class="button">
          Start a Project <x-icon name="arrow-up-right" />
        </a>
        <a href="#work" class="text-link">
          Explore {{ count($projects) }} real projects <x-icon name="arrow-right" />
        </a>
      </div>

      <div class="hero-meta">
        <span><x-icon name="globe" /> Delhi roots · 6+ countries served</span>
        <span><x-icon name="check" /> 7-day starter launch from ₹14,999</span>
        <span><x-icon name="code" /> Laravel · Next.js · Python</span>
      </div>
    </div>

    <div class="tech-hero" data-hero-stage data-mode="build">
      <div class="tech-stage" data-tilt>
        <div class="tech-topline">
          <span>NeuraCraft / Digital Engineering</span>
          <span class="tech-cross" aria-hidden="true">+</span>
        </div>

        <svg class="tech-sculpture" viewBox="0 0 560 400" fill="none" aria-hidden="true">
          <defs>
            <linearGradient id="nc-left" x1="120" y1="80" x2="300" y2="330" gradientUnits="userSpaceOnUse">
              <stop stop-color="var(--color-accent)"/><stop offset="1" stop-color="var(--color-heading)"/>
            </linearGradient>
            <linearGradient id="nc-right" x1="420" y1="70" x2="250" y2="330" gradientUnits="userSpaceOnUse">
              <stop stop-color="var(--color-primary)"/><stop offset=".6" stop-color="var(--color-secondary)"/><stop offset="1" stop-color="var(--color-heading)"/>
            </linearGradient>
          </defs>
          <g class="hero-circuit" stroke="var(--color-primary)" stroke-opacity=".22">
            <path d="M25 145h85l55 55M535 145h-85l-55 55M70 320h95l45-45M490 320H395l-45-45M280 20v55"/>
            <circle cx="25" cy="145" r="4"/><circle cx="535" cy="145" r="4"/>
            <circle cx="70" cy="320" r="4"/><circle cx="490" cy="320" r="4"/><circle cx="280" cy="20" r="4"/>
          </g>
          <g class="hero-orbits" stroke="var(--color-primary)" stroke-opacity=".18">
            <ellipse cx="280" cy="215" rx="205" ry="96" transform="rotate(-22 280 215)"/>
            <ellipse cx="280" cy="215" rx="205" ry="96" transform="rotate(22 280 215)"/>
            <path d="M85 215h390M280 55v320" stroke-dasharray="3 8"/>
          </g>
          <g class="hero-neural" stroke="var(--color-secondary)" stroke-width="1.6">
            <path d="m125 110 155 72 155-72M125 110l18 185 137-105 137 105 18-185M143 295h274M280 182v170"/>
            <g fill="var(--color-accent)">
              <circle cx="125" cy="110" r="5"/><circle cx="435" cy="110" r="5"/>
              <circle cx="143" cy="295" r="5"/><circle cx="417" cy="295" r="5"/><circle cx="280" cy="352" r="5"/>
            </g>
          </g>
          <g class="hero-v">
            <path d="M165 88h58l115 162V88h54v234h-56L219 160v162h-54V88Z" fill="url(#nc-right)"/>
            <path d="M165 88h58l115 162-28 42L165 88Z" fill="url(#nc-left)" opacity=".88"/>
          </g>
          <g class="hero-design-guides" stroke="var(--color-primary)" stroke-width="1">
            <rect x="125" y="65" width="310" height="275" stroke-dasharray="4 5"/>
            <g fill="#fff"><rect x="121" y="61" width="8" height="8"/><rect x="431" y="61" width="8" height="8"/><rect x="121" y="336" width="8" height="8"/><rect x="431" y="336" width="8" height="8"/></g>
          </g>
        </svg>

        <div class="tech-float float-left"><x-icon name="code" /><span>Laravel · Next.js · Python</span></div>
        <div class="tech-float float-right"><x-icon name="spark" /><span>100% Real Shipped Work</span></div>

        <div class="tech-stage-caption" aria-live="polite">
          <span id="hero-stage-caption">Full-stack Laravel, Next.js &amp; SaaS engineering.</span>
          <span aria-hidden="true">↗</span>
        </div>
      </div>

      <div class="hero-controls" role="group" aria-label="Explore engineering modes">
        <button type="button" data-hero-mode="design" aria-pressed="false">01 Design &amp; Web</button>
        <button type="button" data-hero-mode="build" aria-pressed="true">02 SaaS &amp; Systems</button>
        <button type="button" data-hero-mode="intelligence" aria-pressed="false">03 AI &amp; Bots</button>
      </div>
    </div>
  </section>

  {{-- 2. DISCIPLINE BAND --}}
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
  <section class="section" id="work" aria-labelledby="work-heading">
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

  {{-- 12. AUTHENTIC TESTIMONIALS --}}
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
