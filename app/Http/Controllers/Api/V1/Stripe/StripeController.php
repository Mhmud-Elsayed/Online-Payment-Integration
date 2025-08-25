<?php

namespace App\Http\Controllers\Api\V1\Stripe;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

use Stripe\Checkout\Session;
use Stripe\PaymentIntent;
use Stripe\Stripe;
use Tymon\JWTAuth\Facades\JWTAuth;

/**
 * @OA\Tag(
 *     name="Stripe Payments",
 *     description="Stripe payment processing endpoints"
 * )
 * 
 * @OA\Schema(
 *     schema="StripeCheckoutRequest",
 *     type="object",
 *     title="Stripe Checkout Request",
 *     description="Request payload for creating Stripe checkout session",
 *     required={"order_id"},
 *     @OA\Property(
 *         property="order_id",
 *         type="integer",
 *         format="int64",
 *         example=1,
 *         description="ID of the order to create checkout session for"
 *     )
 * )
 * 
 * @OA\Schema(
 *     schema="StripeCheckoutResponse",
 *     type="object",
 *     title="Stripe Checkout Response",
 *     description="Response after creating checkout session",
 *     @OA\Property(property="status", type="boolean", example=true),
 *     @OA\Property(property="message", type="string", example="Check out Session Created Successfully"),
 *     @OA\Property(
 *         property="data",
 *         type="object",
 *         @OA\Property(property="id", type="string", example="cs_test_1234567890", description="Stripe session ID"),
 *         @OA\Property(property="url", type="string", format="url", example="https://checkout.stripe.com/pay/cs_test_1234567890", description="Checkout URL")
 *     )
 * )
 * 
 * @OA\Schema(
 *     schema="StripeSession",
 *     type="object",
 *     title="Stripe Session",
 *     description="Stripe checkout session object",
 *     @OA\Property(property="id", type="string", example="cs_test_1234567890"),
 *     @OA\Property(property="object", type="string", example="checkout.session"),
 *     @OA\Property(property="amount_total", type="integer", example=9999),
 *     @OA\Property(property="currency", type="string", example="usd"),
 *     @OA\Property(property="customer_email", type="string", format="email", example="user@example.com"),
 *     @OA\Property(property="payment_status", type="string", example="paid"),
 *     @OA\Property(property="status", type="string", example="complete"),
 *     @OA\Property(property="url", type="string", format="url", example="https://checkout.stripe.com/pay/cs_test_1234567890"),
 *     @OA\Property(
 *         property="metadata",
 *         type="object",
 *         @OA\Property(property="user_id", type="string", example="1"),
 *         @OA\Property(property="order_id", type="string", example="1")
 *     )
 * )
 * 
 * @OA\Schema(
 *     schema="PaymentSuccessResponse",
 *     type="object",
 *     title="Payment Success Response",
 *     description="Response when payment is successful",
 *     @OA\Property(property="status", type="boolean", example=true),
 *     @OA\Property(property="message", type="string", example="Payment successful"),
 *     @OA\Property(property="data", ref="#/components/schemas/StripeSession")
 * )
 * 
 * @OA\Schema(
 *     schema="PaymentCancelResponse",
 *     type="object",
 *     title="Payment Cancel Response",
 *     description="Response when payment is cancelled",
 *     @OA\Property(property="status", type="boolean", example=false),
 *     @OA\Property(property="message", type="string", example="Payment cancelled"),
 *     @OA\Property(property="data", ref="#/components/schemas/StripeSession")
 * )
 * 
 * @OA\Schema(
 *     schema="StripeErrorResponse",
 *     type="object",
 *     title="Stripe Error Response",
 *     description="Error response from Stripe operations",
 *     @OA\Property(property="status", type="boolean", example=false),
 *     @OA\Property(property="error", type="string", example="Your card was declined.")
 * )
 * 
 * @OA\Schema(
 *     schema="SessionMissingError",
 *     type="object",
 *     title="Session Missing Error",
 *     description="Error when session ID is missing",
 *     @OA\Property(property="status", type="boolean", example=false),
 *     @OA\Property(property="message", type="string", example="Session ID is missing")
 * )
 * 
 * @OA\Schema(
 *     schema="SessionNotFoundError",
 *     type="object",
 *     title="Session Not Found Error",
 *     description="Error when session is not found",
 *     @OA\Property(property="status", type="boolean", example=false),
 *     @OA\Property(property="message", type="string", example="Session not found")
 * )
 * 
 * @OA\Schema(
 *     schema="PaymentIntentNotFoundError",
 *     type="object",
 *     title="Payment Intent Not Found Error",
 *     description="Error when payment intent is not found",
 *     @OA\Property(property="status", type="boolean", example=false),
 *     @OA\Property(property="message", type="string", example="Payment intent not found")
 * )
 */

