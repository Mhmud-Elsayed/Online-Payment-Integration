<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

/**
 * @OA\Tag(
 *     name="Orders",
 *     description="Order management endpoints"
 * )
 * 
 * @OA\Schema(
 *     schema="Order",
 *     type="object",
 *     title="Order",
 *     description="Order model",
 *     required={"id", "amount", "currency", "status", "created_at", "updated_at"},
 *     @OA\Property(property="id", type="integer", format="int64", example=1, description="Order ID"),
 *     @OA\Property(property="amount", type="number", format="float", example=99.99, description="Order amount"),
 *     @OA\Property(property="currency", type="string", example="USD", description="Currency code", enum={"USD", "EUR", "GBP", "CAD", "AUD"}),
 *     @OA\Property(property="status", type="string", example="pending", description="Order status"),
 *     @OA\Property(property="user_id", type="integer", format="int64", example=1, description="User ID"),
 *     @OA\Property(property="created_at", type="string", format="date-time", example="2023-01-01T00:00:00.000000Z", description="Creation timestamp"),
 *     @OA\Property(property="updated_at", type="string", format="date-time", example="2023-01-01T00:00:00.000000Z", description="Last update timestamp")
 * )
 * 
 * @OA\Schema(
 *     schema="OrdersResponse",
 *     type="object",
 *     title="Orders Response",
 *     description="Response containing list of orders",
 *     @OA\Property(property="success", type="boolean", example=true),
 *     @OA\Property(property="message", type="string", example="Orders retrieved successfully"),
 *     @OA\Property(
 *         property="data",
 *         type="object",
 *         @OA\Property(
 *             property="orders",
 *             type="array",
 *             @OA\Items(ref="#/components/schemas/Order")
 *         )
 *     )
 * )
 * 
 * @OA\Schema(
 *     schema="OrderResponse",
 *     type="object",
 *     title="Order Response",
 *     description="Response containing single order",
 *     @OA\Property(property="success", type="boolean", example=true),
 *     @OA\Property(property="message", type="string", example="Order retrieved successfully"),
 *     @OA\Property(
 *         property="data",
 *         type="object",
 *         @OA\Property(property="order", ref="#/components/schemas/Order")
 *     )
 * )
 * 
 * @OA\Schema(
 *     schema="OrderCreateRequest",
 *     type="object",
 *     title="Order Create Request",
 *     description="Request payload for creating an order",
 *     required={"amount"},
 *     @OA\Property(
 *         property="amount",
 *         type="number",
 *         format="float",
 *         minimum=0.01,
 *         maximum=999999.99,
 *         example=99.99,
 *         description="Order amount (required, min: 0.01, max: 999999.99)"
 *     ),
 *     @OA\Property(
 *         property="currency",
 *         type="string",
 *         enum={"USD", "EUR", "GBP", "CAD", "AUD"},
 *         example="USD",
 *         description="Currency code (optional, defaults to USD)"
 *     )
 * )
 * 
 * @OA\Schema(
 *     schema="OrderCreateResponse",
 *     type="object",
 *     title="Order Create Response",
 *     description="Response after creating an order",
 *     @OA\Property(property="message", type="string", example="Order created successfully"),
 *     @OA\Property(property="order", ref="#/components/schemas/Order")
 * )
 * 
 * @OA\Schema(
 *     schema="OrderNotFoundError",
 *     type="object",
 *     title="Order Not Found Error",
 *     description="Error response when order is not found",
 *     @OA\Property(property="success", type="boolean", example=false),
 *     @OA\Property(property="message", type="string", example="Order not found")
 * )
 * 
 * @OA\Schema(
 *     schema="OrderDeleteResponse",
 *     type="object",
 *     title="Order Delete Response",
 *     description="Response after deleting an order",
 *     @OA\Property(property="success", type="boolean", example=true),
 *     @OA\Property(property="message", type="string", example="Order deleted successfully")
 * )
 */
class OrderController extends Controller
{
    /**
     * @OA\Get(
     *     path="/v1/orders",
     *     operationId="getOrders",
     *     tags={"Orders"},
     *     summary="Get all user orders",
     *     description="Retrieve all orders belonging to the authenticated user",
     *     security={{"bearerAuth":{}}},
     *     @OA\Response(
     *         response=200,
     *         description="Orders retrieved successfully",
     *         @OA\JsonContent(ref="#/components/schemas/OrdersResponse")
     *     ),
     *     @OA\Response(
     *         response=401,
     *         description="Unauthorized",
     *         @OA\JsonContent(ref="#/components/schemas/UnauthorizedError")
     *     ),
     *     @OA\Response(
     *         response=500,
     *         description="Internal server error",
     *         @OA\JsonContent(ref="#/components/schemas/ServerError")
     *     )
     * )
     */
    public function index(Request $request)
    {
        $user = $request->user();
        return response()->json([
            'success' => true,
            'message' => 'Orders retrieved successfully',
            'data' => [
                'orders' => $user->orders
            ]
        ], 200);
    }

