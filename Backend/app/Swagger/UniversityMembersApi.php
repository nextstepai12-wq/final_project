<?php

namespace App\Swagger;

use OpenApi\Attributes as OA;

#[OA\Tag(
    name: 'University - Members',
    description: 'University member management APIs'
)]
class UniversityMembersApi
{
    /**
     * Invite a university member.
     */
    #[OA\Post(
        path: '/api/university/members/invite',
        operationId: 'inviteUniversityMember',
        summary: 'Invite a university member',
        description: 'Creates a university member and sends an invitation email. Only an authorized university admin can invite members.',
        tags: ['University - Members'],
        security: [['sanctum' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: 'object',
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
                description: 'Invitation created successfully'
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
                description: 'Invalid data, existing account, or pending invitation'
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

    /**
     * Verify current university user credentials.
     */
    #[OA\Post(
        path: '/api/university/verify-credentials',
        operationId: 'verifyUniversityMemberCredentials',
        summary: 'Verify current university user credentials',
        description: 'Verifies that the provided username matches the currently authenticated user email and checks the current password.',
        tags: ['University - Members'],
        security: [['sanctum' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: 'object',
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
                response: 403,
                description: 'University access denied'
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

    /**
     * Update a university member role.
     */
    #[OA\Put(
        path: '/api/university/members/{id}/role',
        operationId: 'updateUniversityMemberRole',
        summary: 'Update university member role',
        tags: ['University - Members'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                description: 'Organization member ID',
                schema: new OA\Schema(type: 'integer'),
                example: 15
            )
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: 'object',
                required: ['role'],
                properties: [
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
                response: 200,
                description: 'Member role updated successfully'
            ),
            new OA\Response(
                response: 401,
                description: 'Unauthenticated'
            ),
            new OA\Response(
                response: 403,
                description: 'User does not have permission to manage the team'
            ),
            new OA\Response(
                response: 404,
                description: 'Member not found in the current university'
            ),
            new OA\Response(
                response: 422,
                description: 'Invalid role or cannot demote the last active admin'
            )
        ]
    )]
    public function updateRole(): void
    {
    }

    /**
     * Remove a university member.
     */
    #[OA\Delete(
        path: '/api/university/members/{id}',
        operationId: 'deleteUniversityMember',
        summary: 'Remove a member from the university team',
        description: 'Removes the organization membership without deleting the user account.',
        tags: ['University - Members'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                description: 'Organization member ID',
                schema: new OA\Schema(type: 'integer'),
                example: 15
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Member removed successfully'
            ),
            new OA\Response(
                response: 401,
                description: 'Unauthenticated'
            ),
            new OA\Response(
                response: 403,
                description: 'User does not have permission to manage the team'
            ),
            new OA\Response(
                response: 404,
                description: 'Member not found in the current university'
            ),
            new OA\Response(
                response: 422,
                description: 'Cannot remove the last active admin'
            )
        ]
    )]
    public function destroy(): void
    {
    }
}
