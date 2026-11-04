<?php

namespace App\Swagger;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'LoginUser',
    type: 'object',
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 13),
        new OA\Property(property: 'name', type: 'string', example: 'University Admin'),
        new OA\Property(property: 'email', type: 'string', format: 'email', example: 'university@test.com'),
        new OA\Property(property: 'email_verified_at', type: 'string', format: 'date-time', nullable: true),
        new OA\Property(property: 'role', type: 'string', example: 'university'),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time'),
        new OA\Property(property: 'updated_at', type: 'string', format: 'date-time'),
        new OA\Property(property: 'university_id', type: 'integer', nullable: true, example: 3),
        new OA\Property(property: 'center_id', type: 'integer', nullable: true),
        new OA\Property(property: 'must_change_password', type: 'boolean', example: false),
        new OA\Property(property: 'last_active_at', type: 'string', format: 'date-time', nullable: true),
        new OA\Property(property: 'username', type: 'string', nullable: true),
        new OA\Property(property: 'profile', type: 'object', nullable: true),
    ]
)]
#[OA\Schema(
    schema: 'LoginResponse',
    type: 'object',
    properties: [
        new OA\Property(property: 'status', type: 'string', example: 'success'),
        new OA\Property(property: 'message', type: 'string', example: 'تم تسجيل الدخول بنجاح'),
        new OA\Property(
            property: 'data',
            type: 'object',
            properties: [
                new OA\Property(property: 'user', ref: '#/components/schemas/LoginUser'),
                new OA\Property(property: 'token', type: 'string', example: '1|xxxxxxxx'),
                new OA\Property(property: 'redirect_url', type: 'string', example: '/'),
            ]
        ),
    ]
)]
class AuthSchemas
{
}