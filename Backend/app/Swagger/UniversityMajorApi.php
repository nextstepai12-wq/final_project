<?php

namespace App\Swagger;

use OpenApi\Attributes as OA;

#[OA\Tag(
    name: 'University - Majors',
    description: 'Major management APIs for the authenticated university'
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
                description: 'Majors retrieved successfully'
            ),
            new OA\Response(
                response: 401,
                description: 'Unauthenticated'
            )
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
                description: 'Major retrieved successfully'
            ),
            new OA\Response(
                response: 401,
                description: 'Unauthenticated'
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
                        'min_high_school_score',
                        'credit_hour_fee',
                        'total_credit_hours'
                    ],
                    properties: [
                        new OA\Property(
                            property: 'college_id',
                            type: 'integer',
                            nullable: true,
                            description: 'Optional faculty/college ID.',
                            example: 1
                        ),
                        new OA\Property(
                            property: 'deanship_id',
                            type: 'integer',
                            description: 'Deanship ID.',
                            example: 2
                        ),
                        new OA\Property(
                            property: 'name',
                            type: 'string',
                            description: 'Major name.',
                            example: 'Cyber Information Security Engineering'
                        ),
                        new OA\Property(
                            property: 'degree',
                            type: 'string',
                            enum: ['diploma', 'bachelor', 'master', 'phd'],
                            example: 'bachelor'
                        ),
                        new OA\Property(
                            property: 'duration_years',
                            type: 'integer',
                            minimum: 1,
                            maximum: 8,
                            example: 4
                        ),
                        new OA\Property(
                            property: 'track_ids',
                            type: 'string',
                            nullable: true,
                            description: 'Comma-separated track IDs.',
                            example: '1,2,3'
                        ),
                        new OA\Property(
                            property: 'admission_rate',
                            type: 'integer',
                            minimum: 0,
                            maximum: 100,
                            nullable: true,
                            example: 80
                        ),
                        new OA\Property(
                            property: 'goals',
                            type: 'string',
                            example: 'Prepare students for careers in cybersecurity.'
                        ),
                        new OA\Property(
                            property: 'qualifications',
                            type: 'string',
                            example: 'Strong background in mathematics and computer science.'
                        ),
                        new OA\Property(
                            property: 'skills',
                            nullable: true,
                            description: 'Skills data. Can be sent as JSON.'
                        ),
                        new OA\Property(
                            property: 'target_skills',
                            type: 'array',
                            nullable: true,
                            items: new OA\Items(type: 'string'),
                            example: ['Network Security', 'Digital Forensics']
                        ),
                        new OA\Property(
                            property: 'career_paths',
                            type: 'array',
                            nullable: true,
                            items: new OA\Items(type: 'string'),
                            example: ['SOC Analyst', 'Security Engineer']
                        ),
                       new OA\Property(
    property: 'journey',
    type: 'array',
    nullable: true,
    description: 'Major learning journey data.',
    items: new OA\Items(
        type: 'object',
        properties: [
            new OA\Property(
                property: 'key',
                type: 'string',
                nullable: true,
                example: 'foundation'
            ),
            new OA\Property(
                property: 'title',
                type: 'string',
                example: 'Foundation Stage'
            ),
            new OA\Property(
                property: 'description',
                type: 'string',
                nullable: true,
                example: 'Introduction to the major.'
            )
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
        properties: [
            new OA\Property(
                property: 'title',
                type: 'string',
                example: 'Security Engineer'
            ),
            new OA\Property(
                property: 'description',
                type: 'string',
                nullable: true,
                example: 'Work in cybersecurity engineering.'
            )
        ]
    )
),
                        new OA\Property(
                            property: 'study_plan',
                            type: 'string',
                            format: 'binary',
                            nullable: true,
                            description: 'Study plan PDF. Maximum size: 20 MB.'
                        ),
                        new OA\Property(
                            property: 'status',
                            type: 'string',
                            enum: ['draft', 'published'],
                            example: 'draft'
                        ),
                        new OA\Property(
                            property: 'min_high_school_score',
                            type: 'number',
                            format: 'float',
                            minimum: 0,
                            maximum: 100,
                            example: 75
                        ),
                        new OA\Property(
                            property: 'credit_hour_fee',
                            type: 'number',
                            format: 'float',
                            minimum: 0,
                            example: 25.5
                        ),
                        new OA\Property(
                            property: 'total_credit_hours',
                            type: 'integer',
                            minimum: 1,
                            example: 132
                        )
                    ]
                )
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Major created successfully'
            ),
            new OA\Response(
                response: 401,
                description: 'Unauthenticated'
            ),
            new OA\Response(
                response: 422,
                description: 'Validation error'
            )
        ]
    )]
    public function store(): void
    {
    }
}
