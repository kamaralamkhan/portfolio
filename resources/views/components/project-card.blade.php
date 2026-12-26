@props(['project', 'showCategoryFilter' => true])

<article class="work-card reveal" @if($showCategoryFilter) data-project-category="{{ $project['category'] }}" @endif>
  <a href="{{ route('work.show', $project['slug']) }}" class="work-thumb" aria-label="View case study for {{ $project['title'] }}">
    @if(!empty($project['thumbnail']))
      <img src="{{ asset($project['thumbnail']) }}" alt="{{ $project['title'] }} — {{ $project['category_label'] }} screenshot" width="960" height="600" loading="lazy">
    @else
      <div class="work-thumb-art">
        @switch($project['visual_kind'] ?? 'code')
          @case('indexing')
            <svg viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="28" cy="28" r="16"/><path d="m40 40 14 14M20 28h16M28 20v16"/></svg>
            @break
          @case('autodm')
            <svg viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="10" y="14" width="44" height="36" rx="8"/><path d="m14 20 18 14 18-14"/></svg>
            @break
          @case('tradingview')
            <svg viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M10 48V14M10 48h44M18 38l10-12 8 8 14-18"/></svg>
            @break
          @case('crm')
            <svg viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="18" cy="32" r="8"/><circle cx="46" cy="20" r="8"/><circle cx="46" cy="44" r="8"/><path d="m25 29 14-7M25 35l14 7"/></svg>
            @break
          @default
            <svg viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m22 20-12 12 12 12M42 20l12 12-12 12M36 14l-8 36"/></svg>
        @endswitch
      </div>
    @endif
    <span class="work-badge">{{ $project['category_label'] }}</span>
  </a>

  <div class="work-body">
    <span class="work-industry">{{ $project['industry'] }}</span>
    <h3><a href="{{ route('work.show', $project['slug']) }}">{{ $project['title'] }}</a></h3>
    <p class="work-summary">{{ $project['summary'] }}</p>

    @if(!empty($project['what_we_did']))
      <ul class="work-points" aria-label="What we engineered">
        @foreach(array_slice($project['what_we_did'], 0, 2) as $point)
          <li>{{ $point }}</li>
        @endforeach
      </ul>
    @endif

    <div class="work-stack">
      @foreach(array_slice($project['stack'], 0, 4) as $tech)
        <span>{{ $tech }}</span>
      @endforeach
    </div>

    <div class="work-actions">
      <a href="{{ route('work.show', $project['slug']) }}" class="work-action-link">
        Case Study <x-icon name="arrow-right" />
      </a>
      <div class="work-ext-links">
        @if(!empty($project['live_url']))
          <a href="{{ $project['live_url'] }}" target="_blank" rel="noopener noreferrer" class="pill-link" aria-label="Open live site for {{ $project['title'] }}">
            Live ↗
          </a>
        @endif
        @if(!empty($project['github_url']))
          <a href="{{ $project['github_url'] }}" target="_blank" rel="noopener noreferrer" class="pill-link" aria-label="View GitHub repository for {{ $project['title'] }}">
            GitHub ↗
          </a>
        @endif
      </div>
    </div>
  </div>
</article>
