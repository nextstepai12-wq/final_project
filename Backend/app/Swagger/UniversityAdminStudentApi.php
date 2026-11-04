<?php

namespace App\Swagger;

use OpenApi\Attributes as OA;

class UniversityAdminStudentApi
{
    #[OA\Get(
        path: '/api/university-admin/students',
        summary: 'Get students',
        description: 'Returns a paginated list of university students with filtering by faculty, deanship, major, date range, and search.',
        tags: ['University Admin - Students'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(
                name: 'faculty_id',
                in: 'query',
                required: false,
                description: 'Filter students by faculty ID.',
                schema: new OA\Schema(type: 'integer')
            ),
            new OA\Parameter(
                name: 'deanship_id',
                in: 'query',
                required: false,
                description: 'Filter students by deanship ID.',
                schema: new OA\Schema(type: 'integer')
            ),
            new OA\Parameter(
                name: 'major_id',
                in: 'query',
                required: false,
                description: 'Filter students by major ID. This has priority over deanship and faculty filters.',
                schema: new OA\Schema(type: 'integer')
            ),
            new OA\Parameter(
                name: 'range',
                in: 'query',
                required: false,
                description: 'Date range based on student profile creation date.',
                schema: new OA\Schema(
                    type: 'string',
                    enum: ['all', 'week', 'month', 'year'],
                    default: 'all'
                )
            ),
            new OA\Parameter(
                name: 'search',
                in: 'query',
                required: false,
                description: 'Search by student name or email.',
                schema: new OA\Schema(type: 'string')
            ),
            new OA\Parameter(
                name: 'per_page',
                in: 'query',
                required: false,
                description: 'Number of students per page.',
                schema: new OA\Schema(
                    type: 'integer',
                    default: 10
                )
            ),
            new OA\Parameter(
                name: 'page',
                in: 'query',
                required: false,
                description: 'Page number.',
                schema: new OA\Schema(
                    type: 'integer',
                    default: 1
                )
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Students retrieved successfully.',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: 'status',
                            type: 'string',
                            example: 'success'
                        ),
                        new OA\Property(
                            property: 'data',
                            type: 'array',
                            items: new OA\Items(
                                type: 'object',
                                properties: [
                                    new OA\Property(
                                        property: 'id',
                                        type: 'integer',
                                        example: 15
                                    ),
                                    new OA\Property(
                                        property: 'universityId',
                                        type: 'string',
                                        example: '15'
                                    ),
                                    new OA\Property(
                                        property: 'name',
                                        type: 'string',
                                        example: 'أحمد محمد'
                                    ),
                                    new OA\Property(
                                        property: 'major',
                                        type: 'string',
                                        example: 'هندسة البرمجيات'
                                    ),
                                    new OA\Property(
                                        property: 'faculty',
                                        type: 'string',
                                        nullable: true,
                                        example: 'كلية الهندسة'
                                    ),
                                    new OA\Property(
                                        property: 'deanship',
                                        type: 'string',
                                        nullable: true,
                                        example: 'عمادة تكنولوجيا المعلومات'
                                    ),
                                    new OA\Property(
                                        property: 'level',
                                        type: 'string',
                                        example: 'الثالثة'
                                    ),
                                    new OA\Property(
                                        property: 'gpa',
                                        type: 'number',
                                        format: 'float',
                                        example: 3.25
                                    ),
                                    new OA\Property(
                                        property: 'status',
                                        type: 'string',
                                        example: 'نشط'
                                    ),
                                    new OA\Property(
                                        property: 'enrolled',
                                        type: 'string',
                                        format: 'date',
                                        nullable: true,
                                        example: '2026-09-01'
                                    ),
                                ]
                            )
                        ),
                        new OA\Property(
                            property: 'meta',
                            type: 'object',
                            properties: [
                                new OA\Property(
                                    property: 'current_page',
                                    type: 'integer',
                                    example: 1
                                ),
                                new OA\Property(
                                    property: 'last_page',
                                    type: 'integer',
                                    example: 5
                                ),
                                new OA\Property(
                                    property: 'total',
                                    type: 'integer',
                                    example: 48
                                ),
                            ]
                        ),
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
    description: 'غير مصرح - يتطلب صلاحية إدارة النظام',
    content: new OA\JsonContent(
        ref: '#/components/schemas/ApiErrorResponse'
    )
)
        ]
    )]
    public function index()
    {
    }
}
