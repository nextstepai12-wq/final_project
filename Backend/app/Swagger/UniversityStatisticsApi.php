<?php

namespace App\Swagger;

use OpenApi\Attributes as OA;

#[OA\Tag(
    name: 'University - Statistics',
    description: 'University statistics and analytics'
)]
class UniversityStatisticsApi
{
    #[OA\Get(
        path: '/api/university/statistics',
        operationId: 'getUniversityStatistics',
        summary: 'عرض إحصائيات الجامعة',
        description: 'Returns student statistics, recommendation performance, program rankings, growth and match distribution.',
        tags: ['University - Statistics'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(
                name: 'range',
                in: 'query',
                required: false,
                description: 'الفترة الزمنية بالأيام',
                schema: new OA\Schema(
                    type: 'integer',
                    enum: [30, 90, 365],
                    default: 90
                ),
                example: 90
            ),
            new OA\Parameter(
                name: 'college_id',
                in: 'query',
                required: false,
                description: 'معرّف الكلية، أو ALL لعرض الجميع',
                schema: new OA\Schema(type: 'string'),
                example: '3'
            ),
            new OA\Parameter(
                name: 'deanship_id',
                in: 'query',
                required: false,
                description: 'معرّف العمادة، أو ALL لعرض الجميع',
                schema: new OA\Schema(type: 'string'),
                example: '5'
            ),
            new OA\Parameter(
                name: 'major_id',
                in: 'query',
                required: false,
                description: 'معرّف التخصص، أو ALL لعرض الجميع',
                schema: new OA\Schema(type: 'string'),
                example: '12'
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'تم جلب الإحصائيات بنجاح',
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
                                new OA\Property(property: 'totalStudents', type: 'integer', example: 850),
                                new OA\Property(property: 'newStudentCount', type: 'integer', example: 500),
                                new OA\Property(property: 'universityStudentCount', type: 'integer', example: 350),
                                new OA\Property(property: 'newStudentPercent', type: 'integer', example: 59),
                                new OA\Property(property: 'universityStudentPercent', type: 'integer', example: 41),
                                new OA\Property(property: 'avgMatchPercentage', type: 'number', example: 82.5),
                                new OA\Property(property: 'highMatchPercent', type: 'integer', example: 65),
                                new OA\Property(property: 'topMajorName', type: 'string', example: 'هندسة البرمجيات'),
                                new OA\Property(property: 'topMajorStudentCount', type: 'integer', example: 120),

                                new OA\Property(
                                    property: 'studentsByFaculty',
                                    type: 'array',
                                    items: new OA\Items(
                                        type: 'object',
                                        properties: [
                                            new OA\Property(property: 'id', type: 'integer', example: 3),
                                            new OA\Property(property: 'name', type: 'string', example: 'كلية الهندسة'),
                                            new OA\Property(property: 'count', type: 'integer', example: 250)
                                        ]
                                    )
                                ),

                                new OA\Property(
                                    property: 'topPrograms',
                                    type: 'array',
                                    items: new OA\Items(
                                        type: 'object',
                                        properties: [
                                            new OA\Property(property: 'name', type: 'string', example: 'هندسة البرمجيات'),
                                            new OA\Property(property: 'students', type: 'integer', example: 120),
                                            new OA\Property(property: 'acceptance', type: 'integer', example: 85)
                                        ]
                                    )
                                ),

                                new OA\Property(
                                    property: 'bottomPrograms',
                                    type: 'array',
                                    items: new OA\Items(
                                        type: 'object',
                                        properties: [
                                            new OA\Property(property: 'name', type: 'string', example: 'الفيزياء'),
                                            new OA\Property(property: 'students', type: 'integer', example: 10),
                                            new OA\Property(property: 'acceptance', type: 'integer', example: 60)
                                        ]
                                    )
                                ),

                            new OA\Property(
    property: 'growthRaw',
    type: 'object',
    additionalProperties: new OA\AdditionalProperties(
        type: 'integer'
    ),
    example: ['2026-08' => 30, '2026-09' => 45]
),
                                new OA\Property(
                                    property: 'matchPercentageDistribution',
                                    type: 'array',
                                    items: new OA\Items(
                                        type: 'object',
                                        properties: [
                                            new OA\Property(property: 'name', type: 'string', example: '80% وأكثر'),
                                            new OA\Property(property: 'count', type: 'integer', example: 150)
                                        ]
                                    )
                                ),

                                new OA\Property(property: 'range', type: 'integer', example: 90),

                                new OA\Property(
                                    property: 'allFaculties',
                                    type: 'array',
                                    items: new OA\Items(
                                        type: 'object',
                                        properties: [
                                            new OA\Property(property: 'id', type: 'integer'),
                                            new OA\Property(property: 'name', type: 'string')
                                        ]
                                    )
                                ),

                                new OA\Property(
                                    property: 'allDeanships',
                                    type: 'array',
                                    items: new OA\Items(
                                        type: 'object',
                                        properties: [
                                            new OA\Property(property: 'id', type: 'integer'),
                                            new OA\Property(property: 'name', type: 'string'),
                                            new OA\Property(property: 'college_id', type: 'integer', nullable: true)
                                        ]
                                    )
                                ),

                                new OA\Property(
                                    property: 'allMajors',
                                    type: 'array',
                                    items: new OA\Items(
                                        type: 'object',
                                        properties: [
                                            new OA\Property(property: 'id', type: 'integer'),
                                            new OA\Property(property: 'title', type: 'string'),
                                            new OA\Property(property: 'deanship_id', type: 'integer')
                                        ]
                                    )
                                ),

                                new OA\Property(property: 'collegeId', type: 'integer', nullable: true),
                                new OA\Property(property: 'deanshipId', type: 'integer', nullable: true),
                                new OA\Property(property: 'majorId', type: 'integer', nullable: true),
                                new OA\Property(property: 'scopeLabel', type: 'string', nullable: true),
                                new OA\Property(property: 'isUniversity', type: 'boolean', example: true),
                                new OA\Property(property: 'isCollege', type: 'boolean', example: false)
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
