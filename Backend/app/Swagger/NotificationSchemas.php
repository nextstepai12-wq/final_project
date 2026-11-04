<?php

namespace App\Swagger;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'NotificationItem',
    type: 'object',
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 1),
        new OA\Property(
            property: 'category',
            type: 'string',
            example: 'programs',
            description: 'تصنيف الإشعار (students, tickets, programs, system, team, billing)'
        ),
        new OA\Property(property: 'title', type: 'string', example: 'تم تحديث البرنامج'),
        new OA\Property(property: 'description', type: 'string', nullable: true, example: 'تفاصيل الإشعار'),
        new OA\Property(property: 'is_read', type: 'boolean', example: false),
        new OA\Property(property: 'time', type: 'string', example: 'قبل 25 دقيقة', description: 'وقت نسبي جاهز للعرض'),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time', example: '2026-10-31T10:00:00+00:00'),
    ]
)]
#[OA\Schema(
    schema: 'NotificationListResponse',
    type: 'object',
    properties: [
        new OA\Property(property: 'data', type: 'array', items: new OA\Items(ref: '#/components/schemas/NotificationItem')),
        new OA\Property(
            property: 'meta',
            type: 'object',
            properties: [
                new OA\Property(property: 'total', type: 'integer', example: 24, description: 'إجمالي إشعارات الجامعة (بغض النظر عن الفلتر)'),
                new OA\Property(property: 'unread_count', type: 'integer', example: 5),
            ]
        ),
    ]
)]
#[OA\Schema(
    schema: 'NotificationSingleResponse',
    type: 'object',
    properties: [
        new OA\Property(property: 'data', ref: '#/components/schemas/NotificationItem'),
    ]
)]
#[OA\Schema(
    schema: 'MarkAllReadResponse',
    type: 'object',
    properties: [
        new OA\Property(property: 'message', type: 'string', example: 'تم تحديد جميع الإشعارات كمقروءة'),
        new OA\Property(property: 'unread_count', type: 'integer', example: 0),
    ]
)]
#[OA\Schema(
    schema: 'NotificationPreferences',
    type: 'object',
    properties: [
        new OA\Property(property: 'university_id', type: 'integer', example: 3),
        new OA\Property(property: 'students_recommendations', type: 'boolean', example: true),
        new OA\Property(property: 'tickets', type: 'boolean', example: true),
        new OA\Property(property: 'programs', type: 'boolean', example: true),
        new OA\Property(property: 'team', type: 'boolean', example: false),
        new OA\Property(property: 'billing', type: 'boolean', example: true),
        new OA\Property(property: 'weekly_summary', type: 'boolean', example: true),
    ]
)]
#[OA\Schema(
    schema: 'NotificationPreferencesResponse',
    type: 'object',
    properties: [
        new OA\Property(property: 'data', ref: '#/components/schemas/NotificationPreferences'),
    ]
)]
#[OA\Schema(
    schema: 'NotificationPreferencesUpdateResponse',
    type: 'object',
    properties: [
        new OA\Property(property: 'message', type: 'string', example: 'تم حفظ التفضيلات بنجاح'),
        new OA\Property(property: 'data', ref: '#/components/schemas/NotificationPreferences'),
    ]
)]
class NotificationSchemas
{
}