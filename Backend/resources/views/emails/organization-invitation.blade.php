<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>دعوة للانضمام</title>
</head>

<body style="font-family: Arial, sans-serif; direction: rtl;">

    <h2>مرحبًا {{ $invitation->name }}</h2>

    <p>
        تمت دعوتك للانضمام إلى جامعة على منصة NextStep AI.
    </p>

    <p>
        الدور الخاص بك:
        <strong>
            {{ $invitation->role === 'admin' ? 'مدير الجامعة' : 'محرر المحتوى' }}
        </strong>
    </p>

    <p>
        اضغط على الزر التالي لإكمال إنشاء حسابك:
    </p>

    <p>
        <a href="{{ $inviteUrl }}"
           style="
               display:inline-block;
               padding:12px 20px;
               background:#2563EB;
               color:white;
               text-decoration:none;
               border-radius:6px;
           ">
            قبول الدعوة
        </a>
    </p>

    <p>
        هذه الدعوة صالحة لمدة 24 ساعة.
    </p>

</body>
</html>
