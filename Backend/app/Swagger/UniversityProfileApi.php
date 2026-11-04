<?php

namespace App\Swagger;

use OpenApi\Attributes as OA;

#[OA\Tag(
    name: 'University - Profile',
    description: 'General profile and settings management for the authenticated university'
)]
#[OA\Schema(
    schema: 'UniversityProfile',
    type: 'object',
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 3),
        new OA\Property(property: 'name', type: 'string', example: 'جامعة النجاح'),
        new OA\Property(property: 'description', type: 'string', nullable: true),
        new OA\Property(property: 'vision_mission', type: 'string', nullable: true),
        new OA\Property(property: 'location', type: 'string', nullable: true),
        new OA\Property(property: 'website_url', type: 'string', nullable: true),
        new OA\Property(property: 'phone', type: 'string', nullable: true),
        new OA\Property(property: 'email', type: 'string', nullable: true),
        new OA\Property(property: 'type', type: 'string', enum: ['university', 'college'], nullable: true),
        new OA\Property(property: 'logo', type: 'string', nullable: true),
        new OA\Property(property: 'logo_url', type: 'string', nullable: true),
        new OA\Property(property: 'cover_image', type: 'string', nullable: true),
        new OA\Property(property: 'cover_image_url', type: 'string', nullable: true),
    ]
)]
class UniversityProfileApi
{
    #[OA\Get(
        path: '/api/university/settings-general',
        operationId: 'getUniversityGeneralSettings',
        summary: 'جلب البيانات العامة للجامعة',
        tags: ['University - Profile'],
        security: [['sanctum' => []]],
        responses: [
            new OA\Response(
                response: 200,
                description: 'تم جلب بيانات الجامعة بنجاح',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(
                            property: 'data',
                            ref: '#/components/schemas/UniversityProfile'
                        ),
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
                description: 'غير مصرح - يتطلب حساب جامعة وصلاحية manage-general-settings',
                content: new OA\JsonContent(ref: '#/components/schemas/ApiErrorResponse')
            ),
        ]
    )]
    public function index(): void
    {
    }

    #[OA\Put(
        path: '/api/university/settings-general',
        operationId: 'updateUniversityGeneralSettings',
        summary: 'تحديث البيانات العامة للجامعة',
        description: 'يمكن إرسال بيانات الهوية أو بيانات التواصل بشكل منفصل. الحقول غير المرسلة لا يتم حذفها.',
        tags: ['University - Profile'],
        security: [['sanctum' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: 'object',
                properties: [
                    new OA\Property(property: 'name', type: 'string', maxLength: 255, example: 'جامعة النجاح'),
                    new OA\Property(property: 'description', type: 'string', nullable: true),
                    new OA\Property(property: 'vision_mission', type: 'string', nullable: true),
                    new OA\Property(property: 'location', type: 'string', maxLength: 255, nullable: true),
                    new OA\Property(property: 'website_url', type: 'string', format: 'uri', nullable: true),
                    new OA\Property(property: 'phone', type: 'string', maxLength: 50, nullable: true),
                    new OA\Property(property: 'email', type: 'string', format: 'email', nullable: true),
                    new OA\Property(property: 'type', type: 'string', enum: ['university', 'college'], nullable: true),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'تم تحديث بيانات الجامعة بنجاح',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string'),
                        new OA\Property(
                            property: 'data',
                            ref: '#/components/schemas/UniversityProfile'
                        ),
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
                description: 'غير مصرح - يتطلب صلاحية manage-general-settings',
                content: new OA\JsonContent(ref: '#/components/schemas/ApiErrorResponse')
            ),
            new OA\Response(
                response: 422,
                description: 'بيانات الجامعة غير صالحة',
                content: new OA\JsonContent(ref: '#/components/schemas/ApiValidationErrorResponse')
            ),
        ]
    )]
    public function update(): void
    {
    }

    #[OA\Post(
        path: '/api/university/settings-general/logo',
        operationId: 'updateUniversityLogo',
        summary: 'تحديث شعار الجامعة',
        description: 'رفع شعار جديد بصيغة JPG أو JPEG أو PNG أو WEBP، بحجم أقصى 5 ميجابايت.',
        tags: ['University - Profile'],
        security: [['sanctum' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: 'multipart/form-data',
                schema: new OA\Schema(
                    type: 'object',
                    required: ['logo'],
                    properties: [
                        new OA\Property(
                            property: 'logo',
                            type: 'string',
                            format: 'binary'
                        ),
                    ]
                )
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'تم تحديث شعار الجامعة بنجاح',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string'),
                        new OA\Property(
                            property: 'data',
                            type: 'object',
                            properties: [
                                new OA\Property(property: 'logo', type: 'string'),
                                new OA\Property(property: 'logo_url', type: 'string'),
                            ]
                        ),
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
                description: 'غير مصرح - يتطلب صلاحية manage-general-settings',
                content: new OA\JsonContent(ref: '#/components/schemas/ApiErrorResponse')
            ),
            new OA\Response(
                response: 422,
                description: 'ملف الشعار غير صالح',
                content: new OA\JsonContent(ref: '#/components/schemas/ApiValidationErrorResponse')
            ),
            new OA\Response(
                response: 500,
                description: 'تعذر تخزين شعار الجامعة',
                content: new OA\JsonContent(ref: '#/components/schemas/ApiErrorResponse')
            ),
        ]
    )]
    public function updateLogo(): void
    {
    }

    #[OA\Post(
        path: '/api/university/settings-general/cover',
        operationId: 'updateUniversityCover',
        summary: 'تحديث صورة غلاف الجامعة',
        description: 'رفع صورة غلاف جديدة بصيغة JPG أو JPEG أو PNG أو WEBP، بحجم أقصى 10 ميجابايت.',
        tags: ['University - Profile'],
        security: [['sanctum' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: 'multipart/form-data',
                schema: new OA\Schema(
                    type: 'object',
                    required: ['cover_image'],
                    properties: [
                        new OA\Property(
                            property: 'cover_image',
                            type: 'string',
                            format: 'binary'
                        ),
                    ]
                )
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'تم تحديث صورة غلاف الجامعة بنجاح',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string'),
                        new OA\Property(
                            property: 'data',
                            type: 'object',
                            properties: [
                                new OA\Property(property: 'cover_image', type: 'string'),
                                new OA\Property(property: 'cover_image_url', type: 'string'),
                            ]
                        ),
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
                description: 'غير مصرح - يتطلب صلاحية manage-general-settings',
                content: new OA\JsonContent(ref: '#/components/schemas/ApiErrorResponse')
            ),
            new OA\Response(
                response: 422,
                description: 'ملف الغلاف غير صالح',
                content: new OA\JsonContent(ref: '#/components/schemas/ApiValidationErrorResponse')
            ),
            new OA\Response(
                response: 500,
                description: 'تعذر تخزين صورة غلاف الجامعة',
                content: new OA\JsonContent(ref: '#/components/schemas/ApiErrorResponse')
            ),
        ]
    )]
    public function updateCover(): void
    {
    }
}
