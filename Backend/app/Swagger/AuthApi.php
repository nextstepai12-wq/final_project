<?php

namespace App\Swagger;

use OpenApi\Attributes as OA;

#[OA\Tag(
    name: 'Authentication',
    description: 'Authentication and password reset endpoints'
)]
class AuthApi
{
    #[OA\Post(
        path: '/api/register',
        summary: 'Register a new student',
        description: 'Creates a new student account and returns an authentication token.',
        tags: ['Authentication'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: [
                    'name',
                    'email',
                    'password',
                    'password_confirmation',
                    'student_type'
                ],
                properties: [
                    new OA\Property(
                        property: 'name',
                        type: 'string',
                        example: 'Ahmad Ali'
                    ),
                    new OA\Property(
                        property: 'email',
                        type: 'string',
                        format: 'email',
                        example: 'ahmad@example.com'
                    ),
                    new OA\Property(
                        property: 'password',
                        type: 'string',
                        format: 'password',
                        minLength: 8,
                        example: 'Password123'
                    ),
                    new OA\Property(
                        property: 'password_confirmation',
                        type: 'string',
                        format: 'password',
                        example: 'Password123'
                    ),
                    new OA\Property(
                        property: 'student_type',
                        type: 'string',
                        enum: ['new_student', 'university_student'],
                        example: 'new_student'
                    ),
                    new OA\Property(
                        property: 'phone',
                        type: 'string',
                        nullable: true,
                        example: '0591234567'
                    ),
                    new OA\Property(
                        property: 'city',
                        type: 'string',
                        nullable: true,
                        example: 'Gaza'
                    ),
                    new OA\Property(
                        property: 'high_school_branch_id',
                        type: 'integer',
                        nullable: true,
                        description: 'Required when student_type is new_student.',
                        example: 1
                    ),
                    new OA\Property(
                        property: 'high_school_score',
                        type: 'number',
                        format: 'float',
                        minimum: 50,
                        maximum: 100,
                        nullable: true,
                        description: 'Required when student_type is new_student.',
                        example: 85.5
                    ),
                    new OA\Property(
                        property: 'university_id',
                        type: 'integer',
                        nullable: true,
                        description: 'Required when student_type is university_student.',
                        example: 1
                    ),
                    new OA\Property(
                        property: 'major_id',
                        type: 'integer',
                        nullable: true,
                        description: 'Required when student_type is university_student.',
                        example: 5
                    ),
                    new OA\Property(
                        property: 'academic_level',
                        type: 'string',
                        nullable: true,
                        example: 'Third Year'
                    ),
                    new OA\Property(
                        property: 'gpa',
                        type: 'number',
                        format: 'float',
                        minimum: 0,
                        maximum: 4,
                        nullable: true,
                        example: 3.2
                    )
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Account created successfully'
            ),
            new OA\Response(
                response: 422,
                description: 'Validation error'
            ),
            new OA\Response(
                response: 500,
                description: 'Server error'
            )
        ]
    )]

    #[OA\Post(
        path: '/api/login',
        summary: 'Login',
        description: 'Authenticates a user and returns a Sanctum authentication token.',
        tags: ['Authentication'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['email', 'password'],
                properties: [
                    new OA\Property(
                        property: 'email',
                        type: 'string',
                        format: 'email',
                        example: 'ahmad@example.com'
                    ),
                    new OA\Property(
                        property: 'password',
                        type: 'string',
                        format: 'password',
                        example: 'Password123'
                    )
                ]
            )
        ),
              responses: [
            new OA\Response(
                response: 200,
                description: 'Login successful',
                content: new OA\JsonContent(ref: '#/components/schemas/LoginResponse')
            ),
            new OA\Response(
                response: 401,
                description: 'Invalid login credentials'
            ),
            new OA\Response(
                response: 422,
                description: 'Validation error'
            )
        ]
    )]

    #[OA\Post(
        path: '/api/forgot-password',
        summary: 'Request password reset code',
        description: 'Sends a six-digit password reset code to the user email.',
        tags: ['Authentication'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['email'],
                properties: [
                    new OA\Property(
                        property: 'email',
                        type: 'string',
                        format: 'email',
                        example: 'ahmad@example.com'
                    )
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Reset code sent successfully'
            ),
            new OA\Response(
                response: 422,
                description: 'Email does not exist or validation error'
            ),
            new OA\Response(
                response: 500,
                description: 'Server error'
            )
        ]
    )]

    #[OA\Post(
        path: '/api/verify-reset-code',
        summary: 'Verify password reset code',
        description: 'Verifies the six-digit reset code and returns a temporary token.',
        tags: ['Authentication'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['email', 'code'],
                properties: [
                    new OA\Property(
                        property: 'email',
                        type: 'string',
                        format: 'email',
                        example: 'ahmad@example.com'
                    ),
                    new OA\Property(
                        property: 'code',
                        type: 'string',
                        minLength: 6,
                        maxLength: 6,
                        example: '123456'
                    )
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Code verified successfully'
            ),
            new OA\Response(
                response: 404,
                description: 'No valid reset code found'
            ),
            new OA\Response(
                response: 410,
                description: 'Reset code expired'
            ),
            new OA\Response(
                response: 422,
                description: 'Invalid reset code'
            ),
            new OA\Response(
                response: 500,
                description: 'Server error'
            )
        ]
    )]

    #[OA\Post(
        path: '/api/reset-password',
        summary: 'Reset password',
        description: 'Changes the user password using the temporary reset token.',
        tags: ['Authentication'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: [
                    'email',
                    'token',
                    'password',
                    'password_confirmation'
                ],
                properties: [
                    new OA\Property(
                        property: 'email',
                        type: 'string',
                        format: 'email',
                        example: 'ahmad@example.com'
                    ),
                    new OA\Property(
                        property: 'token',
                        type: 'string',
                        example: 'temporary-reset-token'
                    ),
                    new OA\Property(
                        property: 'password',
                        type: 'string',
                        format: 'password',
                        minLength: 8,
                        example: 'NewPassword123'
                    ),
                    new OA\Property(
                        property: 'password_confirmation',
                        type: 'string',
                        format: 'password',
                        example: 'NewPassword123'
                    )
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Password changed successfully'
            ),
            new OA\Response(
                response: 404,
                description: 'Invalid reset token'
            ),
            new OA\Response(
                response: 410,
                description: 'Reset token expired'
            ),
            new OA\Response(
                response: 422,
                description: 'Validation error'
            ),
            new OA\Response(
                response: 500,
                description: 'Server error'
            )
        ]
    )]

    #[OA\Post(
        path: '/api/logout',
        operationId: 'logoutCurrentUser',
        summary: 'Logout',
        description: 'Revokes the current authenticated Sanctum token only. Other device tokens remain active.',
        tags: ['Authentication'],
        security: [['sanctum' => []]],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Logged out successfully',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(
                            property: 'status',
                            type: 'string',
                            example: 'success'
                        ),
                        new OA\Property(
                            property: 'message',
                            type: 'string',
                            example: 'تم تسجيل الخروج بنجاح.'
                        )
                    ]
                )
            ),
            new OA\Response(
                response: 401,
                description: 'Unauthenticated - a valid Bearer token is required'
            )
        ]
    )]

    public function endpoints(): void
    {
        // Swagger documentation only.
    }
}
