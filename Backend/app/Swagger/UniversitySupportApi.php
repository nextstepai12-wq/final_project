<?php

namespace App\Swagger;

use OpenApi\Attributes as OA;

#[OA\Tag(
    name: 'University - Support',
    description: 'Support ticket management for the authenticated university user'
)]
#[OA\Schema(
    schema: 'UniversitySupportTicket',
    type: 'object',
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 15),
        new OA\Property(property: 'title', type: 'string', example: 'مشكلة في الخطة الدراسية'),
        new OA\Property(property: 'description', type: 'string', example: 'أواجه مشكلة عند رفع الخطة الدراسية.'),
        new OA\Property(property: 'priority', type: 'string', enum: ['medium', 'urgent'], example: 'medium'),
        new OA\Property(property: 'status', type: 'string', example: 'open'),
        new OA\Property(property: 'created', type: 'string', example: '2026-10-30T20:30'),
        new OA\Property(property: 'updated', type: 'string', example: '2026-10-30T20:30'),
    ]
)]
class UniversitySupportApi
{
    #[OA\Get(
        path: '/api/university/support',
        operationId: 'getUniversitySupportTickets',
        summary: 'جلب طلبات الدعم الفني المرسلة',
        description: 'يعرض التذاكر المرسلة للمستخدم الحالي فقط، ولا يعرض المسودات.',
        tags: ['University - Support'],
        security: [['sanctum' => []]],
        responses: [
            new OA\Response(
                response: 200,
                description: 'تم جلب طلبات الدعم بنجاح',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(
                            property: 'tickets',
                            type: 'array',
                            items: new OA\Items(ref: '#/components/schemas/UniversitySupportTicket')
                        ),
                        new OA\Property(
                            property: 'meta',
                            type: 'object',
                            properties: [
                                new OA\Property(property: 'total', type: 'integer', example: 5)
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
            )
        ]
    )]
    public function index(): void
    {
    }

    #[OA\Post(
        path: '/api/university/support',
        operationId: 'createUniversitySupportTicket',
        summary: 'إرسال طلب دعم فني جديد',
        tags: ['University - Support'],
        security: [['sanctum' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: 'object',
                required: ['title', 'description', 'priority'],
                properties: [
                    new OA\Property(property: 'title', type: 'string', maxLength: 255, example: 'مشكلة في النظام'),
                    new OA\Property(property: 'description', type: 'string', example: 'تفاصيل المشكلة التي أواجهها.'),
                    new OA\Property(property: 'priority', type: 'string', enum: ['medium', 'urgent'], example: 'medium')
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'تم إرسال طلب الدعم وإنشاء الإشعار بنجاح',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(
                            property: 'message',
                            type: 'string',
                            example: 'تم إرسال طلب الدعم بنجاح.'
                        ),
                        new OA\Property(
                            property: 'ticket',
                            ref: '#/components/schemas/UniversitySupportTicket'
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
                response: 422,
                description: 'بيانات طلب الدعم غير صالحة',
                content: new OA\JsonContent(ref: '#/components/schemas/ApiValidationErrorResponse')
            )
        ]
    )]
    public function store(): void
    {
    }

    #[OA\Post(
        path: '/api/university/support/draft',
        operationId: 'saveUniversitySupportDraft',
        summary: 'حفظ طلب الدعم كمسودة',
        tags: ['University - Support'],
        security: [['sanctum' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: 'object',
                required: ['title', 'description', 'priority'],
                properties: [
                    new OA\Property(property: 'title', type: 'string', maxLength: 255, example: 'استفسار حول النظام'),
                    new OA\Property(property: 'description', type: 'string', example: 'تفاصيل الاستفسار.'),
                    new OA\Property(property: 'priority', type: 'string', enum: ['medium', 'urgent'], example: 'medium')
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'تم حفظ المسودة بنجاح',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string'),
                        new OA\Property(
                            property: 'ticket',
                            ref: '#/components/schemas/UniversitySupportTicket'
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
                response: 422,
                description: 'بيانات المسودة غير صالحة',
                content: new OA\JsonContent(ref: '#/components/schemas/ApiValidationErrorResponse')
            )
        ]
    )]
    public function draft(): void
    {
    }

