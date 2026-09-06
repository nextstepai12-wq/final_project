<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>لوحة تحكم السنتر</title>
</head>

<body>

    <h1>لوحة تحكم السنتر</h1>

    <p>
        مرحباً {{ auth()->user()->name }}
    </p>

    <p>
        الدور: {{ auth()->user()->role }}
    </p>

    @if($center)
        <p>
            المركز: {{ $center->name }}
        </p>
    @endif

    <form method="POST" action="{{ route('logout') }}">
        @csrf

        <button type="submit">
            تسجيل خروج
        </button>
    </form>

</body>
</html>
