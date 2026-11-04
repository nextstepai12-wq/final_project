

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

     <h1>الوظائف والتدريب</h1>
</head>

<body>


        <p>
            نعمل على تجهيز مساحة تجمع فرص العمل والتدريب
            المناسبة لاهتماماتك وتخصصك، لتكون خطوتك القادمة أوضح.
        </p>

    <p>
        مرحباً {{ auth()->user()->name }}
    </p>

    <p>
        الدور: {{ auth()->user()->role }}
    </p>



    <form method="POST" action="{{ route('logout') }}">
        @csrf

        <button type="submit">
            تسجيل خروج
        </button>
    </form>
