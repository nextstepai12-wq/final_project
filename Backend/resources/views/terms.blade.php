@extends('layouts.app')

@section('title', 'الشروط والأحكام | NextStep AI')

@push('styles')
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<script>
    tailwind.config = {
        darkMode: "class",
        theme: {
            extend: {
                colors: {
                    "cyan": "#35D0FF",
                    "secondary": "#2F6BFF",
                    "surface": "#1E293B",
                    "surface-container-lowest": "#1E4FD1",
                    "on-surface-variant": "#94A3B8",
                    "outline-variant": "rgba(53, 208, 255, 0.2)"
                },
                fontFamily: {
                    "headline-md": ["Cairo", "sans-serif"],
                    "display-lg": ["Cairo", "sans-serif"]
                }
            }
        }
    }
</script>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
<link href="{{ asset('css/terms.css') }}" rel="stylesheet">
@endpush

@section('content')
<main class="terms-page px-4 md:px-8 pb-16 pt-8">
    <div class="max-w-4xl mx-auto">

        {{-- Page Header --}}
        <div class="mb-8">
            <h1 class="text-3xl md:text-4xl text-white mb-4 font-bold cairo-font">الشروط والأحكام</h1>
            <p class="text-on-surface-variant text-base max-w-2xl">
                يرجى قراءة هذه الشروط بعناية قبل استخدام منصة NextStep AI. باستخدامك للمنصة، فإنك توافق على الالتزام بهذه الشروط.
            </p>
        </div>

        <div class="space-y-6 pb-12" id="student-terms">

            {{-- 1. مقدمة --}}
            <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 shadow-lg" id="intro">
                <div class="accordion-header open flex justify-between items-center cursor-pointer select-none pb-2" onclick="toggleAccordion(this)">
                    <h2 class="text-xl text-white cairo-font font-semibold">1. مقدمة</h2>
                    <span class="material-symbols-outlined accordion-arrow text-cyan">expand_more</span>
                </div>
                <div class="accordion-content open">
                    <div class="border-t border-outline-variant pt-4 mt-2 text-on-surface-variant text-sm md:text-base leading-relaxed space-y-4">
                        <p>
                            مرحباً بك في منصة NextStep AI ("المنصة"، "نحن"، "لنا"). تحكم هذه الشروط والأحكام استخدامك للمنصة والخدمات المقدمة من خلالها كطالب ("المستخدم"، "أنت").
                        </p>
                        <p>
                            تهدف المنصة إلى تقديم استشارات وتوجيهات تعليمية باستخدام تقنيات الذكاء الاصطناعي لمساعدتك في اتخاذ قرارات أكاديمية مستنيرة. يجب ألا تعتبر التوصيات بديلاً عن الاستشارة الأكاديمية الرسمية من المؤسسات التعليمية.
                        </p>
                    </div>
                </div>
            </section>

            {{-- 2. طبيعة الخدمة --}}
            <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 shadow-lg" id="service">
                <div class="accordion-header flex justify-between items-center cursor-pointer select-none pb-2" onclick="toggleAccordion(this)">
                    <h2 class="text-xl text-white cairo-font font-semibold">2. طبيعة الخدمة</h2>
                    <span class="material-symbols-outlined accordion-arrow text-cyan">expand_more</span>
                </div>
                <div class="accordion-content">
                    <div class="border-t border-outline-variant pt-4 mt-2 text-on-surface-variant text-sm md:text-base leading-relaxed space-y-4">
                        <p>
                            توفر المنصة أدوات تعتمد على الذكاء الاصطناعي لتحليل البيانات الأكاديمية والمهنية وتقديم مقترحات للمسارات التعليمية.
                        </p>
                        <ul class="list-disc list-inside space-y-2 mr-4 marker:text-cyan">
                            <li>النتائج تعتمد على دقة البيانات المدخلة من قبلك.</li>
                            <li>المقترحات مبنية على خوارزميات قد لا تغطي جميع الخيارات المتاحة.</li>
                            <li>المنصة لا تضمن القبول في أي مؤسسة تعليمية.</li>
                        </ul>
                    </div>
                </div>
            </section>

            {{-- 3. مسؤوليات المستخدم --}}
            <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 shadow-lg" id="responsibilities">
                <div class="accordion-header flex justify-between items-center cursor-pointer select-none pb-2" onclick="toggleAccordion(this)">
                    <h2 class="text-xl text-white cairo-font font-semibold">3. مسؤوليات المستخدم</h2>
                    <span class="material-symbols-outlined accordion-arrow text-cyan">expand_more</span>
                </div>
                <div class="accordion-content">
                    <div class="border-t border-outline-variant pt-4 mt-2 text-on-surface-variant text-sm md:text-base leading-relaxed space-y-4">
                        <p>بصفتك مستخدماً للمنصة، أنت توافق على:</p>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                            <div class="bg-surface p-4 rounded-lg border border-outline-variant">
                                <div class="flex items-center gap-2 mb-2">
                                    <span class="material-symbols-outlined text-cyan">fact_check</span>
                                    <h4 class="text-base cairo-font text-white font-semibold">دقة المعلومات</h4>
                                </div>
                                <p class="text-xs text-on-surface-variant">تقديم معلومات صحيحة ودقيقة ومحدثة عند إنشاء الحساب واستخدام أدوات التقييم.</p>
                            </div>
                            <div class="bg-surface p-4 rounded-lg border border-outline-variant">
                                <div class="flex items-center gap-2 mb-2">
                                    <span class="material-symbols-outlined text-cyan">lock</span>
                                    <h4 class="text-base cairo-font text-white font-semibold">حماية الحساب</h4>
                                </div>
                                <p class="text-xs text-on-surface-variant">الحفاظ على سرية بيانات تسجيل الدخول الخاصة بك وتحمل مسؤولية جميع الأنشطة التي تحدث تحت حسابك.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

        </div>
    </div>
</main>
@endsection

@push('scripts')
<script>
    function toggleAccordion(header) {
        header.classList.toggle('open');
        header.nextElementSibling.classList.toggle('open');
    }
</script>
@endpush
