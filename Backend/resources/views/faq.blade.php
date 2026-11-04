@extends('layouts.app')

@section('title', 'الأسئلة الشائعة - NextStep AI')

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
                    "surface-container": "#1E293B",
                    "surface-container-low": "#111827",
                    "surface-container-lowest": "#1F293B",
                    "surface-container-high": "#273449",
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
<link href="{{ asset('css/faq.css') }}" rel="stylesheet">
@endpush

@section('content')
<main class="faq-page px-4 max-w-4xl mx-auto w-full pb-16 pt-8">

    <div class="text-center mb-12">
        <h1 class="font-display-lg text-3xl md:text-4xl text-white mb-4 font-bold">كيف يمكننا مساعدتك؟</h1>
        <p class="text-on-surface-variant max-w-2xl mx-auto">تجد هنا إجابات على الأسئلة الأكثر شيوعاً حول منصة NextStep AI للطلاب والجامعات.</p>
    </div>

    {{-- Tabs --}}
    <div class="flex justify-center mb-12">
        <div class="bg-surface-container rounded-full p-1.5 inline-flex w-full md:w-auto border border-outline-variant shadow-inner">
            <button class="flex-1 md:w-48 py-3 px-6 rounded-full font-semibold transition-all duration-300 bg-secondary text-white shadow-md" id="tab-students" onclick="switchTab('students')">للطلاب</button>
            <button class="flex-1 md:w-48 py-3 px-6 rounded-full font-semibold transition-all duration-300 text-on-surface-variant hover:text-white hover:bg-surface-container-high" id="tab-universities" onclick="switchTab('universities')">للجامعات</button>
        </div>
    </div>

    {{-- Students --}}
    <div class="space-y-6" id="content-students">
        <section class="faq-card bg-surface-container-lowest rounded-2xl border border-outline-variant overflow-hidden shadow-lg">
            <div class="bg-surface-container-low px-6 py-4 border-b border-outline-variant flex items-center gap-3">
                <svg class="w-6 h-6 text-cyan" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <h2 class="font-headline-md text-xl text-white font-bold">التعرّف على المنصة</h2>
            </div>
            <div class="p-4 space-y-2">
                <div class="faq-accordion border-b border-outline-variant last:border-0 px-2">
                    <button class="w-full text-right py-4 flex justify-between items-center focus:outline-none group" onclick="toggleAccordion(this)">
                        <span class="font-semibold text-white group-hover:text-cyan transition-colors">شو هي NextStep AI؟</span>
                        <svg class="w-5 h-5 icon-expand text-on-surface-variant transition-transform duration-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div class="faq-accordion-content">
                        <p class="pb-4 text-on-surface-variant leading-relaxed">NextStep AI هي منصة إرشاد أكاديمي بتستخدم الذكاء الاصطناعي عشان تساعدك تختار التخصص الجامعي الأنسب لإمكانياتك وطموحاتك، وتوفرلك معلومات دقيقة عن الجامعات والمسارات المهنية.</p>
                    </div>
                </div>
                <div class="faq-accordion border-b border-outline-variant last:border-0 px-2">
                    <button class="w-full text-right py-4 flex justify-between items-center focus:outline-none group" onclick="toggleAccordion(this)">
                        <span class="font-semibold text-white group-hover:text-cyan transition-colors">هل الاستخدام مجاني؟</span>
                        <svg class="w-5 h-5 icon-expand text-on-surface-variant transition-transform duration-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div class="faq-accordion-content">
                        <p class="pb-4 text-on-surface-variant leading-relaxed">نعم، الميزات الأساسية للمنصة مجانية بالكامل للطلاب. قد تتوفر بعض الخدمات الإضافية المتقدمة باشتراكات رمزية في المستقبل.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="faq-card bg-surface-container-lowest rounded-2xl border border-outline-variant overflow-hidden shadow-lg">
            <div class="bg-surface-container-low px-6 py-4 border-b border-outline-variant flex items-center gap-3">
                <svg class="w-6 h-6 text-cyan" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                <h2 class="font-headline-md text-xl text-white font-bold">طريقة العمل</h2>
            </div>
            <div class="p-4 space-y-2">
                <div class="faq-accordion border-b border-outline-variant last:border-0 px-2">
                    <button class="w-full text-right py-4 flex justify-between items-center focus:outline-none group" onclick="toggleAccordion(this)">
                        <span class="font-semibold text-white group-hover:text-cyan transition-colors">كيف بيشتغل الذكاء الاصطناعي في المنصة؟</span>
                        <svg class="w-5 h-5 icon-expand text-on-surface-variant transition-transform duration-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div class="faq-accordion-content">
                        <p class="pb-4 text-on-surface-variant leading-relaxed">بيحلل بياناتك، اهتماماتك، ونتائج تقييماتك، وبيقارنها بقاعدة بيانات ضخمة للتخصصات والجامعات عشان يعطيك توصيات دقيقة ومخصصة لك.</p>
                    </div>
                </div>
            </div>
        </section>
    </div>

    {{-- Universities --}}
    <div class="hidden space-y-6" id="content-universities">
        <section class="faq-card bg-surface-container-lowest rounded-2xl border border-outline-variant overflow-hidden shadow-lg">
            <div class="bg-surface-container-low px-6 py-4 border-b border-outline-variant flex items-center gap-3">
                <svg class="w-6 h-6 text-cyan" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                <h2 class="font-headline-md text-xl text-white font-bold">التعرّف على الشراكة</h2>
            </div>
            <div class="p-4 space-y-2">
                <div class="faq-accordion border-b border-outline-variant last:border-0 px-2">
                    <button class="w-full text-right py-4 flex justify-between items-center focus:outline-none group" onclick="toggleAccordion(this)">
                        <span class="font-semibold text-white group-hover:text-cyan transition-colors">شو بتقدم المنصة للجامعات؟</span>
                        <svg class="w-5 h-5 icon-expand text-on-surface-variant transition-transform duration-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div class="faq-accordion-content">
                        <p class="pb-4 text-on-surface-variant leading-relaxed">نوفر للجامعات منصة للوصول إلى الطلاب المستهدفين، وتحليلات متقدمة عن اتجاهات الطلاب واهتماماتهم، مما يساعد في تحسين استراتيجيات التسويق والقبول.</p>
                    </div>
                </div>
            </div>
        </section>
    </div>
</main>
@endsection

@push('scripts')
<script>
    function toggleAccordion(button) {
        const accordion = button.parentElement;
        const parentSection = accordion.closest('section');
        parentSection.querySelectorAll('.faq-accordion').forEach(item => {
            if (item !== accordion) item.classList.remove('active');
        });
        accordion.classList.toggle('active');
    }

    function switchTab(tabId) {
        ['students', 'universities'].forEach(tab => {
            const btn = document.getElementById('tab-' + tab);
            const content = document.getElementById('content-' + tab);
            if (tab === tabId) {
                btn.className = "flex-1 md:w-48 py-3 px-6 rounded-full font-semibold transition-all duration-300 bg-secondary text-white shadow-md";
                content.classList.remove('hidden');
            } else {
                btn.className = "flex-1 md:w-48 py-3 px-6 rounded-full font-semibold transition-all duration-300 text-on-surface-variant hover:text-white hover:bg-surface-container-high";
                content.classList.add('hidden');
            }
        });
    }
</script>
@endpush
