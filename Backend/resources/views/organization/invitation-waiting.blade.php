@extends('layouts.app')

@section('content')
<div style="max-width: 500px; margin: 60px auto; padding: 30px; border: 1px solid #e0e0e0; border-radius: 12px; text-align: center;">
    <h2>خطوة أخيرة</h2>
    <p>لإتمام تفعيل حسابك، اضغط على الرابط أدناه لتلقي كود التحقق عبر بريدك الإلكتروني ({{ $invitation->email }}).</p>

    <form method="POST" action="{{ route('organization.invitation.send-code', $token) }}">
        @csrf
        <button type="submit" style="padding: 10px 30px; background: #2563eb; color: white; border: none; border-radius: 8px; cursor: pointer; font-size: 16px;">
            أرسل لي كود التحقق
        </button>
    </form>
</div>
@endsection
