<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TrainingCourseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\TrainingCourse::truncate();

        $courses = [
            [
                'title' => 'أساسيات الذكاء الاصطناعي وتطبيقاته',
                'provider' => 'Coursera & Stanford',
                'icon' => 'blue',
                'duration' => '6 أسابيع',
                'level' => 'مبتدئ',
                'price' => 'free',
                'price_label' => 'مجانية بالكامل',
                'match_percentage' => 94,
                'description' => 'مقدمة شاملة لمفاهيم الذكاء الاصطناعي والتعلم الآلي، مع أمثلة عملية بسيطة ومشاريع تطبيقية صغيرة لبناء أساس قوي.',
                'why' => 'مرتبطة مباشرة بتخصص علوم الحاسوب والذكاء الاصطناعي، وتدعم فهمك للمساقات المتقدمة في سنتك الدراسية القادمة.',
                'link' => 'https://www.coursera.org/'
            ],
            [
                'title' => 'تطوير تطبيقات الويب الحديثة Full-Stack',
                'provider' => 'Udemy Pro',
                'icon' => 'navy',
                'duration' => '10 أسابيع',
                'level' => 'متوسط',
                'price' => 'paid',
                'price_label' => '$49',
                'match_percentage' => 87,
                'description' => 'دورة متكاملة لتطوير واجهات وتطبيقات الويب باستخدام أحدث التقنيات وبناء مشاريع برمجية حقيقية متكاملة.',
                'why' => 'تمنحك مهارات برمجية عملية مطلوبة بشدة في سوق العمل والتدريب الصيفي للشركات التقنية.',
                'link' => 'https://www.udemy.com/'
            ],
            [
                'title' => 'تحليل البيانات واستخراج المعرفة بـ Python',
                'provider' => 'edX & MIT',
                'icon' => 'mint',
                'duration' => '8 أسابيع',
                'level' => 'مبتدئ',
                'price' => 'free',
                'price_label' => 'مجانية بالكامل',
                'match_percentage' => 90,
                'description' => 'تعلم أساسيات التعامل مع البيانات الضخمة، تنظيفها وتحليلها وإنشاء لوحات بيانية ورسومية تفاعلية احترافية.',
                'why' => 'تتكامل مع مواد الإحصاء وهياكل البيانات وتفتح لك مساراً واعداً في علم وتحليل البيانات.',
                'link' => 'https://www.edx.org/'
            ],
            [
                'title' => 'مبادئ الأمن السيبراني وحماية النظم',
                'provider' => 'Google Career Certificates',
                'icon' => 'amber',
                'duration' => '4 أسابيع',
                'level' => 'مبتدئ',
                'price' => 'free',
                'price_label' => 'مجانية بالكامل',
                'match_percentage' => 78,
                'description' => 'التعرف على المفاهيم الجوهرية لأمن الشبكات، اكتشاف الثغرات وحماية البنى التحتية للمؤسسات التقنية.',
                'why' => 'تمنحك فهماً أمنياً وقائياً مطلوباً في أي مشروع برمجي أو بيئة عمل سحابية.',
                'link' => 'https://grow.google/'
            ],
            [
                'title' => 'إدارة المشاريع التقنية بمنهجية Agile & Scrum',
                'provider' => 'LinkedIn Learning',
                'icon' => 'blue',
                'duration' => '3 أسابيع',
                'level' => 'متوسط',
                'price' => 'paid',
                'price_label' => '$29',
                'match_percentage' => 84,
                'description' => 'تطبيق منهجيات العمل المرنة لإدارة الفرق البرمجية وتخطيط وتسليم المراحل التطويرية في الوقت المحدد.',
                'why' => 'مهارة قيادية وتنظيمية أساسية لإنجاح مشاريع التخرج والعمل ضمن فرق التطوير في الشركات.',
                'link' => 'https://www.linkedin.com/learning/'
            ],
            [
                'title' => 'هياكل البيانات والخوارزميات المتقدمة',
                'provider' => 'freeCodeCamp & Harvard',
                'icon' => 'navy',
                'duration' => '12 أسبوع',
                'level' => 'متقدم',
                'price' => 'free',
                'price_label' => 'مجانية بالكامل',
                'match_percentage' => 92,
                'description' => 'دراسة معمقة لتحليل كفاءة الخوارزميات، هياكل البيانات المتقدمة وحل المسائل البرمجية التحضيرية للمقابلات العالمية.',
                'why' => 'امتداد جوهري لمساق هياكل البيانات وشرط أساسي لاجتياز المقابلات التقنية في الشركات الكبرى.',
                'link' => 'https://www.freecodecamp.org/'
            ]
        ];

        foreach ($courses as $course) {
            \App\Models\TrainingCourse::create($course);
        }
    }
}
