@php($site = $site ?? config('site'))
@php($services = $services ?? config('services_data'))

<section class="section section-alt" id="contact" aria-labelledby="contact-heading">
  <div class="container">
    <div class="contact-grid">
      <div class="reveal">
        <span class="section-label">Start a Conversation</span>
        <h2 id="contact-heading" style="margin-bottom:14px;">Tell us what you’re building.</h2>
        <p style="margin-bottom:26px;">Share your project goals, target timeline, or existing website link. We review every brief directly and reply within 4 hours.</p>

        <div class="contact-card">
          <div class="contact-row">
            <span class="contact-row-icon"><x-icon name="mail" /></span>
            <div>
              <strong>Email</strong>
              <a href="mailto:{{ $site['contact']['email'] }}">{{ $site['contact']['email'] }}</a>
              <span style="display:block;font-size:12px;color:var(--color-muted);">Direct: <a href="mailto:{{ $site['contact']['personal_email'] }}" style="font-weight:600;">{{ $site['contact']['personal_email'] }}</a></span>
            </div>
          </div>
          <div class="contact-row">
            <span class="contact-row-icon"><x-icon name="phone" /></span>
            <div>
              <strong>Phone / WhatsApp</strong>
              <a href="tel:{{ $site['contact']['phone_raw'] }}">{{ $site['contact']['phone'] }}</a>
            </div>
          </div>
          <div class="contact-row">
            <span class="contact-row-icon"><x-icon name="github" /></span>
            <div>
              <strong>GitHub &amp; LinkedIn</strong>
              <a href="{{ $site['social']['github'] }}" target="_blank" rel="noopener noreferrer">github.com/kamaralamkhan</a>
              &nbsp;·&nbsp;
              <a href="{{ $site['social']['linkedin'] }}" target="_blank" rel="noopener noreferrer">LinkedIn</a>
            </div>
          </div>
          <div class="contact-row">
            <span class="contact-row-icon"><x-icon name="globe" /></span>
            <div>
              <strong>Base</strong>
              <span>{{ $site['location'] }}</span>
            </div>
          </div>
          <a href="{{ $site['contact']['whatsapp_url'] }}" target="_blank" rel="noopener noreferrer" class="button" style="background:#16a34a;border-color:#16a34a;width:100%;">
            Chat Instantly on WhatsApp <x-icon name="arrow-up-right" />
          </a>
        </div>
      </div>

      <div class="enquiry-form reveal">
        <h3 style="font-size:24px;margin-bottom:6px;">Send a Project Brief</h3>
        <p style="font-size:13px;margin-bottom:22px;">Clear estimate &amp; timeline within 4 hours. No spam, no obligation.</p>

        @if(session('enquiry_sent'))
          <div class="form-status is-visible is-success" style="margin-bottom:16px;">{{ session('enquiry_sent') }}</div>
        @endif
        @if($errors->any())
          <div class="form-status is-visible is-error" style="margin-bottom:16px;">{{ $errors->first() }}</div>
        @endif

        <form id="contactForm" action="{{ route('contact.send') }}" method="POST" novalidate>
          @csrf
          <div class="honeypot" aria-hidden="true">
            <label for="hp_website">Website</label>
            <input type="text" id="hp_website" name="website" tabindex="-1" autocomplete="off">
          </div>

          <div class="form-grid">
            <div class="field">
              <label for="name">Full Name *</label>
              <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Your full name" required autocomplete="name">
            </div>
            <div class="field">
              <label for="company">Company / Website</label>
              <input type="text" id="company" name="company" value="{{ old('company') }}" placeholder="Company or URL" autocomplete="organization">
            </div>
          </div>

          <div class="form-grid">
            <div class="field">
              <label for="email">Email Address *</label>
              <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="you@company.com" required autocomplete="email">
            </div>
            <div class="field">
              <label for="phone">Phone / WhatsApp</label>
              <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" placeholder="+91 XXXXX XXXXX" autocomplete="tel">
            </div>
          </div>

          <div class="form-grid">
            <div class="field">
              <label for="service">Service Needed</label>
              <select id="service" name="service">
                <option value="">Select a service</option>
                @foreach($services as $svc)
                  <option value="{{ $svc['title'] }}" @selected(old('service') === $svc['title'])>{{ $svc['title'] }}</option>
                @endforeach
                <option value="Starter Package (₹14,999 / 7 Days)">Starter Package (₹14,999 · 7 Days)</option>
                <option value="Growth Package (₹34,999)">Growth Package (₹34,999)</option>
                <option value="Business & E-Commerce (₹64,999)">Business &amp; E-Commerce (₹64,999)</option>
              </select>
            </div>
            <div class="field">
              <label for="budget">Estimated Budget</label>
              <select id="budget" name="budget">
                <option value="">Select budget range</option>
                <option value="₹14,999 — Starter (7-Day)">₹14,999 — Starter (7-Day)</option>
                <option value="₹34,999 — Growth">₹34,999 — Growth</option>
                <option value="₹64,999 — Business">₹64,999 — Business</option>
                <option value="₹1,00,000+ / USD Custom SaaS">₹1,00,000+ / USD Custom SaaS</option>
              </select>
            </div>
          </div>

          <div class="field">
            <label for="message">Project Details *</label>
            <textarea id="message" name="message" rows="4" placeholder="What are you building, what problem should it solve, and when do you want to launch?" required>{{ old('message') }}</textarea>
          </div>

          <button type="submit" class="button" style="width:100%;">
            Send Project Brief <x-icon name="arrow-right" />
          </button>

          <div id="formStatus" class="form-status" role="status" aria-live="polite"></div>
        </form>
      </div>
    </div>
  </div>
</section>
