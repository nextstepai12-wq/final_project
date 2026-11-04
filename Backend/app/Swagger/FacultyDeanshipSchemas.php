<?php

namespace App\Swagger;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'Faculty',
    type: 'object',
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 1),
        new OA\Property(property: 'university_id', type: 'integer', example: 2),
        new OA\Property(property: 'name', type: 'string', example: 'كلية تكنولوجيا المعلومات'),
        new OA\Property(property: 'code', type: 'string', nullable: true, example: 'IT'),
        new OA\Property(property: 'cover_image', type: 'string', nullable: true),
        new OA\Property(property: 'description', type: 'string', nullable: true),
        new OA\Property(property: 'dean_name', type: 'string', nullable: true),
        new OA\Property(property: 'email', type: 'string', nullable: true),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time', nullable: true),
        new OA\Property(property: 'updated_at', type: 'string', format: 'date-time', nullable: true),
    ]
)]
#[OA\Schema(
    schema: 'Deanship',
    type: 'object',
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 1),
        new OA\Property(property: 'university_id', type: 'integer', example: 2),
        new OA\Property(property: 'faculty_id', type: 'integer', nullable: true, example: 1),
        new OA\Property(property: 'name', type: 'string', example: 'عمادة القبول والتسجيل'),
        new OA\Property(property: 'code', type: 'string', nullable: true),
        new OA\Property(property: 'cover_image', type: 'string', nullable: true),
        new OA\Property(property: 'description', type: 'string', nullable: true),
        new OA\Property(property: 'dean_name', type: 'string', nullable: true),
        new OA\Property(property: 'email', type: 'string', nullable: true),
        new OA\Property(property: 'phone', type: 'string', nullable: true),
        new OA\Property(property: 'departments', type: 'array', nullable: true, items: new OA\Items(type: 'string')),
        new OA\Property(property: 'status', type: 'string', enum: ['draft', 'published']),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time', nullable: true),
        new OA\Property(property: 'updated_at', type: 'string', format: 'date-time', nullable: true),
    ]
)]
#[OA\Schema(
    schema: 'FacultyListResponse',
    type: 'object',
    properties: [
        new OA\Property(property: 'status', type: 'string', example: 'success'),
        new OA\Property(
            property: 'data',
            type: 'array',
            items: new OA\Items(ref: '#/components/schemas/Faculty')
        ),
    ]
)]
#[OA\Schema(
    schema: 'FacultyResponse',
    type: 'object',
    properties: [
        new OA\Property(property: 'status', type: 'string', example: 'success'),
        new OA\Property(property: 'message', type: 'string', nullable: true),
        new OA\Property(property: 'data', ref: '#/components/schemas/Faculty'),
    ]
)]
#[OA\Schema(
    schema: 'DeanshipListResponse',
    type: 'object',
    properties: [
        new OA\Property(property: 'status', type: 'string', example: 'success'),
        new OA\Property(
            property: 'data',
            type: 'array',
            items: new OA\Items(ref: '#/components/schemas/Deanship')
        ),
    ]
)]
#[OA\Schema(
    schema: 'DeanshipResponse',
    type: 'object',
    properties: [
        new OA\Property(property: 'status', type: 'string', example: 'success'),
        new OA\Property(property: 'message', type: 'string', nullable: true),
        new OA\Property(property: 'data', ref: '#/components/schemas/Deanship'),
    ]
)]
#[OA\Schema(
    schema: 'ApiErrorResponse',
    type: 'object',
    properties: [
        new OA\Property(property: 'status', type: 'string', example: 'error'),
        new OA\Property(property: 'message', type: 'string', example: 'السجل غير موجود.'),
    ]
)]
#[OA\Schema(
    schema: 'ApiValidationErrorResponse',
    type: 'object',
    properties: [
        new OA\Property(property: 'message', type: 'string', example: 'The given data was invalid.'),
        new OA\Property(
            property: 'errors',
            type: 'object',
            additionalProperties: new OA\AdditionalProperties(
                type: 'array',
                items: new OA\Items(type: 'string')
            )
        ),
    ]
)]
class FacultyDeanshipSchemas
{
}
