<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>دعوة للانضمام</title>
</head>
<body style="margin:0; padding:0; background-color:#F4F6F8; font-family:'Tahoma','Segoe UI',Arial,sans-serif;">

  <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#F4F6F8; padding:32px 16px;">
    <tr>
      <td align="center">

        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:460px; background-color:#FFFFFF; border-radius:16px; overflow:hidden;">

          <!-- الهيدر -->
          <tr>
            <td style="background:linear-gradient(135deg,#1C8F63,#2E6FE0); padding:28px 24px; text-align:center;">
              <span style="font-size:20px; font-weight:800; color:#FFFFFF;">NextStep <span style="color:#DFF5EA;">AI</span></span>
            </td>
          </tr>

          <!-- المحتوى -->
          <tr>
            <td style="padding:32px 28px; text-align:center;">

              <div style="width:56px; height:56px; background-color:rgba(28,143,99,0.1); border-radius:50%; margin:0 auto 20px; display:flex; align-items:center; justify-content:center; line-height:56px;">
                <span style="font-size:26px;">🎓</span>
              </div>

              <h1 style="margin:0 0 12px; font-size:19px; color:#1A1D29; font-weight:700;">مرحبًا {{ $invitation->name }}</h1>

              <p style="margin:0 0 14px; font-size:14px; color:#6B7280; line-height:1.7;">
                تمت دعوتك للانضمام إلى جامعة على منصة NextStep AI.
              </p>

              <!-- صندوق الدور المحدد -->
              <div style="background-color:#F0FBF6; border:1.5px dashed #1C8F63; border-radius:12px; padding:14px 18px; margin:0 auto 20px;">
                <span style="font-size:14px; color:#1A1D29;">
                  الدور الخاص بك:
                  <strong style="color:#1C8F63; font-size:15px;">
                    {{ $invitation->role === 'admin' ? 'مدير الجامعة' : 'محرر المحتوى' }}
                  </strong>
                </span>
              </div>

              <p style="margin:0 0 18px; font-size:14px; color:#6B7280; line-height:1.7;">
                اضغط على الزر التالي لإكمال إنشاء حسابك:
              </p>

              <!-- زر قبول الدعوة -->
              <div style="margin:0 0 20px;">
                <a href="{{ $inviteUrl }}"
                   style="
                       display:inline-block;
                       padding:13px 32px;
                       background:linear-gradient(135deg,#1C8F63,#2E6FE0);
                       color:#FFFFFF;
                       text-decoration:none;
                       border-radius:10px;
                       font-size:15px;
                       font-weight:700;
                   ">
                    قبول الدعوة
                </a>
              </div>

              <p style="margin:0; font-size:13px; color:#C62828; font-weight:600;">
                ⏱ هذه الدعوة صالحة لمدة 24 ساعة.
              </p>

            </td>
          </tr>

          <!-- الفوتر -->
          <tr>
            <td style="background-color:#FAFAFA; padding:18px 24px; text-align:center; border-top:1px solid #EEEEEE;">
              <p style="margin:0; font-size:11px; color:#9CA3AF;">© {{ date('Y') }} NextStep AI — جميع الحقوق محفوظة</p>
            </td>
          </tr>

        </table>

      </td>
    </tr>
  </table>

</body>
</html>