    /**
     * @OA\Get(
     *     path="/v1/orders/{id}",
     *     operationId="getOrder",
     *     tags={"Orders"},
     *     summary="Get specific order",
     *     description="Retrieve a specific order belonging to the authenticated user",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="Order ID",
     *         @OA\Schema(type="integer", format="int64", example=1)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Order retrieved successfully",
     *         @OA\JsonContent(ref="#/components/schemas/OrderResponse")
     *     ),
     *     @OA\Response(
     *         response=401,
     *         description="Unauthorized",
     *         @OA\JsonContent(ref="#/components/schemas/UnauthorizedError")
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Order not found",
     *         @OA\JsonContent(ref="#/components/schemas/OrderNotFoundError")
     *     ),
     *     @OA\Response(
     *         response=500,
     *         description="Internal server error",
     *         @OA\JsonContent(ref="#/components/schemas/ServerError")
     *     )
     * )
     */
    public function show(Request $request, $id)
    {
        $user = $request->user();
        $order = $user->orders()->find($id);

        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Order not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Order retrieved successfully',
            'data' => [
                'order' => $order
            ]
        ], 200);
    }

    /**
     * @OA\Post(
     *     path="/v1/orders",
     *     operationId="createOrder",
     *     tags={"Orders"},
     *     summary="Create a new order",
     *     description="Create a new order for the authenticated user",
     *     security={{"bearerAuth":{}}},
     *     @OA\RequestBody(
     *         required=true,
     *         description="Order creation data",
     *         @OA\JsonContent(ref="#/components/schemas/OrderCreateRequest")
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Order created successfully",
     *         @OA\JsonContent(ref="#/components/schemas/OrderCreateResponse")
     *     ),
     *     @OA\Response(
     *         response=400,
     *         description="Validation error",
     *         @OA\JsonContent(ref="#/components/schemas/ValidationError")
     *     ),
     *     @OA\Response(
     *         response=401,
     *         description="Unauthorized",
     *         @OA\JsonContent(ref="#/components/schemas/UnauthorizedError")
     *     ),
     *     @OA\Response(
     *         response=500,
     *         description="Internal server error",
     *         @OA\JsonContent(ref="#/components/schemas/ServerError")
     *     )
     * )
     */
    public function create(Request $request)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:0.01|max:999999.99',
            'currency' => 'sometimes|string|in:USD,EUR,GBP,CAD,AUD',
        ]);

        $user = $request->user();
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 401);
        }

        $order = $user->orders()->create([
            'amount' => $validated['amount'],
            'currency' => $validated['currency'] ?? 'USD',
            'status' => 'pending',
        ]);

        return response()->json([
            'message' => 'Order created successfully',
            'order' => $order
        ], 201);
    }

    /**
     * @OA\Delete(
     *     path="/v1/orders/{id}",
     *     operationId="deleteOrder",
     *     tags={"Orders"},
     *     summary="Delete an order",
     *     description="Delete a specific order belonging to the authenticated user",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="Order ID to delete",
     *         @OA\Schema(type="integer", format="int64", example=1)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Order deleted successfully",
     *         @OA\JsonContent(ref="#/components/schemas/OrderDeleteResponse")
     *     ),
     *     @OA\Response(
     *         response=401,
     *         description="Unauthorized",
     *         @OA\JsonContent(ref="#/components/schemas/UnauthorizedError")
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Order not found",
     *         @OA\JsonContent(ref="#/components/schemas/OrderNotFoundError")
     *     ),
     *     @OA\Response(
     *         response=500,
     *         description="Internal server error",
     *         @OA\JsonContent(ref="#/components/schemas/ServerError")
     *     )
     * )
     */
    public function destroy(Request $request, $id)
    {
        $user = $request->user();
        $order = $user->orders()->find($id);

        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Order not found'
            ], 404);
        }

        $order->delete();

        return response()->json([
            'success' => true,
            'message' => 'Order deleted successfully'
        ], 200);
    }
}