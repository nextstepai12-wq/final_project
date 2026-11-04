<?php

namespace App\Swagger;

use OpenApi\Attributes as OA;

#[OA\Get(
    path: '/api/user',
    operationId: 'getCurrentUser',
    summary: 'Get the authenticated user',
    description: 'Returns the currently authenticated user and their profile.',
    tags: ['Authentication'],
    security: [['sanctum' => []]],
    responses: [
        new OA\Response(
            response: 200,
            description: 'Authenticated user retrieved successfully',
            content: new OA\JsonContent(
                type: 'object',
                properties: [
                    new OA\Property(
                        property: 'status',
                        type: 'string',
                        example: 'success'
                    ),
                    new OA\Property(
                        property: 'data',
                        type: 'object',
                        description: 'Authenticated user data, including the profile relation.',
                        additionalProperties: true
                    )
                ]
            )
        ),
        new OA\Response(
            response: 401,
            description: 'Unauthenticated'
        )
    ]
)]
class CurrentUserApi
{
}
