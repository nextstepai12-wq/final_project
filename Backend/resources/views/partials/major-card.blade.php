@php $majorSaved = in_array($major->id, $favoriteMajorIds ?? []); @endphp
<div class="major-card" data-name="{{ $major->title }}" {!! $attr !!}>
  <a href="{{ route('majors.show', $major->id) }}" class="major-card-link">
    <h4>{{ $major->title }}</h4>
    <div class="major-college">{{ $groupName }}</div>
  </a>

  @auth
  <form method="POST"
        action="{{ route($majorSaved ? 'favorites.destroy' : 'favorites.store', ['type' => 'major', 'id' => $major->id]) }}"
        class="major-fav-form">
    @csrf
    @if($majorSaved) @method('DELETE') @endif
    <button type="submit" class="major-heart {{ $majorSaved ? 'active' : '' }}"
            aria-label="{{ $majorSaved ? 'إزالة من المفضلة' : 'حفظ التخصص' }}">
      {{ $majorSaved ? '♥' : '♡' }}
    </button>
  </form>
  @endauth
</div>
