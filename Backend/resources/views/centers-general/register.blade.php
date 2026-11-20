@extends('layouts.app')

@section('title', 'التسجيل في ' . $course->title . ' | ' . $center->name)

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/centers.css') }}">
@endpush

@section('content')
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
@endsection
