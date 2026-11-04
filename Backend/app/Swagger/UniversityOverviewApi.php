<?php

namespace App\Swagger;

use OpenApi\Attributes as OA;

#[OA\Tag(
    name: 'University - Overview',
    description: 'University dashboard overview and statistics'
)]
class UniversityOverviewApi
{
    #[OA\Get(
        path: '/api/university/overview',
        operationId: 'getUniversityOverview',
        summary: 'عرض إحصائيات لوحة الجامعة الرئيسية',
        description: 'Returns dashboard metrics, trends, and the top three recommended majors for the authenticated university.',
        tags: ['University - Overview'],
        security: [['sanctum' => []]],
        responses: [
            new OA\Response(
                response: 200,
                description: 'تم جلب إحصائيات الجامعة بنجاح',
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
                                    property: 'stats',
                                    type: 'object',
                                    properties: [
                                        new OA\Property(
                                            property: 'candidates',
                                            type: 'object',
                                            properties: [
                                                new OA\Property(
                                                    property: 'value',
                                                    type: 'integer',
                                                    example: 125
                                                ),
                                                new OA\Property(
                                                    property: 'trend',
                                                    type: 'string',
                                                    example: '+15%'
                                                )
                                            ]
                                        ),
                                        new OA\Property(
                                            property: 'avgMatch',
                                            type: 'object',
                                            properties: [
                                                new OA\Property(
                                                    property: 'value',
                                                    type: 'number',
                                                    format: 'float',
                                                    example: 82.5
                                                ),
                                                new OA\Property(
                                                    property: 'trend',
                                                    type: 'string',
                                                    example: '+8%'
                                                )
                                            ]
                                        ),
                                        new OA\Property(
                                            property: 'activePrograms',
                                            type: 'object',
                                            properties: [
                                                new OA\Property(
                                                    property: 'value',
                                                    type: 'integer',
                                                    example: 18
                                                ),
                                                new OA\Property(
                                                    property: 'trend',
                                                    type: 'string',
                                                    example: '+5%'
                                                )
                                            ]
                                        ),
                                        new OA\Property(
                                            property: 'enrolledStudents',
                                            type: 'object',
                                            properties: [
                                                new OA\Property(
                                                    property: 'value',
                                                    type: 'integer',
                                                    example: 850
                                                ),
                                                new OA\Property(
                                                    property: 'trend',
                                                    type: 'string',
                                                    example: '+12%'
                                                )
                                            ]
                                        )
                                    ]
                                ),
                                new OA\Property(
                                    property: 'topMajors',
                                    type: 'array',
                                    items: new OA\Items(
                                        type: 'object',
                                        properties: [
                                            new OA\Property(
                                                property: 'rank',
                                                type: 'integer',
                                                example: 1
                                            ),
                                            new OA\Property(
                                                property: 'name',
                                                type: 'string',
                                                example: 'هندسة البرمجيات'
                                            ),
                                            new OA\Property(
                                                property: 'total',
                                                type: 'integer',
                                                example: 45
                                            ),
                                            new OA\Property(
                                                property: 'trend',
                                                type: 'string',
                                                example: '+10%'
                                            )
                                        ]
                                    )
                                ),
                                new OA\Property(
                                    property: 'isUniversity',
                                    type: 'boolean',
                                    example: true
                                ),
                                new OA\Property(
                                    property: 'isCollege',
                                    type: 'boolean',
                                    example: false
                                )
                            ]
                        )
                    ]
                )
            ),
            new OA\Response(
                response: 401,
                description: 'غير مصرح - يلزم تسجيل الدخول'
            ),
            new OA\Response(
                response: 403,
                description: 'الحساب غير مرتبط بمؤسسة جامعية'
            )
        ]
    )]
    public function index(): void
    {
    }
}
