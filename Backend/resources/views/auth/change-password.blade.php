<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تغيير كلمة المرور</title>
</head>
<body>
    <h1>يجب تغيير كلمة المرور</h1>
    <p>مرحباً {{ auth()->user()->name }}</p>

    <form method="POST" action="{{ route('change-password.submit') }}">
        @csrf
        <button type="submit">اعتبر حالك غيرت الكلمة</button>
    </form>
</body>
</html>
