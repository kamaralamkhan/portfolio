@php($site = $site ?? config('site'))
<section class="section" aria-label="Project inquiry call to action">
  <div class="container">
    <div class="cta-inner reveal">
      <div>
        <span class="section-label" style="color: var(--color-accent);">Ready to ship?</span>
        <h2>Have a website, SaaS, or automation project in mind?</h2>
        <p>Start with our 7-day ₹14,999 Starter package or request a custom technical roadmap. Direct engineering communication—no sales layers.</p>
      </div>
      <div class="cta-actions">
        <a href="{{ route('contact') }}" class="button button-light">Start a Project <x-icon name="arrow-up-right" /></a>
        <a href="{{ $site['contact']['whatsapp_url'] }}" target="_blank" rel="noopener noreferrer" class="button" style="background:#16a34a;border-color:#16a34a;">WhatsApp Us</a>
      </div>
    </div>
  </div>
</section>
