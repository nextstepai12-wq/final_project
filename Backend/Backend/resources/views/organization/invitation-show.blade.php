@extends('layouts.app')

@section('content')
<div class="invitation-container" style="max-width: 500px; margin: 60px auto; padding: 30px; border: 1px solid #e0e0e0; border-radius: 12px; text-align: center;">
    <h2>دعوة للانضمام</h2>

    <p>
        تمت دعوتك للانضمام
        @if($invitation->role)
            بصفة <strong>{{ $invitation->role }}</strong>
        @endif
    </p>

    @if($invitation->name)
        <p>مرحباً {{ $invitation->name }}</p>
    @endif

    <p style="color: #666; font-size: 14px;">
        هذه الدعوة صالحة حتى {{ $invitation->expires_at?->format('Y-m-d H:i') }}
    </p>

  <form method="POST" action="{{ route('organization.invitation.accept', $token) }}">
    @csrf
    <button type="submit">قبول الدعوة</button>
</form>
</div>
@endsection
