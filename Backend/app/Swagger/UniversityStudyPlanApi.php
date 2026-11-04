<?php

namespace App\Swagger;

use OpenApi\Attributes as OA;

#[OA\Tag(
    name: 'University - Study Plans',
    description: 'Study plan management APIs for the authenticated university'
)]
#[OA\Schema(
    schema: 'UniversityStudyPlan',
    type: 'object',
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 21),
        new OA\Property(property: 'title', type: 'string', example: 'خطة 2026'),
        new OA\Property(property: 'major_id', type: 'integer', example: 149),
        new OA\Property(property: 'major', type: 'string', nullable: true),
        new OA\Property(property: 'academic_year', type: 'integer', example: 2026),
        new OA\Property(property: 'input_method', type: 'string', example: 'ai'),
        new OA\Property(property: 'status', type: 'string', example: 'extracted'),
        new OA\Property(property: 'total_credit_hours', type: 'integer', nullable: true),
        new OA\Property(property: 'processing_error', type: 'string', nullable: true),
        new OA\Property(property: 'source_pdf_original_name', type: 'string', nullable: true),
        new OA\Property(property: 'confirmed_at', type: 'string', format: 'date-time', nullable: true),
        new OA\Property(
            property: 'years',
            type: 'array',
            items: new OA\Items(type: 'object')
        )
    ]
)]
class UniversityStudyPlanApi
{
    #[OA\Get(
        path: '/api/university/study-plans',
        operationId: 'getUniversityStudyPlans',
        summary: 'جلب الخطط الدراسية الخاصة بالجامعة',
        tags: ['University - Study Plans'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(
                name: 'per_page',
                in: 'query',
                required: false,
                schema: new OA\Schema(type: 'integer', minimum: 1, maximum: 100, default: 20)
            ),
            new OA\Parameter(
                name: 'page',
                in: 'query',
                required: false,
                schema: new OA\Schema(type: 'integer', minimum: 1, default: 1)
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'تم جلب الخطط الدراسية بنجاح',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(
                            property: 'data',
                            type: 'array',
                            items: new OA\Items(ref: '#/components/schemas/UniversityStudyPlan')
                        ),
                        new OA\Property(property: 'meta', type: 'object')
                    ]
                )
            ),
            new OA\Response(
                response: 401,
                description: 'غير مصرح - يلزم تسجيل الدخول',
                content: new OA\JsonContent(ref: '#/components/schemas/ApiErrorResponse')
            ),
            new OA\Response(
                response: 403,
                description: 'غير مصرح - يتطلب دور الجامعة وصلاحية إدارة المحتوى الأكاديمي',
                content: new OA\JsonContent(ref: '#/components/schemas/ApiErrorResponse')
            ),
            new OA\Response(
                response: 422,
                description: 'بيانات التصفح غير صالحة',
                content: new OA\JsonContent(ref: '#/components/schemas/ApiValidationErrorResponse')
            )
        ]
    )]
    public function index(): void
    {
    }

    #[OA\Post(
        path: '/api/university/study-plans',
        operationId: 'uploadUniversityStudyPlan',
        summary: 'رفع ملف PDF واستخراج الخطة الدراسية باستخدام الذكاء الاصطناعي',
        description: 'يرفع الملف وينشئ سجلًا للخطة ثم يبدأ معالجتها. يجب مراجعة البيانات قبل التأكيد النهائي.',
        tags: ['University - Study Plans'],
        security: [['sanctum' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: 'multipart/form-data',
                schema: new OA\Schema(
                    type: 'object',
                    required: ['major_id', 'academic_year', 'file'],
                    properties: [
                        new OA\Property(property: 'major_id', type: 'integer', example: 149),
                        new OA\Property(property: 'academic_year', type: 'integer', example: 2026),
                        new OA\Property(property: 'strict', type: 'boolean', example: false),
                        new OA\Property(property: 'file', type: 'string', format: 'binary', description: 'PDF file, maximum 20 MB')
                    ]
                )
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'تم رفع الملف وإنشاء الخطة ومعالجتها بنجاح',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string'),
                        new OA\Property(property: 'study_plan', ref: '#/components/schemas/UniversityStudyPlan')
                    ]
                )
            ),
            new OA\Response(
                response: 401,
                description: 'غير مصرح - يلزم تسجيل الدخول',
                content: new OA\JsonContent(ref: '#/components/schemas/ApiErrorResponse')
            ),
            new OA\Response(
                response: 403,
                description: 'غير مصرح - لا تملك صلاحية إدارة محتوى هذه الجامعة أو التخصص',
                content: new OA\JsonContent(ref: '#/components/schemas/ApiErrorResponse')
            ),
            new OA\Response(
                response: 422,
                description: 'بيانات الطلب غير صالحة أو فشلت معالجة ملف الخطة',
                content: new OA\JsonContent(ref: '#/components/schemas/ApiValidationErrorResponse')
            )
        ]
    )]
    public function store(): void
    {
    }

    #[OA\Post(
        path: '/api/university/study-plans/manual',
        operationId: 'createManualUniversityStudyPlan',
        summary: 'إنشاء خطة دراسية يدويًا',
        description: 'إنشاء خطة دراسية من السنوات والفصول والمساقات المدخلة يدويًا.',
        tags: ['University - Study Plans'],
        security: [['sanctum' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: 'object',
                required: ['major_id', 'academic_year', 'years'],
                properties: [
                    new OA\Property(property: 'major_id', type: 'integer', example: 149),
                    new OA\Property(property: 'academic_year', type: 'integer', example: 2026),
                    new OA\Property(
                        property: 'years',
                        type: 'array',
                        items: new OA\Items(
                            type: 'object',
                            required: ['year_number', 'semesters'],
                            properties: [
                                new OA\Property(property: 'year_number', type: 'integer', example: 1),
                                new OA\Property(
                                    property: 'semesters',
                                    type: 'array',
                                    items: new OA\Items(
                                        type: 'object',
                                        required: ['semester_number', 'courses'],
                                        properties: [
                                            new OA\Property(property: 'semester_number', type: 'integer', example: 1),
                                            new OA\Property(
                                                property: 'courses',
                                                type: 'array',
                                                items: new OA\Items(
                                                    type: 'object',
                                                    required: ['course_code', 'course_name_ar', 'credit_hours'],
                                                    properties: [
                                                        new OA\Property(property: 'course_code', type: 'string', example: 'CS101'),
                                                        new OA\Property(property: 'course_name_ar', type: 'string', example: 'مقدمة في البرمجة'),
                                                        new OA\Property(property: 'course_name_en', type: 'string', nullable: true),
                                                        new OA\Property(property: 'credit_hours', type: 'integer', example: 3),
                                                        new OA\Property(property: 'course_type', type: 'string', example: 'specialization'),
                                                        new OA\Property(
                                                            property: 'prerequisites',
                                                            type: 'array',
                                                            items: new OA\Items(type: 'string')
                                                        )
                                                    ]
                                                )
                                            )
                                        ]
                                    )
                                )
                            ]
                        )
                    )
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'تم إنشاء وحفظ الخطة الدراسية اليدوية بنجاح',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string'),
                        new OA\Property(property: 'study_plan', ref: '#/components/schemas/UniversityStudyPlan')
                    ]
                )
            ),
            new OA\Response(
                response: 401,
                description: 'غير مصرح - يلزم تسجيل الدخول',
                content: new OA\JsonContent(ref: '#/components/schemas/ApiErrorResponse')
            ),
            new OA\Response(
                response: 403,
                description: 'غير مصرح - لا تملك صلاحية تعديل التخصص',
                content: new OA\JsonContent(ref: '#/components/schemas/ApiErrorResponse')
            ),
            new OA\Response(
                response: 422,
                description: 'بيانات الخطة غير صالحة أو توجد خطة محفوظة مسبقًا للسنة المحددة',
                content: new OA\JsonContent(ref: '#/components/schemas/ApiValidationErrorResponse')
            )
        ]
    )]
    public function manual(): void
    {
    }

    #[OA\Get(
        path: '/api/university/study-plans/{studyPlan}',
        operationId: 'getUniversityStudyPlan',
        summary: 'عرض تفاصيل خطة دراسية محددة',
        tags: ['University - Study Plans'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(
                name: 'studyPlan',
                in: 'path',
                required: true,
                description: 'معرّف الخطة الدراسية',
                schema: new OA\Schema(type: 'integer', example: 21)
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'تم جلب الخطة والتحقق من بياناتها',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'study_plan', ref: '#/components/schemas/UniversityStudyPlan'),
                        new OA\Property(property: 'validation', type: 'object')
                    ]
                )
            ),
            new OA\Response(
                response: 401,
                description: 'غير مصرح - يلزم تسجيل الدخول',
                content: new OA\JsonContent(ref: '#/components/schemas/ApiErrorResponse')
            ),
            new OA\Response(
                response: 403,
                description: 'غير مصرح - الخطة لا تتبع الجامعة الحالية',
                content: new OA\JsonContent(ref: '#/components/schemas/ApiErrorResponse')
            ),
            new OA\Response(
                response: 404,
                description: 'الخطة الدراسية غير موجودة',
                content: new OA\JsonContent(ref: '#/components/schemas/ApiErrorResponse')
            )
        ]
    )]
    public function show(): void
    {
    }

    #[OA\Post(
        path: '/api/university/study-plans/{studyPlan}/validate',
        operationId: 'validateUniversityStudyPlan',
        summary: 'التحقق من بيانات الخطة الدراسية',
        description: 'يمكن إرسال years للتحقق من التعديلات دون حفظها، أو تركها فارغة للتحقق من البيانات الحالية.',
        tags: ['University - Study Plans'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(
                name: 'studyPlan',
                in: 'path',
                required: true,
                description: 'معرّف الخطة الدراسية',
                schema: new OA\Schema(type: 'integer', example: 21)
            )
        ],
        requestBody: new OA\RequestBody(
            required: false,
            content: new OA\JsonContent(
                type: 'object',
                properties: [
                    new OA\Property(
                        property: 'years',
                        type: 'array',
                        items: new OA\Items(type: 'object')
                    )
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'تم تنفيذ التحقق من بيانات الخطة',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'validation', type: 'object')
                    ]
                )
            ),
            new OA\Response(
                response: 401,
                description: 'غير مصرح - يلزم تسجيل الدخول',
                content: new OA\JsonContent(ref: '#/components/schemas/ApiErrorResponse')
            ),
            new OA\Response(
                response: 403,
                description: 'غير مصرح - الخطة لا تتبع الجامعة الحالية',
                content: new OA\JsonContent(ref: '#/components/schemas/ApiErrorResponse')
            ),
            new OA\Response(
                response: 404,
                description: 'الخطة الدراسية غير موجودة',
                content: new OA\JsonContent(ref: '#/components/schemas/ApiErrorResponse')
            ),
            new OA\Response(
                response: 422,
                description: 'صيغة بيانات التحقق غير صالحة',
                content: new OA\JsonContent(ref: '#/components/schemas/ApiValidationErrorResponse')
            )
        ]
    )]
    public function validateData(): void
    {
    }

    #[OA\Post(
        path: '/api/university/study-plans/{studyPlan}/confirm',
        operationId: 'confirmUniversityStudyPlan',
        summary: 'تأكيد الخطة الدراسية وحفظ المساقات',
        description: 'يعتمد الخطة نهائيًا ويحفظ المساقات والمتطلبات السابقة. يمكن إرسال years لاعتماد التعديلات أو تركها فارغة لاستخدام البيانات المحفوظة.',
        tags: ['University - Study Plans'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(
                name: 'studyPlan',
                in: 'path',
                required: true,
                description: 'معرّف الخطة الدراسية',
                schema: new OA\Schema(type: 'integer', example: 21)
            )
        ],
        requestBody: new OA\RequestBody(
            required: false,
            content: new OA\JsonContent(
                type: 'object',
                properties: [
                    new OA\Property(
                        property: 'years',
                        type: 'array',
                        items: new OA\Items(type: 'object')
                    )
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'تم تأكيد وحفظ الخطة الدراسية والمساقات بنجاح',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string'),
                        new OA\Property(property: 'study_plan', ref: '#/components/schemas/UniversityStudyPlan')
                    ]
                )
            ),
            new OA\Response(
                response: 401,
                description: 'غير مصرح - يلزم تسجيل الدخول',
                content: new OA\JsonContent(ref: '#/components/schemas/ApiErrorResponse')
            ),
            new OA\Response(
                response: 403,
                description: 'غير مصرح - لا تملك صلاحية تأكيد هذه الخطة',
                content: new OA\JsonContent(ref: '#/components/schemas/ApiErrorResponse')
            ),
            new OA\Response(
                response: 404,
                description: 'الخطة الدراسية غير موجودة',
                content: new OA\JsonContent(ref: '#/components/schemas/ApiErrorResponse')
            ),
            new OA\Response(
                response: 422,
                description: 'فشل التحقق من بيانات الخطة ولا يمكن اعتمادها',
                content: new OA\JsonContent(ref: '#/components/schemas/ApiValidationErrorResponse')
            )
        ]
    )]
    public function confirm(): void
    {
    }
}
