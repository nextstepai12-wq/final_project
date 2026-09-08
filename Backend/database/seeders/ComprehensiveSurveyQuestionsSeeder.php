<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

/**
 * ==============================================================================
 * ComprehensiveSurveyQuestionsSeeder
 * ==============================================================================
 * سييدر شامل لجميع عائلات التخصصات الـ 13 (390 سؤالاً سيكومترياً).
 * 
 * الميزات:
 * 1) إدراج/تحديث العائلات الـ 13 في جدول academic_interests برموزها الرسمية (F1 - F13).
 * 2) 30 سؤالاً تخصصياً لكل عائلة = 390 سؤالاً كاملاً.
 * 3) كل خيار من الخيارات الأربعة (A, B, C, D) يخزن درجات الأبعاد الثمانية
 *    (A, T, C, P, Com, L, H, Pr) داخل option_value بصيغة JSON نظيفة وقياسية.
 * 4) يتضمن خيار التنظيف الآمن قبل الإدراج لتجنب أي تكرار.
 * ==============================================================================
 */
class ComprehensiveSurveyQuestionsSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();

        // 1) مصفوفة العائلات والأسئلة الكاملة (13 عائلة × 30 سؤال = 390 سؤال)
        $families = $this->getFamiliesData();

        $hasFamilyCode = \Illuminate\Support\Facades\Schema::hasColumn('academic_interests', 'family_code');

        foreach ($families as $famCode => $fam) {
            // التحقق أو إنشاء العائلة في academic_interests
            $query = DB::table('academic_interests')->where('name', $fam['name']);
            if ($hasFamilyCode) {
                $query->orWhere('family_code', $famCode);
            }
            $interest = $query->first();

            if (!$interest) {
                $insertData = [
                    'name'        => $fam['name'],
                    'is_active'   => true,
                    'created_at'  => $now,
                    'updated_at'  => $now,
                ];
                if ($hasFamilyCode) {
                    $insertData['family_code'] = $famCode;
                }
                $interestId = DB::table('academic_interests')->insertGetId($insertData);
            } else {
                $interestId = $interest->id;
                $updateData = [
                    'name'        => $fam['name'],
                    'is_active'   => true,
                    'updated_at'  => $now,
                ];
                if ($hasFamilyCode) {
                    $updateData['family_code'] = $famCode;
                }
                DB::table('academic_interests')->where('id', $interestId)->update($updateData);
            }

            // إدراج الأسئلة والخيارات
            foreach ($fam['questions'] as $qData) {
                $questionId = DB::table('survey_questions')
                    ->where('interest_id', $interestId)
                    ->where('question_text', $qData['text'])
                    ->value('id');

                if (!$questionId) {
                    $questionId = DB::table('survey_questions')->insertGetId([
                        'interest_id'   => $interestId,
                        'question_text' => $qData['text'],
                        'type'          => 'multiple_choice',
                        'order_index'   => $qData['number'],
                        'is_active'     => true,
                        'created_at'    => $now,
                        'updated_at'    => $now,
                    ]);
                }

                foreach ($qData['options'] as $opt) {
                    $exists = DB::table('survey_question_options')
                        ->where('question_id', $questionId)
                        ->where('option_text', $opt['text'])
                        ->exists();

                    if (!$exists) {
                        DB::table('survey_question_options')->insert([
                            'question_id'  => $questionId,
                            'option_text'  => $opt['text'],
                            'option_value' => json_encode($opt['weights'], JSON_UNESCAPED_UNICODE),
                            'weight_score' => $opt['weights']['T'] ?? 0,
                            'created_at'   => $now,
                            'updated_at'   => $now,
                        ]);
                    }
                }
            }
        }
    }

    private function getFamiliesData(): array
    {
        return array (
  'F1' => 
  array (
    'family_code' => 'F1',
    'name' => 'الحوسبة والبرمجيات والذكاء الاصطناعي',
    'questions' => 
    array (
      0 => 
      array (
        'number' => 1,
        'text' => '–Q30 - Q1 — عندما تواجه مسألة صعبة في الدراسة، ماذا تميل أن تفعل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أفهم المشكلة خطوة بخطوة وأحدد أين الخطأ',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 0,
              'P' => 1,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أجرب أكثر من طريقة حتى أصل لشيء يعمل',
            'weights' => 
            array (
              'A' => 2,
              'T' => 1,
              'C' => 2,
              'P' => 3,
              'Com' => 0,
              'L' => 1,
              'H' => 0,
              'Pr' => 1,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أبحث عن فكرة جديدة ومختلفة للحل',
            'weights' => 
            array (
              'A' => 2,
              'T' => 1,
              'C' => 3,
              'P' => 2,
              'Com' => 0,
              'L' => 1,
              'H' => 0,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أناقش المشكلة مع شخص آخر وأحاول حلها معه',
            'weights' => 
            array (
              'A' => 1,
              'T' => 0,
              'C' => 1,
              'P' => 1,
              'Com' => 3,
              'L' => 1,
              'H' => 2,
              'Pr' => 1,
            ),
          ),
        ),
      ),
      1 => 
      array (
        'number' => 2,
        'text' => 'لديك مشروع مدرسي ويمكنك اختيار فكرته. أي فكرة تجذبك أكثر؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'مشروع يحل مشكلة تحتاج إلى تفكير عميق',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 1,
              'P' => 1,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 2,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'مشروع تصنع فيه شيئًا يمكن للناس استخدامه',
            'weights' => 
            array (
              'A' => 2,
              'T' => 2,
              'C' => 1,
              'P' => 3,
              'Com' => 1,
              'L' => 0,
              'H' => 0,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'مشروع بفكرة جديدة وغير معتادة',
            'weights' => 
            array (
              'A' => 1,
              'T' => 1,
              'C' => 3,
              'P' => 2,
              'Com' => 1,
              'L' => 1,
              'H' => 1,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'مشروع يساعد الناس في مشكلة من حياتهم اليومية',
            'weights' => 
            array (
              'A' => 1,
              'T' => 0,
              'C' => 1,
              'P' => 2,
              'Com' => 2,
              'L' => 1,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
        ),
      ),
      2 => 
      array (
        'number' => 3,
        'text' => 'تخيل أن لديك معلومات كثيرة عن طلاب المدرسة. ما الشيء الذي ستستمتع به أكثر؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'اكتشاف أشياء مشتركة أو أنماط داخل المعلومات',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 1,
              'P' => 1,
              'Com' => 0,
              'L' => 0,
              'H' => 1,
              'Pr' => 2,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'محاولة معرفة ما الذي قد يحدث لبعض الطلاب لاحقًا',
            'weights' => 
            array (
              'A' => 3,
              'T' => 2,
              'C' => 1,
              'P' => 2,
              'Com' => 0,
              'L' => 0,
              'H' => 2,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'ترتيب المعلومات بحيث يمكن الوصول إليها بسهولة',
            'weights' => 
            array (
              'A' => 2,
              'T' => 2,
              'C' => 0,
              'P' => 2,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'تحويل المعلومات إلى شيء واضح وجذاب للآخرين',
            'weights' => 
            array (
              'A' => 1,
              'T' => 1,
              'C' => 3,
              'P' => 2,
              'Com' => 3,
              'L' => 0,
              'H' => 2,
              'Pr' => 1,
            ),
          ),
        ),
      ),
      3 => 
      array (
        'number' => 4,
        'text' => 'لو أردت تحسين تطبيق تستخدمه يوميًا، ماذا تختار؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أجعله يفهم احتياجات المستخدم ويتصرف بذكاء',
            'weights' => 
            array (
              'A' => 3,
              'T' => 2,
              'C' => 2,
              'P' => 2,
              'Com' => 0,
              'L' => 0,
              'H' => 2,
              'Pr' => 1,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أبتكر طريقة جديدة ومختلفة لاستخدامه',
            'weights' => 
            array (
              'A' => 1,
              'T' => 1,
              'C' => 3,
              'P' => 2,
              'Com' => 2,
              'L' => 0,
              'H' => 1,
              'Pr' => 1,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أجعله أسرع وأكثر قدرة على تنفيذ المهام',
            'weights' => 
            array (
              'A' => 2,
              'T' => 3,
              'C' => 0,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أجعله أسهل وأوضح للمستخدم',
            'weights' => 
            array (
              'A' => 1,
              'T' => 2,
              'C' => 2,
              'P' => 2,
              'Com' => 2,
              'L' => 0,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
        ),
      ),
      4 => 
      array (
        'number' => 5,
        'text' => 'في مشروع جماعي، أي دور تفضله؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أفهم المشكلة وأساعد الفريق في اختيار الحل الأفضل',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 1,
              'P' => 1,
              'Com' => 1,
              'L' => 1,
              'H' => 0,
              'Pr' => 2,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أنفذ الجزء الأصعب من المشروع بنفسي',
            'weights' => 
            array (
              'A' => 2,
              'T' => 3,
              'C' => 1,
              'P' => 3,
              'Com' => 0,
              'L' => 1,
              'H' => 0,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أطرح أفكارًا تجعل المشروع مختلفًا',
            'weights' => 
            array (
              'A' => 1,
              'T' => 1,
              'C' => 3,
              'P' => 2,
              'Com' => 1,
              'L' => 1,
              'H' => 1,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أنظم العمل وأتابع أن كل شخص يعرف مهمته',
            'weights' => 
            array (
              'A' => 1,
              'T' => 1,
              'C' => 1,
              'P' => 2,
              'Com' => 2,
              'L' => 3,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      5 => 
      array (
        'number' => 6,
        'text' => 'أعطاك شخص جهازًا جديدًا دون شرح. ماذا تفعل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أجربه وأكتشف طريقة عمله بنفسي',
            'weights' => 
            array (
              'A' => 2,
              'T' => 3,
              'C' => 1,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 2,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أحاول أولًا فهم طريقة عمله قبل استخدامه',
            'weights' => 
            array (
              'A' => 3,
              'T' => 2,
              'C' => 0,
              'P' => 1,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أفكر في طريقة جديدة يمكن استخدامه بها',
            'weights' => 
            array (
              'A' => 1,
              'T' => 2,
              'C' => 3,
              'P' => 2,
              'Com' => 0,
              'L' => 1,
              'H' => 0,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أكتشفه مع شخص آخر وأشرح له ما توصلت إليه',
            'weights' => 
            array (
              'A' => 1,
              'T' => 1,
              'C' => 1,
              'P' => 2,
              'Com' => 3,
              'L' => 1,
              'H' => 1,
              'Pr' => 1,
            ),
          ),
        ),
      ),
      6 => 
      array (
        'number' => 7,
        'text' => 'أي إنجاز سيجعلك تشعر بالرضا أكثر؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'حل مشكلة لم يستطع الآخرون حلها بسهولة',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 1,
              'P' => 1,
              'Com' => 0,
              'L' => 1,
              'H' => 0,
              'Pr' => 2,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'بناء شيء يعمل بشكل ممتاز',
            'weights' => 
            array (
              'A' => 2,
              'T' => 3,
              'C' => 1,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'ابتكار فكرة لم يفكر بها الآخرون',
            'weights' => 
            array (
              'A' => 1,
              'T' => 1,
              'C' => 3,
              'P' => 2,
              'Com' => 1,
              'L' => 1,
              'H' => 1,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'مساعدة شخص وجعل حياته أسهل',
            'weights' => 
            array (
              'A' => 1,
              'T' => 0,
              'C' => 1,
              'P' => 2,
              'Com' => 2,
              'L' => 1,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
        ),
      ),
      7 => 
      array (
        'number' => 8,
        'text' => 'أنت مسؤول عن تنظيم فعالية مدرسية. ماذا تستمتع به أكثر؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'وضع خطة واضحة لكل شيء',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 0,
              'P' => 2,
              'Com' => 1,
              'L' => 3,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'ابتكار فكرة تجعل الفعالية مختلفة',
            'weights' => 
            array (
              'A' => 1,
              'T' => 0,
              'C' => 3,
              'P' => 2,
              'Com' => 2,
              'L' => 1,
              'H' => 1,
              'Pr' => 1,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'التحدث مع الناس وإقناعهم بالمشاركة',
            'weights' => 
            array (
              'A' => 1,
              'T' => 0,
              'C' => 1,
              'P' => 1,
              'Com' => 3,
              'L' => 2,
              'H' => 2,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'متابعة التفاصيل والتأكد أن كل شيء يسير كما يجب',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 0,
              'P' => 2,
              'Com' => 0,
              'L' => 1,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      8 => 
      array (
        'number' => 9,
        'text' => 'أمامك أربعة تحديات، أيها تختار؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'لغز يحتاج إلى تفكير للوصول للحل',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 1,
              'P' => 0,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 2,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'بناء شيء باستخدام أدوات أو مواد متاحة',
            'weights' => 
            array (
              'A' => 2,
              'T' => 2,
              'C' => 1,
              'P' => 3,
              'Com' => 0,
              'L' => 1,
              'H' => 0,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'ابتكار فكرة لحل مشكلة موجودة',
            'weights' => 
            array (
              'A' => 1,
              'T' => 1,
              'C' => 3,
              'P' => 2,
              'Com' => 1,
              'L' => 1,
              'H' => 1,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'مساعدة مجموعة من الأشخاص على تجاوز مشكلة',
            'weights' => 
            array (
              'A' => 1,
              'T' => 0,
              'C' => 1,
              'P' => 2,
              'Com' => 2,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
        ),
      ),
      9 => 
      array (
        'number' => 10,
        'text' => 'لديك شهر لتنفيذ مشروع، أي مشروع تختار؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'اكتشاف طريقة جديدة لحل مشكلة معقدة',
            'weights' => 
            array (
              'A' => 3,
              'T' => 2,
              'C' => 2,
              'P' => 1,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'بناء شيء تقني يستخدمه الناس يوميًا',
            'weights' => 
            array (
              'A' => 2,
              'T' => 3,
              'C' => 1,
              'P' => 3,
              'Com' => 1,
              'L' => 0,
              'H' => 1,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'بناء نظام يستطيع التعلم من المعلومات واتخاذ قرارات',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 2,
              'P' => 2,
              'Com' => 0,
              'L' => 0,
              'H' => 1,
              'Pr' => 2,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'بناء شيء يساعد الناس في حياتهم',
            'weights' => 
            array (
              'A' => 1,
              'T' => 1,
              'C' => 2,
              'P' => 3,
              'Com' => 2,
              'L' => 1,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
        ),
      ),
      10 => 
      array (
        'number' => 11,
        'text' => '–Q20 - Q11 — تخيل أنك تعمل على تطبيق يستخدمه آلاف الأشخاص. ما أكثر شيء يهمك؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أن تكون الفكرة والحل منطقيين من الأساس',
            'weights' => 
            array (
              'A' => 3,
              'T' => 2,
              'C' => 1,
              'P' => 1,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 2,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أن يكون التطبيق مرتبًا ويمكن تطويره بسهولة مستقبلًا',
            'weights' => 
            array (
              'A' => 2,
              'T' => 3,
              'C' => 1,
              'P' => 2,
              'Com' => 1,
              'L' => 1,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أن يكون التطبيق مختلفًا ومميزًا عن غيره',
            'weights' => 
            array (
              'A' => 1,
              'T' => 1,
              'C' => 3,
              'P' => 2,
              'Com' => 1,
              'L' => 1,
              'H' => 1,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أن يكون سهل الاستخدام ومريحًا للناس',
            'weights' => 
            array (
              'A' => 1,
              'T' => 1,
              'C' => 2,
              'P' => 2,
              'Com' => 3,
              'L' => 0,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
        ),
      ),
      11 => 
      array (
        'number' => 12,
        'text' => 'مشروع كبير يحتوي على أجزاء كثيرة. أي شيء يهمك أكثر؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'فهم كيف ترتبط الأجزاء ببعضها',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 0,
              'P' => 2,
              'Com' => 0,
              'L' => 1,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'جعل المشروع سهل الاستخدام للناس',
            'weights' => 
            array (
              'A' => 1,
              'T' => 2,
              'C' => 2,
              'P' => 2,
              'Com' => 2,
              'L' => 0,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'جعله سريعًا وفعالًا',
            'weights' => 
            array (
              'A' => 2,
              'T' => 3,
              'C' => 0,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'تصميمه بحيث يمكن إضافة أشياء جديدة إليه بسهولة',
            'weights' => 
            array (
              'A' => 2,
              'T' => 3,
              'C' => 1,
              'P' => 2,
              'Com' => 1,
              'L' => 1,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      12 => 
      array (
        'number' => 13,
        'text' => 'لديك كمية كبيرة من المعلومات. ماذا تريد أن تعرف منها؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'ما الأسباب والعلاقات الموجودة بينها؟',
            'weights' => 
            array (
              'A' => 3,
              'T' => 2,
              'C' => 1,
              'P' => 1,
              'Com' => 0,
              'L' => 0,
              'H' => 1,
              'Pr' => 2,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'ماذا يمكن أن يحدث مستقبلًا بناءً عليها؟',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 1,
              'P' => 2,
              'Com' => 0,
              'L' => 0,
              'H' => 1,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'كيف يمكن ترتيبها وحفظها بطريقة منظمة؟',
            'weights' => 
            array (
              'A' => 2,
              'T' => 3,
              'C' => 0,
              'P' => 2,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'كيف أعرضها بطريقة يفهمها الآخرون بسرعة؟',
            'weights' => 
            array (
              'A' => 1,
              'T' => 1,
              'C' => 2,
              'P' => 2,
              'Com' => 3,
              'L' => 0,
              'H' => 2,
              'Pr' => 1,
            ),
          ),
        ),
      ),
      13 => 
      array (
        'number' => 14,
        'text' => 'تخيل جهازًا يستطيع اتخاذ بعض القرارات بنفسه. أي شيء يثير اهتمامك أكثر؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'كيف نجعله يفهم ما يحدث حوله ويتصرف بناءً عليه؟',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 2,
              'P' => 3,
              'Com' => 0,
              'L' => 1,
              'H' => 1,
              'Pr' => 2,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'كيف نجعله يتعلم من التجارب السابقة؟',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 2,
              'P' => 2,
              'Com' => 0,
              'L' => 0,
              'H' => 1,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'كيف نجعله يتواصل مع أجهزة أخرى؟',
            'weights' => 
            array (
              'A' => 2,
              'T' => 3,
              'C' => 1,
              'P' => 3,
              'Com' => 0,
              'L' => 1,
              'H' => 0,
              'Pr' => 2,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'كيف نجعله مفيدًا وسهل التعامل بالنسبة للناس؟',
            'weights' => 
            array (
              'A' => 1,
              'T' => 2,
              'C' => 2,
              'P' => 2,
              'Com' => 3,
              'L' => 1,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
        ),
      ),
      14 => 
      array (
        'number' => 15,
        'text' => 'لديك فكرة جديدة. أول سؤال يخطر في بالك:',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'كيف يمكن تنفيذها عمليًا؟',
            'weights' => 
            array (
              'A' => 2,
              'T' => 3,
              'C' => 1,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 2,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'كيف يمكن جعلها أفضل من الموجود؟',
            'weights' => 
            array (
              'A' => 1,
              'T' => 2,
              'C' => 3,
              'P' => 2,
              'Com' => 1,
              'L' => 1,
              'H' => 0,
              'Pr' => 1,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'ما المشكلة التي يمكن أن تحلها؟',
            'weights' => 
            array (
              'A' => 2,
              'T' => 1,
              'C' => 2,
              'P' => 2,
              'Com' => 2,
              'L' => 1,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'هل يمكن أن تصبح شيئًا يستخدمه عدد كبير من الناس؟',
            'weights' => 
            array (
              'A' => 1,
              'T' => 2,
              'C' => 2,
              'P' => 3,
              'Com' => 2,
              'L' => 2,
              'H' => 1,
              'Pr' => 1,
            ),
          ),
        ),
      ),
      15 => 
      array (
        'number' => 16,
        'text' => 'لو بنيت تطبيقًا من الصفر، ما الجانب الذي يجذبك؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'معرفة كيف يعمل من الداخل',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 1,
              'P' => 2,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 2,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'طريقة ظهوره وتفاعل الناس معه',
            'weights' => 
            array (
              'A' => 1,
              'T' => 1,
              'C' => 3,
              'P' => 3,
              'Com' => 2,
              'L' => 0,
              'H' => 2,
              'Pr' => 1,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'إضافة قدرات ذكية إليه',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 2,
              'P' => 2,
              'Com' => 0,
              'L' => 0,
              'H' => 1,
              'Pr' => 2,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'جعله مستقرًا ويعمل جيدًا حتى مع عدد كبير من المستخدمين',
            'weights' => 
            array (
              'A' => 2,
              'T' => 3,
              'C' => 0,
              'P' => 3,
              'Com' => 0,
              'L' => 1,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      16 => 
      array (
        'number' => 17,
        'text' => 'تخيل روبوتًا صغيرًا. أي شيء ستستمتع بالعمل عليه؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'جعله يتحرك وينفذ الأوامر بدقة',
            'weights' => 
            array (
              'A' => 2,
              'T' => 3,
              'C' => 0,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'جعله يتعلم من الأشياء المحيطة به',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 2,
              'P' => 2,
              'Com' => 0,
              'L' => 0,
              'H' => 1,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'جعله يتصل بأجهزة أخرى',
            'weights' => 
            array (
              'A' => 2,
              'T' => 3,
              'C' => 1,
              'P' => 3,
              'Com' => 0,
              'L' => 1,
              'H' => 0,
              'Pr' => 2,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'جعله يتفاعل مع الناس بطريقة مفيدة',
            'weights' => 
            array (
              'A' => 2,
              'T' => 2,
              'C' => 2,
              'P' => 2,
              'Com' => 2,
              'L' => 1,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
        ),
      ),
      17 => 
      array (
        'number' => 18,
        'text' => 'لو استطعت معرفة شيء عن المستقبل، ماذا تختار؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'معرفة سبب مشكلة قبل حدوثها',
            'weights' => 
            array (
              'A' => 3,
              'T' => 2,
              'C' => 1,
              'P' => 2,
              'Com' => 0,
              'L' => 0,
              'H' => 1,
              'Pr' => 2,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'معرفة ما قد يحدث بناءً على معلومات سابقة',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 1,
              'P' => 2,
              'Com' => 0,
              'L' => 0,
              'H' => 1,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'معرفة أفضل قرار يمكن اتخاذه في موقف معين',
            'weights' => 
            array (
              'A' => 3,
              'T' => 2,
              'C' => 1,
              'P' => 2,
              'Com' => 1,
              'L' => 2,
              'H' => 1,
              'Pr' => 2,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'معرفة ما الذي قد يحتاجه الناس مستقبلًا',
            'weights' => 
            array (
              'A' => 2,
              'T' => 1,
              'C' => 2,
              'P' => 2,
              'Com' => 2,
              'L' => 1,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
        ),
      ),
      18 => 
      array (
        'number' => 19,
        'text' => 'عندما تستخدم تطبيقًا جديدًا، ما أكثر شيء يلفت انتباهك؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'كيف تم بناء الأشياء الموجودة داخله',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 0,
              'P' => 1,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 2,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'مدى سهولة استخدامه',
            'weights' => 
            array (
              'A' => 1,
              'T' => 1,
              'C' => 2,
              'P' => 2,
              'Com' => 2,
              'L' => 0,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'الأشياء الجديدة والمختلفة التي يقدمها',
            'weights' => 
            array (
              'A' => 1,
              'T' => 1,
              'C' => 3,
              'P' => 2,
              'Com' => 1,
              'L' => 0,
              'H' => 2,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'سرعته وعدم حدوث أخطاء فيه',
            'weights' => 
            array (
              'A' => 2,
              'T' => 3,
              'C' => 0,
              'P' => 2,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      19 => 
      array (
        'number' => 20,
        'text' => 'عندما تتعلم شيئًا جديدًا، ماذا يجذبك أكثر؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'فهم كيف يعمل من الداخل',
            'weights' => 
            array (
              'A' => 3,
              'T' => 2,
              'C' => 0,
              'P' => 1,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'تجربته وصنع شيء باستخدامه',
            'weights' => 
            array (
              'A' => 2,
              'T' => 3,
              'C' => 1,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'اكتشاف أنماط أو معلومات مخفية فيه',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 1,
              'P' => 2,
              'Com' => 0,
              'L' => 0,
              'H' => 1,
              'Pr' => 2,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'التفكير في أفكار جديدة يمكن بناؤها باستخدامه',
            'weights' => 
            array (
              'A' => 1,
              'T' => 1,
              'C' => 3,
              'P' => 2,
              'Com' => 1,
              'L' => 1,
              'H' => 1,
              'Pr' => 1,
            ),
          ),
        ),
      ),
      20 => 
      array (
        'number' => 21,
        'text' => '–Q30 — أسئلة التمييز المتقدم - Q21 — لديك مشكلة كبيرة، لكن لا يوجد حل واضح. ماذا تفعل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أحلل المشكلة حتى أفهمها من جذورها',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 1,
              'P' => 1,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أبدأ بالتجربة وأتعلم من النتائج',
            'weights' => 
            array (
              'A' => 2,
              'T' => 2,
              'C' => 1,
              'P' => 3,
              'Com' => 0,
              'L' => 1,
              'H' => 0,
              'Pr' => 1,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أغير طريقة التفكير وأبحث عن حل غير معتاد',
            'weights' => 
            array (
              'A' => 1,
              'T' => 1,
              'C' => 3,
              'P' => 2,
              'Com' => 0,
              'L' => 1,
              'H' => 1,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أستشير الآخرين وأحاول الوصول للحل معهم',
            'weights' => 
            array (
              'A' => 1,
              'T' => 0,
              'C' => 1,
              'P' => 1,
              'Com' => 3,
              'L' => 2,
              'H' => 2,
              'Pr' => 1,
            ),
          ),
        ),
      ),
      21 => 
      array (
        'number' => 22,
        'text' => 'تريد بناء شيء يستخدمه الناس لفترة طويلة. ما الأولوية بالنسبة لك؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أن تكون فكرته وحلّه للمشكلة قويين',
            'weights' => 
            array (
              'A' => 3,
              'T' => 2,
              'C' => 1,
              'P' => 2,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 2,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أن يكون منظمًا ويسهل تطويره لاحقًا',
            'weights' => 
            array (
              'A' => 2,
              'T' => 3,
              'C' => 1,
              'P' => 2,
              'Com' => 1,
              'L' => 1,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أن يحل مشكلة حقيقية للناس',
            'weights' => 
            array (
              'A' => 1,
              'T' => 1,
              'C' => 2,
              'P' => 3,
              'Com' => 2,
              'L' => 1,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أن يعمل بكفاءة وبدون مشاكل',
            'weights' => 
            array (
              'A' => 2,
              'T' => 3,
              'C' => 0,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      22 => 
      array (
        'number' => 23,
        'text' => 'لديك عدد كبير من الصور والمعلومات. ماذا تجد أكثر إثارة؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'اكتشاف الأشياء المشتركة بينها',
            'weights' => 
            array (
              'A' => 3,
              'T' => 2,
              'C' => 1,
              'P' => 1,
              'Com' => 0,
              'L' => 0,
              'H' => 1,
              'Pr' => 2,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'جعل جهاز يميز بينها ويتعرف عليها',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 2,
              'P' => 2,
              'Com' => 0,
              'L' => 0,
              'H' => 1,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'تنظيمها بحيث أستطيع العثور عليها بسرعة',
            'weights' => 
            array (
              'A' => 2,
              'T' => 3,
              'C' => 0,
              'P' => 2,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'تحويلها إلى عرض بصري جميل ومفيد',
            'weights' => 
            array (
              'A' => 1,
              'T' => 1,
              'C' => 3,
              'P' => 3,
              'Com' => 2,
              'L' => 0,
              'H' => 1,
              'Pr' => 1,
            ),
          ),
        ),
      ),
      23 => 
      array (
        'number' => 24,
        'text' => 'لو أردت جعل جهاز يتصرف بطريقة ذكية، أي فكرة تختار؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'تحديد القواعد التي يجب أن يتبعها',
            'weights' => 
            array (
              'A' => 3,
              'T' => 2,
              'C' => 0,
              'P' => 1,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'إعطاؤه أمثلة كثيرة ليتعلم منها',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 2,
              'P' => 2,
              'Com' => 0,
              'L' => 0,
              'H' => 1,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'ربطه بالأشياء والأجهزة الموجودة حوله',
            'weights' => 
            array (
              'A' => 2,
              'T' => 3,
              'C' => 1,
              'P' => 3,
              'Com' => 0,
              'L' => 1,
              'H' => 0,
              'Pr' => 2,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'جعله يتفاعل مع الناس بطريقة مفيدة',
            'weights' => 
            array (
              'A' => 1,
              'T' => 2,
              'C' => 2,
              'P' => 2,
              'Com' => 3,
              'L' => 1,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
        ),
      ),
      24 => 
      array (
        'number' => 25,
        'text' => 'شخص أعطاك فكرة تطبيق. ما السؤال الذي ستفكر فيه أولًا؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'كيف يمكن بناؤه وتنفيذه؟',
            'weights' => 
            array (
              'A' => 2,
              'T' => 3,
              'C' => 1,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 2,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'هل توجد طريقة أفضل لحل المشكلة؟',
            'weights' => 
            array (
              'A' => 3,
              'T' => 2,
              'C' => 2,
              'P' => 2,
              'Com' => 0,
              'L' => 1,
              'H' => 1,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'كيف سيستخدمه الناس؟',
            'weights' => 
            array (
              'A' => 1,
              'T' => 1,
              'C' => 2,
              'P' => 2,
              'Com' => 3,
              'L' => 1,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'كيف أجعله مستقرًا ومنظمًا؟',
            'weights' => 
            array (
              'A' => 2,
              'T' => 3,
              'C' => 0,
              'P' => 2,
              'Com' => 1,
              'L' => 1,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      25 => 
      array (
        'number' => 26,
        'text' => 'أمامك جهاز إلكتروني معقد. أي شيء يثير فضولك؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'كيف تعمل أجزاؤه معًا؟',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 0,
              'P' => 2,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'ماذا يمكنني أن أفعل به عمليًا؟',
            'weights' => 
            array (
              'A' => 2,
              'T' => 2,
              'C' => 1,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'كيف يمكن جعله أذكى؟',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 2,
              'P' => 2,
              'Com' => 0,
              'L' => 0,
              'H' => 1,
              'Pr' => 2,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'كيف يمكن ربطه بأجهزة أخرى؟',
            'weights' => 
            array (
              'A' => 2,
              'T' => 3,
              'C' => 1,
              'P' => 3,
              'Com' => 0,
              'L' => 1,
              'H' => 0,
              'Pr' => 2,
            ),
          ),
        ),
      ),
      26 => 
      array (
        'number' => 27,
        'text' => 'لديك نتائج تجربة أو دراسة. ماذا تريد أن تفعل بها؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أفهم لماذا ظهرت هذه النتائج',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 1,
              'P' => 1,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أحاول معرفة ما الذي قد يحدث مستقبلًا',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 1,
              'P' => 2,
              'Com' => 0,
              'L' => 0,
              'H' => 1,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أبحث عن طريقة للاستفادة منها في حل مشكلة',
            'weights' => 
            array (
              'A' => 2,
              'T' => 2,
              'C' => 1,
              'P' => 3,
              'Com' => 1,
              'L' => 1,
              'H' => 2,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أقدم النتائج بطريقة يفهمها الجميع',
            'weights' => 
            array (
              'A' => 1,
              'T' => 1,
              'C' => 2,
              'P' => 2,
              'Com' => 3,
              'L' => 0,
              'H' => 2,
              'Pr' => 1,
            ),
          ),
        ),
      ),
      27 => 
      array (
        'number' => 28,
        'text' => 'لو صممت لعبة بسيطة، أي جزء سيجذبك أكثر؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'القواعد والمنطق الذي يجعل اللعبة تعمل',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 1,
              'P' => 2,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 2,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'شكل اللعبة والعالم الموجود فيها',
            'weights' => 
            array (
              'A' => 1,
              'T' => 1,
              'C' => 3,
              'P' => 2,
              'Com' => 1,
              'L' => 0,
              'H' => 1,
              'Pr' => 1,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'جعل اللعبة تعمل بسلاسة وبدون مشاكل',
            'weights' => 
            array (
              'A' => 2,
              'T' => 3,
              'C' => 0,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'طريقة تفاعل اللاعب معها ومتعتها بالنسبة له',
            'weights' => 
            array (
              'A' => 1,
              'T' => 1,
              'C' => 2,
              'P' => 2,
              'Com' => 2,
              'L' => 0,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
        ),
      ),
      28 => 
      array (
        'number' => 29,
        'text' => 'لديك فكرة ممتازة لكن تنفيذها صعب. ماذا تفعل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أعود للمشكلة وأحاول فهمها بشكل أعمق',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 1,
              'P' => 1,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أجرب حلًا وأرى ماذا يحدث ثم أعدله',
            'weights' => 
            array (
              'A' => 2,
              'T' => 2,
              'C' => 1,
              'P' => 3,
              'Com' => 0,
              'L' => 1,
              'H' => 0,
              'Pr' => 1,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أغير الفكرة وأبحث عن طريقة غير تقليدية',
            'weights' => 
            array (
              'A' => 1,
              'T' => 1,
              'C' => 3,
              'P' => 2,
              'Com' => 0,
              'L' => 1,
              'H' => 1,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أطلب آراء الآخرين وأحاول حلها معهم',
            'weights' => 
            array (
              'A' => 1,
              'T' => 0,
              'C' => 1,
              'P' => 1,
              'Com' => 3,
              'L' => 2,
              'H' => 2,
              'Pr' => 1,
            ),
          ),
        ),
      ),
      29 => 
      array (
        'number' => 30,
        'text' => 'أمامك مشروع ستعمل عليه لمدة سنة كاملة. أي مشروع تختار؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'مشروع يحتاج إلى اكتشاف حل جديد لمشكلة معقدة',
            'weights' => 
            array (
              'A' => 3,
              'T' => 2,
              'C' => 2,
              'P' => 1,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'مشروع تبني فيه نظامًا تقنيًا يستخدمه الناس',
            'weights' => 
            array (
              'A' => 2,
              'T' => 3,
              'C' => 1,
              'P' => 3,
              'Com' => 1,
              'L' => 0,
              'H' => 1,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'مشروع يجعل النظام يتعلم من المعلومات ويتخذ قرارات',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 2,
              'P' => 2,
              'Com' => 0,
              'L' => 0,
              'H' => 1,
              'Pr' => 2,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'مشروع هدفه حل مشكلة وتحسين حياة الناس',
            'weights' => 
            array (
              'A' => 1,
              'T' => 1,
              'C' => 2,
              'P' => 3,
              'Com' => 2,
              'L' => 1,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
        ),
      ),
    ),
  ),
  'F2' => 
  array (
    'family_code' => 'F2',
    'name' => 'الأمن السيبراني والشبكات والبنية التحتية',
    'questions' => 
    array (
      0 => 
      array (
        'number' => 1,
        'text' => 'تخيّل أن جهازًا في المدرسة توقف عن العمل فجأة، ماذا تفضل أن تفعل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أحاول معرفة السبب خطوة بخطوة',
            'weights' => 
            array (
              'A' => 0,
              'T' => 2,
              'C' => 0,
              'P' => 1,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أجرب عدة حلول حتى يعمل الجهاز',
            'weights' => 
            array (
              'A' => 0,
              'T' => 3,
              'C' => 1,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 1,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أحاول التفكير بطريقة مختلفة لحل المشكلة',
            'weights' => 
            array (
              'A' => 0,
              'T' => 1,
              'C' => 3,
              'P' => 2,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أطلب المساعدة من شخص لديه خبرة وأعمل معه',
            'weights' => 
            array (
              'A' => 0,
              'T' => 1,
              'C' => 0,
              'P' => 1,
              'Com' => 3,
              'L' => 1,
              'H' => 1,
              'Pr' => 1,
            ),
          ),
        ),
      ),
      1 => 
      array (
        'number' => 2,
        'text' => 'لو اكتشفت أن شخصًا يستطيع الوصول إلى معلومات خاصة في جهاز المدرسة، ما الشيء الذي يجذبك أكثر؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'معرفة كيف استطاع الوصول إليها',
            'weights' => 
            array (
              'A' => 0,
              'T' => 2,
              'C' => 0,
              'P' => 1,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'إيجاد طريقة تمنع حدوث ذلك مرة أخرى',
            'weights' => 
            array (
              'A' => 0,
              'T' => 3,
              'C' => 0,
              'P' => 3,
              'Com' => 0,
              'L' => 1,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'التفكير في طريقة جديدة لحماية المعلومات',
            'weights' => 
            array (
              'A' => 0,
              'T' => 2,
              'C' => 3,
              'P' => 2,
              'Com' => 0,
              'L' => 1,
              'H' => 0,
              'Pr' => 2,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'إبلاغ المسؤولين وشرح المشكلة لهم',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 0,
              'P' => 0,
              'Com' => 3,
              'L' => 3,
              'H' => 2,
              'Pr' => 2,
            ),
          ),
        ),
      ),
      2 => 
      array (
        'number' => 3,
        'text' => 'لو طلب منك توصيل عدة أجهزة مع بعضها، أي جزء تستمتع به أكثر؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'تحديد أفضل طريقة لربط الأجهزة',
            'weights' => 
            array (
              'A' => 0,
              'T' => 3,
              'C' => 1,
              'P' => 1,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 2,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'تركيب التوصيلات وتجربتها بنفسك',
            'weights' => 
            array (
              'A' => 0,
              'T' => 3,
              'C' => 0,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'التفكير في طريقة تجعل النظام أفضل',
            'weights' => 
            array (
              'A' => 0,
              'T' => 2,
              'C' => 3,
              'P' => 2,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'تنظيم العمل بين أفراد المجموعة',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 0,
              'P' => 1,
              'Com' => 3,
              'L' => 3,
              'H' => 1,
              'Pr' => 2,
            ),
          ),
        ),
      ),
      3 => 
      array (
        'number' => 4,
        'text' => 'أمامك نظام فيه مشكلة، لكن لا أحد يخبرك أين الخطأ. ماذا تفضل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أبحث عن السبب حتى أصل إلى مصدر المشكلة',
            'weights' => 
            array (
              'A' => 0,
              'T' => 2,
              'C' => 0,
              'P' => 1,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أجرب الأجزاء واحدًا تلو الآخر',
            'weights' => 
            array (
              'A' => 0,
              'T' => 3,
              'C' => 0,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أغيّر طريقة التعامل مع المشكلة وأجرب حلًا جديدًا',
            'weights' => 
            array (
              'A' => 0,
              'T' => 1,
              'C' => 3,
              'P' => 2,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أناقش المشكلة مع الآخرين وأجمع آراءهم',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 1,
              'P' => 0,
              'Com' => 3,
              'L' => 1,
              'H' => 1,
              'Pr' => 1,
            ),
          ),
        ),
      ),
      4 => 
      array (
        'number' => 5,
        'text' => 'أي إنجاز يجعلك تشعر بالفخر أكثر؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'اكتشاف خطأ لم يلاحظه الآخرون',
            'weights' => 
            array (
              'A' => 0,
              'T' => 1,
              'C' => 0,
              'P' => 1,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'تركيب نظام وجعله يعمل بنجاح',
            'weights' => 
            array (
              'A' => 0,
              'T' => 3,
              'C' => 0,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'ابتكار فكرة جديدة تجعل النظام أفضل',
            'weights' => 
            array (
              'A' => 0,
              'T' => 2,
              'C' => 3,
              'P' => 2,
              'Com' => 0,
              'L' => 1,
              'H' => 0,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'حل مشكلة يستفيد منها أشخاص كثيرون',
            'weights' => 
            array (
              'A' => 0,
              'T' => 1,
              'C' => 1,
              'P' => 2,
              'Com' => 2,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
        ),
      ),
      5 => 
      array (
        'number' => 6,
        'text' => 'اشتريت جهازًا جديدًا ولا تعرف كيف يعمل. ماذا تفعل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أحاول فهم طريقة عمله',
            'weights' => 
            array (
              'A' => 0,
              'T' => 3,
              'C' => 0,
              'P' => 1,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 2,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أبدأ باستخدامه وتجربة وظائفه',
            'weights' => 
            array (
              'A' => 0,
              'T' => 3,
              'C' => 1,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 1,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أجرب استخدامه بطرق مختلفة',
            'weights' => 
            array (
              'A' => 0,
              'T' => 2,
              'C' => 3,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 0,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أقرأ التعليمات كاملة قبل استخدامه',
            'weights' => 
            array (
              'A' => 0,
              'T' => 1,
              'C' => 0,
              'P' => 0,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      6 => 
      array (
        'number' => 7,
        'text' => 'لو أعطاك المعلم مشروعًا يحتوي على أجهزة واتصال بينها، ماذا تفضل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'فهم كيف تتواصل الأجهزة مع بعضها',
            'weights' => 
            array (
              'A' => 0,
              'T' => 3,
              'C' => 0,
              'P' => 1,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 2,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'تركيب الأجهزة وجعلها تعمل',
            'weights' => 
            array (
              'A' => 0,
              'T' => 3,
              'C' => 0,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'ابتكار استخدام جديد لهذه الأجهزة',
            'weights' => 
            array (
              'A' => 0,
              'T' => 2,
              'C' => 3,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 1,
              'Pr' => 0,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'تقسيم المهام بين أفراد المجموعة',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 0,
              'P' => 1,
              'Com' => 3,
              'L' => 3,
              'H' => 1,
              'Pr' => 2,
            ),
          ),
        ),
      ),
      7 => 
      array (
        'number' => 8,
        'text' => 'لديك معلومات كثيرة عن مشكلة حدثت في نظام، ماذا تفعل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أبحث عن النمط الذي يقود إلى السبب',
            'weights' => 
            array (
              'A' => 0,
              'T' => 1,
              'C' => 0,
              'P' => 1,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أبحث عن الجزء الذي يمكن إصلاحه',
            'weights' => 
            array (
              'A' => 0,
              'T' => 3,
              'C' => 0,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أرتب المعلومات بطريقة جديدة تسهّل فهمها',
            'weights' => 
            array (
              'A' => 0,
              'T' => 1,
              'C' => 2,
              'P' => 1,
              'Com' => 1,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أشرح المشكلة للآخرين وأطلب رأيهم',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 0,
              'P' => 0,
              'Com' => 3,
              'L' => 1,
              'H' => 2,
              'Pr' => 1,
            ),
          ),
        ),
      ),
      8 => 
      array (
        'number' => 9,
        'text' => 'تخيّل وجود جهاز ذكي في المدرسة. أي فكرة تثير اهتمامك؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'معرفة كيف يتخذ الجهاز قراراته',
            'weights' => 
            array (
              'A' => 0,
              'T' => 3,
              'C' => 1,
              'P' => 1,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 2,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'ربط الجهاز بأجهزة أخرى',
            'weights' => 
            array (
              'A' => 0,
              'T' => 3,
              'C' => 1,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 1,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'ابتكار استخدام جديد للجهاز',
            'weights' => 
            array (
              'A' => 0,
              'T' => 2,
              'C' => 3,
              'P' => 2,
              'Com' => 0,
              'L' => 0,
              'H' => 1,
              'Pr' => 0,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'التفكير في كيفية جعله مفيدًا للطلاب',
            'weights' => 
            array (
              'A' => 0,
              'T' => 1,
              'C' => 2,
              'P' => 2,
              'Com' => 1,
              'L' => 1,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
        ),
      ),
      9 => 
      array (
        'number' => 10,
        'text' => 'اكتشفت خطأ بسيطًا في إعدادات نظام مهم. ماذا تفعل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أتأكد من السبب قبل تغيير أي شيء',
            'weights' => 
            array (
              'A' => 0,
              'T' => 2,
              'C' => 0,
              'P' => 1,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أصلحه وأختبر النتيجة',
            'weights' => 
            array (
              'A' => 0,
              'T' => 3,
              'C' => 0,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أبحث عن طريقة تمنع حدوث الخطأ مستقبلًا',
            'weights' => 
            array (
              'A' => 0,
              'T' => 2,
              'C' => 2,
              'P' => 2,
              'Com' => 0,
              'L' => 1,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أخبر المسؤول وأتأكد أن المشكلة واضحة للجميع',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 0,
              'P' => 0,
              'Com' => 3,
              'L' => 3,
              'H' => 1,
              'Pr' => 2,
            ),
          ),
        ),
      ),
      10 => 
      array (
        'number' => 11,
        'text' => 'أي بيئة عمل تبدو أكثر جذبًا لك؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'مكان مليء بالمشكلات التي تحتاج إلى تحليل',
            'weights' => 
            array (
              'A' => 0,
              'T' => 1,
              'C' => 1,
              'P' => 1,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 2,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'مكان فيه أجهزة وأنظمة تحتاج إلى تشغيل وصيانة',
            'weights' => 
            array (
              'A' => 0,
              'T' => 3,
              'C' => 0,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'مكان يسمح ببناء أفكار وأنظمة جديدة',
            'weights' => 
            array (
              'A' => 0,
              'T' => 2,
              'C' => 3,
              'P' => 2,
              'Com' => 0,
              'L' => 1,
              'H' => 0,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'مكان تتعامل فيه مع الناس والقرارات والمسؤوليات',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 0,
              'P' => 0,
              'Com' => 3,
              'L' => 3,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
        ),
      ),
      11 => 
      array (
        'number' => 12,
        'text' => 'لو كنت مسؤولًا عن نظام يستخدمه عدد كبير من الطلاب، ما أكثر شيء تهتم به؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أن يكون آمنًا ومن الصعب اختراقه',
            'weights' => 
            array (
              'A' => 0,
              'T' => 3,
              'C' => 0,
              'P' => 1,
              'Com' => 0,
              'L' => 1,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أن يعمل بسرعة وبدون مشاكل',
            'weights' => 
            array (
              'A' => 0,
              'T' => 3,
              'C' => 0,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أن يكون سهل الاستخدام ومفيدًا',
            'weights' => 
            array (
              'A' => 0,
              'T' => 1,
              'C' => 2,
              'P' => 2,
              'Com' => 2,
              'L' => 1,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أن تكون القواعد والمسؤوليات واضحة',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 0,
              'P' => 0,
              'Com' => 2,
              'L' => 3,
              'H' => 2,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      12 => 
      array (
        'number' => 13,
        'text' => 'لو كان لديك مشروع يحتوي على عدة أجهزة تعمل معًا، ماذا تستمتع به أكثر؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'فهم العلاقة بين الأجزاء المختلفة',
            'weights' => 
            array (
              'A' => 0,
              'T' => 3,
              'C' => 0,
              'P' => 1,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 2,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'جعل الأجزاء تعمل معًا فعليًا',
            'weights' => 
            array (
              'A' => 0,
              'T' => 3,
              'C' => 0,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'تصميم طريقة تجعل النظام أكثر ذكاءً',
            'weights' => 
            array (
              'A' => 0,
              'T' => 3,
              'C' => 3,
              'P' => 2,
              'Com' => 0,
              'L' => 0,
              'H' => 1,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'تنظيم المشروع ومتابعة الفريق',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 0,
              'P' => 1,
              'Com' => 3,
              'L' => 3,
              'H' => 1,
              'Pr' => 2,
            ),
          ),
        ),
      ),
      13 => 
      array (
        'number' => 14,
        'text' => 'أي موقف أقرب لطريقتك؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أحب البحث عن السبب الحقيقي وراء المشكلة',
            'weights' => 
            array (
              'A' => 0,
              'T' => 1,
              'C' => 0,
              'P' => 1,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 2,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أحب التعامل مع الأجهزة والأنظمة بنفسي',
            'weights' => 
            array (
              'A' => 0,
              'T' => 3,
              'C' => 0,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أحب تجربة حلول جديدة',
            'weights' => 
            array (
              'A' => 0,
              'T' => 1,
              'C' => 3,
              'P' => 2,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أحب وضع قواعد وإجراءات واضحة',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 0,
              'P' => 0,
              'Com' => 1,
              'L' => 2,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      14 => 
      array (
        'number' => 15,
        'text' => 'لو حدثت مشكلة في شبكة المدرسة، ماذا يهمك أكثر؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'معرفة أين بدأت المشكلة ولماذا',
            'weights' => 
            array (
              'A' => 0,
              'T' => 3,
              'C' => 0,
              'P' => 1,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 2,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'إعادة الاتصال بين الأجهزة بسرعة',
            'weights' => 
            array (
              'A' => 0,
              'T' => 3,
              'C' => 0,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'إيجاد طريقة تجعل الشبكة أفضل مستقبلًا',
            'weights' => 
            array (
              'A' => 0,
              'T' => 3,
              'C' => 2,
              'P' => 2,
              'Com' => 0,
              'L' => 1,
              'H' => 0,
              'Pr' => 2,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'التأكد أن الجميع يعرف ماذا يفعل أثناء المشكلة',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 0,
              'P' => 0,
              'Com' => 3,
              'L' => 3,
              'H' => 1,
              'Pr' => 2,
            ),
          ),
        ),
      ),
      15 => 
      array (
        'number' => 16,
        'text' => 'أمامك مهمة طويلة تحتاج إلى تنفيذ دقيق، ماذا تفضل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'تقسيمها إلى خطوات واضحة',
            'weights' => 
            array (
              'A' => 0,
              'T' => 1,
              'C' => 0,
              'P' => 1,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'تنفيذها وتجربة النتيجة مباشرة',
            'weights' => 
            array (
              'A' => 0,
              'T' => 2,
              'C' => 0,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'إيجاد طريقة تختصر الوقت والجهد',
            'weights' => 
            array (
              'A' => 0,
              'T' => 2,
              'C' => 3,
              'P' => 2,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'توزيع المهام على مجموعة',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 0,
              'P' => 1,
              'Com' => 3,
              'L' => 3,
              'H' => 1,
              'Pr' => 2,
            ),
          ),
        ),
      ),
      16 => 
      array (
        'number' => 17,
        'text' => 'أي سؤال قد يدفعك للبحث والتفكير لساعات؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'لماذا حدثت المشكلة؟',
            'weights' => 
            array (
              'A' => 0,
              'T' => 2,
              'C' => 0,
              'P' => 0,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 2,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'كيف يمكن بناء هذا النظام؟',
            'weights' => 
            array (
              'A' => 0,
              'T' => 3,
              'C' => 0,
              'P' => 2,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'كيف نجعل النظام مختلفًا وأفضل؟',
            'weights' => 
            array (
              'A' => 0,
              'T' => 2,
              'C' => 3,
              'P' => 2,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'ما القاعدة التي يجب وضعها لمنع المشكلة؟',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 0,
              'P' => 0,
              'Com' => 1,
              'L' => 2,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      17 => 
      array (
        'number' => 18,
        'text' => 'لو كان لديك جهاز ذكي جديد، أي مشروع تختار؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'دراسة طريقة عمله وتحليل نتائجه',
            'weights' => 
            array (
              'A' => 0,
              'T' => 3,
              'C' => 0,
              'P' => 1,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 2,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'ربطه بأجهزة أخرى وجعله يعمل معها',
            'weights' => 
            array (
              'A' => 0,
              'T' => 3,
              'C' => 1,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'ابتكار استخدام جديد له',
            'weights' => 
            array (
              'A' => 0,
              'T' => 2,
              'C' => 3,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 1,
              'Pr' => 0,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'استخدامه لحل مشكلة تواجه الناس',
            'weights' => 
            array (
              'A' => 0,
              'T' => 1,
              'C' => 2,
              'P' => 2,
              'Com' => 1,
              'L' => 1,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
        ),
      ),
      18 => 
      array (
        'number' => 19,
        'text' => 'لو اكتشفت مشكلة تسمح لشخص بالدخول إلى نظام بدون إذن، ماذا تفكر أولًا؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'كيف حدثت المشكلة؟',
            'weights' => 
            array (
              'A' => 0,
              'T' => 3,
              'C' => 0,
              'P' => 1,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'كيف أمنع تكرارها؟',
            'weights' => 
            array (
              'A' => 0,
              'T' => 3,
              'C' => 0,
              'P' => 3,
              'Com' => 0,
              'L' => 1,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'كيف أصمم النظام بطريقة تمنع هذا النوع من المشاكل؟',
            'weights' => 
            array (
              'A' => 0,
              'T' => 3,
              'C' => 2,
              'P' => 2,
              'Com' => 0,
              'L' => 1,
              'H' => 0,
              'Pr' => 2,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'كيف أبلغ المسؤولين عنها بوضوح؟',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 0,
              'P' => 0,
              'Com' => 3,
              'L' => 3,
              'H' => 2,
              'Pr' => 2,
            ),
          ),
        ),
      ),
      19 => 
      array (
        'number' => 20,
        'text' => 'أنت تعمل على مشروع جماعي وحدثت مشكلة كبيرة، ماذا تفعل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أحلل المشكلة وأحدد السبب',
            'weights' => 
            array (
              'A' => 0,
              'T' => 1,
              'C' => 0,
              'P' => 1,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 2,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أبدأ بتجربة الحلول',
            'weights' => 
            array (
              'A' => 0,
              'T' => 2,
              'C' => 0,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 1,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أقترح عدة حلول ونختار الأفضل',
            'weights' => 
            array (
              'A' => 0,
              'T' => 1,
              'C' => 3,
              'P' => 2,
              'Com' => 2,
              'L' => 1,
              'H' => 0,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أتولى تنظيم الفريق وتوزيع المهام',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 0,
              'P' => 1,
              'Com' => 3,
              'L' => 3,
              'H' => 1,
              'Pr' => 2,
            ),
          ),
        ),
      ),
      20 => 
      array (
        'number' => 21,
        'text' => 'أي شيء يزعجك أكثر؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'وجود مشكلة ولا أعرف سببها',
            'weights' => 
            array (
              'A' => 0,
              'T' => 1,
              'C' => 0,
              'P' => 0,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 2,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'وجود جهاز لا يعمل كما يجب',
            'weights' => 
            array (
              'A' => 0,
              'T' => 3,
              'C' => 0,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'وجود نظام قديم ولا يمكن تحسينه',
            'weights' => 
            array (
              'A' => 0,
              'T' => 2,
              'C' => 3,
              'P' => 2,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'وجود قواعد غير واضحة تسبب مشاكل للناس',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 0,
              'P' => 0,
              'Com' => 2,
              'L' => 2,
              'H' => 3,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      21 => 
      array (
        'number' => 22,
        'text' => 'لو أعطيت مسؤولية حماية معلومات مهمة، ماذا تفضل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'تحليل المخاطر والمشاكل المحتملة',
            'weights' => 
            array (
              'A' => 0,
              'T' => 1,
              'C' => 0,
              'P' => 1,
              'Com' => 0,
              'L' => 0,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'استخدام وسائل تقنية للحماية',
            'weights' => 
            array (
              'A' => 0,
              'T' => 3,
              'C' => 0,
              'P' => 3,
              'Com' => 0,
              'L' => 1,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'ابتكار طريقة جديدة تجعل الحماية أقوى',
            'weights' => 
            array (
              'A' => 0,
              'T' => 3,
              'C' => 3,
              'P' => 2,
              'Com' => 0,
              'L' => 1,
              'H' => 0,
              'Pr' => 2,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'وضع قواعد تحدد من يستطيع الوصول للمعلومات',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 0,
              'P' => 0,
              'Com' => 1,
              'L' => 3,
              'H' => 2,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      22 => 
      array (
        'number' => 23,
        'text' => 'لو كان لديك مشروع يحتاج إلى متابعة يومية، أي جزء تفضله؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'اكتشاف الأخطاء ومتابعة التفاصيل',
            'weights' => 
            array (
              'A' => 0,
              'T' => 1,
              'C' => 0,
              'P' => 1,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'تشغيل وتجربة النظام باستمرار',
            'weights' => 
            array (
              'A' => 0,
              'T' => 3,
              'C' => 0,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'تطوير أفكار جديدة أثناء المشروع',
            'weights' => 
            array (
              'A' => 0,
              'T' => 1,
              'C' => 3,
              'P' => 2,
              'Com' => 0,
              'L' => 1,
              'H' => 0,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'متابعة الفريق والتأكد من إنجاز المهام',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 0,
              'P' => 1,
              'Com' => 3,
              'L' => 3,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      23 => 
      array (
        'number' => 24,
        'text' => 'شركة طلبت منك المساعدة في حل مشكلة تقنية، أي جزء يجذبك؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'اكتشاف المشكلة وتحليلها',
            'weights' => 
            array (
              'A' => 0,
              'T' => 2,
              'C' => 0,
              'P' => 1,
              'Com' => 1,
              'L' => 0,
              'H' => 0,
              'Pr' => 2,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'بناء الحل وتشغيله',
            'weights' => 
            array (
              'A' => 0,
              'T' => 3,
              'C' => 0,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'ابتكار حل مختلف عن الموجود',
            'weights' => 
            array (
              'A' => 0,
              'T' => 2,
              'C' => 3,
              'P' => 2,
              'Com' => 0,
              'L' => 1,
              'H' => 0,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'فهم تأثير المشكلة على الأشخاص والتعامل معها',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 0,
              'P' => 1,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
        ),
      ),
      24 => 
      array (
        'number' => 25,
        'text' => 'لو أخبرك شخص أن معلوماته الخاصة تم الوصول إليها بدون إذنه، ما الذي يهمك أكثر؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'معرفة كيف حدث ذلك',
            'weights' => 
            array (
              'A' => 0,
              'T' => 2,
              'C' => 0,
              'P' => 0,
              'Com' => 0,
              'L' => 0,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'حماية المعلومات من تكرار المشكلة',
            'weights' => 
            array (
              'A' => 0,
              'T' => 3,
              'C' => 0,
              'P' => 2,
              'Com' => 0,
              'L' => 1,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'معرفة القواعد التي تحمي حقوقه',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 0,
              'P' => 0,
              'Com' => 2,
              'L' => 2,
              'H' => 3,
              'Pr' => 3,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'مساعدته وشرح ما يجب فعله',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 0,
              'P' => 1,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
        ),
      ),
      25 => 
      array (
        'number' => 26,
        'text' => 'لو كان أمامك مشروع لمدة عام كامل، أي مشروع تختار؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'مشروع يحتاج إلى تحليل مشاكل معقدة',
            'weights' => 
            array (
              'A' => 0,
              'T' => 2,
              'C' => 1,
              'P' => 1,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'بناء وتشغيل نظام تقني كبير',
            'weights' => 
            array (
              'A' => 0,
              'T' => 3,
              'C' => 0,
              'P' => 3,
              'Com' => 0,
              'L' => 1,
              'H' => 0,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'بناء نظام ذكي جديد',
            'weights' => 
            array (
              'A' => 0,
              'T' => 3,
              'C' => 3,
              'P' => 3,
              'Com' => 0,
              'L' => 1,
              'H' => 1,
              'Pr' => 2,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'مشروع يحتاج إلى تنظيم أشخاص ووضع قواعد',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 0,
              'P' => 0,
              'Com' => 3,
              'L' => 3,
              'H' => 2,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      26 => 
      array (
        'number' => 27,
        'text' => 'لو كان عليك اختيار مهمة واحدة، ماذا تختار؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'اكتشاف سبب خلل في نظام',
            'weights' => 
            array (
              'A' => 0,
              'T' => 2,
              'C' => 0,
              'P' => 1,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'تركيب وتشغيل شبكة جديدة',
            'weights' => 
            array (
              'A' => 0,
              'T' => 3,
              'C' => 0,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'بناء جهاز ذكي يتفاعل مع البيئة',
            'weights' => 
            array (
              'A' => 0,
              'T' => 3,
              'C' => 3,
              'P' => 3,
              'Com' => 0,
              'L' => 1,
              'H' => 1,
              'Pr' => 2,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'وضع قواعد تنظم استخدام التكنولوجيا',
            'weights' => 
            array (
              'A' => 0,
              'T' => 1,
              'C' => 0,
              'P' => 0,
              'Com' => 2,
              'L' => 3,
              'H' => 2,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      27 => 
      array (
        'number' => 28,
        'text' => 'أي نتيجة ستجعلك أكثر فخرًا؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'اكتشفت مشكلة لم يستطع الآخرون اكتشافها',
            'weights' => 
            array (
              'A' => 0,
              'T' => 1,
              'C' => 0,
              'P' => 1,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'بنيت نظامًا يعمل بنجاح',
            'weights' => 
            array (
              'A' => 0,
              'T' => 3,
              'C' => 0,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'ابتكرت نظامًا جديدًا ومختلفًا',
            'weights' => 
            array (
              'A' => 0,
              'T' => 3,
              'C' => 3,
              'P' => 2,
              'Com' => 0,
              'L' => 1,
              'H' => 0,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'ساعدت في حل مشكلة أثرت على أشخاص كثيرين',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 1,
              'P' => 2,
              'Com' => 2,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
        ),
      ),
      28 => 
      array (
        'number' => 29,
        'text' => 'لو أردت تعلم شيء جديد خلال السنة القادمة، أي نوع تختار؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'شيء يحتاج إلى التفكير وحل المشكلات',
            'weights' => 
            array (
              'A' => 0,
              'T' => 1,
              'C' => 0,
              'P' => 1,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 2,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'شيء يتعلق بالأجهزة والأنظمة والتكنولوجيا',
            'weights' => 
            array (
              'A' => 0,
              'T' => 3,
              'C' => 0,
              'P' => 2,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'شيء يسمح لك ببناء وتجربة أفكار جديدة',
            'weights' => 
            array (
              'A' => 0,
              'T' => 2,
              'C' => 3,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'شيء يتعلق بالناس والقواعد واتخاذ القرارات',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 0,
              'P' => 0,
              'Com' => 3,
              'L' => 3,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
        ),
      ),
      29 => 
      array (
        'number' => 30,
        'text' => 'في نهاية مشروع كبير، أي مسؤولية تفضل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'التأكد من أن كل شيء صحيح واكتشاف الأخطاء',
            'weights' => 
            array (
              'A' => 0,
              'T' => 1,
              'C' => 0,
              'P' => 1,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'التأكد أن النظام يعمل فعليًا',
            'weights' => 
            array (
              'A' => 0,
              'T' => 3,
              'C' => 0,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'تطوير أفكار تجعل المشروع أفضل',
            'weights' => 
            array (
              'A' => 0,
              'T' => 2,
              'C' => 3,
              'P' => 2,
              'Com' => 0,
              'L' => 1,
              'H' => 0,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'قيادة الفريق والتأكد أن المشروع يخدم المستهدفين',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 0,
              'P' => 1,
              'Com' => 3,
              'L' => 3,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
        ),
      ),
    ),
  ),
  'F3' => 
  array (
    'family_code' => 'F3',
    'name' => 'التصميم والفنون والتصميم المكاني',
    'questions' => 
    array (
      0 => 
      array (
        'number' => 1,
        'text' => 'لو طلب منك تصميم شيء جديد لفعالية في المدرسة، ماذا تستمتع أكثر؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'التفكير في شكل بصري يجعل الفكرة واضحة وجذابة',
            'weights' => 
            array (
              'A' => 0,
              'T' => 1,
              'C' => 3,
              'P' => 2,
              'Com' => 2,
              'L' => 0,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'تجربة الرسم والألوان بطريقة تعبّر عن فكرتك',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 3,
              'P' => 2,
              'Com' => 1,
              'L' => 0,
              'H' => 2,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'إنشاء تصميم يحتوي على صور وحركة وصوت',
            'weights' => 
            array (
              'A' => 0,
              'T' => 3,
              'C' => 3,
              'P' => 3,
              'Com' => 2,
              'L' => 0,
              'H' => 1,
              'Pr' => 2,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'صناعة فكرة أو رسالة تجعل الطلاب يهتمون بالفعالية',
            'weights' => 
            array (
              'A' => 0,
              'T' => 1,
              'C' => 3,
              'P' => 2,
              'Com' => 3,
              'L' => 1,
              'H' => 2,
              'Pr' => 1,
            ),
          ),
        ),
      ),
      1 => 
      array (
        'number' => 2,
        'text' => 'لو كان لديك ملصق فارغ وتريد أن تجعله مميزًا، ماذا تفعل أولًا؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أرتب العناصر والألوان حتى تكون الرسالة واضحة',
            'weights' => 
            array (
              'A' => 0,
              'T' => 1,
              'C' => 3,
              'P' => 2,
              'Com' => 2,
              'L' => 0,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أبدأ بالرسم وأجرب أساليب مختلفة',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 3,
              'P' => 3,
              'Com' => 1,
              'L' => 0,
              'H' => 2,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أفكر كيف يمكن إضافة حركة أو عناصر تفاعلية إليه',
            'weights' => 
            array (
              'A' => 0,
              'T' => 3,
              'C' => 3,
              'P' => 2,
              'Com' => 1,
              'L' => 0,
              'H' => 1,
              'Pr' => 2,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أفكر في الرسالة التي ستجذب الناس للملصق',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 3,
              'P' => 1,
              'Com' => 3,
              'L' => 1,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
        ),
      ),
      2 => 
      array (
        'number' => 3,
        'text' => 'أي مشروع قد يجذبك أكثر؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'تصميم شعار وهوية لجهة جديدة',
            'weights' => 
            array (
              'A' => 0,
              'T' => 1,
              'C' => 3,
              'P' => 3,
              'Com' => 2,
              'L' => 0,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'إنشاء عمل فني يعبر عن فكرة أو شعور',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 3,
              'P' => 3,
              'Com' => 1,
              'L' => 0,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'إنتاج فيديو يجمع بين الصور والصوت والحركة',
            'weights' => 
            array (
              'A' => 0,
              'T' => 3,
              'C' => 3,
              'P' => 3,
              'Com' => 3,
              'L' => 0,
              'H' => 1,
              'Pr' => 2,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'إعداد محتوى كامل ونشره لجمهور معين',
            'weights' => 
            array (
              'A' => 0,
              'T' => 2,
              'C' => 3,
              'P' => 2,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
        ),
      ),
      3 => 
      array (
        'number' => 4,
        'text' => 'لو طلب منك تطوير مشروع تصميم، أي جزء تستمتع به أكثر؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'تحسين شكل التصميم وتناسق عناصره',
            'weights' => 
            array (
              'A' => 0,
              'T' => 1,
              'C' => 3,
              'P' => 2,
              'Com' => 1,
              'L' => 0,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'تجربة أفكار فنية غير معتادة',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 3,
              'P' => 2,
              'Com' => 1,
              'L' => 0,
              'H' => 2,
              'Pr' => 1,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'تجربة أدوات وتقنيات جديدة لتنفيذ التصميم',
            'weights' => 
            array (
              'A' => 0,
              'T' => 3,
              'C' => 3,
              'P' => 3,
              'Com' => 1,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'التفكير في الطريقة التي سيشاهد بها الناس المشروع ويتفاعلون معه',
            'weights' => 
            array (
              'A' => 0,
              'T' => 2,
              'C' => 3,
              'P' => 2,
              'Com' => 3,
              'L' => 1,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
        ),
      ),
      4 => 
      array (
        'number' => 5,
        'text' => 'لو كان عليك إعداد مشروع عن موضوع تختاره، ماذا تفضل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'تصميم صور ورسومات توصل الفكرة',
            'weights' => 
            array (
              'A' => 0,
              'T' => 1,
              'C' => 3,
              'P' => 3,
              'Com' => 2,
              'L' => 0,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'إنشاء عمل فني بطريقتك الخاصة',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 3,
              'P' => 3,
              'Com' => 1,
              'L' => 0,
              'H' => 2,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'إنتاج فيديو أو مشروع يجمع أكثر من نوع من الوسائط',
            'weights' => 
            array (
              'A' => 0,
              'T' => 3,
              'C' => 3,
              'P' => 3,
              'Com' => 3,
              'L' => 0,
              'H' => 1,
              'Pr' => 2,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'إعداد محتوى ونشره بطريقة تصل إلى أكبر عدد من الناس',
            'weights' => 
            array (
              'A' => 0,
              'T' => 2,
              'C' => 3,
              'P' => 2,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
        ),
      ),
      5 => 
      array (
        'number' => 6,
        'text' => 'تخيل أنك تريد تصميم تطبيق بسيط، ما الجزء الذي يهمك أكثر؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أن تكون الواجهة جميلة وواضحة',
            'weights' => 
            array (
              'A' => 0,
              'T' => 2,
              'C' => 3,
              'P' => 2,
              'Com' => 2,
              'L' => 0,
              'H' => 2,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أن تكون طريقة استخدام التطبيق سهلة وممتعة',
            'weights' => 
            array (
              'A' => 0,
              'T' => 2,
              'C' => 3,
              'P' => 3,
              'Com' => 2,
              'L' => 0,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'إضافة صور وحركة وصوت داخل التطبيق',
            'weights' => 
            array (
              'A' => 0,
              'T' => 3,
              'C' => 3,
              'P' => 3,
              'Com' => 2,
              'L' => 0,
              'H' => 1,
              'Pr' => 2,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'التفكير في المحتوى الذي سيجعل الناس يستخدمون التطبيق',
            'weights' => 
            array (
              'A' => 0,
              'T' => 2,
              'C' => 3,
              'P' => 2,
              'Com' => 3,
              'L' => 1,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
        ),
      ),
      6 => 
      array (
        'number' => 7,
        'text' => 'لو أعطاك شخص مساحة فارغة لتصميمها، ماذا تفعل أولًا؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أفكر في توزيع المساحة ووظيفة كل جزء',
            'weights' => 
            array (
              'A' => 0,
              'T' => 1,
              'C' => 3,
              'P' => 3,
              'Com' => 1,
              'L' => 1,
              'H' => 2,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أفكر في الألوان والأثاث والشكل العام',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 3,
              'P' => 3,
              'Com' => 1,
              'L' => 0,
              'H' => 3,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أفكر في تفاصيل الزينة والمظهر النهائي',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 3,
              'P' => 3,
              'Com' => 1,
              'L' => 0,
              'H' => 2,
              'Pr' => 3,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أفكر في شكل المبنى والمساحات وطريقة بنائه',
            'weights' => 
            array (
              'A' => 0,
              'T' => 2,
              'C' => 3,
              'P' => 3,
              'Com' => 1,
              'L' => 2,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      7 => 
      array (
        'number' => 8,
        'text' => 'لو كنت ستصمم غرفة جديدة، أي شيء يشغلك أكثر؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'كيف أوزع المساحة لتكون مريحة وعملية؟',
            'weights' => 
            array (
              'A' => 0,
              'T' => 1,
              'C' => 3,
              'P' => 3,
              'Com' => 1,
              'L' => 1,
              'H' => 3,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'اختيار الألوان والأثاث الذي يناسب المكان',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 3,
              'P' => 3,
              'Com' => 1,
              'L' => 0,
              'H' => 3,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'اختيار التفاصيل والزينة التي تجعل المكان أجمل',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 3,
              'P' => 3,
              'Com' => 1,
              'L' => 0,
              'H' => 2,
              'Pr' => 3,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'التفكير في شكل المبنى والمساحات قبل تنفيذ الغرفة',
            'weights' => 
            array (
              'A' => 0,
              'T' => 2,
              'C' => 3,
              'P' => 3,
              'Com' => 1,
              'L' => 2,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      8 => 
      array (
        'number' => 9,
        'text' => 'أمامك منزل جديد، أي جزء يثير اهتمامك أكثر؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'تخطيط الغرف والمساحات وطريقة استخدامها',
            'weights' => 
            array (
              'A' => 0,
              'T' => 1,
              'C' => 3,
              'P' => 3,
              'Com' => 1,
              'L' => 1,
              'H' => 2,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'اختيار الألوان والأثاث داخل المنزل',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 3,
              'P' => 3,
              'Com' => 1,
              'L' => 0,
              'H' => 3,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'اختيار الإضاءة والزينة والتفاصيل الجمالية',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 3,
              'P' => 3,
              'Com' => 1,
              'L' => 0,
              'H' => 2,
              'Pr' => 3,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'التفكير في شكل المبنى ومواده وطريقة تنفيذه',
            'weights' => 
            array (
              'A' => 0,
              'T' => 3,
              'C' => 3,
              'P' => 3,
              'Com' => 1,
              'L' => 2,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      9 => 
      array (
        'number' => 10,
        'text' => 'لو كان لديك مشروع لتصميم مبنى، ماذا تستمتع أكثر؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'رسم شكل المبنى وتخطيط المساحات',
            'weights' => 
            array (
              'A' => 0,
              'T' => 1,
              'C' => 3,
              'P' => 3,
              'Com' => 1,
              'L' => 1,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'اختيار شكل وتصميم الأماكن الداخلية',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 3,
              'P' => 3,
              'Com' => 1,
              'L' => 0,
              'H' => 2,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'التفكير في كيفية بناء المبنى واختيار المواد المناسبة',
            'weights' => 
            array (
              'A' => 0,
              'T' => 3,
              'C' => 2,
              'P' => 3,
              'Com' => 0,
              'L' => 2,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'اختيار التفاصيل التي تجعل المكان جميلًا',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 3,
              'P' => 3,
              'Com' => 1,
              'L' => 0,
              'H' => 2,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      10 => 
      array (
        'number' => 11,
        'text' => 'لو طلب منك جعل مكان قديم أجمل، ماذا تفعل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أعيد ترتيب المساحة لتصبح أكثر راحة واستخدامًا',
            'weights' => 
            array (
              'A' => 0,
              'T' => 1,
              'C' => 3,
              'P' => 3,
              'Com' => 1,
              'L' => 1,
              'H' => 3,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أغير الألوان والأثاث وطريقة توزيعها',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 3,
              'P' => 3,
              'Com' => 1,
              'L' => 0,
              'H' => 3,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أركز على الزينة والتفاصيل الصغيرة',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 3,
              'P' => 3,
              'Com' => 1,
              'L' => 0,
              'H' => 2,
              'Pr' => 3,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أفكر في تعديل المكان من ناحية البناء والتنفيذ',
            'weights' => 
            array (
              'A' => 0,
              'T' => 3,
              'C' => 2,
              'P' => 3,
              'Com' => 0,
              'L' => 2,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      11 => 
      array (
        'number' => 12,
        'text' => 'لو طلب منك تصميم مبنى جديد، أي سؤال تفكر فيه أولًا؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'كيف سيكون شكل المبنى والمساحات داخله؟',
            'weights' => 
            array (
              'A' => 0,
              'T' => 1,
              'C' => 3,
              'P' => 3,
              'Com' => 1,
              'L' => 1,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'كيف سيستخدم الناس المساحات داخل المبنى؟',
            'weights' => 
            array (
              'A' => 0,
              'T' => 1,
              'C' => 3,
              'P' => 3,
              'Com' => 2,
              'L' => 1,
              'H' => 3,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'ما المواد والتقنيات التي ستجعل البناء أفضل؟',
            'weights' => 
            array (
              'A' => 0,
              'T' => 3,
              'C' => 2,
              'P' => 3,
              'Com' => 0,
              'L' => 2,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'كيف أجعل شكل المبنى ملفتًا وجميلًا؟',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 3,
              'P' => 2,
              'Com' => 1,
              'L' => 0,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      12 => 
      array (
        'number' => 13,
        'text' => 'لو كان لديك فيديو تريد نشره، ما أكثر شيء يهمك؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'جودة الصور والحركة والصوت معًا',
            'weights' => 
            array (
              'A' => 0,
              'T' => 3,
              'C' => 3,
              'P' => 3,
              'Com' => 2,
              'L' => 0,
              'H' => 1,
              'Pr' => 2,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أن تكون الفكرة والرسالة واضحة للمشاهد',
            'weights' => 
            array (
              'A' => 0,
              'T' => 1,
              'C' => 3,
              'P' => 2,
              'Com' => 3,
              'L' => 1,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أن يصل الفيديو إلى الجمهور المناسب ويتفاعل معه',
            'weights' => 
            array (
              'A' => 0,
              'T' => 2,
              'C' => 3,
              'P' => 2,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أن يكون الشكل البصري للفيديو متناسقًا وجميلًا',
            'weights' => 
            array (
              'A' => 0,
              'T' => 1,
              'C' => 3,
              'P' => 2,
              'Com' => 2,
              'L' => 0,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      13 => 
      array (
        'number' => 14,
        'text' => 'لو أردت إنشاء صفحة على الإنترنت، أي جزء يحمسك أكثر؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'تصميم شكل الصفحة وترتيب عناصرها',
            'weights' => 
            array (
              'A' => 0,
              'T' => 2,
              'C' => 3,
              'P' => 2,
              'Com' => 2,
              'L' => 0,
              'H' => 2,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'إضافة صور وفيديو وصوت وحركة',
            'weights' => 
            array (
              'A' => 0,
              'T' => 3,
              'C' => 3,
              'P' => 3,
              'Com' => 2,
              'L' => 0,
              'H' => 1,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'التفكير في المحتوى الذي سيجذب الزوار',
            'weights' => 
            array (
              'A' => 0,
              'T' => 1,
              'C' => 3,
              'P' => 2,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'التفكير في طريقة تفاعل الناس مع الصفحة',
            'weights' => 
            array (
              'A' => 0,
              'T' => 3,
              'C' => 3,
              'P' => 3,
              'Com' => 3,
              'L' => 1,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
        ),
      ),
      14 => 
      array (
        'number' => 15,
        'text' => 'لو أعطاك المعلم مهمة تصوير مشروع، ماذا تختار؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'الاهتمام بشكل الصورة وترتيب عناصرها',
            'weights' => 
            array (
              'A' => 0,
              'T' => 1,
              'C' => 3,
              'P' => 3,
              'Com' => 1,
              'L' => 0,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'تصوير مشاهد مختلفة وتجميعها مع الصوت والحركة',
            'weights' => 
            array (
              'A' => 0,
              'T' => 3,
              'C' => 3,
              'P' => 3,
              'Com' => 2,
              'L' => 0,
              'H' => 1,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'التفكير في قصة تجعل الناس يرغبون في مشاهدة المشروع',
            'weights' => 
            array (
              'A' => 0,
              'T' => 1,
              'C' => 3,
              'P' => 2,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'تجربة أسلوب تصوير مختلف وغير معتاد',
            'weights' => 
            array (
              'A' => 0,
              'T' => 2,
              'C' => 3,
              'P' => 3,
              'Com' => 1,
              'L' => 0,
              'H' => 1,
              'Pr' => 1,
            ),
          ),
        ),
      ),
      15 => 
      array (
        'number' => 16,
        'text' => 'لو كان عليك اختيار طريقة للتعبير عن فكرة، ماذا تختار؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'تصميم صورة أو ملصق',
            'weights' => 
            array (
              'A' => 0,
              'T' => 1,
              'C' => 3,
              'P' => 3,
              'Com' => 2,
              'L' => 0,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'رسم عمل فني بطريقتك الخاصة',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 3,
              'P' => 3,
              'Com' => 1,
              'L' => 0,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'إنتاج فيديو أو عمل يجمع عدة وسائط',
            'weights' => 
            array (
              'A' => 0,
              'T' => 3,
              'C' => 3,
              'P' => 3,
              'Com' => 3,
              'L' => 0,
              'H' => 1,
              'Pr' => 2,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'كتابة وتصوير محتوى يشرح الفكرة للناس',
            'weights' => 
            array (
              'A' => 0,
              'T' => 1,
              'C' => 3,
              'P' => 2,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
        ),
      ),
      16 => 
      array (
        'number' => 17,
        'text' => 'لو كنت تعمل على مشروع فني جماعي، أي دور تفضل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'تصميم الشكل البصري للمشروع',
            'weights' => 
            array (
              'A' => 0,
              'T' => 1,
              'C' => 3,
              'P' => 3,
              'Com' => 2,
              'L' => 1,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'تنفيذ الجزء الفني وتجربة أساليب مختلفة',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 3,
              'P' => 3,
              'Com' => 1,
              'L' => 1,
              'H' => 2,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'إنتاج الصور والفيديو والصوت للمشروع',
            'weights' => 
            array (
              'A' => 0,
              'T' => 3,
              'C' => 3,
              'P' => 3,
              'Com' => 2,
              'L' => 1,
              'H' => 1,
              'Pr' => 2,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'تنظيم الفريق وتقديم المشروع للجمهور',
            'weights' => 
            array (
              'A' => 0,
              'T' => 1,
              'C' => 2,
              'P' => 2,
              'Com' => 3,
              'L' => 3,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
        ),
      ),
      17 => 
      array (
        'number' => 18,
        'text' => 'لو طلب منك مساعدة طالب أصغر منك في تعلم مهارة فنية، ماذا تفضل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أريه الخطوات وأشرح له كيف ينفذها',
            'weights' => 
            array (
              'A' => 0,
              'T' => 1,
              'C' => 2,
              'P' => 2,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أشجعه على التعبير بطريقته الخاصة',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 3,
              'P' => 2,
              'Com' => 3,
              'L' => 1,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أستخدم نشاطًا رقميًا ممتعًا لتعليم المهارة',
            'weights' => 
            array (
              'A' => 0,
              'T' => 2,
              'C' => 3,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أنظم له تمرينًا وأتابع تقدمه خطوة بخطوة',
            'weights' => 
            array (
              'A' => 0,
              'T' => 1,
              'C' => 1,
              'P' => 2,
              'Com' => 3,
              'L' => 3,
              'H' => 3,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      18 => 
      array (
        'number' => 19,
        'text' => 'لو أردت تنظيم نشاط فني للطلاب، ما الشيء الذي تستمتع به أكثر؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'اختيار فكرة النشاط وطريقة عرضها',
            'weights' => 
            array (
              'A' => 0,
              'T' => 1,
              'C' => 3,
              'P' => 2,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'تجربة نشاط فني يتيح لكل طالب التعبير عن نفسه',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 3,
              'P' => 3,
              'Com' => 2,
              'L' => 1,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'استخدام أدوات رقمية لجعل النشاط أكثر تفاعلاً',
            'weights' => 
            array (
              'A' => 0,
              'T' => 3,
              'C' => 3,
              'P' => 3,
              'Com' => 2,
              'L' => 1,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'توزيع المهام ومتابعة الطلاب أثناء النشاط',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 1,
              'P' => 2,
              'Com' => 3,
              'L' => 3,
              'H' => 3,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      19 => 
      array (
        'number' => 20,
        'text' => 'لو كان لديك تصميم على الكمبيوتر، ماذا تستمتع أكثر؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'ضبط التفاصيل والمسافات والألوان',
            'weights' => 
            array (
              'A' => 0,
              'T' => 2,
              'C' => 3,
              'P' => 3,
              'Com' => 1,
              'L' => 0,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'تجربة شكل جديد وغير مألوف',
            'weights' => 
            array (
              'A' => 0,
              'T' => 1,
              'C' => 3,
              'P' => 2,
              'Com' => 1,
              'L' => 0,
              'H' => 2,
              'Pr' => 1,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'إضافة حركة وصوت وعناصر مختلفة',
            'weights' => 
            array (
              'A' => 0,
              'T' => 3,
              'C' => 3,
              'P' => 3,
              'Com' => 2,
              'L' => 0,
              'H' => 1,
              'Pr' => 2,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'تحويل التصميم إلى شيء يمكن للناس التفاعل معه',
            'weights' => 
            array (
              'A' => 0,
              'T' => 3,
              'C' => 3,
              'P' => 3,
              'Com' => 3,
              'L' => 1,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
        ),
      ),
      20 => 
      array (
        'number' => 21,
        'text' => 'لو أعطيت مهمة لإنشاء تجربة على الهاتف، ماذا تفضل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'تصميم شكل الشاشات وترتيب العناصر',
            'weights' => 
            array (
              'A' => 0,
              'T' => 2,
              'C' => 3,
              'P' => 3,
              'Com' => 2,
              'L' => 0,
              'H' => 2,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'إضافة صور وفيديو وحركة',
            'weights' => 
            array (
              'A' => 0,
              'T' => 3,
              'C' => 3,
              'P' => 3,
              'Com' => 2,
              'L' => 0,
              'H' => 1,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'جعل المستخدم يتفاعل مع العناصر بطريقة ممتعة',
            'weights' => 
            array (
              'A' => 0,
              'T' => 3,
              'C' => 3,
              'P' => 3,
              'Com' => 3,
              'L' => 1,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'التفكير في المحتوى الذي سيستخدمه الناس داخل التطبيق',
            'weights' => 
            array (
              'A' => 0,
              'T' => 2,
              'C' => 3,
              'P' => 2,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
        ),
      ),
      21 => 
      array (
        'number' => 22,
        'text' => 'أي نوع من المشاريع يمكن أن تبقى تعمل عليه لفترة طويلة؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'تصميمات تحتاج إلى تعديل دقيق حتى تصبح ممتازة',
            'weights' => 
            array (
              'A' => 0,
              'T' => 1,
              'C' => 3,
              'P' => 3,
              'Com' => 1,
              'L' => 0,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'مشروع فني يمكنك فيه تجربة أفكار كثيرة',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 3,
              'P' => 3,
              'Com' => 1,
              'L' => 0,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'مشروع يجمع الصور والفيديو والصوت والتقنيات المختلفة',
            'weights' => 
            array (
              'A' => 0,
              'T' => 3,
              'C' => 3,
              'P' => 3,
              'Com' => 2,
              'L' => 1,
              'H' => 1,
              'Pr' => 2,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'مشروع إعلامي تنشئ فيه محتوى باستمرار لجمهور معين',
            'weights' => 
            array (
              'A' => 0,
              'T' => 2,
              'C' => 3,
              'P' => 2,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
        ),
      ),
      22 => 
      array (
        'number' => 23,
        'text' => 'لو وجدت مكانًا فارغًا وتريد تحويله إلى مكان جميل، ماذا تفعل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أخطط للمساحة وأحدد وظيفة كل جزء',
            'weights' => 
            array (
              'A' => 0,
              'T' => 1,
              'C' => 3,
              'P' => 3,
              'Com' => 1,
              'L' => 1,
              'H' => 3,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أختار الألوان والأثاث وأجواء المكان',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 3,
              'P' => 3,
              'Com' => 1,
              'L' => 0,
              'H' => 3,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أركز على الزينة والتفاصيل الجمالية',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 3,
              'P' => 3,
              'Com' => 1,
              'L' => 0,
              'H' => 2,
              'Pr' => 3,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أفكر في شكل المكان من ناحية البناء والمواد',
            'weights' => 
            array (
              'A' => 0,
              'T' => 3,
              'C' => 3,
              'P' => 3,
              'Com' => 0,
              'L' => 2,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      23 => 
      array (
        'number' => 24,
        'text' => 'لو حدثت مشكلة في تنفيذ تصميم لمكان، ماذا تفعل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أراجع التخطيط وأبحث عن سبب المشكلة',
            'weights' => 
            array (
              'A' => 0,
              'T' => 1,
              'C' => 2,
              'P' => 3,
              'Com' => 1,
              'L' => 1,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أغير الألوان أو الأثاث أو الترتيب',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 3,
              'P' => 3,
              'Com' => 1,
              'L' => 0,
              'H' => 2,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أبحث عن طريقة مختلفة للتنفيذ',
            'weights' => 
            array (
              'A' => 0,
              'T' => 2,
              'C' => 3,
              'P' => 3,
              'Com' => 1,
              'L' => 1,
              'H' => 1,
              'Pr' => 2,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أراجع المواد وطريقة البناء والتنفيذ',
            'weights' => 
            array (
              'A' => 0,
              'T' => 3,
              'C' => 2,
              'P' => 3,
              'Com' => 0,
              'L' => 2,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      24 => 
      array (
        'number' => 25,
        'text' => 'لو كان لديك مشروع لتقديم فكرة للجمهور، ماذا تفضل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'تصميم صور تجعل الفكرة واضحة بصريًا',
            'weights' => 
            array (
              'A' => 0,
              'T' => 1,
              'C' => 3,
              'P' => 3,
              'Com' => 3,
              'L' => 0,
              'H' => 2,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'إنتاج فيديو أو صور وحركة توصل الفكرة',
            'weights' => 
            array (
              'A' => 0,
              'T' => 3,
              'C' => 3,
              'P' => 3,
              'Com' => 3,
              'L' => 0,
              'H' => 2,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'صناعة محتوى يجعل الناس يتفاعلون مع الفكرة',
            'weights' => 
            array (
              'A' => 0,
              'T' => 2,
              'C' => 3,
              'P' => 2,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'تقديم الفكرة بطريقة مناسبة للمنصات الرقمية المختلفة',
            'weights' => 
            array (
              'A' => 0,
              'T' => 3,
              'C' => 3,
              'P' => 2,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
        ),
      ),
      25 => 
      array (
        'number' => 26,
        'text' => 'لو أردت إنشاء مشروع رقمي جديد، ماذا يحمسك أكثر؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'ابتكار شكل بصري مميز للمشروع',
            'weights' => 
            array (
              'A' => 0,
              'T' => 1,
              'C' => 3,
              'P' => 3,
              'Com' => 2,
              'L' => 0,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'جمع الصور والفيديو والصوت في تجربة واحدة',
            'weights' => 
            array (
              'A' => 0,
              'T' => 3,
              'C' => 3,
              'P' => 3,
              'Com' => 2,
              'L' => 1,
              'H' => 1,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'جعل المستخدم يتفاعل مع المشروع عبر الهاتف أو الإنترنت',
            'weights' => 
            array (
              'A' => 0,
              'T' => 3,
              'C' => 3,
              'P' => 3,
              'Com' => 3,
              'L' => 1,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'بناء محتوى مستمر يجذب الجمهور',
            'weights' => 
            array (
              'A' => 0,
              'T' => 2,
              'C' => 3,
              'P' => 2,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
        ),
      ),
      26 => 
      array (
        'number' => 27,
        'text' => 'لو طلب منك تصميم مبنى، أي نتيجة ستجعلك أكثر فخرًا؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'مبنى شكله جميل ومساحاته مدروسة',
            'weights' => 
            array (
              'A' => 0,
              'T' => 1,
              'C' => 3,
              'P' => 3,
              'Com' => 1,
              'L' => 2,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'مكان داخلي مريح وجميل للناس',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 3,
              'P' => 3,
              'Com' => 2,
              'L' => 1,
              'H' => 3,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'مبنى تم تنفيذه بطريقة قوية وذكية',
            'weights' => 
            array (
              'A' => 0,
              'T' => 3,
              'C' => 2,
              'P' => 3,
              'Com' => 0,
              'L' => 2,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'تفاصيل وزينة تجعل المكان مميزًا',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 3,
              'P' => 3,
              'Com' => 1,
              'L' => 0,
              'H' => 2,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      27 => 
      array (
        'number' => 28,
        'text' => 'لو كان لديك مشروع تصميم لمجموعة من الناس، ماذا تهتم به أكثر؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أن يكون التصميم واضحًا وجميلًا للجميع',
            'weights' => 
            array (
              'A' => 0,
              'T' => 1,
              'C' => 3,
              'P' => 3,
              'Com' => 3,
              'L' => 1,
              'H' => 3,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أن يعبر المشروع عن فكرة أو أسلوب فني مميز',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 3,
              'P' => 3,
              'Com' => 2,
              'L' => 1,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أن يحتوي المشروع على صور وفيديو وحركة',
            'weights' => 
            array (
              'A' => 0,
              'T' => 3,
              'C' => 3,
              'P' => 3,
              'Com' => 2,
              'L' => 1,
              'H' => 1,
              'Pr' => 2,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أن يتفاعل الجمهور معه ويستفيد من المحتوى',
            'weights' => 
            array (
              'A' => 0,
              'T' => 2,
              'C' => 3,
              'P' => 2,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
        ),
      ),
      28 => 
      array (
        'number' => 29,
        'text' => 'لو أردت تعلم مهارة جديدة خلال السنة القادمة، ماذا تختار؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'مهارة تساعدني على تصميم صور وأشكال جميلة',
            'weights' => 
            array (
              'A' => 0,
              'T' => 2,
              'C' => 3,
              'P' => 3,
              'Com' => 1,
              'L' => 0,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'مهارة فنية تسمح لي بالتعبير بطريقتي',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 3,
              'P' => 3,
              'Com' => 1,
              'L' => 0,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'مهارة في إنتاج الفيديو والصوت والحركة',
            'weights' => 
            array (
              'A' => 0,
              'T' => 3,
              'C' => 3,
              'P' => 3,
              'Com' => 2,
              'L' => 0,
              'H' => 1,
              'Pr' => 2,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'مهارة في صناعة محتوى يصل إلى الناس عبر الإنترنت',
            'weights' => 
            array (
              'A' => 0,
              'T' => 2,
              'C' => 3,
              'P' => 2,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
        ),
      ),
      29 => 
      array (
        'number' => 30,
        'text' => 'في نهاية مشروع كبير، أي مسؤولية تفضل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'مراجعة التصميم وضبط كل التفاصيل حتى يصبح متناسقًا',
            'weights' => 
            array (
              'A' => 0,
              'T' => 1,
              'C' => 3,
              'P' => 3,
              'Com' => 1,
              'L' => 0,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'تطوير الجانب الفني وإضافة أفكار جديدة للمشروع',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 3,
              'P' => 3,
              'Com' => 1,
              'L' => 1,
              'H' => 2,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'التأكد من أن الصور والفيديو والصوت تعمل معًا بشكل جيد',
            'weights' => 
            array (
              'A' => 0,
              'T' => 3,
              'C' => 3,
              'P' => 3,
              'Com' => 2,
              'L' => 1,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'التأكد أن المشروع يوصل رسالته للجمهور ويحقق هدفه',
            'weights' => 
            array (
              'A' => 0,
              'T' => 2,
              'C' => 3,
              'P' => 2,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
        ),
      ),
    ),
  ),
  'F4' => 
  array (
    'family_code' => 'F4',
    'name' => 'الإعلام والاتصال وصناعة المحتوى',
    'questions' => 
    array (
      0 => 
      array (
        'number' => 1,
        'text' => 'لو قرأت خبرًا مهمًا على الإنترنت، ما أول شيء تحب أن تفعله؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أبحث عن مصدر آخر لأتأكد من صحة الخبر',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 1,
              'P' => 1,
              'Com' => 2,
              'L' => 1,
              'H' => 2,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أفكر كيف يمكن أن أشرح الخبر للناس بطريقة بسيطة',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 2,
              'P' => 2,
              'Com' => 3,
              'L' => 1,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أفكر كيف يمكن تحويل الخبر إلى منشور أو فيديو جذاب',
            'weights' => 
            array (
              'A' => 0,
              'T' => 2,
              'C' => 3,
              'P' => 3,
              'Com' => 3,
              'L' => 1,
              'H' => 2,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أفكر كيف يمكن نشره بطريقة تصل إلى أكبر عدد من الناس',
            'weights' => 
            array (
              'A' => 0,
              'T' => 2,
              'C' => 3,
              'P' => 2,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
        ),
      ),
      1 => 
      array (
        'number' => 2,
        'text' => 'لو سمعت قصة مختلفة عن شيء حدث في مدرستك، ماذا تفعل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أسأل أكثر من شخص لأعرف ماذا حدث فعلًا',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 1,
              'P' => 2,
              'Com' => 3,
              'L' => 1,
              'H' => 2,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أحاول معرفة كيف يمكن تقديم القصة للطلاب',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 2,
              'P' => 2,
              'Com' => 3,
              'L' => 1,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أفكر في طريقة ممتعة لسرد القصة',
            'weights' => 
            array (
              'A' => 0,
              'T' => 1,
              'C' => 3,
              'P' => 3,
              'Com' => 3,
              'L' => 1,
              'H' => 2,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أفكر في الطريقة التي تجعل أكبر عدد من الطلاب يشاهدونها',
            'weights' => 
            array (
              'A' => 0,
              'T' => 2,
              'C' => 3,
              'P' => 2,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
        ),
      ),
      2 => 
      array (
        'number' => 3,
        'text' => 'لو طلب منك المعلم إعداد موضوع عن مشكلة في المدرسة، ماذا تفضل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'جمع المعلومات من الطلاب والمعلمين ومقارنتها',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 1,
              'P' => 2,
              'Com' => 3,
              'L' => 1,
              'H' => 3,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'كتابة الموضوع بطريقة تجعل الفكرة واضحة للجميع',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 2,
              'P' => 2,
              'Com' => 3,
              'L' => 1,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'تحويل الموضوع إلى فيديو أو صور وقصة قصيرة',
            'weights' => 
            array (
              'A' => 0,
              'T' => 3,
              'C' => 3,
              'P' => 3,
              'Com' => 3,
              'L' => 1,
              'H' => 2,
              'Pr' => 2,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'التفكير في الجمهور الذي سيشاهد الموضوع وكيف يتفاعل معه',
            'weights' => 
            array (
              'A' => 0,
              'T' => 2,
              'C' => 3,
              'P' => 2,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
        ),
      ),
      3 => 
      array (
        'number' => 4,
        'text' => 'أي مشروع مدرسي قد تستمتع به أكثر؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'إجراء مقابلات مع أشخاص وجمع معلومات عن موضوع معين',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 3,
              'L' => 1,
              'H' => 3,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'إعداد برنامج قصير بالصوت أو الصورة',
            'weights' => 
            array (
              'A' => 0,
              'T' => 3,
              'C' => 3,
              'P' => 3,
              'Com' => 3,
              'L' => 1,
              'H' => 2,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'صناعة فيديو قصير بفكرة وطريقة عرض مميزة',
            'weights' => 
            array (
              'A' => 0,
              'T' => 3,
              'C' => 3,
              'P' => 3,
              'Com' => 3,
              'L' => 1,
              'H' => 2,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'إعداد حملة تجعل الطلاب يهتمون بموضوع معين',
            'weights' => 
            array (
              'A' => 0,
              'T' => 2,
              'C' => 3,
              'P' => 2,
              'Com' => 3,
              'L' => 3,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
        ),
      ),
      4 => 
      array (
        'number' => 5,
        'text' => 'لو أردت معرفة رأي الطلاب في موضوع معين، ماذا تفضل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أسأل الطلاب وأسجل إجاباتهم وأقارن بينها',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 3,
              'L' => 1,
              'H' => 3,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أطرح الموضوع بطريقة تشجعهم على الحديث',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 2,
              'P' => 2,
              'Com' => 3,
              'L' => 1,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أصنع محتوى قصيرًا وأرى كيف يتفاعل الطلاب معه',
            'weights' => 
            array (
              'A' => 0,
              'T' => 2,
              'C' => 3,
              'P' => 3,
              'Com' => 3,
              'L' => 1,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أستخدم النتائج لمعرفة ما الذي يجذب الطلاب أكثر',
            'weights' => 
            array (
              'A' => 0,
              'T' => 2,
              'C' => 2,
              'P' => 2,
              'Com' => 2,
              'L' => 2,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
        ),
      ),
      5 => 
      array (
        'number' => 6,
        'text' => 'لو طلب منك تصوير فعالية في المدرسة، ماذا تستمتع أكثر؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'التقاط اللحظات المهمة التي تحكي ما حدث',
            'weights' => 
            array (
              'A' => 0,
              'T' => 2,
              'C' => 2,
              'P' => 3,
              'Com' => 3,
              'L' => 1,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'تصويرها بطريقة جميلة مع الاهتمام بالصوت والصورة',
            'weights' => 
            array (
              'A' => 0,
              'T' => 3,
              'C' => 3,
              'P' => 3,
              'Com' => 3,
              'L' => 1,
              'H' => 2,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'التفكير في قصة تجعل المشاهد يرغب في مشاهدة الفيديو للنهاية',
            'weights' => 
            array (
              'A' => 0,
              'T' => 2,
              'C' => 3,
              'P' => 3,
              'Com' => 3,
              'L' => 1,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'التفكير في طريقة نشرها حتى تصل إلى الجمهور المناسب',
            'weights' => 
            array (
              'A' => 0,
              'T' => 2,
              'C' => 3,
              'P' => 2,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
        ),
      ),
      6 => 
      array (
        'number' => 7,
        'text' => 'لو كنت تعمل مع فريق لتنظيم فعالية مدرسية، أي دور تفضله؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'التواصل مع الأشخاص والتنسيق معهم',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 1,
              'P' => 2,
              'Com' => 3,
              'L' => 3,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'تجهيز الإعلان والمواد التي ستظهر للطلاب',
            'weights' => 
            array (
              'A' => 0,
              'T' => 2,
              'C' => 3,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 2,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'التخطيط للفعالية ومتابعة الفريق',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 2,
              'P' => 3,
              'Com' => 3,
              'L' => 3,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'التفكير في الطريقة التي ستجذب أكبر عدد من الطلاب',
            'weights' => 
            array (
              'A' => 0,
              'T' => 2,
              'C' => 3,
              'P' => 2,
              'Com' => 3,
              'L' => 3,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
        ),
      ),
      7 => 
      array (
        'number' => 8,
        'text' => 'لو حدثت مشكلة بين فريقين في المدرسة أثناء فعالية، ماذا تفعل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أحاول التحدث مع الطرفين وفهم وجهة نظر كل طرف',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 1,
              'P' => 2,
              'Com' => 3,
              'L' => 3,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أحاول إيجاد حل يحافظ على علاقة الفريقين',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 2,
              'P' => 2,
              'Com' => 3,
              'L' => 3,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أفكر في طريقة تمنع حدوث المشكلة مرة أخرى',
            'weights' => 
            array (
              'A' => 0,
              'T' => 1,
              'C' => 2,
              'P' => 2,
              'Com' => 3,
              'L' => 3,
              'H' => 3,
              'Pr' => 3,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أحاول معرفة كيف تؤثر المشكلة على صورة الفعالية أمام الطلاب',
            'weights' => 
            array (
              'A' => 0,
              'T' => 1,
              'C' => 2,
              'P' => 2,
              'Com' => 3,
              'L' => 3,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
        ),
      ),
      8 => 
      array (
        'number' => 9,
        'text' => 'لو أعطاك شخص منتجًا جديدًا وطلب منك تعريف الناس به، ماذا تفعل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أشرح للناس ما هو المنتج وما الذي يقدمه',
            'weights' => 
            array (
              'A' => 0,
              'T' => 1,
              'C' => 2,
              'P' => 2,
              'Com' => 3,
              'L' => 1,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أصنع فكرة إعلان تجعل المنتج ملفتًا',
            'weights' => 
            array (
              'A' => 0,
              'T' => 2,
              'C' => 3,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 2,
              'Pr' => 1,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أفكر في الأشخاص الأكثر احتمالًا لاستخدام المنتج',
            'weights' => 
            array (
              'A' => 0,
              'T' => 2,
              'C' => 2,
              'P' => 2,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أصنع محتوى مستمرًا يجعل الناس يتعرفون على المنتج',
            'weights' => 
            array (
              'A' => 0,
              'T' => 2,
              'C' => 3,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
        ),
      ),
      9 => 
      array (
        'number' => 10,
        'text' => 'لو أردت جذب الطلاب للمشاركة في نشاط، ما الذي يحمسك أكثر؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'ابتكار فكرة تجعل النشاط ممتعًا',
            'weights' => 
            array (
              'A' => 0,
              'T' => 1,
              'C' => 3,
              'P' => 2,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'تصميم إعلان واضح وجذاب للنشاط',
            'weights' => 
            array (
              'A' => 0,
              'T' => 2,
              'C' => 3,
              'P' => 3,
              'Com' => 3,
              'L' => 1,
              'H' => 2,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'التواصل مع الطلاب ومعرفة ما يشجعهم على المشاركة',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 2,
              'P' => 2,
              'Com' => 3,
              'L' => 3,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'معرفة أي طريقة للنشر تجذب أكبر عدد منهم',
            'weights' => 
            array (
              'A' => 0,
              'T' => 3,
              'C' => 3,
              'P' => 2,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
        ),
      ),
      10 => 
      array (
        'number' => 11,
        'text' => 'لو كان لديك فيديو قصير، ماذا تهتم به أكثر؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أن تكون الصورة والصوت والحركة متناسقة',
            'weights' => 
            array (
              'A' => 0,
              'T' => 3,
              'C' => 3,
              'P' => 3,
              'Com' => 2,
              'L' => 0,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أن تكون القصة واضحة وممتعة',
            'weights' => 
            array (
              'A' => 0,
              'T' => 1,
              'C' => 3,
              'P' => 2,
              'Com' => 3,
              'L' => 1,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أن يتفاعل الناس معه ويشاركوه',
            'weights' => 
            array (
              'A' => 0,
              'T' => 2,
              'C' => 3,
              'P' => 2,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أن يصل إلى الأشخاص الذين يهتمون بهذا الموضوع',
            'weights' => 
            array (
              'A' => 0,
              'T' => 3,
              'C' => 3,
              'P' => 2,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
        ),
      ),
      11 => 
      array (
        'number' => 12,
        'text' => 'لو أعطاك المعلم كاميرا لتصوير مشروع، ماذا تفضل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'البحث عن أفضل طريقة لعرض موضوع المشروع',
            'weights' => 
            array (
              'A' => 0,
              'T' => 2,
              'C' => 3,
              'P' => 3,
              'Com' => 3,
              'L' => 1,
              'H' => 2,
              'Pr' => 2,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'تجربة زوايا وتصوير مختلفة',
            'weights' => 
            array (
              'A' => 0,
              'T' => 3,
              'C' => 3,
              'P' => 3,
              'Com' => 2,
              'L' => 0,
              'H' => 1,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'إعداد قصة وتصويرها بطريقة تجذب المشاهد',
            'weights' => 
            array (
              'A' => 0,
              'T' => 2,
              'C' => 3,
              'P' => 3,
              'Com' => 3,
              'L' => 1,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'التفكير في الجمهور الذي سيشاهد الفيديو',
            'weights' => 
            array (
              'A' => 0,
              'T' => 1,
              'C' => 3,
              'P' => 2,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
        ),
      ),
      12 => 
      array (
        'number' => 13,
        'text' => 'لو أردت كتابة موضوع عن شخص ناجح، ماذا يهمك أكثر؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'معرفة قصته من خلال معلومات ومصادر مختلفة',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 1,
              'P' => 2,
              'Com' => 3,
              'L' => 1,
              'H' => 3,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'اختيار طريقة تجعل القصة ممتعة للقارئ',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 3,
              'P' => 2,
              'Com' => 3,
              'L' => 1,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'التفكير في صورة أو فيديو يساعد على عرض القصة',
            'weights' => 
            array (
              'A' => 0,
              'T' => 2,
              'C' => 3,
              'P' => 3,
              'Com' => 3,
              'L' => 1,
              'H' => 2,
              'Pr' => 2,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'معرفة ما الذي سيجعل القصة تصل إلى جمهور أكبر',
            'weights' => 
            array (
              'A' => 0,
              'T' => 2,
              'C' => 3,
              'P' => 2,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
        ),
      ),
      13 => 
      array (
        'number' => 14,
        'text' => 'لو كنت ستدير صفحة لمشروع على الإنترنت، ما الشيء الذي يحمسك أكثر؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'اختيار المواضيع التي تهم الناس',
            'weights' => 
            array (
              'A' => 0,
              'T' => 2,
              'C' => 3,
              'P' => 2,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'تصميم ونشر محتوى متنوع باستمرار',
            'weights' => 
            array (
              'A' => 0,
              'T' => 3,
              'C' => 3,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 2,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'معرفة أي منشور يجذب الناس أكثر',
            'weights' => 
            array (
              'A' => 0,
              'T' => 3,
              'C' => 2,
              'P' => 2,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'بناء علاقة جيدة مع المتابعين والرد عليهم',
            'weights' => 
            array (
              'A' => 0,
              'T' => 1,
              'C' => 2,
              'P' => 2,
              'Com' => 3,
              'L' => 3,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
        ),
      ),
      14 => 
      array (
        'number' => 15,
        'text' => 'لو طلب منك أحد أن تجعل الناس يهتمون بفكرة جديدة، ماذا تختار؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أشرح الفكرة بطريقة بسيطة ومقنعة',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 2,
              'P' => 2,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أصنع قصة أو فيديو يجذب الانتباه',
            'weights' => 
            array (
              'A' => 0,
              'T' => 2,
              'C' => 3,
              'P' => 3,
              'Com' => 3,
              'L' => 1,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أضع خطة لمعرفة أفضل طريقة للوصول للجمهور',
            'weights' => 
            array (
              'A' => 0,
              'T' => 2,
              'C' => 2,
              'P' => 3,
              'Com' => 3,
              'L' => 3,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أتواصل مع الأشخاص والجهات التي يمكن أن تساعد في نشر الفكرة',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 1,
              'P' => 2,
              'Com' => 3,
              'L' => 3,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
        ),
      ),
      15 => 
      array (
        'number' => 16,
        'text' => 'لو شاهدت إعلانًا أعجبك، ما الشيء الذي يجذبك أكثر؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'الفكرة الجديدة وطريقة عرضها',
            'weights' => 
            array (
              'A' => 0,
              'T' => 1,
              'C' => 3,
              'P' => 2,
              'Com' => 3,
              'L' => 1,
              'H' => 2,
              'Pr' => 1,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'الرسالة التي جعلتك تتذكر المنتج',
            'weights' => 
            array (
              'A' => 0,
              'T' => 1,
              'C' => 3,
              'P' => 2,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'الطريقة التي تم بها تصويره وإخراجه',
            'weights' => 
            array (
              'A' => 0,
              'T' => 3,
              'C' => 3,
              'P' => 3,
              'Com' => 3,
              'L' => 1,
              'H' => 1,
              'Pr' => 2,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'الطريقة التي وصل بها الإعلان إلى الجمهور المناسب',
            'weights' => 
            array (
              'A' => 0,
              'T' => 3,
              'C' => 2,
              'P' => 2,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
        ),
      ),
      16 => 
      array (
        'number' => 17,
        'text' => 'لو طلب منك إعداد مقابلة مع شخص، أي جزء تستمتع به أكثر؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'تحضير الأسئلة والبحث عن المعلومات قبل المقابلة',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 1,
              'P' => 2,
              'Com' => 3,
              'L' => 1,
              'H' => 2,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'إجراء الحوار والاستماع لإجابات الشخص',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 1,
              'P' => 2,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'تصوير المقابلة بطريقة جميلة',
            'weights' => 
            array (
              'A' => 0,
              'T' => 3,
              'C' => 3,
              'P' => 3,
              'Com' => 3,
              'L' => 1,
              'H' => 1,
              'Pr' => 2,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'تحويل المقابلة إلى محتوى يناسب الجمهور',
            'weights' => 
            array (
              'A' => 0,
              'T' => 2,
              'C' => 3,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
        ),
      ),
      17 => 
      array (
        'number' => 18,
        'text' => 'لو كنت مسؤولًا عن صفحة مدرسية، ماذا تفعل عندما يقل تفاعل الطلاب معها؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أبحث عن سبب قلة التفاعل',
            'weights' => 
            array (
              'A' => 0,
              'T' => 2,
              'C' => 1,
              'P' => 2,
              'Com' => 2,
              'L' => 1,
              'H' => 2,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أغير نوع المحتوى وأجرب أفكارًا جديدة',
            'weights' => 
            array (
              'A' => 0,
              'T' => 2,
              'C' => 3,
              'P' => 3,
              'Com' => 2,
              'L' => 2,
              'H' => 2,
              'Pr' => 1,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أتحدث مع الطلاب لمعرفة ما يريدون رؤيته',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 1,
              'P' => 2,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أراجع النتائج وأجرب طريقة نشر مختلفة',
            'weights' => 
            array (
              'A' => 0,
              'T' => 3,
              'C' => 2,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
        ),
      ),
      18 => 
      array (
        'number' => 19,
        'text' => 'لو كان عليك اختيار مشروع لمدة شهر، أي مشروع تختار؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'البحث عن قصة حقيقية وكتابة تقرير عنها',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 2,
              'P' => 3,
              'Com' => 3,
              'L' => 1,
              'H' => 3,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'إنتاج برنامج قصير بالصوت والصورة',
            'weights' => 
            array (
              'A' => 0,
              'T' => 3,
              'C' => 3,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 2,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'إنشاء محتوى متنوع لجمهور معين',
            'weights' => 
            array (
              'A' => 0,
              'T' => 2,
              'C' => 3,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'تنفيذ حملة للتعريف بفكرة أو منتج',
            'weights' => 
            array (
              'A' => 0,
              'T' => 2,
              'C' => 3,
              'P' => 3,
              'Com' => 3,
              'L' => 3,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
        ),
      ),
      19 => 
      array (
        'number' => 20,
        'text' => 'لو أعطيتك مشكلة اجتماعية وطلب منك تقديمها للناس، ماذا تفعل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أبحث عن أسباب المشكلة وأجمع آراء مختلفة حولها',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 1,
              'P' => 2,
              'Com' => 3,
              'L' => 1,
              'H' => 3,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أصنع قصة أو فيديو يوضح المشكلة',
            'weights' => 
            array (
              'A' => 0,
              'T' => 2,
              'C' => 3,
              'P' => 3,
              'Com' => 3,
              'L' => 1,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أفكر في طريقة تجعل الناس يتفاعلون معها',
            'weights' => 
            array (
              'A' => 0,
              'T' => 2,
              'C' => 3,
              'P' => 2,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أحاول التواصل مع جهات وأشخاص يمكنهم المساعدة',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 1,
              'P' => 2,
              'Com' => 3,
              'L' => 3,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
        ),
      ),
      20 => 
      array (
        'number' => 21,
        'text' => 'لو كنت تعمل على برنامج مدرسي، أي جزء يحمسك أكثر؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'البحث عن المواضيع والأسئلة التي سنطرحها',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 2,
              'P' => 2,
              'Com' => 3,
              'L' => 1,
              'H' => 2,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'تقديم البرنامج والتحدث مع الضيوف',
            'weights' => 
            array (
              'A' => 0,
              'T' => 1,
              'C' => 2,
              'P' => 2,
              'Com' => 3,
              'L' => 3,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'تصوير البرنامج وتجهيز الصوت والصورة',
            'weights' => 
            array (
              'A' => 0,
              'T' => 3,
              'C' => 3,
              'P' => 3,
              'Com' => 2,
              'L' => 2,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'التفكير في طريقة تجعل الطلاب يرغبون في متابعة البرنامج',
            'weights' => 
            array (
              'A' => 0,
              'T' => 2,
              'C' => 3,
              'P' => 2,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
        ),
      ),
      21 => 
      array (
        'number' => 22,
        'text' => 'لو كان عليك نشر خبر مهم للطلاب، ماذا تهتم به أكثر؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'التأكد من المعلومات قبل نشرها',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 0,
              'P' => 2,
              'Com' => 2,
              'L' => 1,
              'H' => 2,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'كتابته بطريقة سهلة وواضحة',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 2,
              'P' => 2,
              'Com' => 3,
              'L' => 1,
              'H' => 3,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'تحويله إلى صورة أو فيديو يجذب الانتباه',
            'weights' => 
            array (
              'A' => 0,
              'T' => 2,
              'C' => 3,
              'P' => 3,
              'Com' => 3,
              'L' => 1,
              'H' => 2,
              'Pr' => 2,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'اختيار المكان والوقت المناسبين لنشره',
            'weights' => 
            array (
              'A' => 0,
              'T' => 2,
              'C' => 2,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
        ),
      ),
      22 => 
      array (
        'number' => 23,
        'text' => 'لو طلب منك أحد تحسين صورة جهة أو فريق أمام الناس، ماذا تفعل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أتواصل مع الناس وأحاول فهم نظرتهم للجهة',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 1,
              'P' => 2,
              'Com' => 3,
              'L' => 3,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أصنع مواد جميلة تظهر الجهة بطريقة أفضل',
            'weights' => 
            array (
              'A' => 0,
              'T' => 2,
              'C' => 3,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 2,
              'Pr' => 1,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أضع أفكارًا وحملات تساعد على تغيير الصورة',
            'weights' => 
            array (
              'A' => 0,
              'T' => 2,
              'C' => 3,
              'P' => 3,
              'Com' => 3,
              'L' => 3,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أبحث عن الطريقة الأفضل للوصول إلى الجمهور المستهدف',
            'weights' => 
            array (
              'A' => 0,
              'T' => 3,
              'C' => 2,
              'P' => 3,
              'Com' => 3,
              'L' => 3,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
        ),
      ),
      23 => 
      array (
        'number' => 24,
        'text' => 'لو طلب منك إعداد محتوى عن حدث مهم، ماذا تفضل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'البحث عن تفاصيل الحدث ومصادره',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 3,
              'L' => 1,
              'H' => 2,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'كتابة قصة تجعل الناس يفهمون الحدث',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 3,
              'P' => 2,
              'Com' => 3,
              'L' => 1,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'تصوير وإنتاج فيديو عن الحدث',
            'weights' => 
            array (
              'A' => 0,
              'T' => 3,
              'C' => 3,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 2,
              'Pr' => 2,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'نشر محتوى الحدث على أكثر من منصة',
            'weights' => 
            array (
              'A' => 0,
              'T' => 3,
              'C' => 3,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
        ),
      ),
      24 => 
      array (
        'number' => 25,
        'text' => 'لو أردت إقناع الطلاب بالمشاركة في حملة مدرسية، ماذا تفعل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أشرح لهم لماذا الحملة مهمة',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 2,
              'P' => 2,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أصنع فكرة أو إعلانًا يجذب انتباههم',
            'weights' => 
            array (
              'A' => 0,
              'T' => 2,
              'C' => 3,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أتواصل معهم وأستمع إلى أسباب رفضهم أو قبولهم',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 1,
              'P' => 2,
              'Com' => 3,
              'L' => 3,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أختبر أكثر من طريقة وأقارن أيها تحقق مشاركة أكبر',
            'weights' => 
            array (
              'A' => 0,
              'T' => 3,
              'C' => 2,
              'P' => 3,
              'Com' => 3,
              'L' => 3,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
        ),
      ),
      25 => 
      array (
        'number' => 26,
        'text' => 'لو كنت ستتعلم مهارة جديدة خلال السنة القادمة، ماذا تختار؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'مهارة تساعدني على البحث وكتابة الأخبار',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 1,
              'P' => 2,
              'Com' => 3,
              'L' => 1,
              'H' => 2,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'مهارة تساعدني على تصوير وإنتاج الفيديو',
            'weights' => 
            array (
              'A' => 0,
              'T' => 3,
              'C' => 3,
              'P' => 3,
              'Com' => 2,
              'L' => 1,
              'H' => 1,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'مهارة تساعدني على صناعة محتوى ممتع',
            'weights' => 
            array (
              'A' => 0,
              'T' => 2,
              'C' => 3,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'مهارة تساعدني على فهم الجمهور والوصول إليه',
            'weights' => 
            array (
              'A' => 0,
              'T' => 3,
              'C' => 2,
              'P' => 2,
              'Com' => 3,
              'L' => 3,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
        ),
      ),
      26 => 
      array (
        'number' => 27,
        'text' => 'لو كنت ستعمل على مشروع يتحدث عن قضية تهم الناس، ماذا تفضل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'البحث عن المعلومات وآراء الأطراف المختلفة',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 1,
              'P' => 2,
              'Com' => 3,
              'L' => 1,
              'H' => 3,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'إعداد مادة تجعل الناس يفهمون القضية',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 2,
              'P' => 2,
              'Com' => 3,
              'L' => 1,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'تقديم القضية في فيديو أو محتوى بصري جذاب',
            'weights' => 
            array (
              'A' => 0,
              'T' => 3,
              'C' => 3,
              'P' => 3,
              'Com' => 3,
              'L' => 1,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'التواصل مع الناس والجهات المرتبطة بالقضية',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 1,
              'P' => 2,
              'Com' => 3,
              'L' => 3,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
        ),
      ),
      27 => 
      array (
        'number' => 28,
        'text' => 'لو أطلقت مشروعًا خاصًا بك على الإنترنت، ما الذي يهمك أكثر؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أن يكون المحتوى مفيدًا وواضحًا للناس',
            'weights' => 
            array (
              'A' => 0,
              'T' => 2,
              'C' => 3,
              'P' => 2,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أن يكون شكله وطريقة عرضه مميزين',
            'weights' => 
            array (
              'A' => 0,
              'T' => 2,
              'C' => 3,
              'P' => 3,
              'Com' => 3,
              'L' => 1,
              'H' => 2,
              'Pr' => 1,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أن يعرف الناس المشروع ويتفاعلوا معه باستمرار',
            'weights' => 
            array (
              'A' => 0,
              'T' => 3,
              'C' => 3,
              'P' => 2,
              'Com' => 3,
              'L' => 3,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أن أعرف أي نوع من المحتوى يحقق أفضل نتيجة',
            'weights' => 
            array (
              'A' => 0,
              'T' => 3,
              'C' => 2,
              'P' => 3,
              'Com' => 3,
              'L' => 3,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
        ),
      ),
      28 => 
      array (
        'number' => 29,
        'text' => 'لو كان لديك جمهور كبير، ماذا تستمتع أكثر؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'معرفة ما الذي يهتمون به ولماذا',
            'weights' => 
            array (
              'A' => 0,
              'T' => 2,
              'C' => 2,
              'P' => 2,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'صناعة أفكار ومحتوى يناسبهم',
            'weights' => 
            array (
              'A' => 0,
              'T' => 2,
              'C' => 3,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'التحدث معهم وبناء علاقة جيدة معهم',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 1,
              'P' => 2,
              'Com' => 3,
              'L' => 3,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'تجربة طرق مختلفة للوصول إلى عدد أكبر منهم',
            'weights' => 
            array (
              'A' => 0,
              'T' => 3,
              'C' => 3,
              'P' => 3,
              'Com' => 3,
              'L' => 3,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
        ),
      ),
      29 => 
      array (
        'number' => 30,
        'text' => 'في نهاية مشروع إعلامي كبير، أي نتيجة ستجعلك أكثر فخرًا؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'اكتشفت معلومات مهمة وقدمتها بشكل دقيق',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 1,
              'P' => 2,
              'Com' => 3,
              'L' => 1,
              'H' => 3,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أنتجت عملًا مرئيًا أو مسموعًا متكاملًا',
            'weights' => 
            array (
              'A' => 0,
              'T' => 3,
              'C' => 3,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 2,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'صنعت محتوى جعل الناس يهتمون ويتفاعلون',
            'weights' => 
            array (
              'A' => 0,
              'T' => 2,
              'C' => 3,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'حققت الحملة انتشارًا ووصلت للجمهور المطلوب',
            'weights' => 
            array (
              'A' => 0,
              'T' => 3,
              'C' => 3,
              'P' => 3,
              'Com' => 3,
              'L' => 3,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
        ),
      ),
    ),
  ),
  'F5' => 
  array (
    'family_code' => 'F5',
    'name' => 'إدارة الأعمال والتسويق وريادة الأعمال',
    'questions' => 
    array (
      0 => 
      array (
        'number' => 1,
        'text' => 'لو أعطاك المعلم مشروعًا جماعيًا، وأنت المسؤول عن تنظيمه، ماذا تفعل أولًا؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أقسم المهام وأحدد مسؤولية كل شخص',
            'weights' => 
            array (
              'A' => 20,
              'T' => 0,
              'C' => 0,
              'P' => 25,
              'Com' => 15,
              'L' => 30,
              'H' => 0,
              'Pr' => 10,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أفكر بطريقة جديدة تجعل المشروع مختلفًا عن الآخرين',
            'weights' => 
            array (
              'A' => 10,
              'T' => 0,
              'C' => 35,
              'P' => 20,
              'Com' => 10,
              'L' => 20,
              'H' => 0,
              'Pr' => 5,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أبحث عن أداة تساعدنا على إنجاز المشروع بشكل أسرع',
            'weights' => 
            array (
              'A' => 15,
              'T' => 35,
              'C' => 10,
              'P' => 20,
              'Com' => 5,
              'L' => 10,
              'H' => 0,
              'Pr' => 5,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أبدأ بتحديد المشكلة وأحلل أفضل طريقة لتنفيذ المشروع',
            'weights' => 
            array (
              'A' => 30,
              'T' => 5,
              'C' => 10,
              'P' => 25,
              'Com' => 5,
              'L' => 10,
              'H' => 0,
              'Pr' => 15,
            ),
          ),
        ),
      ),
      1 => 
      array (
        'number' => 2,
        'text' => 'لو كان عندك فكرة لمشروع صغير، لكنك غير متأكد إذا ستنجح، ماذا تفعل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أجربها وأطورها مع الوقت',
            'weights' => 
            array (
              'A' => 10,
              'T' => 0,
              'C' => 35,
              'P' => 25,
              'Com' => 10,
              'L' => 15,
              'H' => 0,
              'Pr' => 5,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أدرس الخيارات والمخاطر قبل أن أبدأ',
            'weights' => 
            array (
              'A' => 30,
              'T' => 5,
              'C' => 5,
              'P' => 10,
              'Com' => 5,
              'L' => 25,
              'H' => 0,
              'Pr' => 20,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أبحث عن طريقة تقنية تساعدني على اختبار الفكرة',
            'weights' => 
            array (
              'A' => 20,
              'T' => 35,
              'C' => 10,
              'P' => 15,
              'Com' => 5,
              'L' => 10,
              'H' => 0,
              'Pr' => 5,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أضع خطة واضحة للمهام والتكاليف قبل التنفيذ',
            'weights' => 
            array (
              'A' => 15,
              'T' => 5,
              'C' => 5,
              'P' => 30,
              'Com' => 10,
              'L' => 20,
              'H' => 0,
              'Pr' => 20,
            ),
          ),
        ),
      ),
      2 => 
      array (
        'number' => 3,
        'text' => 'فريقك يعمل على مشروع، لكن طريقة العمل الحالية تسبب تأخيرًا. ماذا تفضل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أعيد ترتيب المهام وأحدد الأولويات',
            'weights' => 
            array (
              'A' => 15,
              'T' => 0,
              'C' => 0,
              'P' => 30,
              'Com' => 10,
              'L' => 25,
              'H' => 0,
              'Pr' => 20,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أبحث عن برنامج أو طريقة تقنية تقلل العمل اليدوي',
            'weights' => 
            array (
              'A' => 15,
              'T' => 35,
              'C' => 5,
              'P' => 25,
              'Com' => 5,
              'L' => 10,
              'H' => 0,
              'Pr' => 5,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أقترح تغييرًا جديدًا في طريقة تنفيذ المشروع',
            'weights' => 
            array (
              'A' => 15,
              'T' => 5,
              'C' => 35,
              'P' => 25,
              'Com' => 10,
              'L' => 10,
              'H' => 0,
              'Pr' => 5,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أجمع المعلومات عن سبب التأخير وأحدد المشكلة أولًا',
            'weights' => 
            array (
              'A' => 35,
              'T' => 5,
              'C' => 5,
              'P' => 15,
              'Com' => 5,
              'L' => 10,
              'H' => 0,
              'Pr' => 20,
            ),
          ),
        ),
      ),
      3 => 
      array (
        'number' => 4,
        'text' => 'لو أتيح لك إنشاء مشروع خاص بك، أي شيء سيحمسك أكثر؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أن أكون مسؤولًا عن إدارة الفريق والقرارات',
            'weights' => 
            array (
              'A' => 10,
              'T' => 0,
              'C' => 5,
              'P' => 20,
              'Com' => 15,
              'L' => 40,
              'H' => 0,
              'Pr' => 10,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أن أقدم فكرة جديدة لم يسبقني إليها الآخرون',
            'weights' => 
            array (
              'A' => 10,
              'T' => 0,
              'C' => 45,
              'P' => 15,
              'Com' => 10,
              'L' => 15,
              'H' => 0,
              'Pr' => 5,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أن أبني طريقة تقنية تجعل المشروع أكثر كفاءة',
            'weights' => 
            array (
              'A' => 15,
              'T' => 35,
              'C' => 15,
              'P' => 20,
              'Com' => 5,
              'L' => 10,
              'H' => 0,
              'Pr' => 0,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أن أنظم العمل وأضمن سيره بشكل جيد',
            'weights' => 
            array (
              'A' => 20,
              'T' => 5,
              'C' => 5,
              'P' => 25,
              'Com' => 10,
              'L' => 25,
              'H' => 0,
              'Pr' => 15,
            ),
          ),
        ),
      ),
      4 => 
      array (
        'number' => 5,
        'text' => 'عند اتخاذ قرار مهم في مشروع، أي شيء تفضله؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أدرس المعلومات المتوفرة وأقارن الخيارات',
            'weights' => 
            array (
              'A' => 40,
              'T' => 0,
              'C' => 0,
              'P' => 5,
              'Com' => 5,
              'L' => 20,
              'H' => 0,
              'Pr' => 30,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أستشير الفريق وأعرف آراءهم',
            'weights' => 
            array (
              'A' => 10,
              'T' => 0,
              'C' => 0,
              'P' => 10,
              'Com' => 35,
              'L' => 30,
              'H' => 10,
              'Pr' => 5,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أجرب فكرة جديدة حتى لو كانت مختلفة عن المعتاد',
            'weights' => 
            array (
              'A' => 10,
              'T' => 0,
              'C' => 45,
              'P' => 20,
              'Com' => 5,
              'L' => 15,
              'H' => 0,
              'Pr' => 5,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أبحث عن أداة أو نظام يساعدني على اتخاذ القرار',
            'weights' => 
            array (
              'A' => 20,
              'T' => 35,
              'C' => 0,
              'P' => 10,
              'Com' => 5,
              'L' => 15,
              'H' => 0,
              'Pr' => 15,
            ),
          ),
        ),
      ),
      5 => 
      array (
        'number' => 6,
        'text' => 'في مشروع جماعي، اكتشفت أن كل شخص يعمل بطريقة مختلفة. ماذا تفعل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أضع طريقة واضحة للعمل وأوزع المسؤوليات',
            'weights' => 
            array (
              'A' => 15,
              'T' => 0,
              'C' => 0,
              'P' => 20,
              'Com' => 15,
              'L' => 35,
              'H' => 0,
              'Pr' => 15,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أبحث عن طريقة جديدة تجعل التعاون أسهل',
            'weights' => 
            array (
              'A' => 15,
              'T' => 15,
              'C' => 30,
              'P' => 25,
              'Com' => 10,
              'L' => 10,
              'H' => 0,
              'Pr' => 5,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أستخدم أداة رقمية لتنظيم المهام والمتابعة',
            'weights' => 
            array (
              'A' => 15,
              'T' => 40,
              'C' => 5,
              'P' => 20,
              'Com' => 5,
              'L' => 10,
              'H' => 0,
              'Pr' => 5,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أتحدث مع الفريق لمعرفة سبب الاختلاف',
            'weights' => 
            array (
              'A' => 10,
              'T' => 0,
              'C' => 0,
              'P' => 10,
              'Com' => 35,
              'L' => 15,
              'H' => 30,
              'Pr' => 0,
            ),
          ),
        ),
      ),
      6 => 
      array (
        'number' => 7,
        'text' => 'لديك منتج جيد، لكن عدد الناس الذين يعرفونه قليل. ماذا تفعل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أبحث عن طريقة مبتكرة لعرضه أمام الناس',
            'weights' => 
            array (
              'A' => 10,
              'T' => 5,
              'C' => 35,
              'P' => 15,
              'Com' => 20,
              'L' => 10,
              'H' => 5,
              'Pr' => 0,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أنشر عنه بطريقة مناسبة على الإنترنت',
            'weights' => 
            array (
              'A' => 10,
              'T' => 25,
              'C' => 25,
              'P' => 15,
              'Com' => 20,
              'L' => 5,
              'H' => 0,
              'Pr' => 0,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أسأل الناس ماذا يريدون قبل أن أقرر طريقة عرضه',
            'weights' => 
            array (
              'A' => 15,
              'T' => 5,
              'C' => 10,
              'P' => 10,
              'Com' => 30,
              'L' => 10,
              'H' => 30,
              'Pr' => 0,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أدرس الأرقام وأعرف أين ينجح المنتج وأين لا',
            'weights' => 
            array (
              'A' => 35,
              'T' => 15,
              'C' => 5,
              'P' => 15,
              'Com' => 5,
              'L' => 10,
              'H' => 0,
              'Pr' => 15,
            ),
          ),
        ),
      ),
      7 => 
      array (
        'number' => 8,
        'text' => 'نشرت إعلانًا على الإنترنت، لكن عدد الأشخاص الذين تفاعلوا معه قليل. ماذا تفعل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أغير شكل الإعلان وأجرب فكرة مختلفة',
            'weights' => 
            array (
              'A' => 10,
              'T' => 10,
              'C' => 40,
              'P' => 20,
              'Com' => 10,
              'L' => 5,
              'H' => 5,
              'Pr' => 0,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أدرس النتائج وأقارنها بالمحاولة السابقة',
            'weights' => 
            array (
              'A' => 35,
              'T' => 20,
              'C' => 5,
              'P' => 15,
              'Com' => 5,
              'L' => 10,
              'H' => 0,
              'Pr' => 10,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أسأل الناس عن الشيء الذي لم يعجبهم',
            'weights' => 
            array (
              'A' => 10,
              'T' => 5,
              'C' => 5,
              'P' => 10,
              'Com' => 30,
              'L' => 5,
              'H' => 35,
              'Pr' => 0,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أجرب منصة أو طريقة نشر أخرى',
            'weights' => 
            array (
              'A' => 15,
              'T' => 30,
              'C' => 20,
              'P' => 25,
              'Com' => 5,
              'L' => 5,
              'H' => 0,
              'Pr' => 0,
            ),
          ),
        ),
      ),
      8 => 
      array (
        'number' => 9,
        'text' => 'لو أردت إقناع طلاب مدرستك بالمشاركة في نشاط جديد، ماذا تفعل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أشرح لهم الفكرة بطريقة تجعلهم متحمسين',
            'weights' => 
            array (
              'A' => 5,
              'T' => 0,
              'C' => 25,
              'P' => 10,
              'Com' => 35,
              'L' => 15,
              'H' => 15,
              'Pr' => 0,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أسألهم أولًا عن الأشياء التي يحبونها',
            'weights' => 
            array (
              'A' => 10,
              'T' => 0,
              'C' => 10,
              'P' => 5,
              'Com' => 30,
              'L' => 5,
              'H' => 45,
              'Pr' => 0,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أصمم حملة مختلفة تلفت انتباههم',
            'weights' => 
            array (
              'A' => 10,
              'T' => 10,
              'C' => 40,
              'P' => 15,
              'Com' => 20,
              'L' => 5,
              'H' => 5,
              'Pr' => 0,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أضع خطة وأحدد كيف سنعرف إذا نجحت الحملة',
            'weights' => 
            array (
              'A' => 25,
              'T' => 15,
              'C' => 15,
              'P' => 20,
              'Com' => 10,
              'L' => 10,
              'H' => 0,
              'Pr' => 5,
            ),
          ),
        ),
      ),
      9 => 
      array (
        'number' => 10,
        'text' => 'لو كان لديك متجر إلكتروني، ما الشيء الذي ستستمتع به أكثر؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'اختيار طريقة عرض المنتجات للناس',
            'weights' => 
            array (
              'A' => 10,
              'T' => 10,
              'C' => 30,
              'P' => 20,
              'Com' => 25,
              'L' => 5,
              'H' => 0,
              'Pr' => 0,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'تنظيم الطلبات والتأكد من عدم وجود أخطاء',
            'weights' => 
            array (
              'A' => 20,
              'T' => 15,
              'C' => 5,
              'P' => 35,
              'Com' => 5,
              'L' => 5,
              'H' => 0,
              'Pr' => 20,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'معرفة سبب شراء الناس لمنتج معين',
            'weights' => 
            array (
              'A' => 35,
              'T' => 15,
              'C' => 5,
              'P' => 15,
              'Com' => 15,
              'L' => 5,
              'H' => 10,
              'Pr' => 0,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'ابتكار أفكار جديدة تجعل المتجر مختلفًا',
            'weights' => 
            array (
              'A' => 10,
              'T' => 10,
              'C' => 40,
              'P' => 20,
              'Com' => 10,
              'L' => 10,
              'H' => 0,
              'Pr' => 0,
            ),
          ),
        ),
      ),
      10 => 
      array (
        'number' => 11,
        'text' => 'دخل شخص إلى متجر إلكتروني وشاهد عدة منتجات لكنه لم يشترِ شيئًا. ماذا تفعل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أبحث عن سبب عدم إكماله للشراء',
            'weights' => 
            array (
              'A' => 35,
              'T' => 15,
              'C' => 0,
              'P' => 15,
              'Com' => 15,
              'L' => 5,
              'H' => 10,
              'Pr' => 5,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أغير طريقة عرض المنتجات',
            'weights' => 
            array (
              'A' => 10,
              'T' => 10,
              'C' => 35,
              'P' => 25,
              'Com' => 10,
              'L' => 5,
              'H' => 5,
              'Pr' => 0,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أتأكد أن خطوات الطلب والدفع سهلة وواضحة',
            'weights' => 
            array (
              'A' => 20,
              'T' => 30,
              'C' => 5,
              'P' => 25,
              'Com' => 5,
              'L' => 5,
              'H' => 0,
              'Pr' => 10,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أطرح عرضًا جديدًا يشجع الناس على الشراء',
            'weights' => 
            array (
              'A' => 15,
              'T' => 10,
              'C' => 30,
              'P' => 20,
              'Com' => 15,
              'L' => 5,
              'H' => 5,
              'Pr' => 0,
            ),
          ),
        ),
      ),
      11 => 
      array (
        'number' => 12,
        'text' => 'لو كان لديك متجر إلكتروني وازدادت الطلبات فجأة، ما أول شيء تهتم به؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'تنظيم الطلبات والتأكد من تنفيذها بشكل صحيح',
            'weights' => 
            array (
              'A' => 15,
              'T' => 10,
              'C' => 0,
              'P' => 35,
              'Com' => 5,
              'L' => 15,
              'H' => 0,
              'Pr' => 25,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'استغلال زيادة الطلبات بطريقة تسويقية',
            'weights' => 
            array (
              'A' => 10,
              'T' => 15,
              'C' => 25,
              'P' => 20,
              'Com' => 20,
              'L' => 10,
              'H' => 0,
              'Pr' => 0,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'معرفة سبب زيادة الطلبات وتحليل الأرقام',
            'weights' => 
            array (
              'A' => 35,
              'T' => 15,
              'C' => 5,
              'P' => 15,
              'Com' => 5,
              'L' => 10,
              'H' => 0,
              'Pr' => 15,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'تطوير فكرة جديدة تحافظ على اهتمام العملاء',
            'weights' => 
            array (
              'A' => 15,
              'T' => 10,
              'C' => 35,
              'P' => 20,
              'Com' => 15,
              'L' => 5,
              'H' => 0,
              'Pr' => 5,
            ),
          ),
        ),
      ),
      12 => 
      array (
        'number' => 13,
        'text' => 'أردت أن تعرف أي منتج يفضله الناس أكثر، ماذا تفعل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أسأل مجموعة من الناس عن رأيهم',
            'weights' => 
            array (
              'A' => 10,
              'T' => 0,
              'C' => 0,
              'P' => 10,
              'Com' => 35,
              'L' => 5,
              'H' => 40,
              'Pr' => 0,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أراجع أرقام المبيعات والمشاهدات',
            'weights' => 
            array (
              'A' => 40,
              'T' => 15,
              'C' => 0,
              'P' => 10,
              'Com' => 5,
              'L' => 5,
              'H' => 0,
              'Pr' => 25,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أجرب طرقًا مختلفة لعرض المنتجات',
            'weights' => 
            array (
              'A' => 15,
              'T' => 15,
              'C' => 30,
              'P' => 25,
              'Com' => 10,
              'L' => 5,
              'H' => 0,
              'Pr' => 0,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أبحث عن فكرة جديدة تجعل المنتج أكثر جذبًا',
            'weights' => 
            array (
              'A' => 10,
              'T' => 5,
              'C' => 40,
              'P' => 20,
              'Com' => 10,
              'L' => 10,
              'H' => 5,
              'Pr' => 0,
            ),
          ),
        ),
      ),
      13 => 
      array (
        'number' => 14,
        'text' => 'إذا أردت أن تجعل الناس يتذكرون منتجًا جديدًا، ماذا تفضل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'فكرة أو إعلان مختلف يلفت الانتباه',
            'weights' => 
            array (
              'A' => 5,
              'T' => 5,
              'C' => 45,
              'P' => 15,
              'Com' => 20,
              'L' => 5,
              'H' => 5,
              'Pr' => 0,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'التواصل مع الناس ومعرفة ما يهمهم',
            'weights' => 
            array (
              'A' => 10,
              'T' => 0,
              'C' => 10,
              'P' => 10,
              'Com' => 30,
              'L' => 10,
              'H' => 40,
              'Pr' => 0,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'استخدام الإنترنت للوصول إلى أشخاص أكثر',
            'weights' => 
            array (
              'A' => 10,
              'T' => 35,
              'C' => 25,
              'P' => 15,
              'Com' => 15,
              'L' => 0,
              'H' => 0,
              'Pr' => 0,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'تحديد الفئة المناسبة للمنتج ودراسة نتائج الحملة',
            'weights' => 
            array (
              'A' => 35,
              'T' => 20,
              'C' => 10,
              'P' => 15,
              'Com' => 10,
              'L' => 5,
              'H' => 0,
              'Pr' => 5,
            ),
          ),
        ),
      ),
      14 => 
      array (
        'number' => 15,
        'text' => 'لو كانت لديك صفحة لمشروعك، وبدأ عدد المتابعين بالانخفاض، ماذا تفعل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أراجع نوع المحتوى وأغيره',
            'weights' => 
            array (
              'A' => 15,
              'T' => 10,
              'C' => 35,
              'P' => 15,
              'Com' => 15,
              'L' => 5,
              'H' => 5,
              'Pr' => 0,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أدرس الأرقام وأعرف متى ولماذا انخفض التفاعل',
            'weights' => 
            array (
              'A' => 40,
              'T' => 20,
              'C' => 5,
              'P' => 10,
              'Com' => 10,
              'L' => 5,
              'H' => 0,
              'Pr' => 10,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أسأل المتابعين عما يريدون رؤيته',
            'weights' => 
            array (
              'A' => 10,
              'T' => 0,
              'C' => 5,
              'P' => 10,
              'Com' => 35,
              'L' => 5,
              'H' => 35,
              'Pr' => 0,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أجرب طريقة جديدة للوصول إلى جمهور أكبر',
            'weights' => 
            array (
              'A' => 10,
              'T' => 30,
              'C' => 30,
              'P' => 20,
              'Com' => 10,
              'L' => 0,
              'H' => 0,
              'Pr' => 0,
            ),
          ),
        ),
      ),
      15 => 
      array (
        'number' => 16,
        'text' => 'لو كان لديك منتج وتريد بيعه عبر الإنترنت، ما الذي يهمك أكثر؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أن تكون عملية الطلب والدفع سهلة',
            'weights' => 
            array (
              'A' => 20,
              'T' => 30,
              'C' => 5,
              'P' => 30,
              'Com' => 5,
              'L' => 5,
              'H' => 0,
              'Pr' => 5,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أن يعرف الناس المنتج ويهتموا به',
            'weights' => 
            array (
              'A' => 10,
              'T' => 15,
              'C' => 30,
              'P' => 15,
              'Com' => 25,
              'L' => 5,
              'H' => 0,
              'Pr' => 0,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أن أعرف من هم الأشخاص الأكثر اهتمامًا به',
            'weights' => 
            array (
              'A' => 30,
              'T' => 15,
              'C' => 5,
              'P' => 10,
              'Com' => 15,
              'L' => 5,
              'H' => 20,
              'Pr' => 0,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أن أقدم طريقة مختلفة تجعل المنتج مميزًا',
            'weights' => 
            array (
              'A' => 10,
              'T' => 5,
              'C' => 40,
              'P' => 20,
              'Com' => 15,
              'L' => 10,
              'H' => 0,
              'Pr' => 0,
            ),
          ),
        ),
      ),
      16 => 
      array (
        'number' => 17,
        'text' => 'لو حدثت مشكلة جعلت الناس يأخذون فكرة سيئة عن مؤسسة، ماذا تفضل أن تفعل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أتواصل مع الناس وأوضح لهم الحقيقة',
            'weights' => 
            array (
              'A' => 10,
              'T' => 0,
              'C' => 5,
              'P' => 10,
              'Com' => 35,
              'L' => 15,
              'H' => 35,
              'Pr' => 0,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أركز على حملة تجعل الناس يهتمون بمنتجات المؤسسة',
            'weights' => 
            array (
              'A' => 10,
              'T' => 10,
              'C' => 30,
              'P' => 15,
              'Com' => 25,
              'L' => 10,
              'H' => 0,
              'Pr' => 0,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أبحث عن سبب المشكلة وأحلله',
            'weights' => 
            array (
              'A' => 35,
              'T' => 5,
              'C' => 0,
              'P' => 20,
              'Com' => 5,
              'L' => 10,
              'H' => 0,
              'Pr' => 25,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أضع خطة لتحسين طريقة عمل المؤسسة',
            'weights' => 
            array (
              'A' => 20,
              'T' => 5,
              'C' => 5,
              'P' => 30,
              'Com' => 10,
              'L' => 25,
              'H' => 0,
              'Pr' => 10,
            ),
          ),
        ),
      ),
      17 => 
      array (
        'number' => 18,
        'text' => 'لو طلب منك تنظيم حملة مدرسية، ما الشيء الذي يهمك أكثر؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أن تصل الرسالة للطلاب بطريقة واضحة',
            'weights' => 
            array (
              'A' => 10,
              'T' => 0,
              'C' => 20,
              'P' => 10,
              'Com' => 35,
              'L' => 10,
              'H' => 15,
              'Pr' => 0,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أن تكون الحملة مبتكرة وتلفت الانتباه',
            'weights' => 
            array (
              'A' => 5,
              'T' => 5,
              'C' => 45,
              'P' => 15,
              'Com' => 20,
              'L' => 5,
              'H' => 5,
              'Pr' => 0,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أن أعرف عدد المشاركين ونتائج الحملة',
            'weights' => 
            array (
              'A' => 35,
              'T' => 15,
              'C' => 10,
              'P' => 15,
              'Com' => 5,
              'L' => 10,
              'H' => 0,
              'Pr' => 10,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أن يشعر الطلاب أن الحملة تمثلهم وتلبي احتياجًا لديهم',
            'weights' => 
            array (
              'A' => 10,
              'T' => 0,
              'C' => 10,
              'P' => 10,
              'Com' => 25,
              'L' => 5,
              'H' => 50,
              'Pr' => 0,
            ),
          ),
        ),
      ),
      18 => 
      array (
        'number' => 19,
        'text' => 'لو اختلف شخصان في فريقك حول طريقة تنفيذ حملة، ماذا تفعل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أسمع رأي الطرفين وأحاول الوصول لحل مناسب',
            'weights' => 
            array (
              'A' => 15,
              'T' => 0,
              'C' => 0,
              'P' => 10,
              'Com' => 35,
              'L' => 20,
              'H' => 20,
              'Pr' => 0,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أختار الفكرة التي أعتقد أنها ستجذب الناس أكثر',
            'weights' => 
            array (
              'A' => 20,
              'T' => 5,
              'C' => 30,
              'P' => 15,
              'Com' => 15,
              'L' => 15,
              'H' => 0,
              'Pr' => 0,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أقارن الخيارات بناءً على النتائج المتوقعة',
            'weights' => 
            array (
              'A' => 40,
              'T' => 10,
              'C' => 5,
              'P' => 15,
              'Com' => 5,
              'L' => 15,
              'H' => 0,
              'Pr' => 10,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أطلب تجربة الفكرتين ثم نرى النتيجة',
            'weights' => 
            array (
              'A' => 20,
              'T' => 5,
              'C' => 25,
              'P' => 30,
              'Com' => 5,
              'L' => 10,
              'H' => 0,
              'Pr' => 5,
            ),
          ),
        ),
      ),
      19 => 
      array (
        'number' => 20,
        'text' => 'ما الشيء الذي يجعلك تشعر أن حملة معينة نجحت؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أن يتحدث الناس عنها ويتفاعلوا معها',
            'weights' => 
            array (
              'A' => 10,
              'T' => 0,
              'C' => 20,
              'P' => 10,
              'Com' => 35,
              'L' => 10,
              'H' => 15,
              'Pr' => 0,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أن تحقق نتائج واضحة مثل زيادة الطلبات',
            'weights' => 
            array (
              'A' => 20,
              'T' => 10,
              'C' => 20,
              'P' => 20,
              'Com' => 10,
              'L' => 15,
              'H' => 0,
              'Pr' => 5,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أن تحسن علاقة الناس بالمؤسسة',
            'weights' => 
            array (
              'A' => 5,
              'T' => 0,
              'C' => 10,
              'P' => 10,
              'Com' => 30,
              'L' => 15,
              'H' => 45,
              'Pr' => 0,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أن تكون مختلفة عن الحملات المعتادة',
            'weights' => 
            array (
              'A' => 5,
              'T' => 5,
              'C' => 45,
              'P' => 20,
              'Com' => 15,
              'L' => 5,
              'H' => 5,
              'Pr' => 0,
            ),
          ),
        ),
      ),
      20 => 
      array (
        'number' => 21,
        'text' => 'لو كان لديك الكثير من الملفات والمواعيد في نفس اليوم، ماذا تفعل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أنظم كل شيء في جدول واضح',
            'weights' => 
            array (
              'A' => 10,
              'T' => 5,
              'C' => 0,
              'P' => 25,
              'Com' => 10,
              'L' => 10,
              'H' => 0,
              'Pr' => 40,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أستخدم برنامجًا يساعدني على تنظيمها تلقائيًا',
            'weights' => 
            array (
              'A' => 15,
              'T' => 40,
              'C' => 0,
              'P' => 25,
              'Com' => 5,
              'L' => 5,
              'H' => 0,
              'Pr' => 10,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أرتب المواعيد وأتأكد من التواصل مع الأشخاص',
            'weights' => 
            array (
              'A' => 5,
              'T' => 0,
              'C' => 0,
              'P' => 20,
              'Com' => 30,
              'L' => 10,
              'H' => 25,
              'Pr' => 10,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أبحث عن طريقة تجعل العمل كله أسرع وأقل تكرارًا',
            'weights' => 
            array (
              'A' => 20,
              'T' => 35,
              'C' => 5,
              'P' => 30,
              'Com' => 5,
              'L' => 5,
              'H' => 0,
              'Pr' => 5,
            ),
          ),
        ),
      ),
      21 => 
      array (
        'number' => 22,
        'text' => 'في مكتب ما زال يستخدم الأوراق في عمل يتكرر يوميًا، ماذا تفضل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'تحويل العمل إلى نظام إلكتروني',
            'weights' => 
            array (
              'A' => 15,
              'T' => 40,
              'C' => 0,
              'P' => 30,
              'Com' => 5,
              'L' => 5,
              'H' => 0,
              'Pr' => 5,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'تنظيم الأوراق بطريقة تجعل الوصول إليها أسهل',
            'weights' => 
            array (
              'A' => 15,
              'T' => 5,
              'C' => 0,
              'P' => 25,
              'Com' => 5,
              'L' => 10,
              'H' => 0,
              'Pr' => 45,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'استخدام أداة تقلل الخطوات التي تتكرر كل يوم',
            'weights' => 
            array (
              'A' => 20,
              'T' => 40,
              'C' => 5,
              'P' => 30,
              'Com' => 0,
              'L' => 5,
              'H' => 0,
              'Pr' => 5,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'متابعة الأشخاص والتأكد أن كل شخص حصل على ما يحتاجه',
            'weights' => 
            array (
              'A' => 5,
              'T' => 5,
              'C' => 0,
              'P' => 15,
              'Com' => 25,
              'L' => 10,
              'H' => 35,
              'Pr' => 10,
            ),
          ),
        ),
      ),
      22 => 
      array (
        'number' => 23,
        'text' => 'لو طلب منك مديرك تنظيم مواعيد عدة أشخاص، ما أكثر شيء تهتم به؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'ألا يحدث تعارض بين المواعيد',
            'weights' => 
            array (
              'A' => 10,
              'T' => 0,
              'C' => 0,
              'P' => 15,
              'Com' => 10,
              'L' => 5,
              'H' => 0,
              'Pr' => 60,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أن أتواصل مع الأشخاص وأتأكد من أوقاتهم',
            'weights' => 
            array (
              'A' => 5,
              'T' => 0,
              'C' => 0,
              'P' => 10,
              'Com' => 40,
              'L' => 10,
              'H' => 30,
              'Pr' => 5,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'استخدام برنامج يجعل متابعة المواعيد أسهل',
            'weights' => 
            array (
              'A' => 10,
              'T' => 40,
              'C' => 0,
              'P' => 20,
              'Com' => 15,
              'L' => 5,
              'H' => 0,
              'Pr' => 10,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'تحسين طريقة تنظيم المواعيد بالكامل',
            'weights' => 
            array (
              'A' => 20,
              'T' => 25,
              'C' => 5,
              'P' => 30,
              'Com' => 5,
              'L' => 10,
              'H' => 0,
              'Pr' => 5,
            ),
          ),
        ),
      ),
      23 => 
      array (
        'number' => 24,
        'text' => 'إذا كان عليك إدخال معلومات كثيرة في جهاز، ماذا تفضل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أتأكد من كل معلومة قبل حفظها',
            'weights' => 
            array (
              'A' => 15,
              'T' => 10,
              'C' => 0,
              'P' => 20,
              'Com' => 0,
              'L' => 5,
              'H' => 0,
              'Pr' => 50,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أبحث عن طريقة تقنية تقلل الإدخال اليدوي',
            'weights' => 
            array (
              'A' => 20,
              'T' => 45,
              'C' => 0,
              'P' => 25,
              'Com' => 0,
              'L' => 5,
              'H' => 0,
              'Pr' => 5,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أنظم المعلومات بطريقة تسهل استخدامها لاحقًا',
            'weights' => 
            array (
              'A' => 20,
              'T' => 25,
              'C' => 0,
              'P' => 25,
              'Com' => 5,
              'L' => 10,
              'H' => 0,
              'Pr' => 20,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أطلب المساعدة إذا كانت المعلومات غير واضحة',
            'weights' => 
            array (
              'A' => 10,
              'T' => 5,
              'C' => 0,
              'P' => 10,
              'Com' => 25,
              'L' => 5,
              'H' => 40,
              'Pr' => 10,
            ),
          ),
        ),
      ),
      24 => 
      array (
        'number' => 25,
        'text' => 'لو طلب منك شخص تجهيز اجتماع مهم، ماذا تفضل أن تفعل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أرتب الموعد والأشخاص والملفات المطلوبة',
            'weights' => 
            array (
              'A' => 10,
              'T' => 0,
              'C' => 0,
              'P' => 30,
              'Com' => 20,
              'L' => 10,
              'H' => 20,
              'Pr' => 10,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أستخدم أدوات رقمية لتنظيم الاجتماع ومتابعته',
            'weights' => 
            array (
              'A' => 10,
              'T' => 40,
              'C' => 5,
              'P' => 25,
              'Com' => 15,
              'L' => 5,
              'H' => 0,
              'Pr' => 0,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أتأكد من كل التفاصيل الصغيرة قبل الاجتماع',
            'weights' => 
            array (
              'A' => 10,
              'T' => 5,
              'C' => 0,
              'P' => 20,
              'Com' => 5,
              'L' => 5,
              'H' => 0,
              'Pr' => 60,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أتواصل مع المشاركين وأتأكد أن الجميع يعرف المطلوب',
            'weights' => 
            array (
              'A' => 5,
              'T' => 0,
              'C' => 0,
              'P' => 15,
              'Com' => 40,
              'L' => 10,
              'H' => 25,
              'Pr' => 5,
            ),
          ),
        ),
      ),
      25 => 
      array (
        'number' => 26,
        'text' => 'لو أعطاك شخص جدولًا يحتوي على أرقام كثيرة، ماذا تفضل أن تفعل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أبحث عن الأنماط والنتائج المهمة',
            'weights' => 
            array (
              'A' => 50,
              'T' => 10,
              'C' => 0,
              'P' => 10,
              'Com' => 0,
              'L' => 5,
              'H' => 0,
              'Pr' => 25,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أستخدم أداة تساعدني على تحليل الأرقام',
            'weights' => 
            array (
              'A' => 30,
              'T' => 40,
              'C' => 0,
              'P' => 10,
              'Com' => 0,
              'L' => 5,
              'H' => 0,
              'Pr' => 15,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أنظم الأرقام وأتأكد من عدم وجود أخطاء',
            'weights' => 
            array (
              'A' => 20,
              'T' => 20,
              'C' => 0,
              'P' => 15,
              'Com' => 0,
              'L' => 5,
              'H' => 0,
              'Pr' => 45,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أحاول معرفة كيف يمكن استخدام هذه المعلومات في قرار عملي',
            'weights' => 
            array (
              'A' => 30,
              'T' => 15,
              'C' => 5,
              'P' => 25,
              'Com' => 5,
              'L' => 20,
              'H' => 0,
              'Pr' => 0,
            ),
          ),
        ),
      ),
      26 => 
      array (
        'number' => 27,
        'text' => 'شركة تريد استخدام نظام رقمي جديد لتسهيل عمل الموظفين. ما الدور الذي قد تستمتع به؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'فهم المشكلة وتحديد أفضل طريقة لتحسين العمل',
            'weights' => 
            array (
              'A' => 30,
              'T' => 25,
              'C' => 5,
              'P' => 25,
              'Com' => 5,
              'L' => 10,
              'H' => 0,
              'Pr' => 0,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'تعلم النظام وتجربته وتطبيقه',
            'weights' => 
            array (
              'A' => 15,
              'T' => 40,
              'C' => 5,
              'P' => 30,
              'Com' => 5,
              'L' => 5,
              'H' => 0,
              'Pr' => 0,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'تنظيم الموظفين وتوزيع طريقة استخدام النظام',
            'weights' => 
            array (
              'A' => 15,
              'T' => 25,
              'C' => 0,
              'P' => 20,
              'Com' => 15,
              'L' => 30,
              'H' => 0,
              'Pr' => 0,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'متابعة النتائج والتأكد من أن النظام يعمل بشكل صحيح',
            'weights' => 
            array (
              'A' => 25,
              'T' => 30,
              'C' => 0,
              'P' => 20,
              'Com' => 5,
              'L' => 5,
              'H' => 0,
              'Pr' => 20,
            ),
          ),
        ),
      ),
      27 => 
      array (
        'number' => 28,
        'text' => 'لو ظهر تطبيق جديد يساعد الناس على إدارة أموالهم، ما الشيء الذي يثير اهتمامك أكثر؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'كيف يعمل التطبيق من الناحية التقنية',
            'weights' => 
            array (
              'A' => 20,
              'T' => 45,
              'C' => 0,
              'P' => 20,
              'Com' => 0,
              'L' => 5,
              'H' => 0,
              'Pr' => 10,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'كيف يؤثر على طريقة إدارة الناس لأموالهم',
            'weights' => 
            array (
              'A' => 40,
              'T' => 15,
              'C' => 0,
              'P' => 10,
              'Com' => 10,
              'L' => 10,
              'H' => 15,
              'Pr' => 0,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'التأكد من أن الأرقام والعمليات دقيقة',
            'weights' => 
            array (
              'A' => 25,
              'T' => 20,
              'C' => 0,
              'P' => 15,
              'Com' => 0,
              'L' => 5,
              'H' => 0,
              'Pr' => 35,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'كيف يمكن استخدامه لتطوير خدمة مالية أفضل',
            'weights' => 
            array (
              'A' => 25,
              'T' => 25,
              'C' => 15,
              'P' => 20,
              'Com' => 5,
              'L' => 10,
              'H' => 0,
              'Pr' => 0,
            ),
          ),
        ),
      ),
      28 => 
      array (
        'number' => 29,
        'text' => 'لو كان هناك موضوع مهم يختلف الناس حوله، ماذا تفضل أن تفعل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أبحث عن معلومات من أكثر من مصدر وأقارن بينها',
            'weights' => 
            array (
              'A' => 45,
              'T' => 0,
              'C' => 0,
              'P' => 10,
              'Com' => 10,
              'L' => 10,
              'H' => 15,
              'Pr' => 10,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أستمع إلى وجهات النظر المختلفة وأناقشها',
            'weights' => 
            array (
              'A' => 15,
              'T' => 0,
              'C' => 0,
              'P' => 5,
              'Com' => 35,
              'L' => 15,
              'H' => 35,
              'Pr' => 0,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أحاول إقناع الآخرين بوجهة نظري',
            'weights' => 
            array (
              'A' => 15,
              'T' => 0,
              'C' => 15,
              'P' => 10,
              'Com' => 35,
              'L' => 25,
              'H' => 0,
              'Pr' => 0,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أفكر في تأثير الموضوع على الناس والمجتمع',
            'weights' => 
            array (
              'A' => 25,
              'T' => 0,
              'C' => 5,
              'P' => 10,
              'Com' => 20,
              'L' => 10,
              'H' => 35,
              'Pr' => 0,
            ),
          ),
        ),
      ),
      29 => 
      array (
        'number' => 30,
        'text' => 'لو حصلت على فرصة لقيادة مشروع كبير لمدة سنة، ماذا تتمنى أن تكون النتيجة؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أن ينجح المشروع ويحقق أهدافًا واضحة',
            'weights' => 
            array (
              'A' => 20,
              'T' => 5,
              'C' => 5,
              'P' => 25,
              'Com' => 10,
              'L' => 30,
              'H' => 0,
              'Pr' => 5,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أن أبتكر شيئًا جديدًا ومختلفًا',
            'weights' => 
            array (
              'A' => 10,
              'T' => 5,
              'C' => 45,
              'P' => 20,
              'Com' => 10,
              'L' => 10,
              'H' => 0,
              'Pr' => 0,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أن يستخدم الناس المشروع ويستفيدوا منه',
            'weights' => 
            array (
              'A' => 15,
              'T' => 10,
              'C' => 10,
              'P' => 20,
              'Com' => 15,
              'L' => 15,
              'H' => 25,
              'Pr' => 0,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أن أطور طريقة عمل تجعل المشروع أكثر كفاءة',
            'weights' => 
            array (
              'A' => 25,
              'T' => 30,
              'C' => 5,
              'P' => 25,
              'Com' => 5,
              'L' => 10,
              'H' => 0,
              'Pr' => 0,
            ),
          ),
        ),
      ),
    ),
  ),
  'F6' => 
  array (
    'family_code' => 'F6',
    'name' => 'المحاسبة والمالية والاقتصاد',
    'questions' => 
    array (
      0 => 
      array (
        'number' => 1,
        'text' => 'لو كان عندك مشروع صغير ولاحظت أن المصاريف أصبحت أعلى من المعتاد، ماذا تفعل أولًا؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أراجع المصاريف رقمًا رقمًا وأبحث عن الخطأ',
            'weights' => 
            array (
              'A' => 35,
              'T' => 0,
              'C' => 0,
              'P' => 15,
              'Com' => 0,
              'L' => 5,
              'H' => 0,
              'Pr' => 45,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أحاول معرفة ما الذي تسبب في زيادة المصاريف',
            'weights' => 
            array (
              'A' => 50,
              'T' => 0,
              'C' => 0,
              'P' => 10,
              'Com' => 5,
              'L' => 10,
              'H' => 10,
              'Pr' => 15,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أرتب طريقة العمل حتى نقلل المصاريف',
            'weights' => 
            array (
              'A' => 20,
              'T' => 0,
              'C' => 5,
              'P' => 35,
              'Com' => 10,
              'L' => 25,
              'H' => 0,
              'Pr' => 5,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أبحث عن برنامج يساعدني في متابعة المصاريف',
            'weights' => 
            array (
              'A' => 20,
              'T' => 40,
              'C' => 0,
              'P' => 20,
              'Com' => 0,
              'L' => 10,
              'H' => 0,
              'Pr' => 10,
            ),
          ),
        ),
      ),
      1 => 
      array (
        'number' => 2,
        'text' => 'وجدت رقمًا مختلفًا بين سجلين، ماذا تفضل أن تفعل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أراجع السجلين وأحدد أين حدث الخطأ',
            'weights' => 
            array (
              'A' => 30,
              'T' => 0,
              'C' => 0,
              'P' => 15,
              'Com' => 0,
              'L' => 5,
              'H' => 0,
              'Pr' => 50,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أبحث عن سبب اختلاف الرقم',
            'weights' => 
            array (
              'A' => 45,
              'T' => 0,
              'C' => 0,
              'P' => 10,
              'Com' => 5,
              'L' => 10,
              'H' => 10,
              'Pr' => 20,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أستخدم أداة تساعدني على مقارنة السجلين بسرعة',
            'weights' => 
            array (
              'A' => 20,
              'T' => 45,
              'C' => 0,
              'P' => 20,
              'Com' => 0,
              'L' => 5,
              'H' => 0,
              'Pr' => 10,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أرتب السجلات بطريقة تمنع تكرار المشكلة',
            'weights' => 
            array (
              'A' => 15,
              'T' => 20,
              'C' => 0,
              'P' => 30,
              'Com' => 5,
              'L' => 10,
              'H' => 0,
              'Pr' => 20,
            ),
          ),
        ),
      ),
      2 => 
      array (
        'number' => 3,
        'text' => 'لو أعطاك المعلم جدولًا فيه معلومات مالية كثيرة، أي شيء تستمتع به أكثر؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'التأكد من أن جميع الأرقام صحيحة',
            'weights' => 
            array (
              'A' => 25,
              'T' => 0,
              'C' => 0,
              'P' => 10,
              'Com' => 0,
              'L' => 5,
              'H' => 0,
              'Pr' => 60,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'البحث عن نمط أو تغير واضح في الأرقام',
            'weights' => 
            array (
              'A' => 50,
              'T' => 5,
              'C' => 0,
              'P' => 10,
              'Com' => 0,
              'L' => 5,
              'H' => 0,
              'Pr' => 30,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'استخدام برنامج لترتيب وتحليل البيانات',
            'weights' => 
            array (
              'A' => 30,
              'T' => 40,
              'C' => 0,
              'P' => 15,
              'Com' => 0,
              'L' => 5,
              'H' => 0,
              'Pr' => 10,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'استخدام النتائج لاتخاذ قرار عملي',
            'weights' => 
            array (
              'A' => 25,
              'T' => 5,
              'C' => 5,
              'P' => 30,
              'Com' => 5,
              'L' => 25,
              'H' => 0,
              'Pr' => 5,
            ),
          ),
        ),
      ),
      3 => 
      array (
        'number' => 4,
        'text' => 'إذا ارتفع سعر منتج كنت تشتريه دائمًا، ماذا يثير اهتمامك أكثر؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'معرفة السبب الذي أدى إلى ارتفاع السعر',
            'weights' => 
            array (
              'A' => 55,
              'T' => 0,
              'C' => 0,
              'P' => 5,
              'Com' => 5,
              'L' => 10,
              'H' => 15,
              'Pr' => 10,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'التأكد من السعر والمبلغ الذي دفعته',
            'weights' => 
            array (
              'A' => 20,
              'T' => 0,
              'C' => 0,
              'P' => 10,
              'Com' => 0,
              'L' => 5,
              'H' => 0,
              'Pr' => 65,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'البحث عن منتج آخر مناسب بسعر أقل',
            'weights' => 
            array (
              'A' => 20,
              'T' => 0,
              'C' => 10,
              'P' => 30,
              'Com' => 15,
              'L' => 15,
              'H' => 10,
              'Pr' => 0,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'مقارنة الأسعار خلال فترة طويلة',
            'weights' => 
            array (
              'A' => 40,
              'T' => 5,
              'C' => 0,
              'P' => 15,
              'Com' => 0,
              'L' => 10,
              'H' => 0,
              'Pr' => 30,
            ),
          ),
        ),
      ),
      4 => 
      array (
        'number' => 5,
        'text' => 'لو انخفض عدد الأشخاص الذين يشترون منتجًا، ماذا تريد أن تعرف؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'ما السبب الذي أدى إلى انخفاض الطلب',
            'weights' => 
            array (
              'A' => 50,
              'T' => 0,
              'C' => 5,
              'P' => 10,
              'Com' => 10,
              'L' => 10,
              'H' => 15,
              'Pr' => 0,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'كم انخفضت المبيعات بالضبط',
            'weights' => 
            array (
              'A' => 30,
              'T' => 0,
              'C' => 0,
              'P' => 15,
              'Com' => 0,
              'L' => 5,
              'H' => 0,
              'Pr' => 50,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'كيف يمكن تغيير طريقة البيع لتحسين النتيجة',
            'weights' => 
            array (
              'A' => 20,
              'T' => 10,
              'C' => 20,
              'P' => 25,
              'Com' => 15,
              'L' => 20,
              'H' => 0,
              'Pr' => 0,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'هل يمكن أن تساعدنا أداة أو نظام في متابعة المبيعات',
            'weights' => 
            array (
              'A' => 20,
              'T' => 35,
              'C' => 5,
              'P' => 20,
              'Com' => 5,
              'L' => 10,
              'H' => 0,
              'Pr' => 5,
            ),
          ),
        ),
      ),
      5 => 
      array (
        'number' => 6,
        'text' => 'لو كان شخص يعمل يوميًا على إدخال أرقام كثيرة يدويًا، ماذا تقترح؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'يتأكد من كل رقم قبل إدخاله',
            'weights' => 
            array (
              'A' => 15,
              'T' => 0,
              'C' => 0,
              'P' => 15,
              'Com' => 0,
              'L' => 5,
              'H' => 0,
              'Pr' => 65,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'يستخدم برنامجًا يقلل الإدخال اليدوي',
            'weights' => 
            array (
              'A' => 15,
              'T' => 50,
              'C' => 0,
              'P' => 25,
              'Com' => 0,
              'L' => 5,
              'H' => 0,
              'Pr' => 5,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'يعيد تنظيم طريقة العمل لتكون أسرع',
            'weights' => 
            array (
              'A' => 20,
              'T' => 20,
              'C' => 5,
              'P' => 35,
              'Com' => 5,
              'L' => 15,
              'H' => 0,
              'Pr' => 0,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'يدرس لماذا توجد هذه الكمية الكبيرة من البيانات أصلًا',
            'weights' => 
            array (
              'A' => 35,
              'T' => 10,
              'C' => 0,
              'P' => 15,
              'Com' => 5,
              'L' => 10,
              'H' => 15,
              'Pr' => 10,
            ),
          ),
        ),
      ),
      6 => 
      array (
        'number' => 7,
        'text' => 'لو طلب منك تسجيل مصاريف مشروع لمدة شهر، ما الشيء الذي يهمك أكثر؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'تسجيل كل مبلغ بدقة',
            'weights' => 
            array (
              'A' => 20,
              'T' => 0,
              'C' => 0,
              'P' => 20,
              'Com' => 0,
              'L' => 5,
              'H' => 0,
              'Pr' => 55,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'استخدام برنامج يسهل التسجيل والمتابعة',
            'weights' => 
            array (
              'A' => 15,
              'T' => 50,
              'C' => 0,
              'P' => 20,
              'Com' => 0,
              'L' => 5,
              'H' => 0,
              'Pr' => 10,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'معرفة أي المصاريف تتكرر ولماذا',
            'weights' => 
            array (
              'A' => 45,
              'T' => 10,
              'C' => 0,
              'P' => 15,
              'Com' => 0,
              'L' => 10,
              'H' => 5,
              'Pr' => 15,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'إيجاد طريقة تجعل تسجيل المصاريف أسرع',
            'weights' => 
            array (
              'A' => 15,
              'T' => 35,
              'C' => 5,
              'P' => 35,
              'Com' => 0,
              'L' => 10,
              'H' => 0,
              'Pr' => 5,
            ),
          ),
        ),
      ),
      7 => 
      array (
        'number' => 8,
        'text' => 'إذا اكتشفت أن نظامًا ماليًا يحسب رقمًا بطريقة خاطئة، ماذا تفعل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أراجع العملية وأحدد الخطأ',
            'weights' => 
            array (
              'A' => 35,
              'T' => 10,
              'C' => 0,
              'P' => 15,
              'Com' => 0,
              'L' => 5,
              'H' => 0,
              'Pr' => 35,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أبحث عن سبب الخطأ في النظام',
            'weights' => 
            array (
              'A' => 30,
              'T' => 30,
              'C' => 0,
              'P' => 20,
              'Com' => 0,
              'L' => 10,
              'H' => 0,
              'Pr' => 10,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أتأكد من النتائج باستخدام طريقة أخرى',
            'weights' => 
            array (
              'A' => 30,
              'T' => 15,
              'C' => 0,
              'P' => 20,
              'Com' => 0,
              'L' => 5,
              'H' => 0,
              'Pr' => 30,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أحاول تحسين النظام حتى لا تتكرر المشكلة',
            'weights' => 
            array (
              'A' => 20,
              'T' => 40,
              'C' => 10,
              'P' => 20,
              'Com' => 0,
              'L' => 10,
              'H' => 0,
              'Pr' => 0,
            ),
          ),
        ),
      ),
      8 => 
      array (
        'number' => 9,
        'text' => 'لو كان لديك الكثير من الفواتير، ماذا تفضل أن تفعل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أراجع كل فاتورة وأتأكد من بياناتها',
            'weights' => 
            array (
              'A' => 20,
              'T' => 0,
              'C' => 0,
              'P' => 15,
              'Com' => 0,
              'L' => 5,
              'H' => 0,
              'Pr' => 60,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أرتبها بطريقة تجعل الوصول إليها سهلًا',
            'weights' => 
            array (
              'A' => 15,
              'T' => 5,
              'C' => 0,
              'P' => 30,
              'Com' => 0,
              'L' => 10,
              'H' => 0,
              'Pr' => 40,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أستخدم نظامًا إلكترونيًا لتنظيمها',
            'weights' => 
            array (
              'A' => 15,
              'T' => 45,
              'C' => 0,
              'P' => 25,
              'Com' => 0,
              'L' => 5,
              'H' => 0,
              'Pr' => 10,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أحلل البيانات الموجودة فيها لمعرفة المصاريف الأكثر',
            'weights' => 
            array (
              'A' => 40,
              'T' => 10,
              'C' => 0,
              'P' => 15,
              'Com' => 0,
              'L' => 10,
              'H' => 0,
              'Pr' => 25,
            ),
          ),
        ),
      ),
      9 => 
      array (
        'number' => 10,
        'text' => 'لو كان بإمكانك تحويل عمل مالي ورقي إلى عمل إلكتروني، ماذا يحمسك أكثر؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أن يصبح العمل أسرع وأسهل',
            'weights' => 
            array (
              'A' => 15,
              'T' => 25,
              'C' => 5,
              'P' => 40,
              'Com' => 5,
              'L' => 10,
              'H' => 0,
              'Pr' => 0,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أن أتأكد أن البيانات لن يحدث فيها خطأ',
            'weights' => 
            array (
              'A' => 20,
              'T' => 20,
              'C' => 0,
              'P' => 15,
              'Com' => 0,
              'L' => 5,
              'H' => 0,
              'Pr' => 60,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أن أبني طريقة رقمية جديدة للعمل',
            'weights' => 
            array (
              'A' => 15,
              'T' => 45,
              'C' => 20,
              'P' => 20,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 0,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أن أفهم البيانات التي ستنتج عن النظام',
            'weights' => 
            array (
              'A' => 40,
              'T' => 25,
              'C' => 0,
              'P' => 15,
              'Com' => 0,
              'L' => 10,
              'H' => 0,
              'Pr' => 10,
            ),
          ),
        ),
      ),
      10 => 
      array (
        'number' => 11,
        'text' => 'لو أعطاك المعلم أسعار منتج خلال خمس سنوات، ماذا تستمتع أكثر بفعله؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'معرفة كيف تغير السعر مع الوقت',
            'weights' => 
            array (
              'A' => 45,
              'T' => 0,
              'C' => 0,
              'P' => 5,
              'Com' => 0,
              'L' => 10,
              'H' => 10,
              'Pr' => 30,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'اكتشاف نمط واضح بين الأرقام',
            'weights' => 
            array (
              'A' => 55,
              'T' => 10,
              'C' => 0,
              'P' => 5,
              'Com' => 0,
              'L' => 5,
              'H' => 0,
              'Pr' => 25,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'التأكد من أن جميع الأرقام صحيحة',
            'weights' => 
            array (
              'A' => 25,
              'T' => 0,
              'C' => 0,
              'P' => 10,
              'Com' => 0,
              'L' => 5,
              'H' => 0,
              'Pr' => 60,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'التفكير في سبب تغير الأسعار',
            'weights' => 
            array (
              'A' => 50,
              'T' => 0,
              'C' => 5,
              'P' => 5,
              'Com' => 5,
              'L' => 10,
              'H' => 15,
              'Pr' => 10,
            ),
          ),
        ),
      ),
      11 => 
      array (
        'number' => 12,
        'text' => 'لديك نتائج استطلاع من مئات الأشخاص، ماذا تفضل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أبحث عن النتيجة الأكثر تكرارًا والأنماط',
            'weights' => 
            array (
              'A' => 55,
              'T' => 10,
              'C' => 0,
              'P' => 10,
              'Com' => 0,
              'L' => 5,
              'H' => 0,
              'Pr' => 20,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أحاول فهم سبب اختلاف آراء الناس',
            'weights' => 
            array (
              'A' => 35,
              'T' => 0,
              'C' => 5,
              'P' => 10,
              'Com' => 15,
              'L' => 5,
              'H' => 30,
              'Pr' => 0,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أتأكد من أن البيانات كاملة ولا يوجد خطأ',
            'weights' => 
            array (
              'A' => 20,
              'T' => 5,
              'C' => 0,
              'P' => 10,
              'Com' => 0,
              'L' => 5,
              'H' => 0,
              'Pr' => 60,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أستخدم النتائج لاتخاذ قرار مناسب',
            'weights' => 
            array (
              'A' => 30,
              'T' => 5,
              'C' => 5,
              'P' => 20,
              'Com' => 10,
              'L' => 25,
              'H' => 5,
              'Pr' => 0,
            ),
          ),
        ),
      ),
      12 => 
      array (
        'number' => 13,
        'text' => 'لو وجدت أن مبيعات منتج ترتفع في أوقات معينة وتنخفض في أوقات أخرى، ماذا تفعل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أحاول اكتشاف النمط من الأرقام',
            'weights' => 
            array (
              'A' => 55,
              'T' => 5,
              'C' => 0,
              'P' => 10,
              'Com' => 0,
              'L' => 5,
              'H' => 0,
              'Pr' => 25,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أبحث عن الأسباب التي تجعل المبيعات تتغير',
            'weights' => 
            array (
              'A' => 50,
              'T' => 0,
              'C' => 5,
              'P' => 10,
              'Com' => 5,
              'L' => 10,
              'H' => 15,
              'Pr' => 5,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أراجع أرقام المبيعات للتأكد منها',
            'weights' => 
            array (
              'A' => 30,
              'T' => 0,
              'C' => 0,
              'P' => 10,
              'Com' => 0,
              'L' => 5,
              'H' => 0,
              'Pr' => 55,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أستخدم النتيجة لتغيير طريقة العمل',
            'weights' => 
            array (
              'A' => 25,
              'T' => 10,
              'C' => 10,
              'P' => 30,
              'Com' => 5,
              'L' => 20,
              'H' => 0,
              'Pr' => 0,
            ),
          ),
        ),
      ),
      13 => 
      array (
        'number' => 14,
        'text' => 'لو أعطاك شخص مبلغًا من المال ويريد استخدامه بشكل أفضل، ماذا يهمك أكثر؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'مقارنة الخيارات ومعرفة الأفضل',
            'weights' => 
            array (
              'A' => 35,
              'T' => 0,
              'C' => 5,
              'P' => 10,
              'Com' => 10,
              'L' => 25,
              'H' => 0,
              'Pr' => 15,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'التأكد من الأرقام والحسابات',
            'weights' => 
            array (
              'A' => 25,
              'T' => 0,
              'C' => 0,
              'P' => 10,
              'Com' => 0,
              'L' => 5,
              'H' => 0,
              'Pr' => 60,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'فهم احتياجات الشخص قبل اقتراح شيء',
            'weights' => 
            array (
              'A' => 15,
              'T' => 0,
              'C' => 0,
              'P' => 10,
              'Com' => 30,
              'L' => 10,
              'H' => 35,
              'Pr' => 0,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'استخدام أداة تساعد على متابعة المال',
            'weights' => 
            array (
              'A' => 25,
              'T' => 35,
              'C' => 0,
              'P' => 15,
              'Com' => 5,
              'L' => 10,
              'H' => 0,
              'Pr' => 10,
            ),
          ),
        ),
      ),
      14 => 
      array (
        'number' => 15,
        'text' => 'لو طلب منك شخص مقارنة طريقتين لاستخدام أمواله، ماذا تفعل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أحسب النتائج المتوقعة لكل خيار',
            'weights' => 
            array (
              'A' => 40,
              'T' => 0,
              'C' => 0,
              'P' => 10,
              'Com' => 0,
              'L' => 15,
              'H' => 0,
              'Pr' => 35,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أبحث عن المخاطر والفوائد لكل خيار',
            'weights' => 
            array (
              'A' => 40,
              'T' => 0,
              'C' => 0,
              'P' => 10,
              'Com' => 5,
              'L' => 20,
              'H' => 5,
              'Pr' => 20,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أسأله عن هدفه واحتياجاته أولًا',
            'weights' => 
            array (
              'A' => 15,
              'T' => 0,
              'C' => 0,
              'P' => 5,
              'Com' => 30,
              'L' => 10,
              'H' => 40,
              'Pr' => 5,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أستخدم جدولًا أو أداة لمقارنة الخيارات',
            'weights' => 
            array (
              'A' => 30,
              'T' => 30,
              'C' => 0,
              'P' => 10,
              'Com' => 0,
              'L' => 10,
              'H' => 0,
              'Pr' => 20,
            ),
          ),
        ),
      ),
      15 => 
      array (
        'number' => 16,
        'text' => 'لو كان هناك تطبيق جديد لإدارة الأموال، ما الشيء الذي يجذبك أكثر؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'معرفة كيف يساعد الناس في إدارة أموالهم',
            'weights' => 
            array (
              'A' => 35,
              'T' => 20,
              'C' => 0,
              'P' => 10,
              'Com' => 15,
              'L' => 10,
              'H' => 10,
              'Pr' => 0,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'تجربة طريقة عمل التطبيق واكتشاف كيف يعمل',
            'weights' => 
            array (
              'A' => 20,
              'T' => 45,
              'C' => 10,
              'P' => 20,
              'Com' => 0,
              'L' => 5,
              'H' => 0,
              'Pr' => 0,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'التأكد من دقة الأرقام والعمليات',
            'weights' => 
            array (
              'A' => 25,
              'T' => 20,
              'C' => 0,
              'P' => 10,
              'Com' => 0,
              'L' => 5,
              'H' => 0,
              'Pr' => 40,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'التفكير في خدمة مالية يمكن تطويرها باستخدامه',
            'weights' => 
            array (
              'A' => 30,
              'T' => 30,
              'C' => 15,
              'P' => 15,
              'Com' => 5,
              'L' => 5,
              'H' => 0,
              'Pr' => 0,
            ),
          ),
        ),
      ),
      16 => 
      array (
        'number' => 17,
        'text' => 'لو أردت معرفة إذا كانت طريقة مالية معينة مناسبة لشخص، ماذا تفعل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أدرس أرقامه ووضعه المالي',
            'weights' => 
            array (
              'A' => 35,
              'T' => 0,
              'C' => 0,
              'P' => 10,
              'Com' => 5,
              'L' => 10,
              'H' => 5,
              'Pr' => 35,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أسأله عن أهدافه وما يحتاجه',
            'weights' => 
            array (
              'A' => 10,
              'T' => 0,
              'C' => 0,
              'P' => 5,
              'Com' => 30,
              'L' => 10,
              'H' => 45,
              'Pr' => 0,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أقارن الخيارات المتاحة والمخاطر',
            'weights' => 
            array (
              'A' => 40,
              'T' => 0,
              'C' => 0,
              'P' => 10,
              'Com' => 5,
              'L' => 20,
              'H' => 5,
              'Pr' => 20,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أستخدم نظامًا يساعدني على المقارنة',
            'weights' => 
            array (
              'A' => 25,
              'T' => 35,
              'C' => 0,
              'P' => 15,
              'Com' => 0,
              'L' => 15,
              'H' => 0,
              'Pr' => 10,
            ),
          ),
        ),
      ),
      17 => 
      array (
        'number' => 18,
        'text' => 'لو ظهر نظام إلكتروني جديد في مؤسسة مالية، ماذا يثير اهتمامك أكثر؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'كيف يعمل النظام وما الذي يمكن تحسينه فيه',
            'weights' => 
            array (
              'A' => 25,
              'T' => 45,
              'C' => 5,
              'P' => 15,
              'Com' => 0,
              'L' => 10,
              'H' => 0,
              'Pr' => 0,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'كيف سيؤثر على طريقة إدارة الأموال',
            'weights' => 
            array (
              'A' => 40,
              'T' => 15,
              'C' => 0,
              'P' => 10,
              'Com' => 5,
              'L' => 15,
              'H' => 10,
              'Pr' => 5,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'التأكد من أن العمليات والأرقام صحيحة',
            'weights' => 
            array (
              'A' => 25,
              'T' => 20,
              'C' => 0,
              'P' => 10,
              'Com' => 0,
              'L' => 5,
              'H' => 0,
              'Pr' => 40,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'كيف سيجعل العمل أسهل للموظفين والعملاء',
            'weights' => 
            array (
              'A' => 15,
              'T' => 30,
              'C' => 5,
              'P' => 25,
              'Com' => 15,
              'L' => 5,
              'H' => 5,
              'Pr' => 0,
            ),
          ),
        ),
      ),
      18 => 
      array (
        'number' => 19,
        'text' => 'لو كان لديك تطبيق مالي يستخدمه عدد كبير من الناس، ماذا تهتم به أكثر؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أن تكون العمليات دقيقة وآمنة',
            'weights' => 
            array (
              'A' => 25,
              'T' => 30,
              'C' => 0,
              'P' => 15,
              'Com' => 0,
              'L' => 5,
              'H' => 0,
              'Pr' => 40,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أن يكون استخدامه سهلًا للناس',
            'weights' => 
            array (
              'A' => 10,
              'T' => 25,
              'C' => 10,
              'P' => 25,
              'Com' => 25,
              'L' => 0,
              'H' => 5,
              'Pr' => 0,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أن أدرس البيانات وأعرف كيف يستخدمه الناس',
            'weights' => 
            array (
              'A' => 40,
              'T' => 30,
              'C' => 0,
              'P' => 10,
              'Com' => 10,
              'L' => 5,
              'H' => 0,
              'Pr' => 5,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أن أطور أفكارًا جديدة للخدمة',
            'weights' => 
            array (
              'A' => 15,
              'T' => 35,
              'C' => 30,
              'P' => 15,
              'Com' => 5,
              'L' => 0,
              'H' => 0,
              'Pr' => 0,
            ),
          ),
        ),
      ),
      19 => 
      array (
        'number' => 20,
        'text' => 'لو كان لديك فريق يعمل على مشروع، ماذا تستمتع أكثر بفعله؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'توزيع المهام ومتابعة العمل',
            'weights' => 
            array (
              'A' => 15,
              'T' => 0,
              'C' => 0,
              'P' => 25,
              'Com' => 10,
              'L' => 40,
              'H' => 0,
              'Pr' => 15,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'تحليل المشكلة وتحديد أفضل قرار',
            'weights' => 
            array (
              'A' => 35,
              'T' => 0,
              'C' => 0,
              'P' => 15,
              'Com' => 5,
              'L' => 30,
              'H' => 0,
              'Pr' => 15,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'مساعدة أعضاء الفريق والتأكد أنهم مرتاحون في العمل',
            'weights' => 
            array (
              'A' => 10,
              'T' => 0,
              'C' => 0,
              'P' => 15,
              'Com' => 20,
              'L' => 15,
              'H' => 40,
              'Pr' => 0,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'إيجاد طريقة جديدة تجعل المشروع أفضل',
            'weights' => 
            array (
              'A' => 15,
              'T' => 5,
              'C' => 35,
              'P' => 25,
              'Com' => 10,
              'L' => 15,
              'H' => 0,
              'Pr' => 0,
            ),
          ),
        ),
      ),
      20 => 
      array (
        'number' => 21,
        'text' => 'لو بدأ مشروع صغير يواجه مشاكل كثيرة، ماذا تفضل أن تفعل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أرتب المشاكل وأحدد الأولويات',
            'weights' => 
            array (
              'A' => 25,
              'T' => 0,
              'C' => 0,
              'P' => 25,
              'Com' => 5,
              'L' => 30,
              'H' => 0,
              'Pr' => 15,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أبحث عن سبب كل مشكلة',
            'weights' => 
            array (
              'A' => 45,
              'T' => 0,
              'C' => 0,
              'P' => 10,
              'Com' => 5,
              'L' => 15,
              'H' => 10,
              'Pr' => 15,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أفكر في طريقة جديدة يمكن أن تغير المشروع',
            'weights' => 
            array (
              'A' => 15,
              'T' => 0,
              'C' => 40,
              'P' => 25,
              'Com' => 5,
              'L' => 15,
              'H' => 0,
              'Pr' => 0,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أستخدم أدوات تساعد على تنظيم العمل',
            'weights' => 
            array (
              'A' => 15,
              'T' => 35,
              'C' => 5,
              'P' => 25,
              'Com' => 5,
              'L' => 15,
              'H' => 0,
              'Pr' => 0,
            ),
          ),
        ),
      ),
      21 => 
      array (
        'number' => 22,
        'text' => 'لو أعطاك شخص مسؤولية مشروع، ما الشيء الذي يشعرك بالرضا؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أن ينجح المشروع ويحقق الهدف',
            'weights' => 
            array (
              'A' => 20,
              'T' => 0,
              'C' => 0,
              'P' => 25,
              'Com' => 5,
              'L' => 40,
              'H' => 0,
              'Pr' => 10,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أن أقدم فكرة جديدة ومختلفة',
            'weights' => 
            array (
              'A' => 10,
              'T' => 0,
              'C' => 50,
              'P' => 20,
              'Com' => 5,
              'L' => 15,
              'H' => 0,
              'Pr' => 0,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أن تكون كل التفاصيل منظمة ولا توجد أخطاء',
            'weights' => 
            array (
              'A' => 20,
              'T' => 0,
              'C' => 0,
              'P' => 20,
              'Com' => 0,
              'L' => 10,
              'H' => 0,
              'Pr' => 50,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أن يستفيد الناس من المشروع',
            'weights' => 
            array (
              'A' => 10,
              'T' => 0,
              'C' => 10,
              'P' => 20,
              'Com' => 10,
              'L' => 15,
              'H' => 35,
              'Pr' => 0,
            ),
          ),
        ),
      ),
      22 => 
      array (
        'number' => 23,
        'text' => 'لو كان عندك متجر على الإنترنت، ولاحظت أن الطلبات كثيرة، ماذا تهتم به أكثر؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'التأكد من أن كل طلب صحيح',
            'weights' => 
            array (
              'A' => 15,
              'T' => 10,
              'C' => 0,
              'P' => 25,
              'Com' => 0,
              'L' => 5,
              'H' => 0,
              'Pr' => 55,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'معرفة المنتجات التي يفضلها الناس',
            'weights' => 
            array (
              'A' => 40,
              'T' => 15,
              'C' => 5,
              'P' => 10,
              'Com' => 15,
              'L' => 5,
              'H' => 10,
              'Pr' => 0,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'تحسين طريقة عرض المنتجات وتشجيع الناس على الشراء',
            'weights' => 
            array (
              'A' => 15,
              'T' => 15,
              'C' => 30,
              'P' => 20,
              'Com' => 25,
              'L' => 10,
              'H' => 0,
              'Pr' => 0,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'تنظيم عملية الطلب والتوصيل بشكل أفضل',
            'weights' => 
            array (
              'A' => 15,
              'T' => 15,
              'C' => 0,
              'P' => 40,
              'Com' => 5,
              'L' => 20,
              'H' => 0,
              'Pr' => 5,
            ),
          ),
        ),
      ),
      23 => 
      array (
        'number' => 24,
        'text' => 'لو أردت معرفة إذا كان متجر إلكتروني يحقق ربحًا جيدًا، ماذا تفعل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أحسب الإيرادات والمصاريف بدقة',
            'weights' => 
            array (
              'A' => 30,
              'T' => 0,
              'C' => 0,
              'P' => 15,
              'Com' => 0,
              'L' => 5,
              'H' => 0,
              'Pr' => 50,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أدرس سبب زيادة أو انخفاض المبيعات',
            'weights' => 
            array (
              'A' => 45,
              'T' => 5,
              'C' => 5,
              'P' => 10,
              'Com' => 5,
              'L' => 10,
              'H' => 10,
              'Pr' => 10,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أراجع طريقة البيع والمنتجات والعملاء',
            'weights' => 
            array (
              'A' => 25,
              'T' => 10,
              'C' => 15,
              'P' => 25,
              'Com' => 15,
              'L' => 10,
              'H' => 0,
              'Pr' => 0,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أستخدم نظامًا يجمع النتائج تلقائيًا',
            'weights' => 
            array (
              'A' => 20,
              'T' => 40,
              'C' => 0,
              'P' => 20,
              'Com' => 0,
              'L' => 10,
              'H' => 0,
              'Pr' => 10,
            ),
          ),
        ),
      ),
      24 => 
      array (
        'number' => 25,
        'text' => 'لو أردت فتح متجر إلكتروني جديد، أي شيء يحمسك أكثر؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'اختيار طريقة تجعل الناس يرغبون بالشراء',
            'weights' => 
            array (
              'A' => 10,
              'T' => 10,
              'C' => 35,
              'P' => 20,
              'Com' => 25,
              'L' => 0,
              'H' => 0,
              'Pr' => 0,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'تنظيم المنتجات والطلبات والدفع',
            'weights' => 
            array (
              'A' => 15,
              'T' => 25,
              'C' => 5,
              'P' => 35,
              'Com' => 5,
              'L' => 10,
              'H' => 0,
              'Pr' => 5,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'دراسة الأسعار والنتائج قبل اتخاذ القرار',
            'weights' => 
            array (
              'A' => 40,
              'T' => 5,
              'C' => 0,
              'P' => 15,
              'Com' => 0,
              'L' => 20,
              'H' => 0,
              'Pr' => 25,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'تجربة فكرة مختلفة عن المتاجر الأخرى',
            'weights' => 
            array (
              'A' => 10,
              'T' => 5,
              'C' => 45,
              'P' => 25,
              'Com' => 10,
              'L' => 5,
              'H' => 0,
              'Pr' => 0,
            ),
          ),
        ),
      ),
      25 => 
      array (
        'number' => 26,
        'text' => 'لو صدر قرار جديد يؤثر على أسعار بعض المنتجات، ماذا يثير اهتمامك أكثر؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'فهم كيف سيؤثر القرار على الناس والسوق',
            'weights' => 
            array (
              'A' => 40,
              'T' => 0,
              'C' => 0,
              'P' => 5,
              'Com' => 15,
              'L' => 15,
              'H' => 25,
              'Pr' => 0,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'معرفة الأرقام قبل القرار وبعده',
            'weights' => 
            array (
              'A' => 35,
              'T' => 0,
              'C' => 0,
              'P' => 10,
              'Com' => 0,
              'L' => 5,
              'H' => 0,
              'Pr' => 50,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'مناقشة القرار ومعرفة وجهات النظر المختلفة حوله',
            'weights' => 
            array (
              'A' => 20,
              'T' => 0,
              'C' => 0,
              'P' => 5,
              'Com' => 35,
              'L' => 20,
              'H' => 20,
              'Pr' => 0,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'التفكير في حلول تساعد الناس على التعامل معه',
            'weights' => 
            array (
              'A' => 25,
              'T' => 0,
              'C' => 10,
              'P' => 25,
              'Com' => 15,
              'L' => 15,
              'H' => 10,
              'Pr' => 0,
            ),
          ),
        ),
      ),
      26 => 
      array (
        'number' => 27,
        'text' => 'لو كان هناك موضوع اقتصادي مهم يشغل الناس، ماذا تفضل أن تفعل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أبحث عن المعلومات وأقارن بين الأسباب والنتائج',
            'weights' => 
            array (
              'A' => 45,
              'T' => 0,
              'C' => 0,
              'P' => 5,
              'Com' => 10,
              'L' => 10,
              'H' => 20,
              'Pr' => 10,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أسمع آراء مختلفة وأناقشها',
            'weights' => 
            array (
              'A' => 15,
              'T' => 0,
              'C' => 0,
              'P' => 5,
              'Com' => 40,
              'L' => 15,
              'H' => 25,
              'Pr' => 0,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أركز على الأرقام والبيانات المتعلقة بالموضوع',
            'weights' => 
            array (
              'A' => 50,
              'T' => 5,
              'C' => 0,
              'P' => 10,
              'Com' => 0,
              'L' => 5,
              'H' => 0,
              'Pr' => 30,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أفكر في تأثير الموضوع على حياة الناس',
            'weights' => 
            array (
              'A' => 25,
              'T' => 0,
              'C' => 0,
              'P' => 10,
              'Com' => 10,
              'L' => 10,
              'H' => 45,
              'Pr' => 0,
            ),
          ),
        ),
      ),
      27 => 
      array (
        'number' => 28,
        'text' => 'عندما تواجه مشكلة فيها أرقام كثيرة ومعلومات مختلفة، ما الذي تميل لفعله؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أرتب المعلومات وأتأكد من كل تفصيل',
            'weights' => 
            array (
              'A' => 25,
              'T' => 0,
              'C' => 0,
              'P' => 15,
              'Com' => 0,
              'L' => 5,
              'H' => 0,
              'Pr' => 55,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أبحث عن علاقة أو نمط بين المعلومات',
            'weights' => 
            array (
              'A' => 55,
              'T' => 5,
              'C' => 0,
              'P' => 10,
              'Com' => 0,
              'L' => 5,
              'H' => 0,
              'Pr' => 25,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أبحث عن طريقة عملية لحل المشكلة',
            'weights' => 
            array (
              'A' => 25,
              'T' => 5,
              'C' => 5,
              'P' => 40,
              'Com' => 5,
              'L' => 20,
              'H' => 0,
              'Pr' => 0,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أستخدم أداة تساعدني على التعامل مع المعلومات',
            'weights' => 
            array (
              'A' => 25,
              'T' => 40,
              'C' => 5,
              'P' => 20,
              'Com' => 0,
              'L' => 10,
              'H' => 0,
              'Pr' => 0,
            ),
          ),
        ),
      ),
      28 => 
      array (
        'number' => 29,
        'text' => 'لو كان أمامك مشروع يحتاج إلى متابعة أرقام ونتائج لمدة طويلة، ماذا تفضل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'متابعة الأرقام والتأكد من دقتها باستمرار',
            'weights' => 
            array (
              'A' => 25,
              'T' => 0,
              'C' => 0,
              'P' => 15,
              'Com' => 0,
              'L' => 5,
              'H' => 0,
              'Pr' => 55,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'مقارنة النتائج ومعرفة كيف تتغير مع الوقت',
            'weights' => 
            array (
              'A' => 50,
              'T' => 5,
              'C' => 0,
              'P' => 10,
              'Com' => 0,
              'L' => 10,
              'H' => 0,
              'Pr' => 25,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'استخدام نظام يسهل المتابعة اليومية',
            'weights' => 
            array (
              'A' => 20,
              'T' => 45,
              'C' => 0,
              'P' => 20,
              'Com' => 0,
              'L' => 10,
              'H' => 0,
              'Pr' => 5,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'استخدام النتائج لاتخاذ قرارات وتحسين المشروع',
            'weights' => 
            array (
              'A' => 25,
              'T' => 5,
              'C' => 5,
              'P' => 30,
              'Com' => 5,
              'L' => 25,
              'H' => 0,
              'Pr' => 5,
            ),
          ),
        ),
      ),
      29 => 
      array (
        'number' => 30,
        'text' => 'لو حصلت على فرصة لإدارة مشروع مالي أو تجاري لمدة سنة، ما النتيجة التي ستجعلك أكثر فخرًا؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أن تكون الحسابات والنتائج دقيقة ومنظمة',
            'weights' => 
            array (
              'A' => 25,
              'T' => 0,
              'C' => 0,
              'P' => 20,
              'Com' => 0,
              'L' => 10,
              'H' => 0,
              'Pr' => 45,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أن أكتشف فرصًا جديدة وأطور المشروع',
            'weights' => 
            array (
              'A' => 25,
              'T' => 5,
              'C' => 30,
              'P' => 25,
              'Com' => 5,
              'L' => 15,
              'H' => 0,
              'Pr' => 0,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أن أستخدم نظامًا رقميًا يجعل العمل أكثر كفاءة',
            'weights' => 
            array (
              'A' => 20,
              'T' => 40,
              'C' => 10,
              'P' => 25,
              'Com' => 0,
              'L' => 5,
              'H' => 0,
              'Pr' => 0,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أن أتخذ قرارات ناجحة تجعل المشروع ينمو',
            'weights' => 
            array (
              'A' => 25,
              'T' => 0,
              'C' => 5,
              'P' => 25,
              'Com' => 10,
              'L' => 35,
              'H' => 0,
              'Pr' => 0,
            ),
          ),
        ),
      ),
    ),
  ),
  'F7' => 
  array (
    'family_code' => 'F7',
    'name' => 'الهندسة والتكنولوجيا التطبيقية والطاقة',
    'questions' => 
    array (
      0 => 
      array (
        'number' => 1,
        'text' => 'مشروع بناء جديد - لو كنت ضمن فريق يعمل على مشروع بناء مدرسة جديدة، أي جزء تفضّل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'التفكير في شكل المبنى وتوزيع المساحات',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 3,
              'P' => 2,
              'Com' => 1,
              'L' => 0,
              'H' => 1,
              'Pr' => 2,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'حساب الأبعاد والتأكد أن البناء مناسب وآمن',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 1,
              'P' => 3,
              'Com' => 1,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'متابعة العمال وترتيب مراحل تنفيذ المشروع',
            'weights' => 
            array (
              'A' => 2,
              'T' => 1,
              'C' => 1,
              'P' => 3,
              'Com' => 3,
              'L' => 3,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'فحص الأجهزة والأنظمة التي ستعمل داخل المبنى',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 1,
              'P' => 3,
              'Com' => 1,
              'L' => 1,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      1 => 
      array (
        'number' => 2,
        'text' => 'جهاز لا يعمل - جهاز كهربائي توقّف فجأة عن العمل. ماذا تفضّل أن تفعل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أفحص أجزاء الجهاز وأبحث عن سبب المشكلة خطوة بخطوة',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 0,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أبحث عن المشكلة في الدائرة أو التوصيلات الكهربائية',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 0,
              'P' => 2,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أفك الجهاز وأفحص مكوناته الإلكترونية',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 1,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أجرب أكثر من طريقة حتى أجد حلًا عمليًا للمشكلة',
            'weights' => 
            array (
              'A' => 2,
              'T' => 2,
              'C' => 1,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 2,
            ),
          ),
        ),
      ),
      2 => 
      array (
        'number' => 3,
        'text' => 'سيارة فيها مشكلة - لو ظهرت مشكلة في سيارة، أي شيء يجذبك أكثر؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'معرفة سبب المشكلة من خلال فحص الأنظمة الإلكترونية',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 1,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'فحص الأجزاء التي تتحرك داخل السيارة ومعرفة سبب الخلل',
            'weights' => 
            array (
              'A' => 3,
              'T' => 2,
              'C' => 1,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'استخدام جهاز فحص لمعرفة الخطأ الموجود في النظام',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 1,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'تجربة إصلاح المشكلة وملاحظة النتيجة',
            'weights' => 
            array (
              'A' => 2,
              'T' => 2,
              'C' => 1,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 2,
            ),
          ),
        ),
      ),
      3 => 
      array (
        'number' => 4,
        'text' => 'مساحة فارغة - لديك قطعة أرض وسيتم بناء مشروع عليها. ما الشيء الذي يجذبك أكثر؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'تحديد الأماكن والأبعاد بدقة على الأرض',
            'weights' => 
            array (
              'A' => 3,
              'T' => 2,
              'C' => 0,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'التفكير في شكل المبنى وتقسيم المساحات',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 3,
              'P' => 3,
              'Com' => 1,
              'L' => 1,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'التفكير في كيفية تنفيذ المبنى بطريقة آمنة وقوية',
            'weights' => 
            array (
              'A' => 3,
              'T' => 2,
              'C' => 2,
              'P' => 3,
              'Com' => 1,
              'L' => 1,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'التفكير في شكل المكان وتجربة الأشخاص داخله',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 3,
              'P' => 2,
              'Com' => 2,
              'L' => 0,
              'H' => 2,
              'Pr' => 2,
            ),
          ),
        ),
      ),
      4 => 
      array (
        'number' => 5,
        'text' => 'مشروع طويل - لو شاركت في مشروع يستمر سنة كاملة، ما الدور الذي تفضله؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'متابعة الخطة والتأكد من أن كل مرحلة تسير في وقتها',
            'weights' => 
            array (
              'A' => 2,
              'T' => 1,
              'C' => 1,
              'P' => 3,
              'Com' => 2,
              'L' => 3,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'العمل على الحلول الهندسية للمشاكل التي تظهر',
            'weights' => 
            array (
              'A' => 3,
              'T' => 2,
              'C' => 1,
              'P' => 3,
              'Com' => 1,
              'L' => 1,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'متابعة التفاصيل والقياسات والنتائج بدقة',
            'weights' => 
            array (
              'A' => 3,
              'T' => 2,
              'C' => 0,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'تنظيم الفريق وتوزيع المهام للوصول للنتيجة',
            'weights' => 
            array (
              'A' => 2,
              'T' => 1,
              'C' => 1,
              'P' => 3,
              'Com' => 3,
              'L' => 3,
              'H' => 1,
              'Pr' => 2,
            ),
          ),
        ),
      ),
      5 => 
      array (
        'number' => 6,
        'text' => 'مشكلة في مصنع - لو كان هناك مصنع ويخسر وقتًا بسبب طريقة العمل، ماذا ستفعل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أبحث عن سبب التأخير وأحلله',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 1,
              'P' => 2,
              'Com' => 0,
              'L' => 1,
              'H' => 0,
              'Pr' => 2,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أبحث عن طريقة تجعل خطوات العمل أسرع وأكثر تنظيمًا',
            'weights' => 
            array (
              'A' => 3,
              'T' => 2,
              'C' => 1,
              'P' => 3,
              'Com' => 2,
              'L' => 3,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أفحص الآلات لمعرفة إذا كان هناك خلل فيها',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 1,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أرتب الفريق والمهام حتى يسير العمل بشكل أفضل',
            'weights' => 
            array (
              'A' => 2,
              'T' => 1,
              'C' => 1,
              'P' => 3,
              'Com' => 3,
              'L' => 3,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      6 => 
      array (
        'number' => 7,
        'text' => 'طاقة للمبنى - مدرسة تريد تركيب نظام طاقة شمسية. أي جزء تفضّل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'معرفة كيفية إنتاج الكهرباء من الشمس',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 1,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'تركيب النظام وتجربته والتأكد من عمله',
            'weights' => 
            array (
              'A' => 2,
              'T' => 3,
              'C' => 1,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'دراسة احتياجات المدرسة من الكهرباء واختيار النظام المناسب',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 1,
              'P' => 3,
              'Com' => 1,
              'L' => 1,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'حل المشاكل التي تظهر أثناء تشغيل النظام',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 1,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      7 => 
      array (
        'number' => 8,
        'text' => 'جهاز إلكتروني جديد - وصل جهاز إلكتروني جديد للمدرسة. ما أكثر شيء يثير اهتمامك؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'معرفة كيف تعمل مكوناته الداخلية',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 1,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'تجربة الجهاز ومعرفة ما الذي يمكن أن يفعله',
            'weights' => 
            array (
              'A' => 2,
              'T' => 3,
              'C' => 2,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'اكتشاف سبب أي مشكلة تظهر فيه',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 1,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'التفكير في طريقة تطوير الجهاز ليصبح أفضل',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 3,
              'P' => 3,
              'Com' => 0,
              'L' => 1,
              'H' => 0,
              'Pr' => 2,
            ),
          ),
        ),
      ),
      8 => 
      array (
        'number' => 9,
        'text' => 'مشروع ذكي - لو طلب منك عمل مشروع يجعل شيئًا عاديًا "ذكيًا"، ماذا تفضل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'ربط الجهاز بحساسات ليجمع معلومات من حوله',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 2,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'بناء نظام كامل يتعامل مع المعلومات ويتخذ إجراءً مناسبًا',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 2,
              'P' => 3,
              'Com' => 1,
              'L' => 1,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'العمل على الجهاز نفسه ومكوناته الإلكترونية',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 1,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'التركيز على جعل النظام يعمل بسرعة ودقة',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 1,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      9 => 
      array (
        'number' => 10,
        'text' => 'قياسات كثيرة - أمامك مجموعة كبيرة من القياسات الخاصة بمشروع. ماذا تفضل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أبحث عن الأخطاء أو القيم غير الصحيحة',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 0,
              'P' => 2,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أستخدمها لفهم المشكلة واتخاذ قرار هندسي',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 0,
              'P' => 3,
              'Com' => 0,
              'L' => 1,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أقارنها لمعرفة أي طريقة تعطي نتيجة أفضل',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 0,
              'P' => 3,
              'Com' => 1,
              'L' => 1,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أرتبها وأتأكد أن كل معلومة في مكانها',
            'weights' => 
            array (
              'A' => 2,
              'T' => 1,
              'C' => 0,
              'P' => 2,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      10 => 
      array (
        'number' => 11,
        'text' => 'تصميم مبنى - عند تصميم مبنى جديد، ما أكثر شيء يهمك؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أن يكون شكله مميزًا وجميلًا',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 3,
              'P' => 2,
              'Com' => 1,
              'L' => 0,
              'H' => 1,
              'Pr' => 2,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أن تكون أبعاده ومساحاته مناسبة وآمنة',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 2,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أن تكون طريقة بنائه وتنفيذ أنظمته مناسبة',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 2,
              'P' => 3,
              'Com' => 0,
              'L' => 1,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أن تكون المساحات داخله مريحة ومناسبة للاستخدام',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 3,
              'P' => 3,
              'Com' => 2,
              'L' => 0,
              'H' => 2,
              'Pr' => 2,
            ),
          ),
        ),
      ),
      11 => 
      array (
        'number' => 12,
        'text' => 'العمل في الخارج - أي نوع من العمل الميداني قد تستمتع به أكثر؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أخذ قياسات دقيقة لموقع معين',
            'weights' => 
            array (
              'A' => 3,
              'T' => 2,
              'C' => 0,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'متابعة تنفيذ مبنى أو مشروع على أرض الواقع',
            'weights' => 
            array (
              'A' => 2,
              'T' => 1,
              'C' => 1,
              'P' => 3,
              'Com' => 2,
              'L' => 2,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'العمل في أرض ومتابعة النباتات والاحتياجات الزراعية',
            'weights' => 
            array (
              'A' => 2,
              'T' => 1,
              'C' => 2,
              'P' => 3,
              'Com' => 2,
              'L' => 1,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'فحص نظام أو جهاز والتأكد من أنه يعمل',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 1,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      12 => 
      array (
        'number' => 13,
        'text' => 'مشكلة بيئية - لو لاحظت مشكلة تلوث في منطقتك، ماذا يجذبك؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'معرفة سبب المشكلة وكيف يمكن تقليلها',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 1,
              'P' => 3,
              'Com' => 1,
              'L' => 1,
              'H' => 3,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'التفكير في حل هندسي للمشكلة',
            'weights' => 
            array (
              'A' => 3,
              'T' => 2,
              'C' => 1,
              'P' => 3,
              'Com' => 0,
              'L' => 1,
              'H' => 2,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'دراسة تأثيرها على الناس والبيئة',
            'weights' => 
            array (
              'A' => 2,
              'T' => 1,
              'C' => 1,
              'P' => 2,
              'Com' => 1,
              'L' => 0,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'العمل ميدانيًا لمعالجة المشكلة',
            'weights' => 
            array (
              'A' => 2,
              'T' => 1,
              'C' => 1,
              'P' => 3,
              'Com' => 2,
              'L' => 1,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
        ),
      ),
      13 => 
      array (
        'number' => 14,
        'text' => 'فريق مشروع - في مشروع هندسي مع عدة طلاب، أي دور يناسبك أكثر؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أركز على حل الجزء الصعب من المشكلة',
            'weights' => 
            array (
              'A' => 3,
              'T' => 2,
              'C' => 1,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أرتب المهام وأتابع تقدم الفريق',
            'weights' => 
            array (
              'A' => 2,
              'T' => 1,
              'C' => 1,
              'P' => 3,
              'Com' => 3,
              'L' => 3,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أعمل على تنفيذ الجزء العملي من المشروع',
            'weights' => 
            array (
              'A' => 2,
              'T' => 2,
              'C' => 1,
              'P' => 3,
              'Com' => 1,
              'L' => 0,
              'H' => 0,
              'Pr' => 2,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أتأكد من أن النتائج والقياسات صحيحة',
            'weights' => 
            array (
              'A' => 3,
              'T' => 2,
              'C' => 0,
              'P' => 2,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      14 => 
      array (
        'number' => 15,
        'text' => 'آلة جديدة - تم إحضار آلة جديدة للمدرسة. ماذا تفضل أن تفعل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أفهم كيف تتحرك أجزاؤها وتعمل معًا',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 1,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أفحص الأنظمة الكهربائية التي تشغلها',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 0,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أجرب استخدامها وأتعلم من التطبيق العملي',
            'weights' => 
            array (
              'A' => 2,
              'T' => 2,
              'C' => 1,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 2,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أفكر في طريقة تجعل استخدامها أكثر كفاءة',
            'weights' => 
            array (
              'A' => 3,
              'T' => 2,
              'C' => 2,
              'P' => 3,
              'Com' => 1,
              'L' => 2,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      15 => 
      array (
        'number' => 16,
        'text' => 'نظام فيه عدة أجزاء - لديك مشروع يتكون من أجهزة وبرامج وحساسات. ماذا تفضل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'ربط الأجهزة ببعضها حتى تتبادل المعلومات',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 2,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'بناء نظام كامل يجعل الأجزاء تعمل معًا بذكاء',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 2,
              'P' => 3,
              'Com' => 1,
              'L' => 1,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'التركيز على مكونات الجهاز نفسه',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 1,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'التركيز على حل مشكلة تقنية محددة داخل النظام',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 1,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      16 => 
      array (
        'number' => 17,
        'text' => 'مشروع طاقة - لو شاركت في مشروع لتوفير الكهرباء في مدرسة، ماذا تفضل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'تصميم نظام يعتمد على الطاقة الشمسية',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 2,
              'P' => 3,
              'Com' => 0,
              'L' => 1,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'دراسة استهلاك الكهرباء واختيار الحل المناسب',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 1,
              'P' => 3,
              'Com' => 1,
              'L' => 1,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'تركيب الأجهزة وتجربتها على أرض الواقع',
            'weights' => 
            array (
              'A' => 2,
              'T' => 3,
              'C' => 1,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'تحسين طريقة استخدام الكهرباء وتقليل الهدر',
            'weights' => 
            array (
              'A' => 3,
              'T' => 2,
              'C' => 1,
              'P' => 3,
              'Com' => 1,
              'L' => 2,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      17 => 
      array (
        'number' => 18,
        'text' => 'رسم مخطط - عند إعطائك مخططًا لمشروع، ماذا تفضل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'فهم الأبعاد والمسافات والتأكد من صحتها',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 1,
              'P' => 2,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'التفكير في الشكل وتوزيع المساحات',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 3,
              'P' => 2,
              'Com' => 1,
              'L' => 0,
              'H' => 1,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'التفكير في كيفية تنفيذ المخطط على أرض الواقع',
            'weights' => 
            array (
              'A' => 3,
              'T' => 2,
              'C' => 2,
              'P' => 3,
              'Com' => 0,
              'L' => 1,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'تحديد الموقع والقياسات على الأرض',
            'weights' => 
            array (
              'A' => 3,
              'T' => 2,
              'C' => 0,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      18 => 
      array (
        'number' => 19,
        'text' => 'خط إنتاج - في مصنع يوجد خط إنتاج طويل، وأنت مسؤول عن تحسينه. ماذا تفعل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أدرس أين يحدث التأخير',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 0,
              'P' => 2,
              'Com' => 0,
              'L' => 1,
              'H' => 0,
              'Pr' => 2,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أغير ترتيب الخطوات حتى يصبح العمل أسرع',
            'weights' => 
            array (
              'A' => 3,
              'T' => 2,
              'C' => 1,
              'P' => 3,
              'Com' => 1,
              'L' => 3,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أتابع الآلات لمعرفة إذا كانت تسبب المشكلة',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 1,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أنظم عمل الأشخاص المسؤولين عن كل مرحلة',
            'weights' => 
            array (
              'A' => 2,
              'T' => 1,
              'C' => 1,
              'P' => 3,
              'Com' => 3,
              'L' => 3,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      19 => 
      array (
        'number' => 20,
        'text' => 'جهاز في السيارة - لو أردت تطوير شيء في سيارة، ماذا تختار؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'نظام يساعد السيارة على معرفة ما يحدث حولها',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 2,
              'P' => 3,
              'Com' => 0,
              'L' => 1,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'نظام إلكتروني داخل السيارة يساعد في التحكم بها',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 2,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'تحسين جزء ميكانيكي يجعل السيارة تعمل بشكل أفضل',
            'weights' => 
            array (
              'A' => 3,
              'T' => 2,
              'C' => 1,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'ربط عدة أجهزة وحساسات معًا',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 2,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      20 => 
      array (
        'number' => 21,
        'text' => 'مشروع زراعي - لو شاركت في مشروع يساعد المزارعين، ماذا تفضل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'متابعة حالة النباتات والعمل معها مباشرة',
            'weights' => 
            array (
              'A' => 2,
              'T' => 1,
              'C' => 2,
              'P' => 3,
              'Com' => 1,
              'L' => 0,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'استخدام جهاز أو نظام لمراقبة الزراعة',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 2,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 2,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'دراسة تأثير المياه أو التربة أو التلوث',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 1,
              'P' => 3,
              'Com' => 1,
              'L' => 0,
              'H' => 3,
              'Pr' => 3,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'تنظيم طريقة العمل وتحسين الإنتاج',
            'weights' => 
            array (
              'A' => 3,
              'T' => 2,
              'C' => 1,
              'P' => 3,
              'Com' => 1,
              'L' => 2,
              'H' => 2,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      21 => 
      array (
        'number' => 22,
        'text' => 'شيء دقيق جدًا - أي مهمة تشعر أنها تناسبك أكثر؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'قياس شيء عدة مرات والتأكد أن النتائج متطابقة',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 0,
              'P' => 2,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'تركيب أجزاء صغيرة جدًا والتأكد من توصيلها الصحيح',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 1,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'مراجعة مخطط كامل قبل تنفيذه',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 1,
              'P' => 2,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'فحص نتيجة مشروع ومقارنتها بالمطلوب',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 0,
              'P' => 2,
              'Com' => 1,
              'L' => 1,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      22 => 
      array (
        'number' => 23,
        'text' => 'مشروع بناء - لو كان عليك متابعة بناء مبنى، ما الذي يهمك أكثر؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أن تكون مراحل التنفيذ مرتبة وتتم في الوقت المناسب',
            'weights' => 
            array (
              'A' => 2,
              'T' => 1,
              'C' => 1,
              'P' => 3,
              'Com' => 2,
              'L' => 3,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أن تكون أبعاد المبنى وحساباته صحيحة',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 1,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أن يكون شكل المبنى مناسبًا وجميلًا',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 3,
              'P' => 2,
              'Com' => 1,
              'L' => 0,
              'H' => 1,
              'Pr' => 2,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أن تكون مواد وأنظمة البناء مناسبة للتنفيذ',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 2,
              'P' => 3,
              'Com' => 0,
              'L' => 1,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      23 => 
      array (
        'number' => 24,
        'text' => 'حل مشكلة في نظام - إذا كان نظام كبير لا يعمل بالشكل الصحيح، ما أول شيء تفضله؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'تقسيم المشكلة إلى أجزاء ومعرفة أين الخطأ',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 1,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'تجربة النظام عمليًا ومراقبة ما يحدث',
            'weights' => 
            array (
              'A' => 2,
              'T' => 3,
              'C' => 1,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'معرفة كيف تتواصل أجزاء النظام مع بعضها',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 2,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'تحسين طريقة عمل النظام بالكامل',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 2,
              'P' => 3,
              'Com' => 1,
              'L' => 2,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      24 => 
      array (
        'number' => 25,
        'text' => 'مكان جديد - لو دخلت مكانًا جديدًا وفارغًا، ما أول شيء تفكر فيه؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'كيف يمكن تقسيم المساحة واستخدامها',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 3,
              'P' => 3,
              'Com' => 2,
              'L' => 0,
              'H' => 2,
              'Pr' => 2,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'كيف يمكن تحويله إلى مبنى مناسب وآمن',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 2,
              'P' => 3,
              'Com' => 1,
              'L' => 1,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'كيف يمكن تحديد أبعاده وموقعه بدقة',
            'weights' => 
            array (
              'A' => 3,
              'T' => 2,
              'C' => 0,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'كيف يمكن جعله أكثر كفاءة من ناحية الأنظمة والتقنية',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 2,
              'P' => 3,
              'Com' => 1,
              'L' => 2,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      25 => 
      array (
        'number' => 26,
        'text' => 'مشروع إلكتروني - لو أردت صنع مشروع إلكتروني صغير، ماذا يحمسك أكثر؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'تركيب المكونات وتجربتها حتى تعمل',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 1,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'إضافة حساسات تجعل المشروع يتفاعل مع البيئة',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 2,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'تطوير النظام ليقوم بمهمة ذكية',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 2,
              'P' => 3,
              'Com' => 1,
              'L' => 1,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'جعل الجهاز يعمل بطريقة أكثر كفاءة ودقة',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 1,
              'P' => 3,
              'Com' => 0,
              'L' => 1,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      26 => 
      array (
        'number' => 27,
        'text' => 'مشروع لتحسين العمل - مدرسة لديها مشكلة في تنظيم العمل اليومي. ماذا تفضل أن تفعل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أدرس خطوات العمل وأحدد أين يحدث التأخير',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 0,
              'P' => 2,
              'Com' => 1,
              'L' => 1,
              'H' => 0,
              'Pr' => 2,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أقترح طريقة جديدة تجعل العمل أسرع',
            'weights' => 
            array (
              'A' => 3,
              'T' => 2,
              'C' => 2,
              'P' => 3,
              'Com' => 1,
              'L' => 2,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أنظم الأشخاص والمهام والمسؤوليات',
            'weights' => 
            array (
              'A' => 2,
              'T' => 1,
              'C' => 1,
              'P' => 3,
              'Com' => 3,
              'L' => 3,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أستخدم نظامًا تقنيًا لتحسين طريقة العمل',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 1,
              'P' => 3,
              'Com' => 1,
              'L' => 2,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      27 => 
      array (
        'number' => 28,
        'text' => 'مشروع لخدمة البيئة - لو أردت تنفيذ مشروع يساعد البيئة، ماذا تختار؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'نظام يقلل استهلاك الكهرباء باستخدام الطاقة الشمسية',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 2,
              'P' => 3,
              'Com' => 1,
              'L' => 1,
              'H' => 2,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'حل لمشكلة تلوث أو نفايات',
            'weights' => 
            array (
              'A' => 3,
              'T' => 2,
              'C' => 1,
              'P' => 3,
              'Com' => 1,
              'L' => 1,
              'H' => 3,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'مشروع يساعد المزارعين على استخدام الموارد بشكل أفضل',
            'weights' => 
            array (
              'A' => 2,
              'T' => 2,
              'C' => 2,
              'P' => 3,
              'Com' => 2,
              'L' => 1,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'نظام ذكي يراقب البيئة ويرسل معلومات',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 2,
              'P' => 3,
              'Com' => 0,
              'L' => 1,
              'H' => 2,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      28 => 
      array (
        'number' => 29,
        'text' => 'مشروع فيه أجهزة وحركة - لو طلب منك تصميم جهاز يتحرك وينفذ مهمة، ما الذي يجذبك؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'تصميم الأجزاء التي تتحرك وكيف تعمل معًا',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 2,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'إضافة حساسات تجعل الجهاز يعرف ما حوله',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 2,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'جعل الجهاز يتخذ قرارًا بناءً على المعلومات التي يجمعها',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 3,
              'P' => 3,
              'Com' => 1,
              'L' => 1,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'العمل على الدوائر والمكونات الإلكترونية',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 1,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      29 => 
      array (
        'number' => 30,
        'text' => 'النتيجة النهائية - بعد سنة من العمل على مشروع هندسي، أي نتيجة ستجعلك أكثر فخرًا؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'مشروع تم تصميمه وحسابه وتنفيذه بشكل صحيح',
            'weights' => 
            array (
              'A' => 3,
              'T' => 2,
              'C' => 2,
              'P' => 3,
              'Com' => 1,
              'L' => 1,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'مشروع جعل طريقة العمل أسرع وأكثر كفاءة',
            'weights' => 
            array (
              'A' => 3,
              'T' => 2,
              'C' => 2,
              'P' => 3,
              'Com' => 1,
              'L' => 3,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'جهاز أو نظام يعمل بشكل ذكي ويؤدي المهمة المطلوبة',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 2,
              'P' => 3,
              'Com' => 1,
              'L' => 1,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'مشروع عملي حل مشكلة حقيقية للناس أو البيئة',
            'weights' => 
            array (
              'A' => 2,
              'T' => 2,
              'C' => 2,
              'P' => 3,
              'Com' => 2,
              'L' => 1,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
        ),
      ),
    ),
  ),
  'F8' => 
  array (
    'family_code' => 'F8',
    'name' => 'العلوم والرياضيات والبحث العلمي',
    'questions' => 
    array (
      0 => 
      array (
        'number' => 1,
        'text' => 'مسألة صعبة - أمامك مسألة صعبة ولا يوجد حل واضح لها. ما الذي تستمتع به أكثر؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'البحث عن قاعدة أو طريقة منطقية للوصول للحل',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 1,
              'P' => 1,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'تجربة أكثر من طريقة ومعرفة أيها يفسر ما يحدث',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 2,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'استخدام معلومات كثيرة ومقارنتها لاكتشاف نمط',
            'weights' => 
            array (
              'A' => 3,
              'T' => 2,
              'C' => 1,
              'P' => 2,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'تطبيق الحل عمليًا والتأكد من النتيجة',
            'weights' => 
            array (
              'A' => 2,
              'T' => 1,
              'C' => 1,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      1 => 
      array (
        'number' => 2,
        'text' => 'أرقام كثيرة - أمامك جدول فيه مئات الأرقام. ما الشيء الذي يجذبك أكثر؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'اكتشاف الأنماط والعلاقات بين الأرقام',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 0,
              'P' => 2,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'معرفة ماذا تخبرنا هذه الأرقام عن موضوع معين',
            'weights' => 
            array (
              'A' => 3,
              'T' => 2,
              'C' => 0,
              'P' => 2,
              'Com' => 1,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'استخدام برنامج يساعدك على تحليلها واستخراج نتيجة',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 1,
              'P' => 2,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'التأكد من أن كل رقم مسجل بشكل صحيح',
            'weights' => 
            array (
              'A' => 2,
              'T' => 1,
              'C' => 0,
              'P' => 2,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      2 => 
      array (
        'number' => 3,
        'text' => 'تجربة علمية - عملت تجربة وظهرت نتيجة غير متوقعة. ماذا تفعل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أبحث عن السبب الذي أدى لهذه النتيجة',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 1,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أعيد التجربة وأغير بعض الأشياء لأرى ماذا سيحدث',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 2,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أقارن النتيجة بنتائج أخرى وأبحث عن نمط',
            'weights' => 
            array (
              'A' => 3,
              'T' => 2,
              'C' => 1,
              'P' => 2,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أتأكد أولًا أن القياسات والتفاصيل صحيحة',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 0,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      3 => 
      array (
        'number' => 4,
        'text' => 'ظاهرة غريبة - لاحظت شيئًا يحدث بشكل متكرر في الطبيعة. ما أكثر شيء يدفعك لمعرفة المزيد؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'معرفة القانون أو القاعدة التي تفسره',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 1,
              'P' => 2,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'معرفة المواد أو الأشياء التي تسبب حدوثه',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 1,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'معرفة كيف يؤثر على الكائنات الحية',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 1,
              'P' => 2,
              'Com' => 1,
              'L' => 0,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'جمع بيانات عنه ومقارنة حدوثه في أوقات مختلفة',
            'weights' => 
            array (
              'A' => 3,
              'T' => 2,
              'C' => 0,
              'P' => 2,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      4 => 
      array (
        'number' => 5,
        'text' => 'شيء لا يعمل كما يجب - في تجربة علمية، الجهاز يعطي نتائج مختلفة كل مرة. ماذا تفضل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'فحص الجهاز والقياسات بالتفصيل',
            'weights' => 
            array (
              'A' => 3,
              'T' => 2,
              'C' => 0,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'دراسة النتائج لمعرفة هل هناك نمط معين',
            'weights' => 
            array (
              'A' => 3,
              'T' => 2,
              'C' => 0,
              'P' => 2,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'تغيير طريقة التجربة ومعرفة ماذا يحدث',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 2,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'البحث عن السبب العلمي الذي يفسر الاختلاف',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 1,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      5 => 
      array (
        'number' => 6,
        'text' => 'دراسة جسم الإنسان - لو كنت تدرس جسم الإنسان، أي شيء يثير اهتمامك أكثر؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'معرفة كيف تعمل أجزاؤه معًا',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 2,
              'P' => 2,
              'Com' => 1,
              'L' => 0,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'معرفة التفاعلات والمواد التي تحدث داخله',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 1,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 3,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'تحليل عينة لمعرفة ماذا يحدث داخل الجسم',
            'weights' => 
            array (
              'A' => 3,
              'T' => 2,
              'C' => 1,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 3,
              'Pr' => 3,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'معرفة كيف يمكن استخدام هذه المعرفة لتطوير شيء مفيد',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 2,
              'P' => 3,
              'Com' => 1,
              'L' => 1,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
        ),
      ),
      6 => 
      array (
        'number' => 7,
        'text' => 'نبات يتغير - لاحظت أن نباتًا ينمو بشكل مختلف عن النباتات الأخرى. ماذا تفضل أن تعرف؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'ما الذي يحدث داخل النبات',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 2,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'كيف تؤثر المواد والظروف على نموه',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 1,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 3,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'كيف يمكن استخدام هذه الملاحظة لتحسين الزراعة',
            'weights' => 
            array (
              'A' => 2,
              'T' => 2,
              'C' => 2,
              'P' => 3,
              'Com' => 1,
              'L' => 1,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'جمع بيانات عن نموه ومقارنتها',
            'weights' => 
            array (
              'A' => 3,
              'T' => 2,
              'C' => 1,
              'P' => 2,
              'Com' => 0,
              'L' => 0,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      7 => 
      array (
        'number' => 8,
        'text' => 'مشروع لتحسين شيء - لو أردت تنفيذ مشروع علمي يساعد في حل مشكلة حقيقية، ماذا تفضل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'دراسة سبب المشكلة بشكل عميق',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 1,
              'P' => 2,
              'Com' => 1,
              'L' => 0,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'تصميم تجربة للوصول إلى حل',
            'weights' => 
            array (
              'A' => 3,
              'T' => 2,
              'C' => 2,
              'P' => 3,
              'Com' => 0,
              'L' => 1,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'جمع بيانات كثيرة وتحليلها',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 1,
              'P' => 2,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'تطوير طريقة أو منتج يمكن استخدامه فعليًا',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 2,
              'P' => 3,
              'Com' => 1,
              'L' => 1,
              'H' => 2,
              'Pr' => 2,
            ),
          ),
        ),
      ),
      8 => 
      array (
        'number' => 9,
        'text' => 'مواد مختلفة - أمامك عدة مواد ولا تعرف كيف ستتفاعل مع بعضها. ماذا تفضل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'تجربة خلطها ومراقبة التغير',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 2,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'معرفة سبب حدوث التفاعل',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 1,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'قياس النتائج بدقة ومقارنتها',
            'weights' => 
            array (
              'A' => 3,
              'T' => 2,
              'C' => 0,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'البحث عن استخدام مفيد للنتيجة',
            'weights' => 
            array (
              'A' => 2,
              'T' => 2,
              'C' => 2,
              'P' => 3,
              'Com' => 1,
              'L' => 1,
              'H' => 1,
              'Pr' => 2,
            ),
          ),
        ),
      ),
      9 => 
      array (
        'number' => 10,
        'text' => 'مشكلة في البيئة - لو لاحظت تغيرًا في مياه أو تربة منطقة ما، ماذا تريد أن تعرف؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'ما سبب التغير؟',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 1,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 2,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'كيف يؤثر على البيئة والكائنات الموجودة فيها؟',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 1,
              'P' => 3,
              'Com' => 1,
              'L' => 0,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أين يحدث التغير بالضبط وما المناطق الأكثر تأثرًا؟',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 1,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'ما الحل الذي يمكن تطبيقه لتقليل المشكلة؟',
            'weights' => 
            array (
              'A' => 3,
              'T' => 2,
              'C' => 2,
              'P' => 3,
              'Com' => 1,
              'L' => 1,
              'H' => 3,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      10 => 
      array (
        'number' => 11,
        'text' => 'خريطة - أمامك خريطة لمنطقة كبيرة وبها معلومات كثيرة. ماذا يجذبك؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'معرفة كيف تتوزع الأشياء في المنطقة',
            'weights' => 
            array (
              'A' => 3,
              'T' => 2,
              'C' => 1,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'البحث عن علاقة بين المكان والمعلومات الموجودة فيه',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 1,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'دراسة طبيعة المنطقة وما يحدث فيها',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 2,
              'P' => 3,
              'Com' => 1,
              'L' => 0,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'استخدام الخريطة لاتخاذ قرار حول مشكلة معينة',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 1,
              'P' => 3,
              'Com' => 1,
              'L' => 1,
              'H' => 2,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      11 => 
      array (
        'number' => 12,
        'text' => 'بيانات عن الطلاب - لديك استبيان أجاب عنه 500 طالب. ماذا تفعل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أبحث عن أكثر الإجابات تكرارًا',
            'weights' => 
            array (
              'A' => 3,
              'T' => 2,
              'C' => 0,
              'P' => 2,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أحاول معرفة سبب اختلاف الإجابات',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 1,
              'P' => 2,
              'Com' => 1,
              'L' => 0,
              'H' => 1,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أستخدم أداة لتحليل البيانات واستخراج نتائج',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 1,
              'P' => 2,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أتأكد أن البيانات كاملة ولا يوجد فيها أخطاء',
            'weights' => 
            array (
              'A' => 2,
              'T' => 1,
              'C' => 0,
              'P' => 2,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      12 => 
      array (
        'number' => 13,
        'text' => 'مسألة رياضية - لو أعطاك شخص مسألة رياضية طويلة، ما الجزء الذي تستمتع به؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'اكتشاف الطريقة المختصرة للحل',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 2,
              'P' => 1,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'فهم لماذا تعمل طريقة الحل',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 1,
              'P' => 1,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'تطبيقها على مشكلة من الحياة الواقعية',
            'weights' => 
            array (
              'A' => 3,
              'T' => 2,
              'C' => 1,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 2,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'التأكد من أن كل خطوة صحيحة',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 0,
              'P' => 1,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      13 => 
      array (
        'number' => 14,
        'text' => 'توقع نتيجة - لديك معلومات عن شيء يحدث مع الوقت. ماذا تفضل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'اكتشاف النمط الموجود في المعلومات',
            'weights' => 
            array (
              'A' => 3,
              'T' => 2,
              'C' => 0,
              'P' => 2,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'استخدام المعلومات للتنبؤ بما سيحدث لاحقًا',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 1,
              'P' => 2,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'معرفة السبب العلمي وراء التغير',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 1,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'مقارنة النتائج مع أكثر من حالة',
            'weights' => 
            array (
              'A' => 3,
              'T' => 2,
              'C' => 0,
              'P' => 2,
              'Com' => 1,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      14 => 
      array (
        'number' => 15,
        'text' => 'تجربة في المختبر - أي جزء من تجربة مخبرية يجذبك أكثر؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'تجهيز التجربة وتنفيذها بدقة',
            'weights' => 
            array (
              'A' => 3,
              'T' => 2,
              'C' => 1,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'فهم سبب التغير الذي حدث',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 1,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'تحليل العينة ومعرفة ماذا تحتوي',
            'weights' => 
            array (
              'A' => 3,
              'T' => 2,
              'C' => 1,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 3,
              'Pr' => 3,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'التفكير في استخدام النتيجة لصناعة شيء جديد',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 2,
              'P' => 3,
              'Com' => 1,
              'L' => 1,
              'H' => 2,
              'Pr' => 2,
            ),
          ),
        ),
      ),
      15 => 
      array (
        'number' => 16,
        'text' => 'كائن حي - لو وجدت كائنًا حيًا لم تدرسه من قبل، ماذا يثير فضولك؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'كيف يعيش ويتغذى ويتكاثر',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 2,
              'P' => 3,
              'Com' => 1,
              'L' => 0,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'ما المواد والتفاعلات التي تحدث داخله',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 1,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 3,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'كيف يمكن الاستفادة منه في شيء مفيد',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 2,
              'P' => 3,
              'Com' => 1,
              'L' => 1,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'كيف تختلف صفاته عن كائنات أخرى',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 1,
              'P' => 2,
              'Com' => 1,
              'L' => 0,
              'H' => 2,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      16 => 
      array (
        'number' => 17,
        'text' => 'نتائج متناقضة - درست موضوعًا ووجدت أن النتائج تختلف من مجموعة لأخرى. ماذا تفعل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أبحث عن سبب الاختلاف',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 1,
              'P' => 2,
              'Com' => 1,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أحلل البيانات لأرى العلاقة بين المتغيرات',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 1,
              'P' => 2,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أعيد التجربة بطريقة مختلفة',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 2,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أراجع القياسات والتفاصيل واحدة واحدة',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 0,
              'P' => 2,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      17 => 
      array (
        'number' => 18,
        'text' => 'مشكلة في منطقة - هناك مشكلة تحدث في مناطق معينة فقط. ماذا تفضل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'رسم الأماكن التي تظهر فيها المشكلة',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 1,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'معرفة ما الذي يميز هذه المناطق عن غيرها',
            'weights' => 
            array (
              'A' => 3,
              'T' => 2,
              'C' => 1,
              'P' => 3,
              'Com' => 1,
              'L' => 0,
              'H' => 2,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'دراسة السبب البيئي للمشكلة',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 1,
              'P' => 3,
              'Com' => 1,
              'L' => 0,
              'H' => 3,
              'Pr' => 3,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'جمع البيانات عن المناطق ومقارنتها',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 1,
              'P' => 2,
              'Com' => 0,
              'L' => 0,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      18 => 
      array (
        'number' => 19,
        'text' => 'مشروع طويل - لو كان لديك مشروع علمي يستمر عدة أشهر، ما أكثر شيء تستمتع به؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'إجراء التجارب ومتابعة النتائج',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 2,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'جمع البيانات وتحليلها مع الوقت',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 1,
              'P' => 2,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'تطوير فكرة أو تطبيق بناءً على النتائج',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 2,
              'P' => 3,
              'Com' => 1,
              'L' => 1,
              'H' => 2,
              'Pr' => 2,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'دراسة الموضوع وفهمه بعمق',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 1,
              'P' => 2,
              'Com' => 1,
              'L' => 0,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      19 => 
      array (
        'number' => 20,
        'text' => 'جسم يتحرك - شاهدت جسمًا يتحرك بطريقة غريبة. ماذا تريد أن تعرف؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'ما القانون الذي يفسر حركته',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 1,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'ما القوى أو العوامل التي أثرت عليه',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 1,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'جمع قياسات للحركة ومقارنتها',
            'weights' => 
            array (
              'A' => 3,
              'T' => 2,
              'C' => 0,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'بناء تجربة لتجربة الحركة مرة أخرى',
            'weights' => 
            array (
              'A' => 3,
              'T' => 2,
              'C' => 2,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      20 => 
      array (
        'number' => 21,
        'text' => 'نظام جديد - لديك نظام جديد وتريد معرفة هل يعمل جيدًا. ماذا تفعل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أضع طريقة دقيقة لاختبار النتائج',
            'weights' => 
            array (
              'A' => 3,
              'T' => 2,
              'C' => 0,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أجمع بيانات من استخدامه وأحللها',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 1,
              'P' => 2,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أبحث عن سبب أي مشكلة تظهر',
            'weights' => 
            array (
              'A' => 3,
              'T' => 2,
              'C' => 1,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أطور النظام بناءً على النتائج',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 2,
              'P' => 3,
              'Com' => 1,
              'L' => 1,
              'H' => 1,
              'Pr' => 2,
            ),
          ),
        ),
      ),
      21 => 
      array (
        'number' => 22,
        'text' => 'مشكلة في المياه - لو كان هناك تغير في جودة مياه منطقة، ما الذي يهمك أكثر؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'معرفة المواد الموجودة في الماء',
            'weights' => 
            array (
              'A' => 3,
              'T' => 2,
              'C' => 1,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'معرفة تأثير المياه على الكائنات والبيئة',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 1,
              'P' => 3,
              'Com' => 1,
              'L' => 0,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'تحديد الأماكن التي تعاني من المشكلة',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 1,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'تصميم حل يقلل المشكلة',
            'weights' => 
            array (
              'A' => 3,
              'T' => 2,
              'C' => 2,
              'P' => 3,
              'Com' => 1,
              'L' => 1,
              'H' => 3,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      22 => 
      array (
        'number' => 23,
        'text' => 'معلومات كثيرة - أعطاك أحدهم كمية كبيرة من المعلومات وطلب منك الوصول إلى نتيجة. ماذا تفضل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'ترتيب المعلومات واكتشاف العلاقات بينها',
            'weights' => 
            array (
              'A' => 3,
              'T' => 2,
              'C' => 1,
              'P' => 2,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'استخدام الحاسوب لتحليلها',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 1,
              'P' => 2,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'البحث عن القاعدة التي تربط المعلومات',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 1,
              'P' => 1,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'فحص المعلومات والتأكد من صحتها أولًا',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 0,
              'P' => 2,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      23 => 
      array (
        'number' => 24,
        'text' => 'اكتشاف جديد - لو اكتشفت شيئًا جديدًا أثناء تجربة، ماذا تفعل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أحاول معرفة السبب العلمي له',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 2,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أعيد التجربة للتأكد من النتيجة',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 1,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أجمع بيانات أكثر وأقارنها',
            'weights' => 
            array (
              'A' => 3,
              'T' => 2,
              'C' => 1,
              'P' => 2,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أفكر كيف يمكن الاستفادة من الاكتشاف',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 2,
              'P' => 3,
              'Com' => 1,
              'L' => 1,
              'H' => 2,
              'Pr' => 2,
            ),
          ),
        ),
      ),
      24 => 
      array (
        'number' => 25,
        'text' => 'مشكلة تحتاج حلًا - هناك مشكلة بيئية كبيرة وتحتاج إلى حل. ما الدور الذي يجذبك؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'دراسة أسباب المشكلة',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 1,
              'P' => 3,
              'Com' => 1,
              'L' => 0,
              'H' => 3,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'تحليل البيانات لمعرفة أين ومتى تحدث',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 1,
              'P' => 2,
              'Com' => 0,
              'L' => 0,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'تصميم حل يمكن تطبيقه على أرض الواقع',
            'weights' => 
            array (
              'A' => 3,
              'T' => 2,
              'C' => 2,
              'P' => 3,
              'Com' => 1,
              'L' => 1,
              'H' => 3,
              'Pr' => 3,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'دراسة تأثير المشكلة على الكائنات والبيئة',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 1,
              'P' => 3,
              'Com' => 1,
              'L' => 0,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
        ),
      ),
      25 => 
      array (
        'number' => 26,
        'text' => 'أداة جديدة - تعلمت استخدام أداة جديدة لتحليل المعلومات. ماذا تفضل أن تفعل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أجربها على بيانات حقيقية',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 2,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 2,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أفهم كيف تعمل من الداخل',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 1,
              'P' => 2,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أستخدمها لاكتشاف أنماط في البيانات',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 1,
              'P' => 2,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أبحث عن طريقة أستفيد بها منها في مشروع',
            'weights' => 
            array (
              'A' => 2,
              'T' => 3,
              'C' => 2,
              'P' => 3,
              'Com' => 1,
              'L' => 1,
              'H' => 1,
              'Pr' => 2,
            ),
          ),
        ),
      ),
      26 => 
      array (
        'number' => 27,
        'text' => 'مقارنة مجموعتين - لديك مجموعتان من النتائج. ما أكثر شيء يهمك؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'معرفة الفرق بينهما بالأرقام',
            'weights' => 
            array (
              'A' => 3,
              'T' => 2,
              'C' => 0,
              'P' => 2,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'معرفة سبب اختلافهما',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 1,
              'P' => 2,
              'Com' => 1,
              'L' => 0,
              'H' => 1,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'معرفة هل الفرق حقيقي أم مجرد اختلاف عشوائي',
            'weights' => 
            array (
              'A' => 3,
              'T' => 2,
              'C' => 0,
              'P' => 2,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'معرفة ماذا تعني النتيجة في الواقع',
            'weights' => 
            array (
              'A' => 3,
              'T' => 2,
              'C' => 1,
              'P' => 3,
              'Com' => 1,
              'L' => 1,
              'H' => 1,
              'Pr' => 2,
            ),
          ),
        ),
      ),
      27 => 
      array (
        'number' => 28,
        'text' => 'مشروع يجمع أكثر من مجال - لو كان عندك مشروع يجمع العلم والتقنية، ماذا تفضل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'تحليل البيانات واستخراج نتيجة',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 1,
              'P' => 2,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'إجراء تجربة علمية وجمع نتائجها',
            'weights' => 
            array (
              'A' => 3,
              'T' => 2,
              'C' => 2,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'استخدام المعرفة العلمية لصناعة أو تطوير شيء',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 2,
              'P' => 3,
              'Com' => 1,
              'L' => 1,
              'H' => 2,
              'Pr' => 2,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'دراسة ظاهرة وفهم القوانين التي تحكمها',
            'weights' => 
            array (
              'A' => 3,
              'T' => 2,
              'C' => 1,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      28 => 
      array (
        'number' => 29,
        'text' => 'النتيجة غير واضحة - أجريت دراسة لكن النتيجة غير واضحة. ماذا تفعل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أراجع خطوات الدراسة وأبحث عن الخطأ',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 0,
              'P' => 2,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أجمع معلومات إضافية',
            'weights' => 
            array (
              'A' => 3,
              'T' => 2,
              'C' => 1,
              'P' => 2,
              'Com' => 0,
              'L' => 0,
              'H' => 1,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أعيد التجربة أو الدراسة بطريقة أخرى',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 2,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أستخدم البيانات لمحاولة اكتشاف تفسير',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 1,
              'P' => 2,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      29 => 
      array (
        'number' => 30,
        'text' => 'مشروع التخرج - تخيل أنك أنهيت مشروعًا علميًا كبيرًا. أي نتيجة ستجعلك أكثر فخرًا؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'اكتشاف قاعدة أو تفسير جديد لشيء لم يكن واضحًا',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 2,
              'P' => 2,
              'Com' => 1,
              'L' => 0,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'الوصول إلى نتيجة قوية بعد تحليل كمية كبيرة من البيانات',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 1,
              'P' => 2,
              'Com' => 1,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'تطوير فكرة أو تطبيق يمكن استخدامه فعليًا',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 3,
              'P' => 3,
              'Com' => 1,
              'L' => 1,
              'H' => 2,
              'Pr' => 2,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'الوصول إلى نتيجة دقيقة بعد تجارب وفحوصات كثيرة',
            'weights' => 
            array (
              'A' => 3,
              'T' => 2,
              'C' => 1,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
        ),
      ),
    ),
  ),
  'F9' => 
  array (
    'family_code' => 'F9',
    'name' => 'الطب والعلوم الصحية والرعاية',
    'questions' => 
    array (
      0 => 
      array (
        'number' => 1,
        'text' => 'أثناء تنفيذ مشروع مدرسي، ظهرت نتيجة غير متوقعة. ماذا تفعل أولًا؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أراجع المعلومات والخطوات واحدة واحدة لأعرف أين حدث الخطأ',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 0,
              'P' => 1,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أجرّب طريقة عملية مختلفة لمعرفة إذا كانت النتيجة ستتغير',
            'weights' => 
            array (
              'A' => 1,
              'T' => 1,
              'C' => 1,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 1,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أسأل الأشخاص المشاركين عن ملاحظاتهم وما لاحظوه',
            'weights' => 
            array (
              'A' => 1,
              'T' => 0,
              'C' => 0,
              'P' => 1,
              'Com' => 3,
              'L' => 1,
              'H' => 2,
              'Pr' => 0,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أبحث عن طريقة جديدة تمامًا لتنفيذ المشروع',
            'weights' => 
            array (
              'A' => 1,
              'T' => 1,
              'C' => 3,
              'P' => 2,
              'Com' => 1,
              'L' => 1,
              'H' => 0,
              'Pr' => 0,
            ),
          ),
        ),
      ),
      1 => 
      array (
        'number' => 2,
        'text' => 'شخص يواجه صعوبة في تحريك إحدى يديه. إذا كنت ضمن فريق يساعده، أي مهمة تبدو لك الأنسب؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'متابعة التمارين والحركات معه خطوة بخطوة',
            'weights' => 
            array (
              'A' => 1,
              'T' => 0,
              'C' => 0,
              'P' => 3,
              'Com' => 3,
              'L' => 1,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'التفكير في أسباب المشكلة وربط المعلومات ببعضها',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 0,
              'P' => 1,
              'Com' => 1,
              'L' => 1,
              'H' => 2,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'مساعدته على أداء الأنشطة اليومية بطريقة أسهل',
            'weights' => 
            array (
              'A' => 1,
              'T' => 0,
              'C' => 2,
              'P' => 3,
              'Com' => 3,
              'L' => 1,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'تسجيل تفاصيل حالته والتأكد من دقة المعلومات',
            'weights' => 
            array (
              'A' => 2,
              'T' => 1,
              'C' => 0,
              'P' => 2,
              'Com' => 1,
              'L' => 0,
              'H' => 2,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      2 => 
      array (
        'number' => 3,
        'text' => 'لديك عدة معلومات عن حالة شخص، لكنها لا تعطي صورة واضحة. ماذا تفضل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أربط المعلومات وأبحث عن التفسير الأقرب',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 0,
              'P' => 1,
              'Com' => 1,
              'L' => 1,
              'H' => 2,
              'Pr' => 2,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أجمع معلومات إضافية من الشخص نفسه',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 0,
              'P' => 1,
              'Com' => 3,
              'L' => 1,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أبحث عن نتائج أو قياسات إضافية قبل اتخاذ القرار',
            'weights' => 
            array (
              'A' => 3,
              'T' => 2,
              'C' => 0,
              'P' => 2,
              'Com' => 0,
              'L' => 1,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أركز على مساعدة الشخص في التعامل مع المشكلة الحالية',
            'weights' => 
            array (
              'A' => 1,
              'T' => 0,
              'C' => 0,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
        ),
      ),
      3 => 
      array (
        'number' => 4,
        'text' => 'في مشروع عملي، طُلب منك التعامل مع جهاز يحتوي على عدة قراءات. ماذا تفضل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'فهم معنى كل قراءة وربطها بالنتيجة النهائية',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 0,
              'P' => 2,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'تشغيل الجهاز ومتابعة استخدامه عمليًا',
            'weights' => 
            array (
              'A' => 1,
              'T' => 3,
              'C' => 0,
              'P' => 3,
              'Com' => 0,
              'L' => 1,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'شرح النتائج لشخص آخر بطريقة بسيطة',
            'weights' => 
            array (
              'A' => 2,
              'T' => 1,
              'C' => 0,
              'P' => 1,
              'Com' => 3,
              'L' => 1,
              'H' => 2,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'التأكد من أن كل خطوة تمت بالشكل الصحيح',
            'weights' => 
            array (
              'A' => 2,
              'T' => 2,
              'C' => 0,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      4 => 
      array (
        'number' => 5,
        'text' => 'أثناء عمل جماعي، شخص يحتاج إلى مساعدة مستمرة. ماذا تميل أن تفعل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أبقى معه وأتابع احتياجاته خطوة بخطوة',
            'weights' => 
            array (
              'A' => 1,
              'T' => 0,
              'C' => 0,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أساعد الفريق في تحديد أفضل طريقة لحل المشكلة',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 1,
              'P' => 2,
              'Com' => 1,
              'L' => 3,
              'H' => 1,
              'Pr' => 1,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أبحث عن طريقة تجعله أكثر اعتمادًا على نفسه',
            'weights' => 
            array (
              'A' => 1,
              'T' => 0,
              'C' => 2,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أنظم المعلومات المتعلقة بحالته وأتأكد من عدم وجود أخطاء',
            'weights' => 
            array (
              'A' => 2,
              'T' => 1,
              'C' => 0,
              'P' => 2,
              'Com' => 1,
              'L' => 1,
              'H' => 2,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      5 => 
      array (
        'number' => 6,
        'text' => 'في تجربة، لديك عينة تحتاج إلى فحص دقيق. أي جزء يجذبك أكثر؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'تنفيذ الفحص بدقة وتسجيل النتيجة',
            'weights' => 
            array (
              'A' => 3,
              'T' => 2,
              'C' => 0,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 2,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'التفكير في معنى النتيجة ومقارنتها بالمعلومات الأخرى',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 0,
              'P' => 2,
              'Com' => 0,
              'L' => 1,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'شرح النتيجة للشخص المعني',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 0,
              'P' => 1,
              'Com' => 3,
              'L' => 1,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'استخدام جهاز أو أداة للوصول إلى النتيجة',
            'weights' => 
            array (
              'A' => 2,
              'T' => 3,
              'C' => 0,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      6 => 
      array (
        'number' => 7,
        'text' => 'إذا كان أمامك شخص يحتاج إلى متابعة يومية، أي نوع من العمل تفضله؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'متابعة حالته وتقديم المساعدة المباشرة',
            'weights' => 
            array (
              'A' => 1,
              'T' => 0,
              'C' => 0,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'تنفيذ برنامج يساعده على استعادة الحركة',
            'weights' => 
            array (
              'A' => 1,
              'T' => 1,
              'C' => 0,
              'P' => 3,
              'Com' => 3,
              'L' => 1,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'متابعة قدرته على أداء نشاطاته اليومية',
            'weights' => 
            array (
              'A' => 1,
              'T' => 0,
              'C' => 2,
              'P' => 3,
              'Com' => 3,
              'L' => 1,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'تحليل المعلومات لتحديد ما يحتاجه بشكل أدق',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 0,
              'P' => 2,
              'Com' => 1,
              'L' => 1,
              'H' => 2,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      7 => 
      array (
        'number' => 8,
        'text' => 'طُلب منك إعداد خطة غذائية لشخص لديه مشكلة صحية. ماذا تفضل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'بناء خطة تناسب حالته ومشكلته بالتحديد',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'التركيز على العادات اليومية التي تساعد على حياة صحية',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 2,
              'P' => 2,
              'Com' => 3,
              'L' => 1,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'دراسة المعلومات الصحية أولًا قبل وضع الخطة',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 0,
              'P' => 2,
              'Com' => 1,
              'L' => 1,
              'H' => 2,
              'Pr' => 3,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'شرح الخطة للشخص والتأكد من قدرته على اتباعها',
            'weights' => 
            array (
              'A' => 1,
              'T' => 0,
              'C' => 0,
              'P' => 2,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
        ),
      ),
      8 => 
      array (
        'number' => 9,
        'text' => 'لديك صورتان لجزء من جسم شخص، ويُطلب منك ملاحظة الفرق بينهما.',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أبحث عن التفاصيل الصغيرة والاختلافات في الصور',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 0,
              'P' => 2,
              'Com' => 0,
              'L' => 0,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أفكر في معنى الاختلاف وربطه بباقي المعلومات',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 0,
              'P' => 2,
              'Com' => 1,
              'L' => 1,
              'H' => 2,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أشرح للشخص ما تم ملاحظته بطريقة مفهومة',
            'weights' => 
            array (
              'A' => 2,
              'T' => 1,
              'C' => 0,
              'P' => 1,
              'Com' => 3,
              'L' => 1,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أركز على كيفية استخدام الجهاز الذي أنتج الصور',
            'weights' => 
            array (
              'A' => 2,
              'T' => 3,
              'C' => 0,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      9 => 
      array (
        'number' => 10,
        'text' => 'أثناء إجراء مهم، ظهرت عدة تغيّرات في حالة شخص خلال وقت قصير. ماذا تفضل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'متابعة التغيّرات بسرعة واتخاذ التصرف المناسب',
            'weights' => 
            array (
              'A' => 3,
              'T' => 2,
              'C' => 0,
              'P' => 3,
              'Com' => 1,
              'L' => 3,
              'H' => 3,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'متابعة الشخص ومساعدته بشكل مباشر',
            'weights' => 
            array (
              'A' => 1,
              'T' => 0,
              'C' => 0,
              'P' => 3,
              'Com' => 3,
              'L' => 3,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'التركيز على تجهيز المكان والأدوات المطلوبة',
            'weights' => 
            array (
              'A' => 1,
              'T' => 2,
              'C' => 0,
              'P' => 3,
              'Com' => 1,
              'L' => 2,
              'H' => 2,
              'Pr' => 3,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'دراسة المعلومات لمعرفة سبب التغير',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 0,
              'P' => 2,
              'Com' => 1,
              'L' => 1,
              'H' => 2,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      10 => 
      array (
        'number' => 11,
        'text' => 'في مكان عمل، طُلب منك تجهيز الأدوات قبل بدء إجراء معين.',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أتأكد من وجود كل أداة وترتيبها بشكل صحيح',
            'weights' => 
            array (
              'A' => 1,
              'T' => 2,
              'C' => 0,
              'P' => 3,
              'Com' => 0,
              'L' => 1,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أتابع حالة الشخص أثناء الإجراء',
            'weights' => 
            array (
              'A' => 3,
              'T' => 2,
              'C' => 0,
              'P' => 3,
              'Com' => 2,
              'L' => 3,
              'H' => 3,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أتأكد من تنفيذ الإجراء وفق الخطة المحددة',
            'weights' => 
            array (
              'A' => 2,
              'T' => 1,
              'C' => 0,
              'P' => 3,
              'Com' => 1,
              'L' => 2,
              'H' => 2,
              'Pr' => 3,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أتواصل مع الفريق للتأكد أن الجميع يعرف دوره',
            'weights' => 
            array (
              'A' => 1,
              'T' => 1,
              'C' => 0,
              'P' => 2,
              'Com' => 3,
              'L' => 3,
              'H' => 2,
              'Pr' => 1,
            ),
          ),
        ),
      ),
      11 => 
      array (
        'number' => 12,
        'text' => 'أحد الأشخاص يواجه صعوبة في الكلام والتعبير عن نفسه.',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أتدرب معه على طرق تساعده على التعبير بشكل أفضل',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 3,
              'L' => 1,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أساعده على ممارسة أنشطة حياته اليومية رغم الصعوبة',
            'weights' => 
            array (
              'A' => 1,
              'T' => 0,
              'C' => 2,
              'P' => 3,
              'Com' => 3,
              'L' => 1,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أركز على مساعدته في الاندماج والتواصل مع الآخرين',
            'weights' => 
            array (
              'A' => 1,
              'T' => 0,
              'C' => 2,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أحاول تحليل المعلومات لمعرفة طبيعة المشكلة',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 0,
              'P' => 2,
              'Com' => 2,
              'L' => 1,
              'H' => 2,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      12 => 
      array (
        'number' => 13,
        'text' => 'شخص تعافى جزئيًا لكنه ما زال يجد صعوبة في الاعتماد على نفسه. ماذا تفضل أن تساعده فيه؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'تحسين قدرته على أداء مهامه اليومية',
            'weights' => 
            array (
              'A' => 1,
              'T' => 0,
              'C' => 2,
              'P' => 3,
              'Com' => 3,
              'L' => 1,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'مساعدته على العودة للمشاركة في المجتمع',
            'weights' => 
            array (
              'A' => 1,
              'T' => 0,
              'C' => 2,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'مساعدته على تحسين حركته الجسدية',
            'weights' => 
            array (
              'A' => 1,
              'T' => 1,
              'C' => 1,
              'P' => 3,
              'Com' => 3,
              'L' => 1,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'متابعة حالته الصحية العامة',
            'weights' => 
            array (
              'A' => 2,
              'T' => 1,
              'C' => 0,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
        ),
      ),
      13 => 
      array (
        'number' => 14,
        'text' => 'أثناء مشروع، طُلب منك اختيار أفضل حل لمشكلة معقدة.',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أجمع المعلومات وأقارن الاحتمالات قبل القرار',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 0,
              'P' => 1,
              'Com' => 1,
              'L' => 2,
              'H' => 1,
              'Pr' => 2,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أختار الحل وأتحمل مسؤولية تنفيذه',
            'weights' => 
            array (
              'A' => 2,
              'T' => 1,
              'C' => 1,
              'P' => 2,
              'Com' => 1,
              'L' => 3,
              'H' => 2,
              'Pr' => 1,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أركز على ما يحتاجه الشخص المتأثر بالمشكلة',
            'weights' => 
            array (
              'A' => 1,
              'T' => 0,
              'C' => 1,
              'P' => 2,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أتأكد من التفاصيل قبل تنفيذ الحل',
            'weights' => 
            array (
              'A' => 2,
              'T' => 1,
              'C' => 0,
              'P' => 2,
              'Com' => 0,
              'L' => 1,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      14 => 
      array (
        'number' => 15,
        'text' => 'لديك نتيجة فحص تبدو مختلفة عن المتوقع.',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أعيد التحقق من الخطوات والقياسات',
            'weights' => 
            array (
              'A' => 3,
              'T' => 2,
              'C' => 0,
              'P' => 2,
              'Com' => 0,
              'L' => 0,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أبحث عن تفسير علمي للنتيجة',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 0,
              'P' => 2,
              'Com' => 0,
              'L' => 1,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أتحقق من الشخص والظروف المحيطة قبل تفسيرها',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 0,
              'P' => 2,
              'Com' => 3,
              'L' => 1,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أقارنها بنتائج أخرى للتأكد من الصورة الكاملة',
            'weights' => 
            array (
              'A' => 3,
              'T' => 2,
              'C' => 0,
              'P' => 2,
              'Com' => 0,
              'L' => 1,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      15 => 
      array (
        'number' => 16,
        'text' => 'لو كان عليك العمل لساعات طويلة على مهمة تحتاج تركيزًا شديدًا، ماذا تختار؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'تحليل معلومات ونتائج كثيرة',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 0,
              'P' => 1,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'التعامل مع شخص ومتابعته باستمرار',
            'weights' => 
            array (
              'A' => 1,
              'T' => 0,
              'C' => 0,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'استخدام جهاز وتنفيذ خطوات دقيقة',
            'weights' => 
            array (
              'A' => 2,
              'T' => 3,
              'C' => 0,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'تنفيذ نشاط عملي متكرر بدقة',
            'weights' => 
            array (
              'A' => 1,
              'T' => 1,
              'C' => 0,
              'P' => 3,
              'Com' => 0,
              'L' => 1,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      16 => 
      array (
        'number' => 17,
        'text' => 'في موقف طارئ، أمامك عدة مهام في نفس الوقت.',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أحدد الأولويات وأقرر ماذا يجب أن يحدث أولًا',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 0,
              'P' => 3,
              'Com' => 1,
              'L' => 3,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أنفذ المطلوب بسرعة وبتركيز',
            'weights' => 
            array (
              'A' => 2,
              'T' => 2,
              'C' => 0,
              'P' => 3,
              'Com' => 0,
              'L' => 2,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أركز على الشخص وأطمئن عليه وأساعده مباشرة',
            'weights' => 
            array (
              'A' => 1,
              'T' => 0,
              'C' => 0,
              'P' => 3,
              'Com' => 3,
              'L' => 3,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أتواصل مع أفراد الفريق وأوزع المهام',
            'weights' => 
            array (
              'A' => 1,
              'T' => 1,
              'C' => 0,
              'P' => 2,
              'Com' => 3,
              'L' => 3,
              'H' => 2,
              'Pr' => 1,
            ),
          ),
        ),
      ),
      17 => 
      array (
        'number' => 18,
        'text' => 'شخص يريد تغيير عاداته اليومية لتصبح أكثر صحة.',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أساعده على وضع عادات مناسبة لحياته اليومية',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 2,
              'P' => 2,
              'Com' => 3,
              'L' => 1,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أضع خطة غذائية مرتبطة بحالته الصحية',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أشرح له المعلومات بطريقة تشجعه على الاستمرار',
            'weights' => 
            array (
              'A' => 1,
              'T' => 0,
              'C' => 1,
              'P' => 2,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أدرس حالته ومعلوماته أولًا قبل تقديم الخطة',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 0,
              'P' => 2,
              'Com' => 1,
              'L' => 1,
              'H' => 2,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      18 => 
      array (
        'number' => 19,
        'text' => 'أمامك كمية كبيرة من المعلومات عن عدة أشخاص.',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أنظم المعلومات وأبحث عن الأنماط بينها',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 0,
              'P' => 1,
              'Com' => 0,
              'L' => 0,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أركز على فهم حالة كل شخص بشكل منفصل',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 0,
              'P' => 2,
              'Com' => 3,
              'L' => 1,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أتأكد أن كل معلومة مسجلة بشكل صحيح',
            'weights' => 
            array (
              'A' => 2,
              'T' => 1,
              'C' => 0,
              'P' => 1,
              'Com' => 0,
              'L' => 0,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أرتب الملفات بطريقة تسهل الوصول إليها لاحقًا',
            'weights' => 
            array (
              'A' => 1,
              'T' => 2,
              'C' => 0,
              'P' => 2,
              'Com' => 1,
              'L' => 1,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      19 => 
      array (
        'number' => 20,
        'text' => 'إذا كان عليك التعامل مع شخص لا يستطيع التعبير عن احتياجاته بسهولة، ماذا تفعل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أستخدم الحوار والأسئلة لفهم ما يحتاجه',
            'weights' => 
            array (
              'A' => 1,
              'T' => 0,
              'C' => 0,
              'P' => 2,
              'Com' => 3,
              'L' => 1,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'ألاحظ سلوكه وأبحث عن طرق أخرى لفهمه',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 3,
              'L' => 1,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أركز على مساعدته في أداء ما يحتاجه يوميًا',
            'weights' => 
            array (
              'A' => 1,
              'T' => 0,
              'C' => 2,
              'P' => 3,
              'Com' => 3,
              'L' => 1,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أبحث عن معلومات إضافية لفهم حالته',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 0,
              'P' => 2,
              'Com' => 2,
              'L' => 1,
              'H' => 2,
              'Pr' => 2,
            ),
          ),
        ),
      ),
      20 => 
      array (
        'number' => 21,
        'text' => 'أثناء فحص، لاحظت تفاصيل صغيرة جدًا قد تؤثر على النتيجة.',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أراجع كل التفاصيل قبل اعتماد النتيجة',
            'weights' => 
            array (
              'A' => 3,
              'T' => 2,
              'C' => 0,
              'P' => 2,
              'Com' => 0,
              'L' => 0,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أركز على معنى هذه التفاصيل وربطها بالحالة',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 0,
              'P' => 2,
              'Com' => 1,
              'L' => 1,
              'H' => 2,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أكرر الفحص للتأكد من النتيجة',
            'weights' => 
            array (
              'A' => 3,
              'T' => 2,
              'C' => 0,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أشرح للشخص سبب أهمية هذه التفاصيل',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 0,
              'P' => 1,
              'Com' => 3,
              'L' => 1,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
        ),
      ),
      21 => 
      array (
        'number' => 22,
        'text' => 'أي موقف يجعلك أكثر ارتياحًا؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'متابعة شخص والتعامل معه بشكل مباشر',
            'weights' => 
            array (
              'A' => 1,
              'T' => 0,
              'C' => 0,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'العمل خلف الكواليس مع عينات ونتائج',
            'weights' => 
            array (
              'A' => 3,
              'T' => 2,
              'C' => 0,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'استخدام أجهزة للحصول على معلومات عن حالة شخص',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 0,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'تجهيز الأدوات والمساعدة في إجراء عملي',
            'weights' => 
            array (
              'A' => 1,
              'T' => 2,
              'C' => 0,
              'P' => 3,
              'Com' => 1,
              'L' => 2,
              'H' => 2,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      22 => 
      array (
        'number' => 23,
        'text' => 'شخص يحتاج إلى برنامج يساعده على استعادة قدرته على الحركة.',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أضع تمارين مناسبة وأتابع تطوره',
            'weights' => 
            array (
              'A' => 2,
              'T' => 1,
              'C' => 0,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أساعده على استخدام جسمه في أنشطة الحياة اليومية',
            'weights' => 
            array (
              'A' => 1,
              'T' => 0,
              'C' => 2,
              'P' => 3,
              'Com' => 3,
              'L' => 1,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أتابع حالته العامة وأتأكد من احتياجاته',
            'weights' => 
            array (
              'A' => 2,
              'T' => 1,
              'C' => 0,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أدرس المعلومات الطبية المرتبطة بالمشكلة',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 0,
              'P' => 2,
              'Com' => 1,
              'L' => 1,
              'H' => 2,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      23 => 
      array (
        'number' => 24,
        'text' => 'في مشروع صحي، حدث خلاف بين أعضاء الفريق حول أفضل قرار.',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أراجع الأدلة والمعلومات قبل تحديد القرار',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 0,
              'P' => 1,
              'Com' => 1,
              'L' => 2,
              'H' => 1,
              'Pr' => 2,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أحاول الوصول إلى اتفاق بين أعضاء الفريق',
            'weights' => 
            array (
              'A' => 1,
              'T' => 0,
              'C' => 1,
              'P' => 1,
              'Com' => 3,
              'L' => 3,
              'H' => 2,
              'Pr' => 1,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أختار الحل الذي يخدم الشخص بشكل أفضل',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 1,
              'P' => 2,
              'Com' => 2,
              'L' => 3,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أتأكد أن القرار يمكن تنفيذه عمليًا',
            'weights' => 
            array (
              'A' => 2,
              'T' => 1,
              'C' => 0,
              'P' => 3,
              'Com' => 1,
              'L' => 2,
              'H' => 1,
              'Pr' => 2,
            ),
          ),
        ),
      ),
      24 => 
      array (
        'number' => 25,
        'text' => 'لو أعطيتك مجموعة صور وبيانات عن حالات مختلفة، ماذا تفضل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'البحث عن اختلافات وأنماط بين الحالات',
            'weights' => 
            array (
              'A' => 3,
              'T' => 2,
              'C' => 0,
              'P' => 2,
              'Com' => 0,
              'L' => 0,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'فهم الحالة كاملة وربط كل المعلومات معًا',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 0,
              'P' => 2,
              'Com' => 2,
              'L' => 2,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'تنظيم البيانات والتأكد من عدم وجود أخطاء',
            'weights' => 
            array (
              'A' => 2,
              'T' => 1,
              'C' => 0,
              'P' => 1,
              'Com' => 0,
              'L' => 0,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'استخدام الأدوات المناسبة للحصول على معلومات إضافية',
            'weights' => 
            array (
              'A' => 2,
              'T' => 3,
              'C' => 0,
              'P' => 3,
              'Com' => 0,
              'L' => 1,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      25 => 
      array (
        'number' => 26,
        'text' => 'في مكان صحي، هناك عدد كبير من المواعيد والملفات والبيانات.',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أرتب المواعيد وأتأكد من تسجيلها بشكل صحيح',
            'weights' => 
            array (
              'A' => 1,
              'T' => 2,
              'C' => 0,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 2,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أراجع الملفات وأتأكد من دقة البيانات',
            'weights' => 
            array (
              'A' => 2,
              'T' => 2,
              'C' => 0,
              'P' => 2,
              'Com' => 1,
              'L' => 1,
              'H' => 2,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أتواصل مع الأشخاص وأساعدهم في معرفة ما يحتاجونه',
            'weights' => 
            array (
              'A' => 1,
              'T' => 1,
              'C' => 0,
              'P' => 2,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أحاول اكتشاف أي مشكلة أو نقص في البيانات',
            'weights' => 
            array (
              'A' => 3,
              'T' => 2,
              'C' => 0,
              'P' => 1,
              'Com' => 1,
              'L' => 1,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      26 => 
      array (
        'number' => 27,
        'text' => 'أثناء العمل، احتاج أحد أفراد الفريق إلى شخص يتولى المسؤولية عن موقف صعب.',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أتخذ القرار وأحدد ما يجب أن يفعله الفريق',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 0,
              'P' => 3,
              'Com' => 2,
              'L' => 3,
              'H' => 2,
              'Pr' => 2,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أركز على تنفيذ المهمة المطلوبة بدقة',
            'weights' => 
            array (
              'A' => 1,
              'T' => 2,
              'C' => 0,
              'P' => 3,
              'Com' => 1,
              'L' => 1,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أتأكد أن الشخص المتأثر بالموقف يحصل على المساعدة',
            'weights' => 
            array (
              'A' => 1,
              'T' => 0,
              'C' => 0,
              'P' => 3,
              'Com' => 3,
              'L' => 3,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أجمع المعلومات أولًا قبل تحمل مسؤولية القرار',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 0,
              'P' => 1,
              'Com' => 1,
              'L' => 2,
              'H' => 1,
              'Pr' => 2,
            ),
          ),
        ),
      ),
      27 => 
      array (
        'number' => 28,
        'text' => 'طُلب منك اختيار مشروع صحي طويل يمتد لعدة أشهر. أي جزء تفضله؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'جمع المعلومات وتحليلها للوصول إلى نتيجة',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 0,
              'P' => 2,
              'Com' => 0,
              'L' => 1,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'العمل مع الأشخاص ومتابعة احتياجاتهم',
            'weights' => 
            array (
              'A' => 1,
              'T' => 0,
              'C' => 0,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'تنفيذ خطوات عملية واستخدام أدوات وأجهزة',
            'weights' => 
            array (
              'A' => 2,
              'T' => 3,
              'C' => 1,
              'P' => 3,
              'Com' => 0,
              'L' => 1,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'ابتكار طريقة جديدة لتحسين حياة الأشخاص',
            'weights' => 
            array (
              'A' => 2,
              'T' => 1,
              'C' => 3,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
        ),
      ),
      28 => 
      array (
        'number' => 29,
        'text' => 'في نهاية مشروع صحي، حصلت على نتيجة جيدة لكنك غير متأكد من دقتها.',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أعيد التحقق من القياسات والخطوات',
            'weights' => 
            array (
              'A' => 3,
              'T' => 2,
              'C' => 0,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أقارن النتيجة بمعلومات أخرى',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 0,
              'P' => 2,
              'Com' => 0,
              'L' => 1,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أطلب رأي شخص آخر وأناقش معه النتيجة',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 0,
              'P' => 1,
              'Com' => 3,
              'L' => 2,
              'H' => 2,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أركز على تأثير النتيجة على الشخص المستفيد',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 1,
              'P' => 2,
              'Com' => 2,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
        ),
      ),
      29 => 
      array (
        'number' => 30,
        'text' => 'تخيل أنك في نهاية يوم عمل طويل، أي نتيجة تجعلك تشعر أن يومك كان ناجحًا؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'وصلت إلى تفسير لمشكلة كانت غير واضحة',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 0,
              'P' => 2,
              'Com' => 1,
              'L' => 2,
              'H' => 1,
              'Pr' => 2,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'ساعدت شخصًا بشكل مباشر وشعرت أن حالته تحسنت',
            'weights' => 
            array (
              'A' => 1,
              'T' => 0,
              'C' => 0,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أنجزت مهمة دقيقة دون أخطاء',
            'weights' => 
            array (
              'A' => 2,
              'T' => 2,
              'C' => 0,
              'P' => 3,
              'Com' => 0,
              'L' => 1,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'وجدت طريقة جديدة جعلت حياة شخص أسهل',
            'weights' => 
            array (
              'A' => 2,
              'T' => 1,
              'C' => 3,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
        ),
      ),
    ),
  ),
  'F10' => 
  array (
    'family_code' => 'F10',
    'name' => 'التربية والتعليم والإرشاد',
    'questions' => 
    array (
      0 => 
      array (
        'number' => 1,
        'text' => 'في مشروع مدرسي، طلب منك المعلم شرح فكرة لطلاب أصغر منك. ماذا تفعل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أستخدم أمثلة بسيطة من حياتهم اليومية',
            'weights' => 
            array (
              'A' => 1,
              'T' => 0,
              'C' => 3,
              'P' => 3,
              'Com' => 3,
              'L' => 1,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أشرح الفكرة خطوة بخطوة وبترتيب واضح',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 2,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أبحث عن طريقة تجعل الطلاب يشاركون بأنفسهم',
            'weights' => 
            array (
              'A' => 1,
              'T' => 0,
              'C' => 3,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أركز على فهم الفكرة بشكل عميق قبل شرحها',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 0,
              'P' => 1,
              'Com' => 2,
              'L' => 1,
              'H' => 1,
              'Pr' => 2,
            ),
          ),
        ),
      ),
      1 => 
      array (
        'number' => 2,
        'text' => 'طفل في مجموعة النشاط لا يريد المشاركة. ماذا تميل أن تفعل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أحاول معرفة السبب وأتحدث معه بهدوء',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 1,
              'P' => 2,
              'Com' => 3,
              'L' => 1,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أغير النشاط إلى شيء أكثر جذبًا له',
            'weights' => 
            array (
              'A' => 1,
              'T' => 0,
              'C' => 3,
              'P' => 3,
              'Com' => 2,
              'L' => 1,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أعطيه وقتًا وأتابع تفاعله تدريجيًا',
            'weights' => 
            array (
              'A' => 1,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 2,
              'L' => 1,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أضع طريقة واضحة تساعده على المشاركة مع المجموعة',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 2,
              'L' => 2,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
        ),
      ),
      2 => 
      array (
        'number' => 3,
        'text' => 'لديك موضوع صعب وتريد أن تشرحه لزملائك.',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أقسمه إلى خطوات صغيرة ومترابطة',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 3,
              'L' => 1,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أستخدم قصة أو مثالًا لجعله أسهل',
            'weights' => 
            array (
              'A' => 1,
              'T' => 0,
              'C' => 3,
              'P' => 2,
              'Com' => 3,
              'L' => 1,
              'H' => 2,
              'Pr' => 1,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أطلب منهم تجربة الفكرة بأنفسهم',
            'weights' => 
            array (
              'A' => 2,
              'T' => 1,
              'C' => 2,
              'P' => 3,
              'Com' => 2,
              'L' => 1,
              'H' => 2,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أستخدم أسئلة لأعرف أين واجهوا الصعوبة',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 1,
              'P' => 2,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
        ),
      ),
      3 => 
      array (
        'number' => 4,
        'text' => 'عندما تواجه مسألة فيها أرقام كثيرة، ما الذي يجذبك أكثر؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'اكتشاف القاعدة التي تربط الأرقام ببعضها',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 0,
              'P' => 1,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'تطبيق الخطوات للوصول إلى النتيجة',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 0,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'إيجاد طريقة بسيطة لشرح الحل لشخص آخر',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 1,
              'P' => 2,
              'Com' => 3,
              'L' => 1,
              'H' => 2,
              'Pr' => 2,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'استخدام مثال عملي يوضح معنى الأرقام',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 2,
              'P' => 3,
              'Com' => 2,
              'L' => 1,
              'H' => 1,
              'Pr' => 1,
            ),
          ),
        ),
      ),
      4 => 
      array (
        'number' => 5,
        'text' => 'في تجربة علمية، ظهرت نتيجة غير متوقعة.',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أراجع خطوات التجربة وأبحث عن سبب النتيجة',
            'weights' => 
            array (
              'A' => 3,
              'T' => 2,
              'C' => 0,
              'P' => 3,
              'Com' => 0,
              'L' => 1,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أغير بعض الظروف وأجرب مرة أخرى',
            'weights' => 
            array (
              'A' => 3,
              'T' => 2,
              'C' => 2,
              'P' => 3,
              'Com' => 0,
              'L' => 1,
              'H' => 0,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أشرح للآخرين ماذا حدث ولماذا قد يكون حدث',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 1,
              'P' => 2,
              'Com' => 3,
              'L' => 1,
              'H' => 2,
              'Pr' => 2,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أقارن النتيجة بما يحدث في الطبيعة أو الحياة اليومية',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 1,
              'P' => 3,
              'Com' => 1,
              'L' => 1,
              'H' => 2,
              'Pr' => 2,
            ),
          ),
        ),
      ),
      5 => 
      array (
        'number' => 6,
        'text' => 'أمامك موقف يتعلق بحركة جسم وسرعته.',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أحاول معرفة العلاقة بين الحركة والسرعة',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 0,
              'P' => 2,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أبحث عن تجربة عملية توضح ما يحدث',
            'weights' => 
            array (
              'A' => 3,
              'T' => 2,
              'C' => 1,
              'P' => 3,
              'Com' => 0,
              'L' => 1,
              'H' => 0,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أستخدم رسمًا أو مثالًا لتوضيح الفكرة',
            'weights' => 
            array (
              'A' => 2,
              'T' => 1,
              'C' => 3,
              'P' => 2,
              'Com' => 3,
              'L' => 1,
              'H' => 1,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أشرح طريقة الحل لشخص يواجه صعوبة فيها',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 1,
              'P' => 2,
              'Com' => 3,
              'L' => 1,
              'H' => 2,
              'Pr' => 2,
            ),
          ),
        ),
      ),
      6 => 
      array (
        'number' => 7,
        'text' => 'أمامك مواد مختلفة وتريد معرفة ماذا يحدث عند تفاعلها.',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أركز على التغير الذي يحدث بين المواد',
            'weights' => 
            array (
              'A' => 3,
              'T' => 2,
              'C' => 1,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أنفذ التجربة وألاحظ النتيجة',
            'weights' => 
            array (
              'A' => 2,
              'T' => 2,
              'C' => 1,
              'P' => 3,
              'Com' => 0,
              'L' => 1,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أبحث عن تفسير علمي لما حدث',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 0,
              'P' => 2,
              'Com' => 0,
              'L' => 1,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أجد طريقة بسيطة لشرح التجربة للطلاب',
            'weights' => 
            array (
              'A' => 2,
              'T' => 1,
              'C' => 2,
              'P' => 2,
              'Com' => 3,
              'L' => 1,
              'H' => 2,
              'Pr' => 2,
            ),
          ),
        ),
      ),
      7 => 
      array (
        'number' => 8,
        'text' => 'في مشروع عن جسم الإنسان، أي مهمة تفضل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'فهم كيفية عمل أجزاء الجسم معًا',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 1,
              'P' => 2,
              'Com' => 0,
              'L' => 1,
              'H' => 2,
              'Pr' => 2,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'ملاحظة الكائنات والعمليات الحيوية',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 2,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 2,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'إعداد تجربة أو نشاط يوضح الفكرة',
            'weights' => 
            array (
              'A' => 2,
              'T' => 1,
              'C' => 2,
              'P' => 3,
              'Com' => 2,
              'L' => 1,
              'H' => 2,
              'Pr' => 2,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'شرح المعلومات للطلاب بطريقة سهلة',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 2,
              'P' => 2,
              'Com' => 3,
              'L' => 1,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
        ),
      ),
      8 => 
      array (
        'number' => 9,
        'text' => 'لو طُلب منك شرح فكرة في اللغة العربية، ماذا تفضل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'التركيز على معنى الكلمات وكيفية استخدامها',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 2,
              'P' => 2,
              'Com' => 3,
              'L' => 1,
              'H' => 2,
              'Pr' => 2,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'تحليل الجملة ومعرفة سبب صحتها أو خطئها',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 0,
              'P' => 1,
              'Com' => 1,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'ابتكار نشاط يجعل الطلاب يستخدمون اللغة بأنفسهم',
            'weights' => 
            array (
              'A' => 1,
              'T' => 0,
              'C' => 3,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'شرح القاعدة بطريقة منظمة مع أمثلة',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 3,
              'L' => 1,
              'H' => 2,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      9 => 
      array (
        'number' => 10,
        'text' => 'أثناء تعلم لغة جديدة، واجه أحد الطلاب صعوبة في فهمها.',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أستخدم مواقف وحوارات من الحياة اليومية',
            'weights' => 
            array (
              'A' => 1,
              'T' => 0,
              'C' => 2,
              'P' => 3,
              'Com' => 3,
              'L' => 1,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أشرح القاعدة بطريقة مختلفة',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 3,
              'P' => 2,
              'Com' => 3,
              'L' => 1,
              'H' => 2,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أتحدث معه وأحاول معرفة الجزء الذي يصعب عليه',
            'weights' => 
            array (
              'A' => 1,
              'T' => 0,
              'C' => 1,
              'P' => 2,
              'Com' => 3,
              'L' => 1,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أعطيه تدريبات منظمة ومتدرجة',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 2,
              'L' => 1,
              'H' => 2,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      10 => 
      array (
        'number' => 11,
        'text' => 'أمامك مجموعة أحداث حدثت في أوقات مختلفة.',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أرتب الأحداث زمنيًا وأبحث عن أسبابها',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 1,
              'P' => 2,
              'Com' => 1,
              'L' => 1,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أحاول فهم تأثيرها على الناس والمجتمع',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 1,
              'P' => 2,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أبحث عن العلاقة بين الأماكن والأحداث',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 1,
              'P' => 3,
              'Com' => 1,
              'L' => 1,
              'H' => 1,
              'Pr' => 2,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أشرح تسلسل الأحداث بطريقة سهلة للطلاب',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 2,
              'P' => 2,
              'Com' => 3,
              'L' => 2,
              'H' => 2,
              'Pr' => 2,
            ),
          ),
        ),
      ),
      11 => 
      array (
        'number' => 12,
        'text' => 'لديك خريطة لمنطقة وتريد فهم ما فيها.',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أبحث عن العلاقة بين الأماكن والظواهر الموجودة فيها',
            'weights' => 
            array (
              'A' => 3,
              'T' => 2,
              'C' => 1,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أركز على شكل الخريطة والاتجاهات والمسافات',
            'weights' => 
            array (
              'A' => 3,
              'T' => 2,
              'C' => 1,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 0,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أفكر كيف أشرح الخريطة للطلاب بسهولة',
            'weights' => 
            array (
              'A' => 2,
              'T' => 1,
              'C' => 2,
              'P' => 2,
              'Com' => 3,
              'L' => 1,
              'H' => 2,
              'Pr' => 2,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أبحث عن تأثير المكان على حياة الناس',
            'weights' => 
            array (
              'A' => 2,
              'T' => 1,
              'C' => 1,
              'P' => 3,
              'Com' => 3,
              'L' => 1,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
        ),
      ),
      12 => 
      array (
        'number' => 13,
        'text' => 'في نقاش حول مشكلة داخل المدرسة، ماذا تفضل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'فهم وجهات نظر الطلاب المختلفة',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 1,
              'P' => 1,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'البحث عن أسباب المشكلة وتحليلها',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 0,
              'P' => 1,
              'Com' => 1,
              'L' => 1,
              'H' => 2,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'اقتراح طريقة تساعد الطلاب على تجاوز المشكلة',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 2,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'تنظيم النقاش والوصول إلى حل واضح',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 1,
              'P' => 2,
              'Com' => 3,
              'L' => 3,
              'H' => 2,
              'Pr' => 2,
            ),
          ),
        ),
      ),
      13 => 
      array (
        'number' => 14,
        'text' => 'طالب محتار في اختيار مساره الدراسي.',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أستمع له وأساعده على فهم ما يناسبه',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 1,
              'P' => 2,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أساعده على مقارنة الخيارات بطريقة منظمة',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 0,
              'P' => 2,
              'Com' => 3,
              'L' => 3,
              'H' => 2,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أبحث معه في تأثير اختياره على دراسته المستقبلية',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 0,
              'P' => 2,
              'Com' => 2,
              'L' => 2,
              'H' => 2,
              'Pr' => 2,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أتركه يكتشف بنفسه ما يريده من خلال أسئلة مناسبة',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 1,
              'P' => 2,
              'Com' => 3,
              'L' => 1,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
        ),
      ),
      14 => 
      array (
        'number' => 15,
        'text' => 'أحد الطلاب أصبح متوترًا بسبب الدراسة.',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أستمع له وأحاول فهم ما يسبب له التوتر',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 0,
              'P' => 2,
              'Com' => 3,
              'L' => 1,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أساعده في ترتيب أولوياته وخطته',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 0,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 2,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أشجعه وأساعده على إيجاد طريقة مناسبة للتعامل مع الضغط',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 1,
              'P' => 2,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أحاول معرفة إذا كانت المشكلة مرتبطة بطريقة التعلم نفسها',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 1,
              'P' => 2,
              'Com' => 2,
              'L' => 1,
              'H' => 2,
              'Pr' => 2,
            ),
          ),
        ),
      ),
      15 => 
      array (
        'number' => 16,
        'text' => 'في حصة، لاحظت أن الطلاب فقدوا اهتمامهم بالموضوع.',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أغير طريقة الشرح وأضيف نشاطًا',
            'weights' => 
            array (
              'A' => 1,
              'T' => 0,
              'C' => 3,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أسألهم ما الذي جعل الموضوع صعبًا أو مملًا',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 1,
              'P' => 2,
              'Com' => 3,
              'L' => 1,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أربط الموضوع بأمثلة من حياتهم',
            'weights' => 
            array (
              'A' => 1,
              'T' => 0,
              'C' => 2,
              'P' => 3,
              'Com' => 3,
              'L' => 1,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أضع طريقة أكثر تنظيمًا تجعلهم يتابعون الخطوات',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 2,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      16 => 
      array (
        'number' => 17,
        'text' => 'طفل صغير يريد تنفيذ نشاط لكنه لا يعرف كيف يبدأ.',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أريه البداية ثم أتركه يجرب',
            'weights' => 
            array (
              'A' => 1,
              'T' => 0,
              'C' => 2,
              'P' => 3,
              'Com' => 3,
              'L' => 1,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أساعده خطوة بخطوة حتى يفهم الفكرة',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أغير النشاط ليصبح أكثر ملاءمة لعمره',
            'weights' => 
            array (
              'A' => 1,
              'T' => 0,
              'C' => 3,
              'P' => 3,
              'Com' => 3,
              'L' => 1,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'ألاحظ طريقة تعامله مع النشاط وأتعلم منها',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 2,
              'L' => 1,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
        ),
      ),
      17 => 
      array (
        'number' => 18,
        'text' => 'في نشاط جماعي، بدأ بعض الطلاب بالاعتماد على طالب واحد فقط.',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أعطي كل طالب دورًا واضحًا',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 2,
              'L' => 3,
              'H' => 2,
              'Pr' => 2,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أغير طريقة النشاط حتى يشارك الجميع',
            'weights' => 
            array (
              'A' => 1,
              'T' => 0,
              'C' => 3,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أراقب سبب عدم مشاركة بعض الطلاب',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 1,
              'P' => 2,
              'Com' => 2,
              'L' => 1,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أطلب من الطالب الذي يقود المجموعة أن يساعد الآخرين',
            'weights' => 
            array (
              'A' => 1,
              'T' => 0,
              'C' => 0,
              'P' => 2,
              'Com' => 3,
              'L' => 3,
              'H' => 2,
              'Pr' => 1,
            ),
          ),
        ),
      ),
      18 => 
      array (
        'number' => 19,
        'text' => 'أمامك مشكلة في تجربة مدرسية مرتبطة بالطبيعة.',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أبحث عن السبب العلمي للمشكلة',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 0,
              'P' => 2,
              'Com' => 0,
              'L' => 1,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أجمع ملاحظات من البيئة المحيطة',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 1,
              'P' => 3,
              'Com' => 0,
              'L' => 0,
              'H' => 2,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أصمم تجربة لمعرفة ما يحدث',
            'weights' => 
            array (
              'A' => 3,
              'T' => 2,
              'C' => 2,
              'P' => 3,
              'Com' => 0,
              'L' => 1,
              'H' => 0,
              'Pr' => 2,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أشرح للطلاب كيف يمكن ملاحظة المشكلة وفهمها',
            'weights' => 
            array (
              'A' => 2,
              'T' => 1,
              'C' => 2,
              'P' => 2,
              'Com' => 3,
              'L' => 1,
              'H' => 2,
              'Pr' => 2,
            ),
          ),
        ),
      ),
      19 => 
      array (
        'number' => 20,
        'text' => 'في درس رياضيات، أحد الطلاب وصل إلى إجابة خاطئة.',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أبحث عن الخطوة التي حدث فيها الخطأ',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 0,
              'P' => 2,
              'Com' => 1,
              'L' => 1,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أشرح له الحل بطريقة مختلفة',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 2,
              'P' => 2,
              'Com' => 3,
              'L' => 1,
              'H' => 2,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أعطيه مسألة مشابهة ليجرب بنفسه',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 2,
              'L' => 1,
              'H' => 2,
              'Pr' => 2,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أسأله كيف فكر في الحل',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 0,
              'P' => 2,
              'Com' => 3,
              'L' => 1,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
        ),
      ),
      20 => 
      array (
        'number' => 21,
        'text' => 'إذا كان عليك اختيار طريقة لتقديم موضوع جديد للطلاب:',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'تجربة عملية',
            'weights' => 
            array (
              'A' => 2,
              'T' => 2,
              'C' => 2,
              'P' => 3,
              'Com' => 2,
              'L' => 1,
              'H' => 2,
              'Pr' => 2,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'قصة أو موقف من الحياة',
            'weights' => 
            array (
              'A' => 1,
              'T' => 0,
              'C' => 3,
              'P' => 2,
              'Com' => 3,
              'L' => 1,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'شرح منطقي مرتب',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 1,
              'P' => 2,
              'Com' => 3,
              'L' => 1,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'نشاط يجعل الطلاب يكتشفون الفكرة بأنفسهم',
            'weights' => 
            array (
              'A' => 2,
              'T' => 1,
              'C' => 3,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 2,
              'Pr' => 1,
            ),
          ),
        ),
      ),
      21 => 
      array (
        'number' => 22,
        'text' => 'في حصة تقنية، طُلب منك مساعدة الطلاب في تنفيذ مهمة على الكمبيوتر.',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أشرح لهم الخطوات بشكل مرتب',
            'weights' => 
            array (
              'A' => 2,
              'T' => 3,
              'C' => 1,
              'P' => 3,
              'Com' => 3,
              'L' => 1,
              'H' => 2,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أتركهم يجربون وأتدخل عند الحاجة',
            'weights' => 
            array (
              'A' => 2,
              'T' => 3,
              'C' => 2,
              'P' => 3,
              'Com' => 2,
              'L' => 1,
              'H' => 2,
              'Pr' => 1,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أبحث عن طريقة أبسط لتنفيذ المهمة',
            'weights' => 
            array (
              'A' => 2,
              'T' => 3,
              'C' => 3,
              'P' => 3,
              'Com' => 2,
              'L' => 1,
              'H' => 2,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أركز على فهم سبب عمل الخطوات بهذه الطريقة',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 0,
              'P' => 2,
              'Com' => 1,
              'L' => 1,
              'H' => 1,
              'Pr' => 2,
            ),
          ),
        ),
      ),
      22 => 
      array (
        'number' => 23,
        'text' => 'في مشروع يجمع بين العلوم والتكنولوجيا، ماذا تفضل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'بناء شيء عملي يعمل أمامك',
            'weights' => 
            array (
              'A' => 2,
              'T' => 3,
              'C' => 2,
              'P' => 3,
              'Com' => 1,
              'L' => 2,
              'H' => 1,
              'Pr' => 2,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'فهم المبدأ العلمي وراء المشروع',
            'weights' => 
            array (
              'A' => 3,
              'T' => 2,
              'C' => 1,
              'P' => 2,
              'Com' => 0,
              'L' => 1,
              'H' => 1,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'استخدام الكمبيوتر أو الأدوات الرقمية لتنفيذ الفكرة',
            'weights' => 
            array (
              'A' => 2,
              'T' => 3,
              'C' => 2,
              'P' => 3,
              'Com' => 1,
              'L' => 1,
              'H' => 1,
              'Pr' => 2,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'التفكير في أفضل طريقة لشرح المشروع للطلاب',
            'weights' => 
            array (
              'A' => 2,
              'T' => 2,
              'C' => 2,
              'P' => 2,
              'Com' => 3,
              'L' => 2,
              'H' => 2,
              'Pr' => 2,
            ),
          ),
        ),
      ),
      23 => 
      array (
        'number' => 24,
        'text' => 'أنت مسؤول عن نشاط رياضي لمجموعة من الطلاب.',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أركز على مشاركة الجميع وتعلمهم',
            'weights' => 
            array (
              'A' => 1,
              'T' => 0,
              'C' => 2,
              'P' => 3,
              'Com' => 3,
              'L' => 3,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أركز على تطوير أداء الطلاب وتحسين مستواهم',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 2,
              'L' => 3,
              'H' => 2,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أضع تمارين وخطة تدريب متدرجة',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 0,
              'P' => 3,
              'Com' => 1,
              'L' => 3,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أغير النشاط حسب قدرات الطلاب المختلفة',
            'weights' => 
            array (
              'A' => 1,
              'T' => 0,
              'C' => 3,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
        ),
      ),
      24 => 
      array (
        'number' => 25,
        'text' => 'أثناء تدريب فريق، لاحظت أن أداء أحد اللاعبين لا يتحسن.',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أحلل أداءه لمعرفة نقطة الضعف',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 0,
              'P' => 3,
              'Com' => 1,
              'L' => 3,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أغير التمرينات وأجرب أسلوبًا جديدًا',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 2,
              'P' => 3,
              'Com' => 1,
              'L' => 3,
              'H' => 1,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أتحدث معه لمعرفة ما يواجهه',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 0,
              'P' => 2,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أضع له خطة تدريجية وأتابع تطوره',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 0,
              'P' => 3,
              'Com' => 1,
              'L' => 3,
              'H' => 2,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      25 => 
      array (
        'number' => 26,
        'text' => 'إذا طلب منك المعلم تعليم مجموعة من الأطفال مهارة جديدة:',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أستخدم لعبة أو نشاطًا ممتعًا',
            'weights' => 
            array (
              'A' => 1,
              'T' => 0,
              'C' => 3,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أشرح المهارة ثم أجعلهم يجربون',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أتابع كل طفل حسب قدرته وسرعته',
            'weights' => 
            array (
              'A' => 1,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 3,
              'L' => 1,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أقسم المهارة إلى خطوات صغيرة',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 3,
              'L' => 1,
              'H' => 2,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      26 => 
      array (
        'number' => 27,
        'text' => 'في مادة تعتمد على الحفظ والفهم، ماذا تفضل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'فهم الفكرة بدل حفظها فقط',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 1,
              'P' => 2,
              'Com' => 1,
              'L' => 0,
              'H' => 1,
              'Pr' => 2,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'ربط المعلومات بقصة أو أحداث',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 3,
              'P' => 2,
              'Com' => 3,
              'L' => 1,
              'H' => 2,
              'Pr' => 1,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'تحويل المعلومات إلى أسئلة ونقاش',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 2,
              'P' => 2,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'ترتيب المعلومات في تسلسل واضح',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 1,
              'P' => 2,
              'Com' => 1,
              'L' => 0,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      27 => 
      array (
        'number' => 28,
        'text' => 'طالب يواجه مشكلة متكررة في دراسته ولا يعرف كيف يتعامل معها.',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أستمع له وأحاول فهم المشكلة من وجهة نظره',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 0,
              'P' => 2,
              'Com' => 3,
              'L' => 1,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أساعده على وضع خطة عملية',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 0,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 2,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أبحث معه عن سبب المشكلة قبل اختيار الحل',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 0,
              'P' => 2,
              'Com' => 3,
              'L' => 1,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أعلمه طريقة تساعده على التعامل مع مشكلات مشابهة مستقبلًا',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 2,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
        ),
      ),
      28 => 
      array (
        'number' => 29,
        'text' => 'في نهاية درس، لاحظت أن بعض الطلاب فهموا الفكرة وبعضهم لم يفهمها.',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أغير طريقة الشرح وأجرب أسلوبًا آخر',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 3,
              'P' => 2,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أبحث عن الجزء الذي سبب الصعوبة',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 1,
              'P' => 2,
              'Com' => 3,
              'L' => 1,
              'H' => 2,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أعطي أمثلة وتدريبات مختلفة',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 2,
              'P' => 3,
              'Com' => 3,
              'L' => 1,
              'H' => 2,
              'Pr' => 2,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أتابع كل طالب لمعرفة الطريقة التي تناسبه',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 2,
              'P' => 3,
              'Com' => 3,
              'L' => 1,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
        ),
      ),
      29 => 
      array (
        'number' => 30,
        'text' => 'بعد انتهاء سنة من العمل مع الطلاب، أي نتيجة تجعلك تشعر أن عملك نجح؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أن يصبح الطالب قادرًا على فهم الأشياء بنفسه',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 2,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أن يتحسن الطالب في المادة التي أدرسها',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 2,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أن يتجاوز الطالب مشكلة كانت تؤثر عليه',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 1,
              'P' => 2,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أن يصبح الطالب أكثر استقلالًا وثقة في نفسه',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 2,
              'P' => 3,
              'Com' => 3,
              'L' => 3,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
        ),
      ),
    ),
  ),
  'F11' => 
  array (
    'family_code' => 'F11',
    'name' => 'القانون والشريعة والدراسات الإسلامية',
    'questions' => 
    array (
      0 => 
      array (
        'number' => 1,
        'text' => 'في المدرسة حدث خلاف بين طالبين، وكل واحد منهما يؤكد أن موقفه صحيح. ماذا تفعل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أسمع تفاصيل المشكلة من الطرفين وأحلل ما حدث',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 1,
              'P' => 2,
              'Com' => 2,
              'L' => 1,
              'H' => 2,
              'Pr' => 2,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أبحث عن التعليمات أو القاعدة التي تنظم هذا الموقف',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 0,
              'P' => 2,
              'Com' => 1,
              'L' => 1,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أحاول التوفيق بين الطرفين والوصول إلى حل يرضيهما',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أركز على ترتيب التفاصيل والمستندات المتعلقة بالمشكلة',
            'weights' => 
            array (
              'A' => 2,
              'T' => 1,
              'C' => 0,
              'P' => 3,
              'Com' => 1,
              'L' => 1,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      1 => 
      array (
        'number' => 2,
        'text' => 'لو حدثت مشكلة خطيرة وكان لكل شخص رواية مختلفة، ما أول شيء تهتم به؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'الأدلة والتفاصيل التي يمكن التأكد منها',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 0,
              'P' => 3,
              'Com' => 1,
              'L' => 2,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'معرفة القاعدة التي تنطبق على الحالة',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 0,
              'P' => 2,
              'Com' => 1,
              'L' => 1,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'فهم كلام كل شخص والظروف المحيطة به',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 1,
              'P' => 2,
              'Com' => 3,
              'L' => 1,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'معرفة كيف يمكن إنهاء الخلاف بطريقة عادلة',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 3,
              'L' => 3,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
        ),
      ),
      2 => 
      array (
        'number' => 3,
        'text' => 'شخصان اختلفا حول اتفاق مكتوب بينهما. أي جانب يجذبك أكثر؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'معرفة ماذا ينص الاتفاق بالتحديد',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 0,
              'P' => 2,
              'Com' => 1,
              'L' => 1,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'فهم أسباب الخلاف وحقوق كل طرف',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 1,
              'P' => 2,
              'Com' => 2,
              'L' => 2,
              'H' => 2,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'الاستماع للطرفين ومحاولة تقريب وجهات النظر',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 3,
              'L' => 3,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'متابعة الإجراءات المطلوبة لحل المشكلة',
            'weights' => 
            array (
              'A' => 2,
              'T' => 1,
              'C' => 0,
              'P' => 3,
              'Com' => 2,
              'L' => 1,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      3 => 
      array (
        'number' => 4,
        'text' => 'في نقاش حول مشكلة بين دولتين، ما الذي يلفت انتباهك؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'الاتفاقيات والقواعد التي تحكم العلاقة بينهما',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 1,
              'P' => 2,
              'Com' => 3,
              'L' => 3,
              'H' => 2,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أسباب اختلاف مواقف الدول',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 2,
              'P' => 1,
              'Com' => 3,
              'L' => 3,
              'H' => 2,
              'Pr' => 1,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'كيفية إقناع كل طرف للطرف الآخر',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 2,
              'P' => 1,
              'Com' => 3,
              'L' => 3,
              'H' => 2,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'تأثير المشكلة على المواطنين والمجتمع',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 2,
              'P' => 2,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
        ),
      ),
      4 => 
      array (
        'number' => 5,
        'text' => 'أمامك ملف يحتوي على أوراق كثيرة وبعضها ناقص. ماذا تميل إلى أن تفعل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أرتب الأوراق وأتأكد من وجود كل المستندات',
            'weights' => 
            array (
              'A' => 2,
              'T' => 1,
              'C' => 0,
              'P' => 3,
              'Com' => 1,
              'L' => 1,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أراجع محتوى الملف وأفهم القضية الموجودة فيه',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 1,
              'P' => 2,
              'Com' => 2,
              'L' => 1,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أتابع الجهات والأشخاص المطلوب التواصل معهم',
            'weights' => 
            array (
              'A' => 2,
              'T' => 1,
              'C' => 0,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 2,
              'Pr' => 2,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أبحث عن الأوراق التي تحتاج إلى مراجعة قانونية',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 0,
              'P' => 2,
              'Com' => 1,
              'L' => 1,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      5 => 
      array (
        'number' => 6,
        'text' => 'عندما تكون مسؤولًا عن مجموعة من المواعيد والإجراءات، ماذا تفعل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أضع جدولًا واضحًا وأتابع التفاصيل',
            'weights' => 
            array (
              'A' => 1,
              'T' => 1,
              'C' => 0,
              'P' => 3,
              'Com' => 1,
              'L' => 1,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أتأكد من أن كل إجراء تم في وقته',
            'weights' => 
            array (
              'A' => 2,
              'T' => 1,
              'C' => 0,
              'P' => 3,
              'Com' => 2,
              'L' => 2,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أفهم سبب كل إجراء قبل متابعته',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 0,
              'P' => 3,
              'Com' => 1,
              'L' => 1,
              'H' => 1,
              'Pr' => 2,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أتواصل مع الأشخاص وأتأكد أن الجميع يعرف المطلوب منه',
            'weights' => 
            array (
              'A' => 1,
              'T' => 1,
              'C' => 1,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
        ),
      ),
      6 => 
      array (
        'number' => 7,
        'text' => 'لو طُلب منك الدفاع عن وجهة نظر أمام مجموعة، كيف تستعد؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أجمع الأدلة والأسباب التي تدعم رأيي',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 1,
              'P' => 2,
              'Com' => 2,
              'L' => 2,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أركز على طريقة عرض الكلام وإقناع الآخرين',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 2,
              'P' => 1,
              'Com' => 3,
              'L' => 3,
              'H' => 2,
              'Pr' => 1,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أدرس رأي الطرف الآخر وأحاول الرد عليه',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 1,
              'P' => 2,
              'Com' => 3,
              'L' => 2,
              'H' => 1,
              'Pr' => 2,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أحاول الوصول إلى قرار واضح في نهاية النقاش',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 0,
              'P' => 3,
              'Com' => 3,
              'L' => 3,
              'H' => 2,
              'Pr' => 2,
            ),
          ),
        ),
      ),
      7 => 
      array (
        'number' => 8,
        'text' => 'قرأت موقفًا ويمكن تفسيره بأكثر من طريقة. ماذا تفعل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أبحث عن النص أو القاعدة التي توضح المقصود',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 0,
              'P' => 2,
              'Com' => 1,
              'L' => 1,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أقارن بين التفسيرات وأبحث عن الأقوى منطقيًا',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 1,
              'P' => 1,
              'Com' => 2,
              'L' => 1,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أفكر في ظروف الأشخاص المتأثرين بالقرار',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 1,
              'P' => 2,
              'Com' => 2,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أبحث عن حل يجمع بين وجهات النظر المختلفة',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 3,
              'L' => 3,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
        ),
      ),
      8 => 
      array (
        'number' => 9,
        'text' => 'حدثت مشكلة كبيرة وهناك عدة أشخاص متورطون فيها. ما الذي يهمك أكثر؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'معرفة تسلسل الأحداث بالتفصيل',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 0,
              'P' => 3,
              'Com' => 1,
              'L' => 2,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'التحقق من الأدلة والشهادات',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 0,
              'P' => 3,
              'Com' => 2,
              'L' => 2,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'معرفة مسؤولية كل شخص عن المشكلة',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 0,
              'P' => 3,
              'Com' => 2,
              'L' => 3,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'إيجاد طريقة تمنع تكرار الخلاف',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 3,
              'L' => 3,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
        ),
      ),
      9 => 
      array (
        'number' => 10,
        'text' => 'لو اختلف شخصان أمامك وأصبح كل واحد منهما متمسكًا برأيه، ماذا تفعل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أطلب من كل طرف شرح موقفه',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 1,
              'P' => 2,
              'Com' => 3,
              'L' => 1,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أبحث عن النقاط التي يمكن أن يتفقا عليها',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أقارن بين حجج الطرفين',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 1,
              'P' => 2,
              'Com' => 3,
              'L' => 2,
              'H' => 1,
              'Pr' => 2,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أقترح حلًا عمليًا ينهي الخلاف',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 3,
              'L' => 3,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
        ),
      ),
      10 => 
      array (
        'number' => 11,
        'text' => 'عندما تقرأ موضوعًا دينيًا، أي طريقة أقرب لك؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أبحث عن الحكم وكيف يمكن تطبيقه',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 0,
              'P' => 3,
              'Com' => 2,
              'L' => 1,
              'H' => 3,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أحاول فهم أصل الفكرة وأسبابها',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 2,
              'P' => 1,
              'Com' => 2,
              'L' => 1,
              'H' => 2,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أقارن بين الآراء والمصادر المختلفة',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 1,
              'P' => 1,
              'Com' => 3,
              'L' => 1,
              'H' => 2,
              'Pr' => 2,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أفكر في كيفية شرح الفكرة للناس',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 2,
              'P' => 2,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
        ),
      ),
      11 => 
      array (
        'number' => 12,
        'text' => 'شخص سألك عن موقف ديني جديد لم تسمع عنه من قبل. ماذا تفعل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أبحث في المصادر والقواعد المتعلقة بالموقف',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 0,
              'P' => 3,
              'Com' => 2,
              'L' => 1,
              'H' => 3,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أبحث عن آراء مختلفة قبل إعطاء رأيي',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 1,
              'P' => 2,
              'Com' => 3,
              'L' => 2,
              'H' => 2,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أسأله عن ظروفه وتفاصيل حالته',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 1,
              'P' => 2,
              'Com' => 3,
              'L' => 1,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أحاول شرح الفكرة له بطريقة بسيطة',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 2,
              'P' => 2,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
        ),
      ),
      12 => 
      array (
        'number' => 13,
        'text' => 'أي نوع من الأسئلة يجذبك أكثر؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'ما الحكم الصحيح في هذه الحالة؟',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 0,
              'P' => 3,
              'Com' => 2,
              'L' => 1,
              'H' => 3,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'لماذا ظهرت هذه الفكرة وكيف تطورت؟',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 2,
              'P' => 1,
              'Com' => 2,
              'L' => 1,
              'H' => 2,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'كيف تختلف الآراء حول هذه القضية؟',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 2,
              'P' => 1,
              'Com' => 3,
              'L' => 1,
              'H' => 2,
              'Pr' => 2,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'كيف يمكن إيصال هذه الفكرة للناس؟',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 2,
              'P' => 2,
              'Com' => 3,
              'L' => 3,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
        ),
      ),
      13 => 
      array (
        'number' => 14,
        'text' => 'شخص يريد رأيك في مشكلة لها جانب ديني. ما الذي تفعله؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أجمع المعلومات وأبحث عن الحكم المناسب',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 0,
              'P' => 3,
              'Com' => 2,
              'L' => 1,
              'H' => 3,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أقارن الآراء المختلفة المتعلقة بالمشكلة',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 1,
              'P' => 2,
              'Com' => 3,
              'L' => 1,
              'H' => 2,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أفهم ظروف الشخص قبل إعطائه رأيًا',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 1,
              'P' => 2,
              'Com' => 3,
              'L' => 1,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أبحث عن حل يساعده على التعامل مع المشكلة عمليًا',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
        ),
      ),
      14 => 
      array (
        'number' => 15,
        'text' => 'لو طُلب منك تقديم موضوع ديني أمام مجموعة من الطلاب، ماذا تركز عليه؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'دقة المعلومات والمصادر',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 0,
              'P' => 2,
              'Com' => 2,
              'L' => 1,
              'H' => 2,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'طريقة جذابة ومختلفة لعرض الموضوع',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 3,
              'P' => 2,
              'Com' => 3,
              'L' => 2,
              'H' => 2,
              'Pr' => 1,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'ربط الموضوع بحياة الطلاب ومشكلاتهم',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 2,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'الاستعداد للأسئلة والآراء المختلفة',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 1,
              'P' => 2,
              'Com' => 3,
              'L' => 2,
              'H' => 2,
              'Pr' => 2,
            ),
          ),
        ),
      ),
      15 => 
      array (
        'number' => 16,
        'text' => 'وجدتَ مشكلة تتعلق باستخدام معلومات الأشخاص في موقع إلكتروني. ما الذي تفكر فيه؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'ما الحقوق والقواعد التي تحمي الأشخاص؟',
            'weights' => 
            array (
              'A' => 3,
              'T' => 2,
              'C' => 0,
              'P' => 2,
              'Com' => 2,
              'L' => 2,
              'H' => 2,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'كيف يعمل النظام الذي تسبب بالمشكلة؟',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 0,
              'P' => 3,
              'Com' => 1,
              'L' => 1,
              'H' => 0,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'ما البيانات التي تم جمعها وكيف استُخدمت؟',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 1,
              'P' => 2,
              'Com' => 1,
              'L' => 1,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'كيف يمكن منع المشكلة تقنيًا مستقبلًا؟',
            'weights' => 
            array (
              'A' => 2,
              'T' => 3,
              'C' => 1,
              'P' => 3,
              'Com' => 1,
              'L' => 2,
              'H' => 1,
              'Pr' => 2,
            ),
          ),
        ),
      ),
      16 => 
      array (
        'number' => 17,
        'text' => 'ظهرت قضية قانونية مرتبطة بمنصة إلكترونية. أي جانب يجذبك؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'الحقوق والمسؤوليات القانونية',
            'weights' => 
            array (
              'A' => 3,
              'T' => 2,
              'C' => 0,
              'P' => 2,
              'Com' => 2,
              'L' => 2,
              'H' => 2,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'طريقة عمل المنصة والنظام التقني',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 1,
              'P' => 3,
              'Com' => 1,
              'L' => 1,
              'H' => 0,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'كيفية جمع الأدلة الرقمية',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 0,
              'P' => 3,
              'Com' => 1,
              'L' => 2,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'تأثير القضية على المستخدمين والمجتمع',
            'weights' => 
            array (
              'A' => 2,
              'T' => 2,
              'C' => 2,
              'P' => 2,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
        ),
      ),
      17 => 
      array (
        'number' => 18,
        'text' => 'انتشر خبر عن قضية مهمة وأصبح الناس مختلفين حولها. ماذا تفعل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أبحث عن المعلومات الأصلية قبل تكوين رأيي',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 1,
              'P' => 2,
              'Com' => 2,
              'L' => 1,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أقارن بين وجهات النظر المختلفة',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 2,
              'P' => 1,
              'Com' => 3,
              'L' => 2,
              'H' => 2,
              'Pr' => 1,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أفكر في تأثير الخبر على الناس',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 2,
              'P' => 2,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أهتم بكيفية تقديم القضية للجمهور',
            'weights' => 
            array (
              'A' => 2,
              'T' => 1,
              'C' => 3,
              'P' => 2,
              'Com' => 3,
              'L' => 3,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
        ),
      ),
      18 => 
      array (
        'number' => 19,
        'text' => 'صدر قرار جديد يؤثر على المجتمع. ما السؤال الذي يهمك أكثر؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'ما القانون أو القاعدة التي يستند إليها؟',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 0,
              'P' => 2,
              'Com' => 2,
              'L' => 2,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'لماذا اتُخذ القرار ومن يؤيده أو يعارضه؟',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 1,
              'P' => 1,
              'Com' => 3,
              'L' => 3,
              'H' => 2,
              'Pr' => 1,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'كيف سيؤثر القرار على الناس؟',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 1,
              'P' => 2,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'كيف يمكن شرح القرار للجمهور؟',
            'weights' => 
            array (
              'A' => 2,
              'T' => 1,
              'C' => 2,
              'P' => 2,
              'Com' => 3,
              'L' => 3,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
        ),
      ),
      19 => 
      array (
        'number' => 20,
        'text' => 'أمامك مستندات كثيرة وبعضها يحتوي على أخطاء بسيطة. ماذا تفعل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أراجع كل مستند بالتفصيل',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 0,
              'P' => 3,
              'Com' => 1,
              'L' => 1,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أرتب المستندات حسب نوعها',
            'weights' => 
            array (
              'A' => 1,
              'T' => 1,
              'C' => 0,
              'P' => 3,
              'Com' => 1,
              'L' => 1,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أحدد الأخطاء وأصححها',
            'weights' => 
            array (
              'A' => 2,
              'T' => 1,
              'C' => 0,
              'P' => 3,
              'Com' => 1,
              'L' => 1,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أركز على المستندات المهمة للقضية',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 0,
              'P' => 2,
              'Com' => 1,
              'L' => 2,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      20 => 
      array (
        'number' => 21,
        'text' => 'أي مهمة تشعر أنك تستطيع التعامل معها بشكل أفضل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'تحليل قضية تحتاج إلى دراسة عدة قواعد',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 1,
              'P' => 2,
              'Com' => 2,
              'L' => 2,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'ترتيب ملف ومتابعة إجراءاته',
            'weights' => 
            array (
              'A' => 2,
              'T' => 1,
              'C' => 0,
              'P' => 3,
              'Com' => 2,
              'L' => 1,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'إدارة حوار بين شخصين مختلفين',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 3,
              'L' => 3,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'البحث عن أدلة لمعرفة ما حدث',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 0,
              'P' => 3,
              'Com' => 1,
              'L' => 2,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      21 => 
      array (
        'number' => 22,
        'text' => 'عندما تواجه مشكلة معقدة، ما الأسلوب الأقرب لك؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أقسم المشكلة إلى أجزاء وأحللها',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 1,
              'P' => 2,
              'Com' => 1,
              'L' => 1,
              'H' => 1,
              'Pr' => 2,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أبحث عن القواعد التي تنظمها',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 0,
              'P' => 2,
              'Com' => 1,
              'L' => 1,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أتحدث مع الأشخاص لفهم الصورة كاملة',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 1,
              'P' => 2,
              'Com' => 3,
              'L' => 1,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أجرب أكثر من حل حتى أصل لنتيجة',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 2,
              'P' => 3,
              'Com' => 2,
              'L' => 3,
              'H' => 2,
              'Pr' => 1,
            ),
          ),
        ),
      ),
      22 => 
      array (
        'number' => 23,
        'text' => 'لو كنت ضمن فريق يناقش قضية عامة، أي دور تميل إليه؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'جمع المعلومات وتحليلها',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 1,
              'P' => 2,
              'Com' => 1,
              'L' => 1,
              'H' => 1,
              'Pr' => 2,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'قيادة النقاش والوصول إلى قرار',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 1,
              'P' => 2,
              'Com' => 3,
              'L' => 3,
              'H' => 2,
              'Pr' => 1,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'عرض القضية بطريقة تقنع الآخرين',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 2,
              'P' => 1,
              'Com' => 3,
              'L' => 3,
              'H' => 2,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'التركيز على تأثير القضية على المجتمع',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 2,
              'P' => 2,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
        ),
      ),
      23 => 
      array (
        'number' => 24,
        'text' => 'شخص لديه مشكلة ويحتاج إلى فهم الخيارات المتاحة أمامه. ماذا تفعل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أشرح له القواعد التي تنطبق على حالته',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 0,
              'P' => 2,
              'Com' => 3,
              'L' => 1,
              'H' => 2,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أسأله عن التفاصيل قبل إعطائه رأيًا',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 1,
              'P' => 2,
              'Com' => 3,
              'L' => 1,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أساعده في ترتيب الخطوات التي يحتاجها',
            'weights' => 
            array (
              'A' => 2,
              'T' => 1,
              'C' => 0,
              'P' => 3,
              'Com' => 2,
              'L' => 2,
              'H' => 2,
              'Pr' => 3,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أشرح له الموضوع بطريقة بسيطة ومطمئنة',
            'weights' => 
            array (
              'A' => 1,
              'T' => 0,
              'C' => 1,
              'P' => 2,
              'Com' => 3,
              'L' => 1,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
        ),
      ),
      24 => 
      array (
        'number' => 25,
        'text' => 'عند دراسة موضوع له آراء متعددة، ماذا تفضل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'معرفة الرأي الأقوى وأسباب اختياره',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 0,
              'P' => 2,
              'Com' => 2,
              'L' => 1,
              'H' => 2,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'فهم أصل الآراء وكيف نشأت',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 2,
              'P' => 1,
              'Com' => 2,
              'L' => 1,
              'H' => 2,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'مقارنة الآراء المختلفة بشكل واسع',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 2,
              'P' => 1,
              'Com' => 3,
              'L' => 1,
              'H' => 2,
              'Pr' => 2,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'التفكير في أفضل طريقة لشرح الموضوع للناس',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 2,
              'P' => 2,
              'Com' => 3,
              'L' => 3,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
        ),
      ),
      25 => 
      array (
        'number' => 26,
        'text' => 'شخص طلب مساعدتك في مشكلة شخصية لها جانب ديني. ما الأسلوب الأقرب لك؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أبحث عن الحكم المناسب للموقف',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 0,
              'P' => 3,
              'Com' => 2,
              'L' => 1,
              'H' => 3,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أفهم ظروفه قبل الحديث عن الحكم',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 1,
              'P' => 2,
              'Com' => 3,
              'L' => 1,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أقارن بين الآراء والمصادر المختلفة',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 1,
              'P' => 1,
              'Com' => 3,
              'L' => 1,
              'H' => 2,
              'Pr' => 2,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أساعده على فهم الفكرة والتعامل معها',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 2,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
        ),
      ),
      26 => 
      array (
        'number' => 27,
        'text' => 'لو أعطيتَ موضوعًا دينيًا لتقديمه أمام الطلاب، كيف تتعامل معه؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أركز على صحة المعلومات والمصادر',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 0,
              'P' => 2,
              'Com' => 2,
              'L' => 1,
              'H' => 2,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أبحث عن طريقة جذابة لتقديمه',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 3,
              'P' => 2,
              'Com' => 3,
              'L' => 2,
              'H' => 2,
              'Pr' => 1,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أربطه بحياة الطلاب ومشكلاتهم',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 2,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أستعد للأسئلة والآراء المختلفة',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 1,
              'P' => 2,
              'Com' => 3,
              'L' => 2,
              'H' => 2,
              'Pr' => 2,
            ),
          ),
        ),
      ),
      27 => 
      array (
        'number' => 28,
        'text' => 'حدثت مشكلة في خدمة إلكترونية وأصبح هناك خلاف حول المسؤول عنها. ما الذي تبحث عنه؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'الشروط والقواعد التي وافق عليها المستخدم',
            'weights' => 
            array (
              'A' => 3,
              'T' => 2,
              'C' => 0,
              'P' => 2,
              'Com' => 2,
              'L' => 2,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'كيفية عمل الخدمة من الناحية التقنية',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 1,
              'P' => 3,
              'Com' => 1,
              'L' => 1,
              'H' => 0,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'البيانات والأدلة التي تثبت ما حدث',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 0,
              'P' => 3,
              'Com' => 1,
              'L' => 2,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'حقوق المستخدم والجهة المسؤولة',
            'weights' => 
            array (
              'A' => 3,
              'T' => 2,
              'C' => 0,
              'P' => 2,
              'Com' => 3,
              'L' => 2,
              'H' => 2,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      28 => 
      array (
        'number' => 29,
        'text' => 'في نقاش حول قضية حساسة، ما أكثر شيء يمكن أن يجعلك تغير رأيك؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'ظهور دليل قوي جديد',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 0,
              'P' => 3,
              'Com' => 1,
              'L' => 2,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'اكتشاف أن القاعدة التي اعتمدت عليها لا تنطبق',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 0,
              'P' => 2,
              'Com' => 1,
              'L' => 1,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'سماع حجة منطقية قوية من الطرف الآخر',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 1,
              'P' => 2,
              'Com' => 3,
              'L' => 2,
              'H' => 1,
              'Pr' => 2,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'معرفة أن القرار سيؤثر بشكل مختلف على أشخاص آخرين',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 1,
              'P' => 2,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
        ),
      ),
      29 => 
      array (
        'number' => 30,
        'text' => 'لو كان أمامك اختيار بين عدة مهام، أي واحدة تميل إليها؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'تحليل قضية والوصول إلى موقف مدعوم بالأدلة',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 1,
              'P' => 2,
              'Com' => 2,
              'L' => 2,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'تنظيم ملف ومتابعة الإجراءات والتفاصيل',
            'weights' => 
            array (
              'A' => 2,
              'T' => 1,
              'C' => 0,
              'P' => 3,
              'Com' => 2,
              'L' => 1,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'إدارة حوار بين أطراف مختلفة والوصول إلى اتفاق',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 3,
              'L' => 3,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'شرح قضية أو فكرة للجمهور والتأثير فيهم',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 2,
              'P' => 2,
              'Com' => 3,
              'L' => 3,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
        ),
      ),
    ),
  ),
  'F12' => 
  array (
    'family_code' => 'F12',
    'name' => 'اللغات والآداب والعلوم الإنسانية والاجتماعية',
    'questions' => 
    array (
      0 => 
      array (
        'number' => 1,
        'text' => 'أثناء مراجعتك لموضوع كتبته، لاحظت أن بعض الجمل يمكن صياغتها بطريقة أفضل. ماذا تفعل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أبحث عن الأخطاء اللغوية وأصححها بدقة',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 2,
              'P' => 2,
              'Com' => 2,
              'L' => 1,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أعيد صياغة الجمل بطريقة أجمل وأكثر تعبيرًا',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 3,
              'P' => 2,
              'Com' => 3,
              'L' => 1,
              'H' => 2,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أركز على أن تكون الفكرة واضحة للقارئ',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 2,
              'P' => 2,
              'Com' => 3,
              'L' => 2,
              'H' => 2,
              'Pr' => 2,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أراجع ترتيب الأفكار وتناسقها مع بعضها',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 2,
              'P' => 2,
              'Com' => 2,
              'L' => 1,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      1 => 
      array (
        'number' => 2,
        'text' => 'قرأت نصًا قصيرًا وشعرت أن وراءه معنى غير مباشر. ماذا تفعل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أحاول فهم المعنى المقصود وتحليل النص',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 3,
              'P' => 1,
              'Com' => 2,
              'L' => 1,
              'H' => 2,
              'Pr' => 2,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أبحث عن الأخطاء اللغوية في النص',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 1,
              'P' => 2,
              'Com' => 1,
              'L' => 1,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أفكر في الصور والتعبيرات التي استخدمها الكاتب',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 3,
              'P' => 1,
              'Com' => 2,
              'L' => 1,
              'H' => 2,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أركز على الرسالة التي يريد الكاتب إيصالها',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 2,
              'P' => 2,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
        ),
      ),
      2 => 
      array (
        'number' => 3,
        'text' => 'إذا طلب منك كتابة نص عن موضوع تختاره، أي أسلوب أقرب لك؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أكتب بطريقة واضحة ومباشرة',
            'weights' => 
            array (
              'A' => 1,
              'T' => 0,
              'C' => 2,
              'P' => 2,
              'Com' => 3,
              'L' => 1,
              'H' => 2,
              'Pr' => 2,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أستخدم أسلوبًا إبداعيًا وتعبيرات مختلفة',
            'weights' => 
            array (
              'A' => 1,
              'T' => 0,
              'C' => 3,
              'P' => 2,
              'Com' => 3,
              'L' => 1,
              'H' => 2,
              'Pr' => 1,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أهتم بأن تكون القواعد اللغوية صحيحة تمامًا',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 1,
              'P' => 2,
              'Com' => 2,
              'L' => 1,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أحاول أن أجعل النص مؤثرًا في القارئ',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 3,
              'P' => 2,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
        ),
      ),
      3 => 
      array (
        'number' => 4,
        'text' => 'عندما تقرأ قصة أو رواية، ما أكثر شيء يجذبك؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'طريقة الكاتب في بناء الشخصيات والأحداث',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 3,
              'P' => 2,
              'Com' => 2,
              'L' => 1,
              'H' => 2,
              'Pr' => 1,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'جمال اللغة والتعبيرات المستخدمة',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 3,
              'P' => 1,
              'Com' => 3,
              'L' => 1,
              'H' => 2,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'الفكرة أو الرسالة الموجودة خلف القصة',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 2,
              'P' => 1,
              'Com' => 3,
              'L' => 1,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'تسلسل الأحداث وتفاصيلها',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 2,
              'L' => 1,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      4 => 
      array (
        'number' => 5,
        'text' => 'وصلتك فقرة مكتوبة وفيها أخطاء كثيرة. ما أول شيء تفعله؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أحدد الأخطاء وأصححها واحدًا واحدًا',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 0,
              'P' => 3,
              'Com' => 1,
              'L' => 1,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أعيد كتابة الفقرة بأسلوب أفضل',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 3,
              'P' => 2,
              'Com' => 3,
              'L' => 1,
              'H' => 2,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أركز على فهم الفكرة قبل تعديل النص',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 1,
              'P' => 2,
              'Com' => 3,
              'L' => 1,
              'H' => 2,
              'Pr' => 2,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أراجع الجمل حتى تصبح واضحة وسهلة القراءة',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 2,
              'P' => 3,
              'Com' => 3,
              'L' => 1,
              'H' => 2,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      5 => 
      array (
        'number' => 6,
        'text' => 'لو كنت تتعلم لغة جديدة، ما الجزء الذي تستمتع به أكثر؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'استخدامها في الحديث مع الآخرين',
            'weights' => 
            array (
              'A' => 1,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'قراءة النصوص والقصص وفهمها',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 3,
              'P' => 2,
              'Com' => 3,
              'L' => 1,
              'H' => 2,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'مقارنة الكلمات والتراكيب بين اللغات',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 1,
              'P' => 2,
              'Com' => 3,
              'L' => 1,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'كتابة الجمل بطريقة صحيحة',
            'weights' => 
            array (
              'A' => 2,
              'T' => 1,
              'C' => 1,
              'P' => 2,
              'Com' => 3,
              'L' => 1,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      6 => 
      array (
        'number' => 7,
        'text' => 'أمامك نص باللغة الإنجليزية وتريد نقله إلى العربية. ماذا تهتم به أكثر؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أن يكون المعنى مطابقًا للنص الأصلي',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 3,
              'L' => 1,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أن تكون الترجمة طبيعية وسهلة للقارئ',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 2,
              'P' => 2,
              'Com' => 3,
              'L' => 1,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أن أحافظ على أسلوب الكاتب وتعبيراته',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 3,
              'P' => 2,
              'Com' => 3,
              'L' => 1,
              'H' => 2,
              'Pr' => 2,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أن تكون الكلمات والقواعد صحيحة تمامًا',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 1,
              'P' => 2,
              'Com' => 2,
              'L' => 1,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      7 => 
      array (
        'number' => 8,
        'text' => 'لو وجدت تعبيرًا باللغة الإنجليزية لا يمكن ترجمته حرفيًا، ماذا تفعل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أبحث عن المعنى المقصود ثم أجد التعبير المناسب بالعربية',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 2,
              'P' => 2,
              'Com' => 3,
              'L' => 1,
              'H' => 2,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أبحث عن أقرب ترجمة مباشرة للكلمات',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 0,
              'P' => 2,
              'Com' => 2,
              'L' => 1,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أحاول صياغته بطريقة تحافظ على أسلوب الكاتب',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 3,
              'P' => 2,
              'Com' => 3,
              'L' => 1,
              'H' => 2,
              'Pr' => 2,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أقارن بين أكثر من ترجمة وأختار الأنسب',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 2,
              'P' => 2,
              'Com' => 3,
              'L' => 1,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      8 => 
      array (
        'number' => 9,
        'text' => 'عندما تقرأ نصًا أدبيًا باللغة الإنجليزية، ما الذي يثير اهتمامك؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'الشخصيات والأحداث وطريقة بنائها',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 3,
              'P' => 2,
              'Com' => 2,
              'L' => 1,
              'H' => 2,
              'Pr' => 1,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'الكلمات والتعبيرات الجديدة',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 2,
              'P' => 2,
              'Com' => 3,
              'L' => 1,
              'H' => 1,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'المعاني والرموز الموجودة في النص',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 3,
              'P' => 1,
              'Com' => 2,
              'L' => 1,
              'H' => 2,
              'Pr' => 2,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'كيفية نقل الفكرة لو أردت شرحها بالعربية',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 2,
              'P' => 2,
              'Com' => 3,
              'L' => 1,
              'H' => 2,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      9 => 
      array (
        'number' => 10,
        'text' => 'إذا كان عليك اختيار لغة جديدة لتتعلمها، ما الذي يؤثر في اختيارك؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'استخدامها في التواصل مع عدد كبير من الناس',
            'weights' => 
            array (
              'A' => 1,
              'T' => 0,
              'C' => 1,
              'P' => 2,
              'Com' => 3,
              'L' => 2,
              'H' => 2,
              'Pr' => 1,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'جمال اللغة وطريقة التعبير بها',
            'weights' => 
            array (
              'A' => 1,
              'T' => 0,
              'C' => 3,
              'P' => 2,
              'Com' => 3,
              'L' => 1,
              'H' => 2,
              'Pr' => 1,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'توفر فرص لاستخدامها في مجالات مختلفة',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 2,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'سهولة تعلم قواعدها وكتابتها بشكل صحيح',
            'weights' => 
            array (
              'A' => 2,
              'T' => 1,
              'C' => 1,
              'P' => 2,
              'Com' => 2,
              'L' => 1,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      10 => 
      array (
        'number' => 11,
        'text' => 'في مشروع مدرسي عن حدث تاريخي، ما الشيء الذي تستمتع به أكثر؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'ترتيب الأحداث وفهم أسبابها ونتائجها',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 1,
              'P' => 2,
              'Com' => 2,
              'L' => 1,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'البحث عن صور وأدوات ومواقع مرتبطة بالحدث',
            'weights' => 
            array (
              'A' => 2,
              'T' => 1,
              'C' => 2,
              'P' => 3,
              'Com' => 1,
              'L' => 1,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'مقارنة الروايات والمصادر المختلفة',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 1,
              'P' => 1,
              'Com' => 2,
              'L' => 1,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'شرح الحدث للآخرين بطريقة واضحة',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 2,
              'P' => 2,
              'Com' => 3,
              'L' => 2,
              'H' => 2,
              'Pr' => 1,
            ),
          ),
        ),
      ),
      11 => 
      array (
        'number' => 12,
        'text' => 'لو زرت موقعًا أثريًا، ما الذي يجذبك أكثر؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'معرفة القصة التاريخية للمكان',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 1,
              'P' => 2,
              'Com' => 2,
              'L' => 1,
              'H' => 2,
              'Pr' => 2,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'ملاحظة المباني والأدوات والآثار الموجودة',
            'weights' => 
            array (
              'A' => 2,
              'T' => 1,
              'C' => 2,
              'P' => 3,
              'Com' => 1,
              'L' => 1,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'التفكير في كيفية اكتشاف وفهم الأشياء الموجودة',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 2,
              'P' => 3,
              'Com' => 1,
              'L' => 1,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'تخيل كيف كانت الحياة في ذلك المكان قديمًا',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 3,
              'P' => 2,
              'Com' => 2,
              'L' => 1,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
        ),
      ),
      12 => 
      array (
        'number' => 13,
        'text' => 'أمامك مصدران يرويان نفس الحدث التاريخي بطريقة مختلفة. ماذا تفعل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أقارن المعلومات وأبحث عن الأدلة الأقوى',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 1,
              'P' => 2,
              'Com' => 2,
              'L' => 1,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أبحث عن سبب اختلاف الروايتين',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 2,
              'P' => 1,
              'Com' => 2,
              'L' => 1,
              'H' => 2,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أركز على تسلسل الأحداث في كل رواية',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 1,
              'L' => 1,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أحاول شرح الاختلاف بطريقة يفهمها الآخرون',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 2,
              'P' => 2,
              'Com' => 3,
              'L' => 2,
              'H' => 2,
              'Pr' => 1,
            ),
          ),
        ),
      ),
      13 => 
      array (
        'number' => 14,
        'text' => 'عند دراسة قضية تاريخية مرتبطة بمنطقة وصراع سياسي، ما الذي يثير اهتمامك؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'تسلسل الأحداث والأسباب التاريخية',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 1,
              'P' => 2,
              'Com' => 2,
              'L' => 2,
              'H' => 2,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'مواقف الأطراف المختلفة وأسبابها',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 2,
              'P' => 1,
              'Com' => 3,
              'L' => 3,
              'H' => 2,
              'Pr' => 1,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'تأثير القضية على المجتمع والناس',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 2,
              'P' => 2,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'الأدلة والمصادر التي يمكن الاعتماد عليها',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 1,
              'P' => 2,
              'Com' => 2,
              'L' => 1,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      14 => 
      array (
        'number' => 15,
        'text' => 'عندما تنظر إلى خريطة لمنطقة جديدة، ما الذي يلفت انتباهك؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'موقع المدن والمناطق وعلاقتها ببعضها',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 1,
              'P' => 3,
              'Com' => 1,
              'L' => 1,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'طبيعة المكان والبيئة والسكان',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 2,
              'P' => 3,
              'Com' => 2,
              'L' => 1,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'طريقة عرض البيانات والمعلومات على الخريطة',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 1,
              'P' => 3,
              'Com' => 1,
              'L' => 1,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'التفكير في سبب وجود المدن أو الطرق في أماكنها',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 2,
              'P' => 3,
              'Com' => 1,
              'L' => 1,
              'H' => 1,
              'Pr' => 2,
            ),
          ),
        ),
      ),
      15 => 
      array (
        'number' => 16,
        'text' => 'لو أعطيتك مجموعة بيانات عن مناطق مختلفة، كيف تفضل عرضها؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'على خريطة توضح توزيع البيانات',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 1,
              'P' => 3,
              'Com' => 1,
              'L' => 1,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'في جدول مرتب وسهل القراءة',
            'weights' => 
            array (
              'A' => 2,
              'T' => 2,
              'C' => 0,
              'P' => 2,
              'Com' => 1,
              'L' => 1,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'بشرح يوضح الاختلافات بين المناطق',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 2,
              'P' => 2,
              'Com' => 3,
              'L' => 1,
              'H' => 2,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'برسوم أو طريقة بصرية تجعل المعلومات أوضح',
            'weights' => 
            array (
              'A' => 2,
              'T' => 2,
              'C' => 3,
              'P' => 3,
              'Com' => 2,
              'L' => 1,
              'H' => 2,
              'Pr' => 2,
            ),
          ),
        ),
      ),
      16 => 
      array (
        'number' => 17,
        'text' => 'لو طُلب منك دراسة سبب اختلاف السكان بين منطقتين، ماذا تفعل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أبحث في طبيعة المكان والمناخ والموارد',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 2,
              'P' => 3,
              'Com' => 2,
              'L' => 1,
              'H' => 2,
              'Pr' => 2,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أدرس العوامل الاجتماعية والاقتصادية التي تؤثر عليهم',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 1,
              'P' => 2,
              'Com' => 3,
              'L' => 1,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أستخدم خريطة وبيانات لمقارنة المنطقتين',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 1,
              'P' => 3,
              'Com' => 1,
              'L' => 1,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أسأل السكان عن تجاربهم واحتياجاتهم',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 1,
              'P' => 2,
              'Com' => 3,
              'L' => 1,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
        ),
      ),
      17 => 
      array (
        'number' => 18,
        'text' => 'لاحظت أن مجموعة من الطلاب تواجه مشكلة اجتماعية متكررة. ما الذي يهمك أكثر؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'فهم أسباب المشكلة وتأثيرها على المجموعة',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 1,
              'P' => 2,
              'Com' => 3,
              'L' => 1,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'التعامل مع كل شخص ومساعدته في مشكلته',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'جمع معلومات عن المشكلة ومقارنتها بمشكلات مشابهة',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 1,
              'P' => 2,
              'Com' => 2,
              'L' => 1,
              'H' => 2,
              'Pr' => 3,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'وضع خطوات عملية لمساعدة الأشخاص المتضررين',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 3,
              'L' => 3,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
        ),
      ),
      18 => 
      array (
        'number' => 19,
        'text' => 'إذا أردت فهم مشكلة اجتماعية منتشرة في المجتمع، ماذا تفعل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أبحث عن أسبابها وعلاقتها بالمجتمع',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 1,
              'P' => 2,
              'Com' => 2,
              'L' => 1,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أتحدث مع الأشخاص الذين يعيشون المشكلة',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 1,
              'P' => 2,
              'Com' => 3,
              'L' => 1,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أبحث عن حلول عملية تساعد المتضررين',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 3,
              'L' => 3,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أقارن البيانات والنتائج لمعرفة الأنماط',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 1,
              'P' => 2,
              'Com' => 2,
              'L' => 1,
              'H' => 2,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      19 => 
      array (
        'number' => 20,
        'text' => 'لو طلب منك مساعدة شخص يواجه مشكلة في حياته اليومية، ماذا تفعل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أستمع له وأحاول فهم احتياجاته',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 1,
              'P' => 2,
              'Com' => 3,
              'L' => 1,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أبحث عن الجهات أو الخدمات التي يمكن أن تساعده',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 0,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أحاول معرفة السبب الأوسع للمشكلة',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 1,
              'P' => 2,
              'Com' => 2,
              'L' => 1,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أضع معه خطوات عملية لتحسين وضعه',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 3,
              'L' => 3,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
        ),
      ),
      20 => 
      array (
        'number' => 21,
        'text' => 'صدر قرار جديد يؤثر على حياة الناس. ما أول شيء يثير اهتمامك؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'لماذا اتُخذ القرار ومن يقف وراءه؟',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 1,
              'P' => 1,
              'Com' => 3,
              'L' => 3,
              'H' => 2,
              'Pr' => 1,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'كيف سيؤثر القرار على المجتمع؟',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 2,
              'P' => 2,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'ما المعلومات والأدلة التي بُني عليها القرار؟',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 1,
              'P' => 2,
              'Com' => 2,
              'L' => 2,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'كيف يمكن شرح القرار للناس والتأثير في آرائهم؟',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 2,
              'P' => 2,
              'Com' => 3,
              'L' => 3,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
        ),
      ),
      21 => 
      array (
        'number' => 22,
        'text' => 'في نقاش حول قضية عامة، أي دور يناسبك أكثر؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'تحليل الأسباب والنتائج',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 1,
              'P' => 2,
              'Com' => 2,
              'L' => 2,
              'H' => 1,
              'Pr' => 2,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'عرض القضية وإقناع الآخرين بوجهة النظر',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 2,
              'P' => 2,
              'Com' => 3,
              'L' => 3,
              'H' => 2,
              'Pr' => 1,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'متابعة ردود فعل المجتمع تجاه القضية',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 1,
              'P' => 2,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'مقارنة مواقف الأطراف المختلفة',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 1,
              'P' => 1,
              'Com' => 3,
              'L' => 3,
              'H' => 2,
              'Pr' => 2,
            ),
          ),
        ),
      ),
      22 => 
      array (
        'number' => 23,
        'text' => 'لو طُلب منك نشر فكرة مهمة بين مجموعة من الناس، ماذا تفعل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أشرح الفكرة بطريقة بسيطة ومقنعة',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 2,
              'P' => 2,
              'Com' => 3,
              'L' => 3,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أبحث عن أفضل وسيلة للوصول إلى الجمهور',
            'weights' => 
            array (
              'A' => 2,
              'T' => 2,
              'C' => 3,
              'P' => 3,
              'Com' => 3,
              'L' => 3,
              'H' => 2,
              'Pr' => 1,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أتأكد من صحة المعلومات قبل نشرها',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 1,
              'P' => 2,
              'Com' => 3,
              'L' => 1,
              'H' => 2,
              'Pr' => 3,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أربط الفكرة بمشكلات الناس واحتياجاتهم',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 2,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
        ),
      ),
      23 => 
      array (
        'number' => 24,
        'text' => 'عندما تقرأ موضوعًا دينيًا، أي جانب يجذبك أكثر؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'فهم الفكرة وأصولها وأسبابها',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 1,
              'P' => 1,
              'Com' => 2,
              'L' => 2,
              'H' => 2,
              'Pr' => 2,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'معرفة الأحكام وكيف يمكن تطبيقها',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 0,
              'P' => 3,
              'Com' => 2,
              'L' => 1,
              'H' => 3,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'مقارنة الآراء المختلفة حول الموضوع',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 2,
              'P' => 1,
              'Com' => 3,
              'L' => 1,
              'H' => 2,
              'Pr' => 2,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'التفكير في كيفية شرح الموضوع للناس',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 2,
              'P' => 2,
              'Com' => 3,
              'L' => 3,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
        ),
      ),
      24 => 
      array (
        'number' => 25,
        'text' => 'عندما تدرس موضوعًا دينيًا، ماذا تفضل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'التعمق في الأفكار والأسس التي يقوم عليها',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 1,
              'P' => 1,
              'Com' => 2,
              'L' => 2,
              'H' => 2,
              'Pr' => 2,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'دراسة الموضوع من أكثر من جانب ومصدر',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 2,
              'P' => 2,
              'Com' => 3,
              'L' => 1,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'معرفة كيفية تطبيقه في مواقف الحياة',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 2,
              'L' => 1,
              'H' => 3,
              'Pr' => 3,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'التفكير في كيفية تقديمه للآخرين',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 3,
              'P' => 2,
              'Com' => 3,
              'L' => 3,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
        ),
      ),
      25 => 
      array (
        'number' => 26,
        'text' => 'لو طُلب منك البحث عن موضوع يجمع بين التاريخ والمجتمع والسياسة، ماذا تفعل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أركز على تسلسل الأحداث وأسبابها',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 1,
              'P' => 2,
              'Com' => 2,
              'L' => 2,
              'H' => 2,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أدرس مواقف الأطراف وتأثيرها السياسي',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 2,
              'P' => 1,
              'Com' => 3,
              'L' => 3,
              'H' => 2,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أبحث في تأثير الأحداث على الناس والمجتمع',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 1,
              'P' => 2,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أقارن المصادر والروايات المختلفة',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 1,
              'P' => 1,
              'Com' => 2,
              'L' => 1,
              'H' => 2,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      26 => 
      array (
        'number' => 27,
        'text' => 'لو كان لديك مشروع عن منطقة معينة، ما المهمة التي تفضلها؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'دراسة السكان والبيئة وطبيعة المنطقة',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 2,
              'P' => 3,
              'Com' => 2,
              'L' => 1,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'إنشاء خريطة تحتوي على بيانات المنطقة',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 1,
              'P' => 3,
              'Com' => 1,
              'L' => 1,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'دراسة تاريخ المنطقة وتطورها',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 1,
              'P' => 2,
              'Com' => 2,
              'L' => 1,
              'H' => 2,
              'Pr' => 3,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'دراسة المشكلات الاجتماعية التي يواجهها سكان المنطقة',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 1,
              'P' => 2,
              'Com' => 3,
              'L' => 1,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
        ),
      ),
      27 => 
      array (
        'number' => 28,
        'text' => 'لو أردت شرح فكرة معقدة لشخص آخر، ماذا تفعل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أبسطها إلى خطوات واضحة',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 2,
              'Pr' => 2,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أستخدم أمثلة وقصصًا لتوضيحها',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 3,
              'P' => 2,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أتأكد أولًا من دقة المعلومات والتفاصيل',
            'weights' => 
            array (
              'A' => 3,
              'T' => 1,
              'C' => 1,
              'P' => 2,
              'Com' => 2,
              'L' => 1,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أحاول معرفة مستوى الشخص وطريقة الفهم المناسبة له',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 1,
              'P' => 2,
              'Com' => 3,
              'L' => 1,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
        ),
      ),
      28 => 
      array (
        'number' => 29,
        'text' => 'أمامك موضوع يمكن دراسته من أكثر من زاوية. كيف تختار طريقة البحث؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أجمع المعلومات وأقارن بينها',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 1,
              'P' => 2,
              'Com' => 2,
              'L' => 1,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أركز على الجانب الإنساني وتأثير الموضوع على الناس',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 2,
              'P' => 2,
              'Com' => 3,
              'L' => 1,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أبحث عن الطريقة الأكثر إبداعًا لعرض الموضوع',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 3,
              'P' => 2,
              'Com' => 3,
              'L' => 2,
              'H' => 2,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أستخدم خرائط أو بيانات إذا كانت ستوضح الصورة',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 2,
              'P' => 3,
              'Com' => 1,
              'L' => 1,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      29 => 
      array (
        'number' => 30,
        'text' => 'لو اخترت مشروعًا طويلًا تعمل عليه بنفسك، أي مشروع يجذبك أكثر؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'تحليل مجموعة من النصوص واكتشاف الأفكار والأساليب فيها',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 3,
              'P' => 2,
              'Com' => 2,
              'L' => 1,
              'H' => 2,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'دراسة أحداث تاريخية ومقارنة المصادر المتعلقة بها',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 1,
              'P' => 2,
              'Com' => 2,
              'L' => 1,
              'H' => 2,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'دراسة مشكلة اجتماعية وفهم أسبابها وتأثيرها على الناس',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 1,
              'P' => 2,
              'Com' => 3,
              'L' => 1,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'إنشاء خريطة تحتوي على معلومات وتحليلات عن منطقة معينة',
            'weights' => 
            array (
              'A' => 3,
              'T' => 3,
              'C' => 1,
              'P' => 3,
              'Com' => 1,
              'L' => 1,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
        ),
      ),
    ),
  ),
  'F13' => 
  array (
    'family_code' => 'F13',
    'name' => 'الرياضة والعلوم الحركية',
    'questions' => 
    array (
      0 => 
      array (
        'number' => 1,
        'text' => 'لو طلب منك شخص أن تساعد مجموعة من الطلاب على تعلم رياضة جديدة، ماذا تفضل أن تفعل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أشرح لهم المهارة خطوة بخطوة وأتابع تطبيقهم',
            'weights' => 
            array (
              'A' => 1,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أضع لهم برنامجًا تدريبيًا لرفع مستواهم والوصول لأفضل أداء',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 2,
              'L' => 3,
              'H' => 2,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أتركهم يجربون بأنفسهم وأركز على المتعة',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 2,
              'P' => 3,
              'Com' => 2,
              'L' => 1,
              'H' => 2,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أركز على معرفة أسباب اختلاف مستوى كل طالب',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 1,
              'P' => 2,
              'Com' => 1,
              'L' => 1,
              'H' => 1,
              'Pr' => 2,
            ),
          ),
        ),
      ),
      1 => 
      array (
        'number' => 2,
        'text' => 'أي موقف تستمتع به أكثر؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'تعليم مجموعة من الطلاب أساسيات لعبة رياضية',
            'weights' => 
            array (
              'A' => 1,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'إعداد لاعب ليستعد لمنافسة مهمة',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 2,
              'L' => 3,
              'H' => 2,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'المشاركة في نشاط رياضي مع الأصدقاء',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 2,
              'P' => 3,
              'Com' => 2,
              'L' => 1,
              'H' => 2,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'تحليل سبب ضعف أداء لاعب ومحاولة تحسينه',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 1,
              'L' => 2,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      2 => 
      array (
        'number' => 3,
        'text' => 'لو كان لديك فريق رياضي مستواه ضعيف، ما الشيء الذي يجذبك أكثر؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'وضع خطة تدريب لتحسين أدائهم',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 1,
              'L' => 3,
              'H' => 2,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'تعليمهم أساسيات الرياضة بطريقة سهلة',
            'weights' => 
            array (
              'A' => 1,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'تشجيعهم على ممارسة الرياضة والاستمرار فيها',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'دراسة الأخطاء التي يرتكبونها أثناء اللعب',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 1,
              'L' => 2,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      3 => 
      array (
        'number' => 4,
        'text' => 'أي نتيجة ستشعرك بالإنجاز أكثر؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أن يتحسن أداء لاعب بشكل واضح في المنافسات',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 1,
              'L' => 3,
              'H' => 2,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أن يتعلم الطلاب مهارة رياضية كانوا يجدونها صعبة',
            'weights' => 
            array (
              'A' => 1,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أن تصبح المجموعة أكثر نشاطًا وحبًا للرياضة',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 2,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أن تصل إلى أفضل طريقة لتطوير أداء الفريق',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 1,
              'L' => 3,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      4 => 
      array (
        'number' => 5,
        'text' => 'عند تدريب شخص على مهارة رياضية، ما الذي تميل إليه؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أضع له تمارين متدرجة وأتابع تقدمه',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 1,
              'L' => 3,
              'H' => 2,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أشرح له المهارة بطريقة بسيطة ثم أساعده على تطبيقها',
            'weights' => 
            array (
              'A' => 1,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أجعله يجرب عدة طرق حتى يجد الطريقة المناسبة',
            'weights' => 
            array (
              'A' => 1,
              'T' => 0,
              'C' => 3,
              'P' => 3,
              'Com' => 2,
              'L' => 1,
              'H' => 2,
              'Pr' => 2,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أركز على تشجيعه حتى لا يشعر بالإحباط',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
        ),
      ),
      5 => 
      array (
        'number' => 6,
        'text' => 'إذا كان عليك اختيار دور في نادٍ رياضي، أي دور يبدو أقرب لك؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'مدرب يضع خططًا لتحسين أداء اللاعبين',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 2,
              'L' => 3,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'مدرب/معلم يساعد الطلاب على تعلم الرياضة',
            'weights' => 
            array (
              'A' => 1,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'شخص ينظم أنشطة رياضية متنوعة للمشاركين',
            'weights' => 
            array (
              'A' => 1,
              'T' => 0,
              'C' => 2,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'شخص يتابع احتياجات المشاركين ويساعدهم على الاستمرار',
            'weights' => 
            array (
              'A' => 1,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
        ),
      ),
      6 => 
      array (
        'number' => 7,
        'text' => 'لو أعطيتك مجموعة من اللاعبين لمدة ثلاثة أشهر، ماذا ستفعل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أضع أهدافًا واضحة لكل لاعب وأتابع تطوره',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 1,
              'L' => 3,
              'H' => 2,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أعلمهم المهارات الأساسية وأتأكد من فهمهم لها',
            'weights' => 
            array (
              'A' => 1,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أركز على جعلهم يحبون النشاط الرياضي',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 2,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أقارن أداءهم وأبحث عن نقاط القوة والضعف',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 1,
              'L' => 2,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      7 => 
      array (
        'number' => 8,
        'text' => 'ما الذي تفضله أكثر في العمل الرياضي؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'التعامل مع طلاب بأعمار ومستويات مختلفة',
            'weights' => 
            array (
              'A' => 1,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'التعامل مع لاعبين لديهم أهداف أداء محددة',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 2,
              'L' => 3,
              'H' => 2,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'تنظيم أنشطة جماعية ممتعة',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 2,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'تحليل النتائج وتعديل البرنامج التدريبي',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 1,
              'L' => 3,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      8 => 
      array (
        'number' => 9,
        'text' => 'إذا لم يتحسن أداء لاعب رغم التدريب، ماذا تفعل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أبحث عن سبب المشكلة وأغير خطة التدريب',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 1,
              'L' => 3,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أشرح له المهارة مرة أخرى بطريقة مختلفة',
            'weights' => 
            array (
              'A' => 1,
              'T' => 0,
              'C' => 2,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أشجعه وأحاول معرفة ما الذي يصعب عليه',
            'weights' => 
            array (
              'A' => 1,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أعطيه نشاطًا أسهل حتى يستعيد ثقته',
            'weights' => 
            array (
              'A' => 1,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
        ),
      ),
      9 => 
      array (
        'number' => 10,
        'text' => 'أي نوع من الأهداف يجذبك أكثر؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أن يتعلم أكبر عدد من الطلاب مهارة رياضية بشكل صحيح',
            'weights' => 
            array (
              'A' => 1,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أن يحقق اللاعب أفضل زمن أو نتيجة ممكنة',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 1,
              'L' => 3,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أن تصبح المجموعة أكثر نشاطًا وحيوية',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 2,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أن أكتشف أفضل طريقة لتطوير مستوى كل فرد',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 1,
              'L' => 3,
              'H' => 2,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      10 => 
      array (
        'number' => 11,
        'text' => 'عندما ترى شخصًا يمارس تمرينًا بطريقة خاطئة، ماذا تفعل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أصحح له الحركة وأشرح له الطريقة الصحيحة',
            'weights' => 
            array (
              'A' => 1,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أحلل سبب الخطأ وأعدل برنامجه التدريبي',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 1,
              'L' => 3,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أنبهه بشكل بسيط حتى لا يتعرض للإصابة',
            'weights' => 
            array (
              'A' => 1,
              'T' => 0,
              'C' => 0,
              'P' => 3,
              'Com' => 3,
              'L' => 1,
              'H' => 3,
              'Pr' => 3,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أراقب الأداء أكثر قبل أن أقرر سبب المشكلة',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 1,
              'L' => 2,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      11 => 
      array (
        'number' => 12,
        'text' => 'أي نشاط تفضل تنظيمه؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'يوم رياضي لطلاب المدرسة',
            'weights' => 
            array (
              'A' => 1,
              'T' => 0,
              'C' => 2,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'معسكر تدريبي لفريق يستعد لبطولة',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 2,
              'L' => 3,
              'H' => 2,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'فعالية رياضية ترفيهية للجميع',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 3,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'برنامج تدريبي متخصص لفئة محددة',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 1,
              'L' => 3,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      12 => 
      array (
        'number' => 13,
        'text' => 'لو طلب منك تقييم مجموعة من الطلاب، ما الذي يهمك أكثر؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'هل تعلموا المهارة الرياضية المطلوبة؟',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'مقدار التحسن في الأداء والنتائج',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 1,
              'L' => 3,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'مدى مشاركتهم واستمتاعهم بالنشاط',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 2,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'مدى التزامهم بالتعليمات والحركات الصحيحة',
            'weights' => 
            array (
              'A' => 1,
              'T' => 0,
              'C' => 0,
              'P' => 3,
              'Com' => 2,
              'L' => 2,
              'H' => 3,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      13 => 
      array (
        'number' => 14,
        'text' => 'أي موقف يشبهك أكثر؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أشرح فكرة لشخص حتى يفهمها ويطبقها',
            'weights' => 
            array (
              'A' => 1,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أضع خطة وأتابع نتائجها حتى نصل لهدف معين',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 1,
              'L' => 3,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أشجع مجموعة على المشاركة في نشاط',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 2,
              'P' => 3,
              'Com' => 3,
              'L' => 3,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أبحث عن طريقة جديدة تجعل التدريب أكثر فعالية',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 3,
              'P' => 3,
              'Com' => 1,
              'L' => 3,
              'H' => 1,
              'Pr' => 2,
            ),
          ),
        ),
      ),
      14 => 
      array (
        'number' => 15,
        'text' => 'إذا كان لديك لاعب ممتاز، ما الشيء الذي ستفكر فيه أولًا؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'كيف أرفع مستواه أكثر؟',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 1,
              'L' => 3,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'كيف أساعده على تعليم الآخرين ما يعرفه؟',
            'weights' => 
            array (
              'A' => 1,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'كيف أحافظ على حماسه واستمراره؟',
            'weights' => 
            array (
              'A' => 1,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 3,
              'L' => 3,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'كيف أحلل أداءه لأعرف أين يمكن أن يتطور؟',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 1,
              'L' => 3,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      15 => 
      array (
        'number' => 16,
        'text' => 'أي نوع من المتابعة تفضله؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'متابعة تقدم الطلاب في تعلم المهارات',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'متابعة نتائج اللاعبين أسبوعًا بعد أسبوع',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 1,
              'L' => 3,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'متابعة مشاركة الأشخاص في الأنشطة الرياضية',
            'weights' => 
            array (
              'A' => 1,
              'T' => 0,
              'C' => 2,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'متابعة الالتزام ببرنامج تدريبي محدد',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 1,
              'L' => 3,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      16 => 
      array (
        'number' => 17,
        'text' => 'لو كان لديك 20 شخصًا بمستويات مختلفة، ماذا تفضل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'تصميم نشاط يناسب المجموعة كلها',
            'weights' => 
            array (
              'A' => 1,
              'T' => 0,
              'C' => 2,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'تقسيمهم ووضع خطة مناسبة لمستوى كل مجموعة',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 1,
              'L' => 3,
              'H' => 2,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'تعليمهم المهارات الأساسية بالتدريج',
            'weights' => 
            array (
              'A' => 1,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 3,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'اختيار الأفضل وتجهيزه للمنافسات',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 1,
              'L' => 3,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      17 => 
      array (
        'number' => 18,
        'text' => 'ما الذي يثير اهتمامك أكثر عند مشاهدة مباراة؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'طريقة أداء اللاعبين وكيف يمكن تحسينها',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 1,
              'L' => 3,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'كيف يمكن شرح المهارات الموجودة للطلاب',
            'weights' => 
            array (
              'A' => 1,
              'T' => 0,
              'C' => 2,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'الحماس والتفاعل بين المشاركين',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 2,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'مقارنة أداء الفريقين ومعرفة نقاط القوة والضعف',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 1,
              'L' => 2,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      18 => 
      array (
        'number' => 19,
        'text' => 'إذا فاز فريقك بمباراة، ماذا تفكر بعد ذلك؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'كيف نحافظ على المستوى ونطوره أكثر؟',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 1,
              'L' => 3,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'كيف أشرح للاعبين ما الذي جعل الأداء ناجحًا؟',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'كيف نحافظ على الحماس والاستمتاع بالرياضة؟',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 2,
              'P' => 3,
              'Com' => 3,
              'L' => 3,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'ما الأخطاء التي ما زالت تحتاج إلى تحسين؟',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 1,
              'L' => 3,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      19 => 
      array (
        'number' => 20,
        'text' => 'أي نوع من الخطط تحب أكثر؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'خطة تدريبية تحتوي على أهداف وتمارين ومراحل',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 1,
              'L' => 3,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'خطة تعليمية لتدريس مهارة رياضية',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'برنامج أنشطة رياضية متنوعة',
            'weights' => 
            array (
              'A' => 1,
              'T' => 0,
              'C' => 2,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'جدول يوازن بين النشاط والمتعة والمشاركة',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 2,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
        ),
      ),
      20 => 
      array (
        'number' => 21,
        'text' => 'لو أعطيتك لاعبًا يريد الاستعداد لبطولة، ما أول شيء ستفعله؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أحدد مستواه وأضع أهدافًا واضحة للتطور',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 1,
              'L' => 3,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أشرح له المهارات التي يحتاجها',
            'weights' => 
            array (
              'A' => 1,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أشجعه على الالتزام والاستمرار',
            'weights' => 
            array (
              'A' => 1,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 3,
              'L' => 3,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أبحث عن طريقة تجعل التدريب مناسبًا له',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 3,
              'P' => 3,
              'Com' => 1,
              'L' => 3,
              'H' => 1,
              'Pr' => 2,
            ),
          ),
        ),
      ),
      21 => 
      array (
        'number' => 22,
        'text' => 'لو طلب منك تعليم الأطفال رياضة، ماذا تفضل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'تبسيط المهارات وتحويل التعلم إلى نشاط ممتع',
            'weights' => 
            array (
              'A' => 1,
              'T' => 0,
              'C' => 3,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'وضع برنامج صارم لرفع الأداء بسرعة',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 1,
              'L' => 3,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'التركيز على المشاركة والحركة الصحيحة',
            'weights' => 
            array (
              'A' => 1,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 3,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'متابعة تطور كل طفل وتعديل طريقة الشرح',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      22 => 
      array (
        'number' => 23,
        'text' => 'أي نوع من المشكلات تستمتع بحلها؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'لماذا لا يتطور أداء لاعب رغم التدريب؟',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 1,
              'L' => 3,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'كيف أشرح مهارة صعبة بطريقة يفهمها الطلاب؟',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 3,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'كيف أجعل النشاط الرياضي ممتعًا للجميع؟',
            'weights' => 
            array (
              'A' => 1,
              'T' => 0,
              'C' => 3,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'كيف أرفع مشاركة المجموعة في النشاط؟',
            'weights' => 
            array (
              'A' => 1,
              'T' => 0,
              'C' => 2,
              'P' => 3,
              'Com' => 3,
              'L' => 3,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
        ),
      ),
      23 => 
      array (
        'number' => 24,
        'text' => 'عندما تعمل مع فريق، أي دور تميل إليه؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'وضع الخطة ومتابعة تنفيذها',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 1,
              'L' => 3,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'شرح المهارات والتأكد من فهم الجميع',
            'weights' => 
            array (
              'A' => 1,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'تشجيع الجميع والمحافظة على روح الفريق',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 3,
              'L' => 3,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'مراقبة الأداء واكتشاف نقاط الضعف',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 1,
              'L' => 2,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      24 => 
      array (
        'number' => 25,
        'text' => 'لو لاحظت أن شخصًا فقد حماسه للرياضة، ماذا تفعل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أحاول معرفة السبب وأساعده بطريقة تناسبه',
            'weights' => 
            array (
              'A' => 1,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أعدل البرنامج التدريبي وأضع أهدافًا جديدة',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 1,
              'L' => 3,
              'H' => 2,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أضيف أنشطة ممتعة ومتنوعة',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 3,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أضع له تحديات جديدة لرفع مستواه',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 1,
              'L' => 3,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      25 => 
      array (
        'number' => 26,
        'text' => 'ما الذي تفضله أكثر؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'رؤية طالب يتعلم مهارة لأول مرة',
            'weights' => 
            array (
              'A' => 1,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'رؤية لاعب يتجاوز رقمه السابق',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 1,
              'L' => 3,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'رؤية مجموعة تستمتع بممارسة الرياضة',
            'weights' => 
            array (
              'A' => 0,
              'T' => 0,
              'C' => 2,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'اكتشاف سبب تحسن أو تراجع أداء شخص',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 1,
              'L' => 2,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      26 => 
      array (
        'number' => 27,
        'text' => 'إذا كان أمامك برنامج رياضي جاهز، ماذا تفضل أن تفعل؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'أطبقه كما هو وأتابع النتائج',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 0,
              'P' => 3,
              'Com' => 1,
              'L' => 2,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'أعدله حسب مستوى الأشخاص الذين أعمل معهم',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 2,
              'L' => 3,
              'H' => 2,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'أشرحه للمشاركين بطريقة سهلة',
            'weights' => 
            array (
              'A' => 1,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'أضيف أنشطة تجعل المشاركة أكثر متعة',
            'weights' => 
            array (
              'A' => 1,
              'T' => 0,
              'C' => 3,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 1,
            ),
          ),
        ),
      ),
      27 => 
      array (
        'number' => 28,
        'text' => 'أي بيئة عمل رياضية تبدو أكثر جذبًا لك؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'مدرسة فيها طلاب وأنشطة رياضية متنوعة',
            'weights' => 
            array (
              'A' => 1,
              'T' => 0,
              'C' => 2,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'نادٍ رياضي فيه لاعبون يستعدون للمنافسات',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 2,
              'L' => 3,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'مركز نشاط بدني للمجتمع',
            'weights' => 
            array (
              'A' => 1,
              'T' => 0,
              'C' => 2,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'فريق يحتاج إلى خطة لتحسين نتائجه',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 1,
              'L' => 3,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      28 => 
      array (
        'number' => 29,
        'text' => 'لو حقق أحد الأشخاص تقدمًا كبيرًا، ما الذي تريد معرفته؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'ما الذي ساعده على تحسين أدائه؟',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 1,
              'L' => 3,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'كيف يمكن أن أشرح تجربته للآخرين؟',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'كيف يمكن تشجيع الآخرين على الوصول لنفس المستوى؟',
            'weights' => 
            array (
              'A' => 1,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 3,
              'L' => 3,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'ما التمرينات أو الأساليب التي ساعدته؟',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 1,
              'L' => 3,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
        ),
      ),
      29 => 
      array (
        'number' => 30,
        'text' => 'لو كان عليك اختيار مشروع رياضي في المدرسة أو النادي، أي مشروع تختار؟',
        'options' => 
        array (
          0 => 
          array (
            'code' => 'A',
            'text' => 'تصميم برنامج لتعليم الطلاب مهارات رياضية مختلفة',
            'weights' => 
            array (
              'A' => 2,
              'T' => 0,
              'C' => 2,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 3,
            ),
          ),
          1 => 
          array (
            'code' => 'B',
            'text' => 'تصميم خطة تدريب لفريق للاستعداد لبطولة',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 1,
              'L' => 3,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
          2 => 
          array (
            'code' => 'C',
            'text' => 'تنظيم أنشطة رياضية تشجع الجميع على الحركة',
            'weights' => 
            array (
              'A' => 1,
              'T' => 0,
              'C' => 3,
              'P' => 3,
              'Com' => 3,
              'L' => 2,
              'H' => 3,
              'Pr' => 2,
            ),
          ),
          3 => 
          array (
            'code' => 'D',
            'text' => 'تحليل أداء الفريق وتحديد نقاط التحسين',
            'weights' => 
            array (
              'A' => 3,
              'T' => 0,
              'C' => 1,
              'P' => 3,
              'Com' => 1,
              'L' => 3,
              'H' => 1,
              'Pr' => 3,
            ),
          ),
        ),
      ),
    ),
  ),
);
    }
}
