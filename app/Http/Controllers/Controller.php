<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
/**
 * @OA\OpenApi(
 *     @OA\Info(
 *         title="Online Payment Integration API",
 *         version="1.0.0",
 *         description="API documentation for Online Payment Integration system with JWT Authentication",
 *         termsOfService="http://example.com/terms/",
 *         @OA\Contact(
 *             name="API Support",
 *             url="http://www.example.com/support",
 *             email="support@example.com"
 *         ),
 *         @OA\License(
 *             name="MIT",
 *             url="https://opensource.org/licenses/MIT"
 *         )
 *     ),
 *     @OA\Server(
 *         url=L5_SWAGGER_CONST_HOST,
 *         description="API Server"
 *     )
 * )
 * 
 * @OA\SecurityScheme(
 *     securityScheme="bearerAuth",
 *     type="http",
 *     scheme="bearer",
 *     bearerFormat="JWT",
 *     description="Enter JWT Bearer token in format: Bearer {token}"
 * )
 * 
 * @OA\Schema(
 *     schema="ValidationError",
 *     type="object",
 *     title="Validation Error",
 *     description="Validation error response",
 *     @OA\Property(property="message", type="string", example="The given data was invalid."),
 *     @OA\Property(
 *         property="errors",
 *         type="object",
 *         @OA\AdditionalProperties(
 *             type="array",
 *             @OA\Items(type="string")
 *         ),
 *         example={
 *             "email": {"The email field is required."},
 *             "password": {"The password must be at least 8 characters."}
 *         }
 *     )
 * )
 * 
 * @OA\Schema(
 *     schema="SuccessResponse",
 *     type="object",
 *     title="Success Response",
 *     description="Standard success response",
 *     @OA\Property(property="message", type="string", example="Operation completed successfully")
 * )
 * 
 * @OA\Schema(
 *     schema="UnauthorizedError",
 *     type="object",
 *     title="Unauthorized Error",
 *     description="Unauthorized error response",
 *     @OA\Property(property="message", type="string", example="Unauthorized")
 * )
 * 
 * @OA\Schema(
 *     schema="NotFoundError",
 *     type="object",
 *     title="Not Found Error",
 *     description="Resource not found error response",
 *     @OA\Property(property="message", type="string", example="Resource not found")
 * )
 * 
 * @OA\Schema(
 *     schema="ServerError",
 *     type="object",
 *     title="Server Error",
 *     description="Internal server error response",
 *     @OA\Property(property="message", type="string", example="Internal server error")
 * )
 * 
 * @OA\Tag(
 *     name="Authentication",
 *     description="Authentication related endpoints"
 * )
 * 
 * @OA\Tag(
 *     name="User",
 *     description="User management endpoints"
 * )
 */
class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;
}