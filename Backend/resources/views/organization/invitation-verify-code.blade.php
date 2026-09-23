@extends('layouts.app')

@section('content')
<div style="max-width: 400px; margin: 60px auto; padding: 30px; border: 1px solid #e0e0e0; border-radius: 12px; text-align: center;">
    <h2>أدخل كود التحقق</h2>
    <p style="color:#666; font-size: 14px;">تم إرسال كود مكوّن من 6 أرقام إلى {{ $invitation->email }}</p>

    @if(session('status'))
        <div style="color: #16a34a; margin-bottom: 12px;">{{ session('status') }}</div>
    @endif
    @if(session('error'))
        <div style="color: #dc2626; margin-bottom: 12px;">{{ session('error') }}</div>
    @endif

    <form method="POST" action="{{ route('organization.invitation.code.verify', $token) }}">
        @csrf
        <input type="text" name="code" maxlength="6" placeholder="------"
               style="letter-spacing: 8px; text-align: center; font-size: 24px; padding: 10px; width: 200px; margin-bottom: 16px;" required>
        <br>
        <button type="submit" style="padding: 10px 30px; background: #2563eb; color: white; border: none; border-radius: 8px; cursor: pointer; font-size: 16px;">
            تحقق
        </button>
    </form>

    <form method="POST" action="{{ route('organization.invitation.send-code', $token) }}" style="margin-top: 12px;">
        @csrf
        <button type="submit" style="background: none; border: none; color: #2563eb; cursor: pointer; text-decoration: underline;">
            إعادة إرسال الكود
        </button>
    </form>
</div>
@endsection
