<?php

namespace App\Swagger;

use OpenApi\Attributes as OA;

#[OA\Tag(
    name: 'University - Members',
    description: 'University member management APIs'
)]
class UniversityMembersApi
{
    #[OA\Post(
        path: '/api/university/members/invite',
        summary: 'Invite a university member',
        description: 'Creates a university member and sends an invitation email. Only an active university admin can invite members.',
        tags: ['University - Members'],
        security: [['sanctum' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['name', 'email', 'role'],
                properties: [
                    new OA\Property(
                        property: 'name',
                        type: 'string',
                        example: 'Ahmed Mahmoud'
                    ),
                    new OA\Property(
                        property: 'email',
                        type: 'string',
                        format: 'email',
                        example: 'ahmed@example.com'
                    ),
                    new OA\Property(
                        property: 'role',
                        type: 'string',
                        enum: ['admin', 'editor'],
                        example: 'editor'
                    )
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Invitation created and sent successfully'
            ),
            new OA\Response(
                response: 401,
                description: 'Unauthenticated'
            ),
            new OA\Response(
                response: 403,
                description: 'User does not have permission to invite members'
            ),
            new OA\Response(
                response: 422,
                description: 'Email already has an account or a pending invitation exists'
            ),
            new OA\Response(
                response: 500,
                description: 'Server error while creating the invitation'
            )
        ]
    )]
    public function invite(): void
    {
    }

    #[OA\Post(
        path: '/api/university/verify-credentials',
        summary: 'Verify current university user credentials',
        description: 'Verifies that the provided username matches the currently authenticated user email and checks the current password.',
        tags: ['University - Members'],
        security: [['sanctum' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['username', 'password'],
                properties: [
                    new OA\Property(
                        property: 'username',
                        type: 'string',
                        example: 'admin@university.edu'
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
                description: 'Credentials verified successfully'
            ),
            new OA\Response(
                response: 401,
                description: 'Unauthenticated or invalid credentials'
            ),
            new OA\Response(
                response: 422,
                description: 'Validation error'
            )
        ]
    )]
    public function verifyCredentials(): void
    {
    }
}
