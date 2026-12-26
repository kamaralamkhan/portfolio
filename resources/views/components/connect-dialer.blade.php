@php($site = $site ?? config('site'))
<div class="connect-dialer" data-radial-dialer>
  <button type="button" class="dialer-trigger" data-radial-toggle aria-expanded="false" aria-controls="hero-radial-menu">
    <span class="dialer-hub-icon" aria-hidden="true">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
    </span>
    <span class="dialer-text">
      <strong>Connect With Me</strong>
      <small>Hover or tap to dial</small>
    </span>
  </button>

  <div id="hero-radial-menu" class="dialer-orbit" role="group" aria-label="Direct contact channels">
    <span class="dialer-arc" aria-hidden="true"></span>

    <a href="{{ $site['social']['linkedin'] }}" target="_blank" rel="noopener noreferrer" class="dialer-node node-linkedin" style="--tx: 8px; --ty: -50px; --delay: 30ms;" aria-label="Connect on LinkedIn">
      <span class="node-circle"><x-icon name="linkedin" /></span>
      <span class="node-label">LinkedIn</span>
    </a>

    <a href="{{ $site['social']['github'] }}" target="_blank" rel="noopener noreferrer" class="dialer-node node-github" style="--tx: 118px; --ty: -32px; --delay: 75ms;" aria-label="View GitHub repositories">
      <span class="node-circle"><x-icon name="github" /></span>
      <span class="node-label">GitHub</span>
    </a>

    <a href="https://wa.me/918700194787?text=Hi%20Kamar!%20I%27d%20like%20to%20connect%20regarding%20a%20project." target="_blank" rel="noopener noreferrer" class="dialer-node node-whatsapp" style="--tx: 126px; --ty: 22px; --delay: 120ms;" aria-label="WhatsApp 8700194787">
      <span class="node-circle"><x-icon name="whatsapp" /></span>
      <span class="node-label">8700194787</span>
    </a>

    <a href="mailto:{{ $site['contact']['personal_email'] }}" class="dialer-node node-email" style="--tx: 14px; --ty: 50px; --delay: 165ms;" aria-label="Email {{ $site['contact']['personal_email'] }}">
      <span class="node-circle"><x-icon name="mail" /></span>
      <span class="node-label">{{ $site['contact']['personal_email'] }}</span>
    </a>
  </div>
</div>
