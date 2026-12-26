@php($creds = config('credentials_data'))

<section class="section section-credentials" id="credentials" aria-labelledby="credentials-heading">
  <div class="container">
    <div class="section-heading reveal">
      <div>
        <span class="section-label">Verified Authority &amp; AI-Era Credibility</span>
        <h2 id="credentials-heading">IIT NPTEL, IBM, HackerRank &amp; shipped AI systems.</h2>
      </div>
      <div class="section-heading-aside">
        <p>Every badge and certificate below comes from real proctored exams, IBM SkillsBuild / Credly credentials, or verified production AI deployments. Click any card to inspect.</p>
      </div>
    </div>

    <div class="cred-summary-bar reveal">
      <div class="cred-stat">
        <strong>3× IIT</strong>
        <span>NPTEL Certified (incl. 70% Elite)</span>
      </div>
      <div class="cred-stat">
        <strong>4× IBM</strong>
        <span>SkillsBuild Badges &amp; Credly</span>
      </div>
      <div class="cred-stat">
        <strong>5★ Python</strong>
        <span>HackerRank Gold + SQL 3★</span>
      </div>
      <div class="cred-stat">
        <strong>AI-Ready</strong>
        <span>Azure ML · GEO / llms.txt · n8n</span>
      </div>
    </div>

    <div class="filter-bar" data-cred-filter-group role="group" aria-label="Filter credentials by issuer or category">
      <button type="button" class="filter-btn" data-cred-filter="all" aria-pressed="true">All Credentials ({{ count($creds['certificates']) }})</button>
      <button type="button" class="filter-btn" data-cred-filter="iit" aria-pressed="false">IIT / NPTEL &amp; Security</button>
      <button type="button" class="filter-btn" data-cred-filter="ibm" aria-pressed="false">IBM &amp; LinkedIn</button>
      <button type="button" class="filter-btn" data-cred-filter="code" aria-pressed="false">HackerRank &amp; Python</button>
      <button type="button" class="filter-btn" data-cred-filter="ai" aria-pressed="false">AI-Era Engineering</button>
    </div>

    <div class="cred-grid">
      @foreach($creds['certificates'] as $cert)
        <article class="cred-card reveal" data-cred-category="{{ $cert['category'] }}" data-cred-id="{{ $cert['id'] }}">
          <button
            type="button"
            class="cred-card-trigger"
            data-open-cert
            data-cert-title="{{ $cert['title'] }}"
            data-cert-issuer="{{ $cert['issuer'] }}"
            data-cert-date="{{ $cert['date'] }}"
            data-cert-id="{{ $cert['credential'] }}"
            data-cert-summary="{{ $cert['summary'] }}"
            data-cert-image="{{ asset($cert['image']) }}"
            data-cert-verify="{{ $cert['verify_url'] ?? '' }}"
            aria-label="Inspect {{ $cert['title'] }} credential"
          >
            <div class="cred-thumb">
              <img src="{{ asset($cert['image']) }}" alt="{{ $cert['title'] }} — {{ $cert['issuer'] }}" width="550" height="400" loading="lazy">
              <span class="cred-badge">{{ $cert['badge_tag'] }}</span>
              <span class="cred-zoom" aria-hidden="true">Inspect ↗</span>
            </div>

            <div class="cred-body">
              <span class="cred-issuer">{{ $cert['issuer'] }}</span>
              <h3>{{ $cert['title'] }}</h3>
              <p class="cred-meta-line">{{ $cert['credential'] }}</p>
              <div class="cred-skills">
                @foreach($cert['skills'] as $sk)
                  <span>{{ $sk }}</span>
                @endforeach
              </div>
            </div>
          </button>
        </article>
      @endforeach
    </div>
  </div>
</section>

{{-- Certificate Lightbox Modal --}}
<div id="certModal" class="cert-modal" role="dialog" aria-modal="true" aria-labelledby="certModalTitle" hidden>
  <div class="cert-modal-backdrop" data-close-cert></div>
  <div class="cert-modal-dialog">
    <button type="button" class="cert-modal-close" data-close-cert aria-label="Close credential preview">&times;</button>
    <div class="cert-modal-media">
      <img id="certModalImg" src="" alt="Verified certificate preview">
    </div>
    <div class="cert-modal-info">
      <span id="certModalIssuer" class="section-label" style="margin-bottom:6px;"></span>
      <h3 id="certModalTitle" style="font-size:22px;margin-bottom:8px;"></h3>
      <p id="certModalMeta" style="font-size:12px;font-weight:600;color:var(--color-primary-dark);margin-bottom:10px;"></p>
      <p id="certModalSummary" style="font-size:14px;line-height:1.65;margin-bottom:18px;"></p>
      <div style="display:flex;gap:10px;flex-wrap:wrap;">
        <a id="certModalVerify" href="#" target="_blank" rel="noopener noreferrer" class="button button-small" hidden>
          Verify Official Link <x-icon name="arrow-up-right" />
        </a>
        <button type="button" class="button button-small button-outline" data-close-cert>Close</button>
      </div>
    </div>
  </div>
</div>