class StripeController extends Controller
{
     /** 
     * @OA\Post(
     *     path="/v1/stripe/checkout",
     *     operationId="createStripeCheckoutSession",
     *     tags={"Stripe Payments"},
     *     summary="Create Stripe checkout session",
     *     description="Create a new Stripe checkout session for an existing order",
     *     security={{"bearerAuth":{}}},
     *     @OA\RequestBody(
     *         required=true,
     *         description="Order information for checkout session",
     *         @OA\JsonContent(ref="#/components/schemas/StripeCheckoutRequest")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Checkout session created successfully",
     *         @OA\JsonContent(ref="#/components/schemas/StripeCheckoutResponse")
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
     *         response=404,
     *         description="Order not found",
     *         @OA\JsonContent(ref="#/components/schemas/NotFoundError")
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Stripe API error",
     *         @OA\JsonContent(ref="#/components/schemas/StripeErrorResponse")
     *     ),
     *     @OA\Response(
     *         response=500,
     *         description="Internal server error",
     *         @OA\JsonContent(ref="#/components/schemas/ServerError")
     *     )
     * )
     */
    public function createCheckoutSession(Request $request)
    {
        $request->validate([
            'order_id' => 'required|integer|exists:orders,id'
        ]);
        $user = JWTAuth::parseToken()->toUser();
        $order_id = $request->order_id;

        $order = Order::where('id', $order_id)
            ->where('user_id', $user->id)
            ->firstOrFail();



        try {
            Stripe::setApiKey(config('services.stripe.secret'));

            $session = Session::create([
                'payment_method_types' => ['card'],
                'line_items' => [
                    [
                        'price_data' => [
                            'currency' => "$order->currency", 
                            'unit_amount' => $order->amount * 100, // Amount in cents
                            'product_data' => [
                                'name' => 'Test Product',
                                'description' => 'This is a test product',
                            ],
                        ],
                        'quantity' => 1,
                    ],
                ],
                'mode' => 'payment',
                'success_url' => route('stripe.success') . '?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url' => route('stripe.cancel') . '?session_id={CHECKOUT_SESSION_ID}',
                'expires_at' => now()->addMinutes(30)->timestamp,
                'customer_email' => $user->email,
                'metadata' => [
                    'user_id' => $user->id,
                    'order_id' => $order->id
                ],
                'payment_intent_data' => [
                    'metadata' => [
                        'user_id' => $user->id,
                        'order_id' => $order->id
                    ]
                ]
            ]);

            return response()->json([
                'status' => true,
                'message' => " Check out Session Created Succesfully",
                'data' => [
                    'id' => $session->id,
                    'url' => $session->url,
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'error' => $e->getMessage()
            ]);
        }
    }
 /**
     * @OA\Get(
     *     path="/v1/stripe/success",
     *     operationId="stripePaymentSuccess",
     *     tags={"Stripe Payments"},
     *     summary="Handle successful payment",
     *     description="Handle successful Stripe payment callback and update order status",
     *     @OA\Parameter(
     *         name="session_id",
     *         in="query",
     *         required=true,
     *         description="Stripe checkout session ID",
     *         @OA\Schema(type="string", example="cs_test_1234567890")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Payment processed successfully",
     *         @OA\JsonContent(ref="#/components/schemas/PaymentSuccessResponse")
     *     ),
     *     @OA\Response(
     *         response=400,
     *         description="Session ID missing",
     *         @OA\JsonContent(ref="#/components/schemas/SessionMissingError")
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Session or payment intent not found",
     *         @OA\JsonContent(
     *             oneOf={
     *                 @OA\Schema(ref="#/components/schemas/SessionNotFoundError"),
     *                 @OA\Schema(ref="#/components/schemas/PaymentIntentNotFoundError")
     *             }
     *         )
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Stripe API error",
     *         @OA\JsonContent(ref="#/components/schemas/StripeErrorResponse")
     *     ),
     *     @OA\Response(
     *         response=500,
     *         description="Internal server error",
     *         @OA\JsonContent(ref="#/components/schemas/ServerError")
     *     )
     * )
     */
    public function success(Request $request)
{
    try {
        Stripe::setApiKey(config('services.stripe.secret'));
        $session_id = $request->get('session_id');
        
        if (!$session_id) {
            return response()->json([
                'status' => false,
                'message' => 'Session ID is missing'
            ]);
        }
        
        $session = Session::retrieve($session_id);
        
        if (!$session) {
            return response()->json([
                'status' => false,
                'message' => 'Session not found'
            ]);
        }
        
        $payment_intent = $session->payment_intent;
        $payment = PaymentIntent::retrieve($payment_intent);
        
        if (!$payment) {
            return response()->json([
                'status' => false,
                'message' => 'Payment intent not found'
            ]);
        }
        
        // Check if order_id exists in metadata
        $order_id = $session->metadata->order_id ?? null;
        
        if (!$order_id) {
            return response()->json([
                'status' => false,
                'message' => 'Order ID not found in session metadata'
            ]);
        }
        
        $order = Order::find($order_id);
        
        if (!$order) {
            return response()->json([
                'status' => false,
                'message' => 'Order not found'
            ]);
        }
        
        // Update order payment status
        $order->payment_status = 'paid';
        $order->save();

        return response()->json([
            'status' => true,
            'message' => 'Payment successful',
            'data' => [
                'order_id' => $order_id,
                'session' => $session,
                'payment_status' => $session->payment_status
            ]
        ]);
        
    } catch (\Throwable $th) {
        return response()->json([
            'status' => false,
            'error' => $th->getMessage()
        ]);
    }
}
    /**
     * @OA\Get(
     *     path="/v1/stripe/cancel",
     *     operationId="stripePaymentCancel",
     *     tags={"Stripe Payments"},
     *     summary="Handle cancelled payment",
     *     description="Handle cancelled Stripe payment callback and update order status",
     *     @OA\Parameter(
     *         name="session_id",
     *         in="query",
     *         required=true,
     *         description="Stripe checkout session ID",
     *         @OA\Schema(type="string", example="cs_test_1234567890")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Payment cancellation processed",
     *         @OA\JsonContent(ref="#/components/schemas/PaymentCancelResponse")
     *     ),
     *     @OA\Response(
     *         response=400,
     *         description="Session ID missing",
     *         @OA\JsonContent(ref="#/components/schemas/SessionMissingError")
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Session not found",
     *         @OA\JsonContent(ref="#/components/schemas/SessionNotFoundError")
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Stripe API error",
     *         @OA\JsonContent(ref="#/components/schemas/StripeErrorResponse")
     *     ),
     *     @OA\Response(
     *         response=500,
     *         description="Internal server error",
     *         @OA\JsonContent(ref="#/components/schemas/ServerError")
     *     )
     * )
     */
    public function cancel(Request $request)
    {
        Stripe::setApiKey(config('services.stripe.secret'));
        $session_id = $request->get('session_id');
        if (!$session_id) {
            return response()->json([
                'status' => false,
                'message' => 'Session ID is missing'
            ]);
        }
        $session = Session::retrieve($session_id);

        if (!$session) {
            return response()->json([
                'status' => false,
                'message' => 'Session not found'
            ]);
        }

        $order = Order::find($session->metadata->order_id);
        $order->payment_status = 'unpaid';
        $order->save();

        return response()->json([
            'status' => false,
            'message' => 'Payment cancelled',
            'data' => $session
        ]);

    }
}
