@php $c = ['Campus Life' => '#efb85d', 'Friendship' => '#f28a6a', 'History' => '#82a999'][$p->theme] ?? '#f28a6a'; @endphp
<div class="ph @if(!$p->photo_url) ok @endif" style="--c:{{ $c }}">
  <span class="phf"><svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg></span>
  @if($p->photo_url)<img src="{{ $p->photo_url }}" alt="{{ $p->title }}" loading="{{ ($eager ?? false) ? 'eager' : 'lazy' }}" decoding="async" onload="this.parentNode.classList.add('ok')" onerror="var p=this.parentNode;this.remove();p.classList.add('ok')">@endif
</div>