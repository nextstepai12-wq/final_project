<?php

namespace App\Swagger;

use OpenApi\Attributes as OA;

#[OA\Tag(
    name: 'University - Majors',
    description: 'Major management APIs for the authenticated university'
)]
#[OA\Schema(
    schema: 'UniversityMajor',
    type: 'object',
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 12),
        new OA\Property(property: 'title', type: 'string', example: 'Cyber Information Security Engineering'),
        new OA\Property(property: 'faculty_id', type: 'integer', nullable: true, example: 3),
        new OA\Property(property: 'deanship_id', type: 'integer', example: 2),
        new OA\Property(property: 'cover_image', type: 'string', nullable: true, example: '/storage/majors/cyber.jpg'),
        new OA\Property(property: 'video_url', type: 'string', nullable: true, example: 'https://example.com/major-video'),
        new OA\Property(property: 'study_plan_image', type: 'string', nullable: true, example: '/storage/study-plans/plan.png'),
        new OA\Property(property: 'study_plan_file_url', type: 'string', nullable: true, example: '/storage/study_plans/plan.pdf'),
        new OA\Property(property: 'min_high_school_score', type: 'number', format: 'float', nullable: true, example: 75.00),
        new OA\Property(property: 'credit_hour_fee', type: 'number', format: 'float', nullable: true, example: 25.50),
        new OA\Property(property: 'total_credit_hours', type: 'integer', nullable: true, example: 132),
        new OA\Property(property: 'description', type: 'string', nullable: true, example: 'A program focused on cybersecurity.'),
        new OA\Property(
            property: 'career_opportunities',
            type: 'array',
            nullable: true,
            items: new OA\Items(
                type: 'object',
                properties: [
                    new OA\Property(property: 'title', type: 'string', example: 'Security Engineer'),
                    new OA\Property(property: 'description', type: 'string', nullable: true, example: 'Designs and maintains security solutions.')
                ]
            )
        ),
        new OA\Property(property: 'family_code', type: 'string', nullable: true, example: 'IT'),
        new OA\Property(property: 'degree', type: 'string', example: 'bachelor'),
        new OA\Property(property: 'duration_years', type: 'integer', example: 4),
        new OA\Property(
            property: 'track_ids',
            type: 'array',
            nullable: true,
            items: new OA\Items(type: 'string'),
            example: ['1', '2']
        ),
        new OA\Property(property: 'admission_rate', type: 'integer', nullable: true, example: 80),
        new OA\Property(property: 'goals', type: 'string', nullable: true, example: 'Prepare students for cybersecurity careers.'),
        new OA\Property(property: 'qualifications', type: 'string', nullable: true, example: 'Mathematics and computer science background.'),
        new OA\Property(
            property: 'skills',
            type: 'array',
            nullable: true,
            items: new OA\Items(
                type: 'object',
                properties: [
                    new OA\Property(property: 'title', type: 'string', example: 'Network Security'),
                    new OA\Property(property: 'description', type: 'string', nullable: true, example: 'Network security fundamentals.')
                ]
            )
        ),
        new OA\Property(
            property: 'target_skills',
            type: 'array',
            nullable: true,
            items: new OA\Items(type: 'string'),
            example: ['Network Security', 'Digital Forensics']
        ),
        new OA\Property(
            property: 'journey',
            type: 'array',
            nullable: true,
            items: new OA\Items(
                type: 'object',
                properties: [
                    new OA\Property(property: 'key', type: 'string', nullable: true, example: 'foundation'),
                    new OA\Property(property: 'title', type: 'string', example: 'Foundation Stage'),
                    new OA\Property(property: 'description', type: 'string', nullable: true, example: 'Introduction to the major.')
                ]
            )
        ),
        new OA\Property(
            property: 'career_paths',
            type: 'array',
            nullable: true,
            items: new OA\Items(type: 'string'),
            example: ['SOC Analyst', 'Security Engineer']
        ),
        new OA\Property(property: 'status', type: 'string', example: 'published'),
        new OA\Property(property: 'degree_type', type: 'string', nullable: true, example: 'bachelor'),
        new OA\Property(property: 'family_id', type: 'integer', nullable: true, example: 4),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time', nullable: true, example: '2026-10-26T10:00:00.000000Z'),
        new OA\Property(property: 'updated_at', type: 'string', format: 'date-time', nullable: true, example: '2026-10-26T10:00:00.000000Z'),
        new OA\Property(
            property: 'deanship',
            ref: '#/components/schemas/UniversityMajorDeanship',
            nullable: true
        )
    ]
)]
#[OA\Schema(
    schema: 'UniversityMajorDeanship',
    type: 'object',
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 2),
        new OA\Property(property: 'university_id', type: 'integer', example: 1),
        new OA\Property(property: 'faculty_id', type: 'integer', nullable: true, example: 3),
        new OA\Property(property: 'name', type: 'string', example: 'Faculty of Information Technology'),
        new OA\Property(property: 'code', type: 'string', nullable: true, example: 'IT'),
        new OA\Property(property: 'cover_image', type: 'string', nullable: true, example: '/storage/deanships/it.jpg'),
        new OA\Property(property: 'description', type: 'string', nullable: true, example: 'Information technology programs.'),
        new OA\Property(property: 'departments', type: 'array', nullable: true, items: new OA\Items(type: 'string')),
        new OA\Property(property: 'status', type: 'string', nullable: true, example: 'active'),
        new OA\Property(property: 'dean_name', type: 'string', nullable: true, example: 'Dr. Example'),
        new OA\Property(property: 'email', type: 'string', format: 'email', nullable: true, example: 'deanship@example.com'),
        new OA\Property(property: 'phone', type: 'string', nullable: true, example: '+970590000000'),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time', nullable: true),
        new OA\Property(property: 'updated_at', type: 'string', format: 'date-time', nullable: true)
    ]
)]
#[OA\Schema(
    schema: 'UniversityMajorSuccessResponse',
    type: 'object',
    required: ['status', 'data'],
    properties: [
        new OA\Property(property: 'status', type: 'string', example: 'success'),
        new OA\Property(property: 'data', ref: '#/components/schemas/UniversityMajor')
    ]
)]
#[OA\Schema(
    schema: 'UniversityMajorListResponse',
    type: 'object',
    required: ['status', 'data'],
    properties: [
        new OA\Property(property: 'status', type: 'string', example: 'success'),
        new OA\Property(
            property: 'data',
            type: 'array',
            items: new OA\Items(ref: '#/components/schemas/UniversityMajor')
        )
    ]
)]
#[OA\Schema(
    schema: 'UniversityMajorCreatedResponse',
    type: 'object',
    required: ['status', 'message', 'data'],
    properties: [
        new OA\Property(property: 'status', type: 'string', example: 'success'),
        new OA\Property(property: 'message', type: 'string', example: 'تم إضافة التخصص بنجاح.'),
        new OA\Property(property: 'data', ref: '#/components/schemas/UniversityMajor')
    ]
)]
#[OA\Schema(
    schema: 'UniversityMajorValidationError',
    type: 'object',
    required: ['status', 'errors'],
    properties: [
        new OA\Property(property: 'status', type: 'string', example: 'error'),
        new OA\Property(
            property: 'errors',
            type: 'object',
            additionalProperties: new OA\AdditionalProperties(
                type: 'array',
                items: new OA\Items(type: 'string')
            ),
            example: ['name' => ['اسم التخصص مطلوب.']]
        )
    ]
)]
class UniversityMajorApi
{
    #[OA\Get(
        path: '/api/university/majors',
        summary: 'Get university majors',
        description: 'Returns all majors belonging to the authenticated university.',
        tags: ['University - Majors'],
        security: [['sanctum' => []]],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Majors retrieved successfully',
                content: new OA\JsonContent(ref: '#/components/schemas/UniversityMajorListResponse')
            ),
            new OA\Response(
                response: 401,
                description: 'Unauthenticated'
            ),
          new OA\Response(
    response: 403,
    description: 'غير مصرح - يتطلب حساب جامعة',
    content: new OA\JsonContent(
        ref: '#/components/schemas/ApiErrorResponse'
    )
),
        ]
    )]
    public function index(): void
    {
    }

    #[OA\Get(
        path: '/api/university/majors/{id}',
        summary: 'Get a specific major',
        description: 'Returns a specific major only if it belongs to the authenticated university.',
        tags: ['University - Majors'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(
                name: 'id',
                description: 'Major ID',
                in: 'path',
                required: true,
                schema: new OA\Schema(type: 'integer'),
                example: 1
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Major retrieved successfully',
                content: new OA\JsonContent(ref: '#/components/schemas/UniversityMajorSuccessResponse')
            ),
            new OA\Response(
                response: 401,
                description: 'Unauthenticated'
            ),
        new OA\Response(
    response: 403,
    description: 'غير مصرح - يتطلب حساب جامعة',
    content: new OA\JsonContent(
        ref: '#/components/schemas/ApiErrorResponse'
    )
),
            new OA\Response(
                response: 404,
                description: 'Major not found'
            )
        ]
    )]
    public function show(): void
    {
    }

    #[OA\Post(
        path: '/api/university/majors',
        summary: 'Create a new major',
        description: 'Creates a new major for the authenticated university.',
        tags: ['University - Majors'],
        security: [['sanctum' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: 'multipart/form-data',
                schema: new OA\Schema(
                    required: [
                        'deanship_id',
                        'name',
                        'degree',
                        'duration_years',
                        'goals',
                        'qualifications',
                        'status',
                    ],
                    properties: [
                        new OA\Property(property: 'college_id', type: 'integer', nullable: true, description: 'Optional faculty/college ID.', example: 1),
                        new OA\Property(property: 'deanship_id', type: 'integer', description: 'Deanship ID.', example: 2),
                        new OA\Property(property: 'name', type: 'string', maxLength: 255, description: 'Major name. Stored in the title column.', example: 'Cyber Information Security Engineering'),
                        new OA\Property(property: 'degree', type: 'string', enum: ['diploma', 'bachelor', 'master', 'phd'], example: 'bachelor'),
                        new OA\Property(property: 'duration_years', type: 'integer', minimum: 1, maximum: 8, example: 4),
                        new OA\Property(property: 'track_ids', type: 'string', nullable: true, description: 'Comma-separated track IDs.', example: '1,2,3'),
                        new OA\Property(property: 'admission_rate', type: 'integer', minimum: 0, maximum: 100, nullable: true, example: 80),
                        new OA\Property(property: 'goals', type: 'string', example: 'Prepare students for careers in cybersecurity.'),
                        new OA\Property(property: 'qualifications', type: 'string', example: 'Strong background in mathematics and computer science.'),
                        new OA\Property(
                            property: 'skills',
                            type: 'array',
                            nullable: true,
                            description: 'Skills list. Can be sent as JSON.',
                            items: new OA\Items(
                                type: 'object',
                                properties: [
                                    new OA\Property(property: 'title', type: 'string', example: 'Network Security'),
                                    new OA\Property(property: 'description', type: 'string', nullable: true, example: 'Understanding network security principles.')
                                ]
                            )
                        ),
                        new OA\Property(property: 'target_skills', type: 'array', nullable: true, items: new OA\Items(type: 'string'), example: ['Network Security', 'Digital Forensics']),
                        new OA\Property(property: 'career_paths', type: 'array', nullable: true, items: new OA\Items(type: 'string'), example: ['SOC Analyst', 'Security Engineer']),
                        new OA\Property(
                            property: 'journey',
                            type: 'array',
                            nullable: true,
                            description: 'Major learning journey data.',
                            items: new OA\Items(
                                type: 'object',
                                required: ['title'],
                                properties: [
                                    new OA\Property(property: 'key', type: 'string', nullable: true, example: 'foundation'),
                                    new OA\Property(property: 'title', type: 'string', example: 'Foundation Stage'),
                                    new OA\Property(property: 'description', type: 'string', nullable: true, example: 'Introduction to the major.')
                                ]
                            )
                        ),
                        new OA\Property(
                            property: 'career_opportunities',
                            type: 'array',
                            nullable: true,
                            description: 'Career opportunities data.',
                            items: new OA\Items(
                                type: 'object',
                                required: ['title'],
                                properties: [
                                    new OA\Property(property: 'title', type: 'string', example: 'Security Engineer'),
                                    new OA\Property(property: 'description', type: 'string', nullable: true, example: 'Work in cybersecurity engineering.')
                                ]
                            )
                        ),
                        new OA\Property(property: 'study_plan', type: 'string', format: 'binary', nullable: true, description: 'Study plan PDF. Maximum size: 20 MB.'),
                        new OA\Property(property: 'status', type: 'string', enum: ['draft', 'published'], example: 'draft'),
                        new OA\Property(property: 'min_high_school_score', type: 'number', format: 'float', nullable: true, minimum: 0, maximum: 100, example: 75),
                        new OA\Property(property: 'credit_hour_fee', type: 'number', format: 'float', nullable: true, minimum: 0, example: 25.5),
                        new OA\Property(property: 'total_credit_hours', type: 'integer', nullable: true, minimum: 0, example: 132)
                    ]
                )
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Major created successfully',
                content: new OA\JsonContent(ref: '#/components/schemas/UniversityMajorCreatedResponse')
            ),
            new OA\Response(response: 401, description: 'Unauthenticated'),
        new OA\Response(
    response: 403,
    description: 'غير مصرح - يتطلب حساب جامعة',
    content: new OA\JsonContent(
        ref: '#/components/schemas/ApiErrorResponse'
    )
),
            new OA\Response(
                response: 422,
                description: 'Validation error',
                content: new OA\JsonContent(ref: '#/components/schemas/UniversityMajorValidationError')
            )
        ]
    )]
    public function store(): void
    {
    }




        #[OA\Put(
        path: '/api/university/majors/{id}',
        operationId: 'updateUniversityMajor',
        summary: 'Update an existing university major',
        description: 'Updates a major belonging to the authenticated university. Requires manage-academic-content permission.',
        tags: ['University - Majors'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(
                name: 'id',
                description: 'Major ID',
                in: 'path',
                required: true,
                schema: new OA\Schema(type: 'integer'),
                example: 12
            )
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: 'multipart/form-data',
                schema: new OA\Schema(
                    type: 'object',
                    required: [
                        'deanship_id',
                        'name',
                        'degree',
                        'duration_years',
                        'goals',
                        'qualifications',
                        'status',
                    ],
                    properties: [
                        new OA\Property(property: 'college_id', type: 'integer', nullable: true, example: 1),
                        new OA\Property(property: 'deanship_id', type: 'integer', example: 2),
                        new OA\Property(property: 'name', type: 'string', maxLength: 255, example: 'Cyber Security Engineering'),
                        new OA\Property(property: 'degree', type: 'string', enum: ['diploma', 'bachelor', 'master', 'phd'], example: 'bachelor'),
                        new OA\Property(property: 'duration_years', type: 'integer', minimum: 1, maximum: 8, example: 4),
                        new OA\Property(property: 'track_ids', type: 'string', nullable: true, example: '1,2,3'),
                        new OA\Property(property: 'admission_rate', type: 'integer', minimum: 0, maximum: 100, nullable: true, example: 80),
                        new OA\Property(property: 'goals', type: 'string'),
                        new OA\Property(property: 'description', type: 'string', nullable: true),
                        new OA\Property(property: 'qualifications', type: 'string'),
                        new OA\Property(
                            property: 'skills',
                            type: 'array',
                            nullable: true,
                            items: new OA\Items(
                                type: 'object',
                                properties: [
                                    new OA\Property(property: 'title', type: 'string'),
                                    new OA\Property(property: 'description', type: 'string', nullable: true)
                                ]
                            )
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
                            items: new OA\Items(
                                type: 'object',
                                required: ['title'],
                                properties: [
                                    new OA\Property(property: 'key', type: 'string', nullable: true),
                                    new OA\Property(property: 'title', type: 'string'),
                                    new OA\Property(property: 'description', type: 'string', nullable: true)
                                ]
                            )
                        ),
                        new OA\Property(
                            property: 'career_opportunities',
                            type: 'array',
                            nullable: true,
                            items: new OA\Items(
                                type: 'object',
                                required: ['title'],
                                properties: [
                                    new OA\Property(property: 'title', type: 'string'),
                                    new OA\Property(property: 'description', type: 'string', nullable: true)
                                ]
                            )
                        ),
                        new OA\Property(
                            property: 'study_plan',
                            type: 'string',
                            format: 'binary',
                            nullable: true,
                            description: 'Optional PDF study plan. Maximum 20 MB.'
                        ),
                        new OA\Property(property: 'status', type: 'string', enum: ['draft', 'published']),
                        new OA\Property(property: 'min_high_school_score', type: 'number', format: 'float', nullable: true, minimum: 0, maximum: 100),
                        new OA\Property(property: 'credit_hour_fee', type: 'number', format: 'float', nullable: true, minimum: 0),
                        new OA\Property(property: 'total_credit_hours', type: 'integer', nullable: true, minimum: 0)
                    ]
                )
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'تم تحديث التخصص بنجاح',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'status', type: 'string', example: 'success'),
                        new OA\Property(property: 'message', type: 'string', example: 'تم تحديث التخصص بنجاح.'),
                        new OA\Property(property: 'data', ref: '#/components/schemas/UniversityMajor')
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
                description: 'التخصص غير موجود',
                content: new OA\JsonContent(ref: '#/components/schemas/ApiErrorResponse')
            ),
            new OA\Response(
                response: 422,
                description: 'بيانات التخصص غير صالحة',
                content: new OA\JsonContent(ref: '#/components/schemas/UniversityMajorValidationError')
            )
        ]
    )]
    public function update(): void
    {
    }

    #[OA\Delete(
        path: '/api/university/majors/{id}',
        operationId: 'deleteUniversityMajor',
        summary: 'Delete a university major',
        description: 'Deletes a major belonging to the authenticated university. Requires manage-academic-content permission.',
        tags: ['University - Majors'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(
                name: 'id',
                description: 'Major ID',
                in: 'path',
                required: true,
                schema: new OA\Schema(type: 'integer'),
                example: 12
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'تم حذف التخصص بنجاح',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'status', type: 'string', example: 'success'),
                        new OA\Property(property: 'message', type: 'string', example: 'تم حذف التخصص بنجاح.')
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
                description: 'التخصص غير موجود',
                content: new OA\JsonContent(ref: '#/components/schemas/ApiErrorResponse')
            )
        ]
    )]
    public function destroy(): void
    {
    }
}
