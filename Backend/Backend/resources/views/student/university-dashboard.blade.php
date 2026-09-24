<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>لوحة الطالب الجامعي | NextStep AI</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            font-family: 'Cairo', sans-serif;
            background: linear-gradient(135deg, #eef6ff 0%, #f8fbff 50%, #eefcf9 100%);
            color: #1e293b;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .page {
            width: 100%;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px;
        }

        .card {
            width: 100%;
            max-width: 650px;
            background: rgba(255, 255, 255, 0.92);
            border: 1px solid rgba(148, 163, 184, 0.18);
            border-radius: 28px;
            padding: 55px 40px;
            text-align: center;
            box-shadow: 0 20px 60px rgba(30, 64, 175, 0.10);
            backdrop-filter: blur(10px);
        }

        .icon {
            width: 90px;
            height: 90px;
            margin: 0 auto 28px;
            border-radius: 24px;
            background: linear-gradient(135deg, #2563eb, #06b6d4);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 42px;
            box-shadow: 0 12px 30px rgba(37, 99, 235, 0.22);
        }

        h1 {
            font-size: 30px;
            font-weight: 800;
            margin-bottom: 15px;
            color: #1e3a5f;
        }

        .subtitle {
            font-size: 17px;
            line-height: 1.9;
            color: #64748b;
            margin-bottom: 30px;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #eff6ff;
            color: #2563eb;
            border: 1px solid #dbeafe;
            padding: 10px 18px;
            border-radius: 999px;
            font-size: 14px;
            font-weight: 700;
        }

        .dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #2563eb;
            animation: pulse 1.5s infinite;
        }

        @keyframes pulse {
            0%, 100% {
                opacity: 1;
            }

            50% {
                opacity: .35;
            }
        }

        .brand {
            margin-top: 35px;
            font-size: 14px;
            color: #94a3b8;
            font-weight: 600;
        }

        .brand strong {
            color: #2563eb;
        }

        @media (max-width: 600px) {
            .page {
                padding: 20px;
            }

            .card {
                padding: 45px 25px;
                border-radius: 22px;
            }

            h1 {
                font-size: 25px;
            }

            .subtitle {
                font-size: 15px;
            }
        }
    </style>
</head>

<body>

<div class="page">

    <div class="card">

        <div class="icon">
            🎓
        </div>

        <h1>
            لوحة الطالب الجامعي
        </h1>

        <p class="subtitle">
            جارٍ العمل على صفحة الطالب الجامعي...
            <br>
            ستكون متاحة قريبًا لتقديم تجربة أفضل لك.
        </p>

        <div class="badge">
            <span class="dot"></span>
            جارٍ التطوير
        </div>

        <div class="brand">
            NextStep <strong>AI</strong>
        </div>

    </div>

</div>

</body>
</html>
