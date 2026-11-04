<?php

namespace App\Swagger;

use OpenApi\Attributes as OA;

#[OA\Tag(
    name: 'University - Students',
    description: 'Student listing APIs for the authenticated university'
)]
class UniversityStudentsApi
{
    #[OA\Get(
        path: '/api/university/students',
        operationId: 'getUniversityStudents',
        summary: 'جلب طلاب الجامعة الحالية',
        description: 'Returns students belonging only to the authenticated university, together with faculties, deanships and majors used by the university dashboard filters.',
        tags: ['University - Students'],
        security: [['sanctum' => []]],
        responses: [
            new OA\Response(
                response: 200,
                description: 'تم جلب طلاب الجامعة والبيانات المرتبطة بهم بنجاح',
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
                                    property: 'students',
                                    type: 'array',
                                    items: new OA\Items(
                                        type: 'object',
                                        properties: [
                                            new OA\Property(property: 'id', type: 'integer', example: 15),
                                            new OA\Property(property: 'name', type: 'string', example: 'أحمد محمد'),
                                            new OA\Property(property: 'universityId', type: 'integer', example: 52),
                                            new OA\Property(property: 'majorId', type: 'integer', nullable: true, example: 149),
                                            new OA\Property(property: 'major', type: 'string', example: 'هندسة البرمجيات'),
                                            new OA\Property(property: 'deanshipId', type: 'integer', nullable: true, example: 72),
                                            new OA\Property(property: 'level', type: 'string', example: 'الثالثة'),
                                            new OA\Property(property: 'gpa', type: 'number', format: 'float', example: 3.25),
                                            new OA\Property(property: 'enrolled', type: 'string', format: 'date', nullable: true, example: '2026-09-01')
                                        ]
                                    )
                                ),
                                new OA\Property(
                                    property: 'faculties',
                                    type: 'array',
                                    items: new OA\Items(
                                        type: 'object',
                                        properties: [
                                            new OA\Property(property: 'id', type: 'integer', example: 3),
                                            new OA\Property(property: 'name', type: 'string', example: 'كلية تكنولوجيا المعلومات')
                                        ]
                                    )
                                ),
                                new OA\Property(
                                    property: 'deanships',
                                    type: 'array',
                                    items: new OA\Items(
                                        type: 'object',
                                        properties: [
                                            new OA\Property(property: 'id', type: 'integer', example: 72),
                                            new OA\Property(property: 'college_id', type: 'integer', nullable: true, example: 3),
                                            new OA\Property(property: 'name', type: 'string', example: 'عمادة تكنولوجيا المعلومات')
                                        ]
                                    )
                                ),
                                new OA\Property(
                                    property: 'majors_by_deanship',
                                    type: 'object',
                                    additionalProperties: new OA\AdditionalProperties(
                                        type: 'array',
                                        items: new OA\Items(
                                            type: 'object',
                                            properties: [
                                                new OA\Property(property: 'id', type: 'integer', example: 149),
                                                new OA\Property(property: 'title', type: 'string', example: 'هندسة البرمجيات')
                                            ]
                                        )
                                    )
                                ),
                                new OA\Property(property: 'is_university', type: 'boolean', example: true),
                                new OA\Property(property: 'is_college', type: 'boolean', example: false),
                                new OA\Property(property: 'university_has_colleges', type: 'boolean', example: true)
                            ]
                        ),
                        new OA\Property(
                            property: 'meta',
                            type: 'object',
                            properties: [
                                new OA\Property(property: 'total_students', type: 'integer', example: 48)
                            ]
                        )
                    ]
                )
            ),
            new OA\Response(
                response: 401,
                description: 'غير مصرح - يلزم تسجيل الدخول',
                content: new OA\JsonContent(
                    ref: '#/components/schemas/ApiErrorResponse'
                )
            ),
            new OA\Response(
                response: 403,
                description: 'غير مصرح - يتطلب حساب جامعة مرتبطًا بمؤسسة',
                content: new OA\JsonContent(
                    ref: '#/components/schemas/ApiErrorResponse'
                )
            )
        ]
    )]
    public function index(): void
    {
    }
}
