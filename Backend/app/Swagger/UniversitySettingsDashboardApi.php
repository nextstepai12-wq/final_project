<?php

namespace App\Swagger;

use OpenApi\Attributes as OA;

#[OA\Tag(
    name: 'University - Settings Dashboard',
    description: 'University settings dashboard information and statistics'
)]
class UniversitySettingsDashboardApi
{
    #[OA\Get(
        path: '/api/university/settings-dashboard',
        operationId: 'getUniversitySettingsDashboard',
        summary: 'عرض بيانات لوحة إعدادات الجامعة',
        description: 'Returns university profile information, academic majors count and active team members count. Access requires at least one of the supported university permissions.',
        tags: ['University - Settings Dashboard'],
        security: [['sanctum' => []]],
        responses: [
            new OA\Response(
                response: 200,
                description: 'تم جلب بيانات لوحة الإعدادات بنجاح',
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
                                    property: 'university',
                                    type: 'object',
                                    properties: [
                                        new OA\Property(property: 'id', type: 'integer', example: 3),
                                        new OA\Property(property: 'name', type: 'string', example: 'جامعة النجاح الوطنية'),
                                        new OA\Property(property: 'logo_url', type: 'string', nullable: true),
                                        new OA\Property(property: 'cover_url', type: 'string', nullable: true),
                                        new OA\Property(property: 'location', type: 'string', nullable: true),
                                        new OA\Property(property: 'description', type: 'string', nullable: true),
                                        new OA\Property(property: 'website_url', type: 'string', nullable: true),
                                        new OA\Property(property: 'phone', type: 'string', nullable: true),
                                        new OA\Property(property: 'email', type: 'string', nullable: true),
                                        new OA\Property(property: 'type', type: 'string', example: 'university')
                                    ]
                                ),
                                new OA\Property(
                                    property: 'stats',
                                    type: 'object',
                                    properties: [
                                        new OA\Property(
                                            property: 'majors_count',
                                            type: 'integer',
                                            example: 12
                                        ),
                                        new OA\Property(
                                            property: 'active_team_members',
                                            type: 'integer',
                                            example: 4
                                        )
                                    ]
                                ),
                                new OA\Property(
                                    property: 'publication_status_available',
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
                description: 'لا يمتلك المستخدم أيًا من صلاحيات لوحة الإعدادات'
            )
        ]
    )]
    public function index(): void
    {
    }
}
