<?php

namespace App\Swagger;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'LookupItem',
    type: 'object',
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 1),
        new OA\Property(property: 'name', type: 'string', example: 'العلمي'),
    ]
)]
#[OA\Schema(
    schema: 'LookupListResponse',
    type: 'object',
    properties: [
        new OA\Property(property: 'status', type: 'string', example: 'success'),
        new OA\Property(property: 'data', type: 'array', items: new OA\Items(ref: '#/components/schemas/LookupItem')),
    ]
)]
#[OA\Schema(
    schema: 'MajorLookupItem',
    type: 'object',
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 149),
        new OA\Property(property: 'title', type: 'string', example: 'هندسة البرمجيات'),
    ]
)]
#[OA\Schema(
    schema: 'MajorLookupListResponse',
    type: 'object',
    properties: [
        new OA\Property(property: 'status', type: 'string', example: 'success'),
        new OA\Property(property: 'data', type: 'array', items: new OA\Items(ref: '#/components/schemas/MajorLookupItem')),
    ]
)]
#[OA\Schema(
    schema: 'InclinationItem',
    type: 'object',
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 1),
        new OA\Property(property: 'name', type: 'string', example: 'التكنولوجيا'),
        new OA\Property(property: 'description', type: 'string', nullable: true),
    ]
)]
#[OA\Schema(
    schema: 'InclinationListResponse',
    type: 'object',
    properties: [
        new OA\Property(property: 'status', type: 'string', example: 'success'),
        new OA\Property(property: 'data', type: 'array', items: new OA\Items(ref: '#/components/schemas/InclinationItem')),
    ]
)]
#[OA\Schema(
    schema: 'RegisterResponse',
    type: 'object',
    properties: [
        new OA\Property(property: 'status', type: 'string', example: 'success'),
        new OA\Property(property: 'message', type: 'string', example: 'تم إنشاء الحساب بنجاح'),
        new OA\Property(
            property: 'data',
            type: 'object',
            properties: [
                new OA\Property(property: 'user', ref: '#/components/schemas/LoginUser'),
                new OA\Property(property: 'token', type: 'string', example: '1|xxxxxxxx'),
            ]
        ),
    ]
)]
#[OA\Schema(
    schema: 'MessageResponse',
    type: 'object',
    properties: [
        new OA\Property(property: 'status', type: 'string', example: 'success'),
        new OA\Property(property: 'message', type: 'string', example: 'تمت العملية بنجاح'),
    ]
)]
#[OA\Schema(
    schema: 'VerifyResetCodeResponse',
    type: 'object',
    properties: [
        new OA\Property(property: 'status', type: 'string', example: 'success'),
        new OA\Property(property: 'message', type: 'string', example: 'تم التحقق من الكود بنجاح'),
        new OA\Property(
            property: 'data',
            type: 'object',
            properties: [
                new OA\Property(property: 'token', type: 'string', example: 'temporary-reset-token'),
            ]
        ),
    ]
)]
#[OA\Schema(
    schema: 'CurrentUserResponse',
    type: 'object',
    properties: [
        new OA\Property(property: 'status', type: 'string', example: 'success'),
        new OA\Property(property: 'data', ref: '#/components/schemas/LoginUser'),
    ]
)]
class CommonSchemas
{
}