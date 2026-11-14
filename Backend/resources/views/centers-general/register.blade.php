<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>التسجيل في {{ $course->title }} | {{ $center->name }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800;900&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/footer.css') }}">
    <link rel="stylesheet" href="{{ asset('css/centers.css') }}">
    <link rel="icon" type="image/png" href="{{ asset('assets/logo.png') }}">
</head>
<body>
<script src="{{ asset('js/header-index.js') }}"></script>

<main class="public-page-wrapper">
    <div class="reg-wrap">
        <a href="{{ route('centers.general.course', [$center, $course]) }}" class="reg-back">→ العودة إلى الدورة</a>

        <section class="detail-box">
            <div class="reg-head">
                <span class="accreditation-pill">{{ $center->name }}</span>
                <h1>{{ $form->title ?: 'التسجيل في ' . $course->title }}</h1>
                <p>{{ $form->intro ?: 'عبّي البيانات التالية لإتمام طلب التسجيل في الدورة.' }}</p>
            </div>

            @if($errors->any())
                <div class="center-flash error">يرجى مراجعة الحقول المطلوبة.</div>
            @endif

            <form method="POST" action="{{ route('centers.general.course.register.submit', [$center, $course]) }}">
                @csrf
                @foreach($form->fields as $f)
                    @php $name = "answers[{$f['key']}]"; $val = old("answers.{$f['key']}"); $err = $errors->first("answers.{$f['key']}"); @endphp
                    <div class="reg-field">
                        <label class="form-label">{{ $f['label'] }} @if(!empty($f['required']))<span class="req">*</span>@endif</label>

                        @if($f['type'] === 'textarea')
                            <textarea name="{{ $name }}" rows="4" class="reg-input" @required(!empty($f['required']))>{{ $val }}</textarea>
                        @elseif($f['type'] === 'select')
                            <select name="{{ $name }}" class="reg-input" @required(!empty($f['required']))>
                                <option value="">اختر...</option>
                                @foreach($f['options'] as $opt)
                                    <option value="{{ $opt }}" @selected($val === $opt)>{{ $opt }}</option>
                                @endforeach
                            </select>
                        @else
                            <input type="{{ $f['type'] === 'number' ? 'number' : $f['type'] }}" name="{{ $name }}" value="{{ $val }}"
                                   class="reg-input" @required(!empty($f['required']))>
                        @endif

                        @if($err)<div class="reg-error">{{ $err }}</div>@endif
                    </div>
                @endforeach

                <button type="submit" class="btn-center-programs" style="width:100%; padding:14px; font-size:16px; margin-top:8px;">إرسال طلب التسجيل</button>
            </form>
        </section>
    </div>
</main>

<script src="{{ asset('js/footer-index.js') }}"></script>
<script src="{{ asset('js/floating-widgets.js') }}"></script>
</body>
</html>