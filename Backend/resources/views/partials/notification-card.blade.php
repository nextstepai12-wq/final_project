@php
  $map = [
    'ai'       => ['card' => 'notif-card-ai',     'avatar' => 'notif-avatar-blue',  'pill' => 'pill-blue',  'label' => 'توصية الذكاء الاصطناعي', 'btn' => 'notif-btn-primary'],
    'deadline' => ['card' => 'notif-card-urgent', 'avatar' => 'notif-avatar-red',   'pill' => 'pill-red',   'label' => 'موعد حاسم',             'btn' => 'notif-btn-navy'],
    'docs'     => ['card' => 'notif-card-docs',   'avatar' => 'notif-avatar-amber', 'pill' => 'pill-amber', 'label' => 'مستندات مطلوبة',        'btn' => 'notif-btn-blue-outline'],
    'guide'    => ['card' => 'notif-card-guide',  'avatar' => 'notif-avatar-cyan',  'pill' => 'pill-cyan',  'label' => 'إرشاد',                 'btn' => 'notif-btn-subtle'],
  ];
  $s = $map[$n->category] ?? $map['guide'];
  $cat = isset($map[$n->category]) ? $n->category : 'guide';
  $meta = $n->meta ?? [];
@endphp

<article class="notif-card {{ $s['card'] }} {{ $n->read_at ? '' : 'is-unread' }}" data-category="{{ $cat }}" data-id="{{ $n->id }}">
  <div class="notif-card-head">
    <div class="notif-head-right">
      <div class="notif-avatar {{ $s['avatar'] }}">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 8v4M12 16h.01"/></svg>
      </div>
      <span class="notif-pill {{ $s['pill'] }}">{{ $meta['label'] ?? $s['label'] }}</span>
      <span class="notif-time">{{ $n->created_at->diffForHumans() }}</span>
    </div>

    @if($cat === 'ai' && !empty($meta['match']))
      <div class="notif-head-left">
        <span class="notif-match-badge"><span class="match-dot"></span><span>نسبة التوافق: {{ $meta['match'] }}%</span></span>
      </div>
    @elseif(!empty($meta['context']))
      <div class="notif-head-left"><span class="notif-context-tag">{{ $meta['context'] }}</span></div>
    @endif
  </div>

  <div class="notif-card-body">
    <h3 class="notif-title">{{ $n->title }}</h3>
    @if($n->description)<p class="notif-desc">{{ $n->description }}</p>@endif
  </div>

  <div class="notif-card-foot">
    <div class="notif-foot-metric">
      @if($cat === 'ai' && !empty($meta['match']))
        <span class="notif-metric-label">مؤشر الملائمة:</span>
        <div class="notif-metric-bar"><div class="notif-metric-fill" style="width: {{ $meta['match'] }}%;"></div></div>
        <span class="notif-metric-val">{{ $meta['match'] }}%</span>
      @elseif($cat === 'deadline' && !empty($meta['deadline']))
        <span class="notif-deadline-text"><strong class="k">الموعد النهائي:</strong> {{ $meta['deadline'] }}</span>
      @endif
    </div>

    <div class="notif-actions">
      @if($n->url)
        <a href="{{ route('notifications.read', $n->id) }}" class="notif-card-btn {{ $s['btn'] }}">
          {{ $meta['action_label'] ?? 'عرض التفاصيل' }}
        </a>
      @endif
    </div>
  </div>
</article>