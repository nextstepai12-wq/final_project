@extends('layouts.app')

@section('content')
<div style="max-width: 420px; margin: 60px auto; padding: 30px; border: 1px solid #e0e0e0; border-radius: 12px; text-align: center;">
    <h2>تعيين كلمة المرور</h2>

    @if(session('error'))
        <div style="color: #dc2626; margin-bottom: 12px;">{{ session('error') }}</div>
    @endif

    <form method="POST" action="{{ route('organization.invitation.password.set', $token) }}" style="text-align: right;">
        @csrf

        @unless($invitation->name)
        <label>الاسم الكامل</label>
        <input type="text" name="name" value="{{ old('name') }}"
               style="width: 100%; padding: 8px; margin-bottom: 12px;" required>
        @error('name') <div style="color:#dc2626; font-size:13px;">{{ $message }}</div> @enderror
        @endunless

        <label>كلمة المرور</label>
        <input type="password" name="password"
               style="width: 100%; padding: 8px; margin-bottom: 12px;" required>
        @error('password') <div style="color:#dc2626; font-size:13px;">{{ $message }}</div> @enderror

        <label>تأكيد كلمة المرور</label>
        <input type="password" name="password_confirmation"
               style="width: 100%; padding: 8px; margin-bottom: 16px;" required>

        <button type="submit" style="width:100%; padding: 10px; background: #16a34a; color: white; border: none; border-radius: 8px; cursor: pointer; font-size: 16px;">
            إنشاء الحساب والانضمام
        </button>
    </form>
</div>
@endsection