    #[OA\Get(
        path: '/api/university/support/drafts',
        operationId: 'getUniversitySupportDrafts',
        summary: 'جلب المسودات الخاصة بالمستخدم الحالي',
        tags: ['University - Support'],
        security: [['sanctum' => []]],
        responses: [
            new OA\Response(
                response: 200,
                description: 'تم جلب المسودات بنجاح',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(
                            property: 'drafts',
                            type: 'array',
                            items: new OA\Items(ref: '#/components/schemas/UniversitySupportTicket')
                        ),
                        new OA\Property(
                            property: 'meta',
                            type: 'object',
                            properties: [
                                new OA\Property(property: 'total', type: 'integer', example: 2)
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
            )
        ]
    )]
    public function drafts(): void
    {
    }

    #[OA\Patch(
        path: '/api/university/support/{id}/send',
        operationId: 'sendUniversitySupportDraft',
        summary: 'تعديل وإرسال مسودة طلب الدعم',
        description: 'يسمح للمستخدم بإرسال مسودة تخصه مع إمكانية تحديث العنوان والوصف والأولوية قبل الإرسال. جميع حقول جسم الطلب اختيارية. الحقول غير المرسلة تحتفظ بقيمها الحالية. يمكن إرسال جسم فارغ {} لإرسال المسودة دون تعديل.',
        tags: ['University - Support'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                description: 'معرّف المسودة',
                schema: new OA\Schema(type: 'integer'),
                example: 15
            )
        ],
        requestBody: new OA\RequestBody(
            required: false,
            description: 'الحقول اختيارية. أرسل فقط الحقول التي تريد تعديلها قبل إرسال المسودة.',
            content: new OA\JsonContent(
                type: 'object',
                properties: [
                    new OA\Property(
                        property: 'title',
                        type: 'string',
                        maxLength: 255,
                        example: 'مشكلة جديدة في الحساب'
                    ),
                    new OA\Property(
                        property: 'description',
                        type: 'string',
                        example: 'تم تحديث وصف المشكلة قبل الإرسال.'
                    ),
                    new OA\Property(
                        property: 'priority',
                        type: 'string',
                        enum: ['medium', 'urgent'],
                        example: 'urgent'
                    )
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'تم تحديث المسودة وإرسالها بنجاح',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(
                            property: 'message',
                            type: 'string',
                            example: 'تم إرسال المسودة بنجاح.'
                        ),
                        new OA\Property(
                            property: 'ticket',
                            ref: '#/components/schemas/UniversitySupportTicket'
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
                description: 'المسودة غير موجودة أو لا تتبع المستخدم الحالي أو ليست بحالة draft',
                content: new OA\JsonContent(ref: '#/components/schemas/ApiErrorResponse')
            ),
            new OA\Response(
                response: 422,
                description: 'أحد الحقول المرسلة غير صالح',
                content: new OA\JsonContent(ref: '#/components/schemas/ApiValidationErrorResponse')
            )
        ]
    )]
    public function send(): void
    {
    }

    #[OA\Patch(
        path: '/api/university/support/{id}/close',
        operationId: 'closeUniversitySupportTicket',
        summary: 'إغلاق طلب دعم فني',
        description: 'يسمح لصاحب التذكرة بإغلاق طلب مفتوح أو قيد المعالجة.',
        tags: ['University - Support'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                description: 'معرّف التذكرة',
                schema: new OA\Schema(type: 'integer'),
                example: 15
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'تم إغلاق التذكرة بنجاح',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string'),
                        new OA\Property(
                            property: 'ticket',
                            type: 'object',
                            properties: [
                                new OA\Property(property: 'id', type: 'integer', example: 15),
                                new OA\Property(property: 'status', type: 'string', example: 'closed'),
                                new OA\Property(property: 'updated', type: 'string', example: '2026-10-30T20:45')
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
                description: 'التذكرة غير موجودة أو لا تتبع المستخدم الحالي أو لا يمكن إغلاقها',
                content: new OA\JsonContent(ref: '#/components/schemas/ApiErrorResponse')
            )
        ]
    )]
    public function close(): void
    {
    }
}
