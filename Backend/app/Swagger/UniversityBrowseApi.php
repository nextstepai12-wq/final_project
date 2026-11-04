<?php

namespace App\Swagger;

use OpenApi\Attributes as OA;

#[OA\Tag(
    name: 'University - Browse',
    description: 'Browse deanships, majors and confirmed study plans'
)]
class UniversityBrowseApi
{
    /**
     * عرض العمادات والكليات.
     */
    #[OA\Get(
        path: '/api/university/browse-deanships',
        operationId: 'browseUniversityDeanships',
        summary: 'عرض عمادات وكليات الجامعة',
        tags: ['University - Browse'],
        security: [['sanctum' => []]],
        responses: [
            new OA\Response(
                response: 200,
                description: 'تم جلب العمادات والكليات بنجاح',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(
                            property: 'success',
                            type: 'boolean',
                            example: true
                        ),
                        new OA\Property(
                            property: 'data',
                            type: 'object',
                            properties: [
                                new OA\Property(
                                    property: 'deanships',
                                    type: 'array',
                                    items: new OA\Items(
                                        type: 'object',
                                        properties: [
                                            new OA\Property(property: 'id', type: 'integer', example: 72),
                                            new OA\Property(property: 'name', type: 'string', example: 'عمادة كلية العلوم'),
                                            new OA\Property(property: 'university_id', type: 'integer', example: 3),
                                            new OA\Property(property: 'majors_count', type: 'integer', example: 5),
                                            new OA\Property(
                                                property: 'faculty',
                                                type: 'object',
                                                nullable: true,
                                                properties: [
                                                    new OA\Property(property: 'id', type: 'integer', example: 29),
                                                    new OA\Property(property: 'name', type: 'string', example: 'كلية العلوم')
                                                ]
                                            )
                                        ]
                                    )
                                ),
                                new OA\Property(
                                    property: 'faculties',
                                    type: 'array',
                                    items: new OA\Items(
                                        type: 'object',
                                        properties: [
                                            new OA\Property(property: 'id', type: 'integer', example: 29),
                                            new OA\Property(property: 'name', type: 'string', example: 'كلية العلوم')
                                        ]
                                    )
                                ),
                                new OA\Property(property: 'is_university', type: 'boolean', example: true),
                                new OA\Property(property: 'is_college', type: 'boolean', example: false),
                                new OA\Property(property: 'has_colleges', type: 'boolean', example: true)
                            ]
                        )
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
                description: 'غير مصرح - يتطلب حساب جامعة مرتبطًا بمؤسسة',
                content: new OA\JsonContent(ref: '#/components/schemas/ApiErrorResponse')
            )
        ]
    )]
    public function index(): void
    {
    }

    /**
     * عرض تخصصات عمادة محددة.
     */
    #[OA\Get(
        path: '/api/university/browse/deanships/{deanship}/majors',
        operationId: 'browseDeanshipMajors',
        summary: 'عرض تخصصات العمادة والخطط الدراسية المؤكدة',
        tags: ['University - Browse'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(
                name: 'deanship',
                in: 'path',
                required: true,
                description: 'معرّف العمادة',
                schema: new OA\Schema(type: 'integer'),
                example: 72
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'تم جلب تخصصات العمادة بنجاح',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(
                            property: 'deanship',
                            type: 'object',
                            properties: [
                                new OA\Property(property: 'id', type: 'integer', example: 72),
                                new OA\Property(property: 'name', type: 'string', example: 'عمادة كلية العلوم')
                            ]
                        ),
                        new OA\Property(
                            property: 'majors',
                            type: 'array',
                            items: new OA\Items(
                                type: 'object',
                                properties: [
                                    new OA\Property(property: 'id', type: 'integer', example: 131),
                                    new OA\Property(property: 'title', type: 'string', example: 'الكيمياء'),
                                    new OA\Property(property: 'cover_image', type: 'string', nullable: true),
                                    new OA\Property(property: 'study_plan_image', type: 'string', nullable: true),
                                    new OA\Property(property: 'study_plan_file_url', type: 'string', nullable: true),
                                    new OA\Property(property: 'total_credit_hours', type: 'integer', nullable: true),
                                    new OA\Property(property: 'min_high_school_score', type: 'number', nullable: true),
                                    new OA\Property(property: 'credit_hour_fee', type: 'number', nullable: true),
                                    new OA\Property(property: 'degree', type: 'string', nullable: true, example: 'bachelor'),
                                    new OA\Property(property: 'duration_years', type: 'integer', nullable: true),
                                    new OA\Property(property: 'admission_rate', type: 'integer', nullable: true),
                                    new OA\Property(property: 'description', type: 'string', nullable: true),
                                    new OA\Property(property: 'goals', type: 'string', nullable: true),
                                    new OA\Property(property: 'qualifications', type: 'string', nullable: true),
                                    new OA\Property(
                                        property: 'skills',
                                        type: 'array',
                                        nullable: true,
                                        items: new OA\Items(type: 'object')
                                    ),
                                    new OA\Property(
                                        property: 'target_skills',
                                        type: 'array',
                                        nullable: true,
                                        items: new OA\Items(type: 'string')
                                    ),
                                    new OA\Property(
                                        property: 'career_paths',
                                        type: 'array',
                                        nullable: true,
                                        items: new OA\Items(type: 'string')
                                    ),
                                    new OA\Property(
                                        property: 'journey',
                                        type: 'array',
                                        nullable: true,
                                        items: new OA\Items(type: 'object')
                                    ),
                                    new OA\Property(
                                        property: 'career_opportunities',
                                        type: 'array',
                                        nullable: true,
                                        items: new OA\Items(type: 'object')
                                    ),
                                    new OA\Property(
                                        property: 'study_plans',
                                        type: 'array',
                                        items: new OA\Items(
                                            type: 'object',
                                            properties: [
                                                new OA\Property(property: 'id', type: 'integer', example: 21),
                                                new OA\Property(property: 'academic_year', type: 'integer', example: 2026),
                                                new OA\Property(property: 'status', type: 'string', example: 'confirmed'),
                                                new OA\Property(property: 'input_method', type: 'string', example: 'ai'),
                                                new OA\Property(property: 'total_credit_hours', type: 'integer', example: 132)
                                            ]
                                        )
                                    )
                                ]
                            )
                        )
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
                description: 'غير مصرح - العمادة لا تتبع الجامعة الحالية',
                content: new OA\JsonContent(ref: '#/components/schemas/ApiErrorResponse')
            ),
            new OA\Response(
                response: 404,
                description: 'العمادة غير موجودة',
                content: new OA\JsonContent(ref: '#/components/schemas/ApiErrorResponse')
            )
        ]
    )]
    public function majors(): void
    {
    }

    /**
     * عرض تفاصيل خطة دراسية مؤكدة.
     */
    #[OA\Get(
        path: '/api/university/browse/study-plans/{studyPlan}',
        operationId: 'browseConfirmedStudyPlan',
        summary: 'عرض تفاصيل خطة دراسية مؤكدة',
        tags: ['University - Browse'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(
                name: 'studyPlan',
                in: 'path',
                required: true,
                description: 'معرّف الخطة الدراسية',
                schema: new OA\Schema(type: 'integer'),
                example: 21
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'تم جلب الخطة الدراسية بنجاح',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(
                            property: 'study_plan',
                            type: 'object',
                            properties: [
                                new OA\Property(property: 'id', type: 'integer', example: 21),
                                new OA\Property(property: 'academic_year', type: 'integer', example: 2026),
                                new OA\Property(property: 'input_method', type: 'string', example: 'ai'),
                                new OA\Property(property: 'status', type: 'string', example: 'confirmed'),
                                new OA\Property(property: 'total_credit_hours', type: 'integer', example: 132),
                                new OA\Property(
                                    property: 'years',
                                    type: 'array',
                                    items: new OA\Items(
                                        type: 'object',
                                        properties: [
                                            new OA\Property(property: 'year_number', type: 'integer', example: 1),
                                            new OA\Property(
                                                property: 'semesters',
                                                type: 'array',
                                                items: new OA\Items(
                                                    type: 'object',
                                                    properties: [
                                                        new OA\Property(property: 'semester_number', type: 'integer', example: 1),
                                                        new OA\Property(
                                                            property: 'courses',
                                                            type: 'array',
                                                            items: new OA\Items(
                                                                type: 'object',
                                                                properties: [
                                                                    new OA\Property(property: 'study_plan_course_id', type: 'integer', example: 100),
                                                                    new OA\Property(property: 'course_code', type: 'string', example: 'CS101'),
                                                                    new OA\Property(property: 'course_name_ar', type: 'string', example: 'مقدمة في البرمجة'),
                                                                    new OA\Property(property: 'course_name_en', type: 'string', nullable: true),
                                                                    new OA\Property(
                                                                        property: 'credit_hours',
                                                                        type: 'object',
                                                                        properties: [
                                                                            new OA\Property(property: 'total', type: 'integer', example: 3),
                                                                            new OA\Property(property: 'theory', type: 'integer', example: 2),
                                                                            new OA\Property(property: 'practical', type: 'integer', example: 1)
                                                                        ]
                                                                    ),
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
                description: 'غير مصرح - يتطلب حساب جامعة',
                content: new OA\JsonContent(ref: '#/components/schemas/ApiErrorResponse')
            ),
            new OA\Response(
                response: 404,
                description: 'الخطة غير موجودة أو غير مؤكدة أو لا تتبع الجامعة الحالية',
                content: new OA\JsonContent(ref: '#/components/schemas/ApiErrorResponse')
            )
        ]
    )]
    public function showStudyPlan(): void
    {
    }

    /**
     * تعديل مساق داخل خطة مؤكدة.
     */
    #[OA\Put(
        path: '/api/university/browse/study-plans/{studyPlan}/courses/{studyPlanCourse}',
        operationId: 'updateBrowsedStudyPlanCourse',
        summary: 'تعديل مساق داخل خطة دراسية',
        tags: ['University - Browse'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(
                name: 'studyPlan',
                in: 'path',
                required: true,
                description: 'معرّف الخطة الدراسية',
                schema: new OA\Schema(type: 'integer'),
                example: 21
            ),
            new OA\Parameter(
                name: 'studyPlanCourse',
                in: 'path',
                required: true,
                description: 'معرّف المساق ضمن الخطة',
                schema: new OA\Schema(type: 'integer'),
                example: 100
            )
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: 'object',
                required: ['code', 'name_ar', 'credit_hours', 'course_type'],
                properties: [
                    new OA\Property(property: 'code', type: 'string', maxLength: 20, example: 'CS101'),
                    new OA\Property(property: 'name_ar', type: 'string', maxLength: 255, example: 'مقدمة في البرمجة'),
                    new OA\Property(property: 'credit_hours', type: 'integer', minimum: 0, maximum: 255, example: 3),
                    new OA\Property(
                        property: 'course_type',
                        type: 'string',
                        enum: ['specialization', 'college', 'university'],
                        example: 'specialization'
                    ),
                    new OA\Property(
                        property: 'prerequisites',
                        type: 'string',
                        nullable: true,
                        maxLength: 1000,
                        example: 'CS100,MATH101'
                    )
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'تم تحديث المساق بنجاح',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'تم تحديث المساق بنجاح.')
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
                description: 'غير مصرح - يتطلب دور الجامعة وصلاحية manage-academic-content',
                content: new OA\JsonContent(ref: '#/components/schemas/ApiErrorResponse')
            ),
            new OA\Response(
                response: 404,
                description: 'الخطة أو المساق غير موجود أو لا يتبع الجامعة الحالية',
                content: new OA\JsonContent(ref: '#/components/schemas/ApiErrorResponse')
            ),
            new OA\Response(
                response: 422,
                description: 'بيانات المساق غير صالحة',
                content: new OA\JsonContent(ref: '#/components/schemas/ApiValidationErrorResponse')
            )
        ]
    )]
    public function updateStudyPlanCourse(): void
    {
    }

    /**
     * حذف مساق من خطة مؤكدة.
     */
    #[OA\Delete(
        path: '/api/university/browse/study-plans/{studyPlan}/courses/{studyPlanCourse}',
        operationId: 'deleteBrowsedStudyPlanCourse',
        summary: 'حذف مساق من خطة دراسية',
        tags: ['University - Browse'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(
                name: 'studyPlan',
                in: 'path',
                required: true,
                description: 'معرّف الخطة الدراسية',
                schema: new OA\Schema(type: 'integer'),
                example: 21
            ),
            new OA\Parameter(
                name: 'studyPlanCourse',
                in: 'path',
                required: true,
                description: 'معرّف المساق ضمن الخطة',
                schema: new OA\Schema(type: 'integer'),
                example: 100
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'تم حذف المساق بنجاح',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'تم حذف المساق بنجاح.')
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
                description: 'غير مصرح - يتطلب دور الجامعة وصلاحية manage-academic-content',
                content: new OA\JsonContent(ref: '#/components/schemas/ApiErrorResponse')
            ),
            new OA\Response(
                response: 404,
                description: 'الخطة أو المساق غير موجود أو لا يتبع الجامعة الحالية',
                content: new OA\JsonContent(ref: '#/components/schemas/ApiErrorResponse')
            )
        ]
    )]
    public function deleteStudyPlanCourse(): void
    {
    }
}
