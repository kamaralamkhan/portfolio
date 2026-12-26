@props(['variant' => 0, 'label' => ''])
<div class="service-art art-kind-{{ $variant % 6 }}" aria-hidden="true">
  @if($label)<span class="art-label">{{ strtoupper($label) }}</span>@endif
  <svg viewBox="0 0 300 150" fill="none">
    <circle cx="150" cy="75" r="58" fill="#fff" opacity=".09"/>
    <circle cx="150" cy="75" r="42" fill="#fff" opacity=".06"/>
    @switch($variant % 6)
      @case(0)
        <rect x="64" y="26" width="172" height="100" rx="12" fill="#fff"/>
        <rect x="64" y="26" width="172" height="22" rx="12" fill="#c9daff"/>
        <circle cx="77" cy="37" r="3" fill="#ff749a"/><circle cx="87" cy="37" r="3" fill="#ffca6f"/><circle cx="97" cy="37" r="3" fill="#55d7bc"/>
        <rect x="76" y="58" width="70" height="54" rx="7" fill="#245deb"/>
        <rect x="156" y="61" width="64" height="7" rx="3.5" fill="#1b3b96"/>
        <rect x="156" y="76" width="50" height="5" rx="2.5" fill="#9fb2dc"/>
        <rect x="156" y="92" width="44" height="13" rx="6" fill="#38c7dd"/>
        @break
      @case(1)
        <rect x="78" y="26" width="144" height="96" rx="14" fill="#0f1f48"/>
        <rect x="88" y="36" width="124" height="76" rx="8" fill="#1e3678"/>
        <rect x="100" y="50" width="42" height="6" rx="3" fill="#6edce5"/>
        <rect x="100" y="64" width="72" height="6" rx="3" fill="#9fb3ff"/>
        <rect x="100" y="78" width="56" height="6" rx="3" fill="#ffb2c5"/>
        <rect x="100" y="92" width="84" height="6" rx="3" fill="#6edce5"/>
        <circle cx="206" cy="104" r="22" fill="#6ee0d5"/>
        <path d="m199 104 5 5 10-11" stroke="#10364f" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"/>
        @break
      @case(2)
        <circle cx="150" cy="75" r="28" fill="#fff"/>
        <path d="m139 76 7 7 15-17" stroke="#167d88" stroke-width="4.5" stroke-linecap="round" stroke-linejoin="round"/>
        <circle cx="84" cy="44" r="14" fill="#7be8dd"/><circle cx="216" cy="44" r="14" fill="#a9c5ff"/>
        <circle cx="84" cy="108" r="14" fill="#ffc374"/><circle cx="216" cy="108" r="14" fill="#8ef1c8"/>
        <path d="m98 51 27 14m50 0 27-14M98 100l27-14m50 0 27 14" stroke="#fff" stroke-opacity=".7" stroke-width="3" stroke-linecap="round"/>
        @break
      @case(3)
        <rect x="62" y="38" width="176" height="36" rx="18" fill="#fff"/>
        <circle cx="82" cy="56" r="7" stroke="#5b48c8" stroke-width="3.5"/>
        <path d="m88 62 5 5" stroke="#5b48c8" stroke-width="3.5" stroke-linecap="round"/>
        <rect x="102" y="51" width="98" height="7" rx="3.5" fill="#b4bce8"/>
        <rect x="74" y="88" width="88" height="8" rx="4" fill="#fff" opacity=".9"/>
        <rect x="74" y="104" width="118" height="6" rx="3" fill="#fff" opacity=".45"/>
        <circle cx="212" cy="100" r="22" fill="#8cf1dc"/>
        <path d="m203 100 6 6 12-13" stroke="#176652" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"/>
        @break
      @case(4)
        <rect x="72" y="78" width="26" height="44" rx="6" fill="#9bdff3"/>
        <rect x="112" y="58" width="26" height="64" rx="6" fill="#75b7fc"/>
        <rect x="152" y="38" width="26" height="84" rx="6" fill="#e1d6ff"/>
        <rect x="192" y="20" width="26" height="102" rx="6" fill="#fff"/>
        <path d="m76 62 48-22 40 4 46-24" stroke="#ffd19b" stroke-width="4.5" stroke-linecap="round" stroke-linejoin="round"/>
        @break
      @default
        <rect x="78" y="26" width="102" height="96" rx="22" fill="#fff"/>
        <circle cx="129" cy="74" r="30" fill="#ffd19f"/>
        <path d="m129 46 7 20 20 7-20 7-7 20-7-20-20-7 20-7Z" fill="#245deb"/>
        <rect x="166" y="66" width="56" height="44" rx="12" fill="#7be8dd"/>
        <circle cx="186" cy="88" r="7" fill="#fff"/><circle cx="205" cy="88" r="7" fill="#0f1f48"/>
    @endswitch
  </svg>
</div>
