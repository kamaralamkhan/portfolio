@props(['size' => 36, 'uid' => 'hdr'])
<svg width="{{ $size }}" height="{{ $size }}" viewBox="0 0 64 64" fill="none" aria-hidden="true">
  <defs>
    <linearGradient id="nc-bg-{{ $uid }}" x1="6" y1="6" x2="58" y2="58" gradientUnits="userSpaceOnUse">
      <stop offset="0%" stop-color="var(--color-heading, #0F172A)"/>
      <stop offset="55%" stop-color="var(--color-primary-dark, #173FAE)"/>
      <stop offset="100%" stop-color="var(--color-primary, #245DEB)"/>
    </linearGradient>
    <linearGradient id="nc-bridge-{{ $uid }}" x1="18" y1="18" x2="46" y2="46" gradientUnits="userSpaceOnUse">
      <stop offset="0%" stop-color="#FFFFFF"/>
      <stop offset="100%" stop-color="var(--color-accent, #2DD4BF)"/>
    </linearGradient>
  </defs>
  <rect x="2" y="2" width="60" height="60" rx="16" fill="url(#nc-bg-{{ $uid }})"/>
  <rect x="3" y="3" width="58" height="58" rx="15" stroke="#FFFFFF" stroke-opacity="0.16" stroke-width="1.5"/>
  <path d="M19 46V21" stroke="#FFFFFF" stroke-width="5.5" stroke-linecap="round"/>
  <path d="M45 43V18" stroke="#FFFFFF" stroke-width="5.5" stroke-linecap="round"/>
  <path d="M20 20L44 44" stroke="url(#nc-bridge-{{ $uid }})" stroke-width="5.5" stroke-linecap="round"/>
  <path d="M32 32L45 18" stroke="var(--color-accent, #2DD4BF)" stroke-width="2" stroke-opacity="0.6" stroke-linecap="round"/>
  <circle cx="19" cy="19" r="4.5" fill="#FFFFFF"/>
  <circle cx="45" cy="18" r="4.2" fill="var(--color-accent, #2DD4BF)"/>
  <circle cx="45" cy="44" r="4.8" fill="var(--color-accent, #2DD4BF)" stroke="#0F172A" stroke-width="1.5"/>
</svg>
