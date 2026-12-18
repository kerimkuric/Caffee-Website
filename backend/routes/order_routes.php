<?php

/**
 * @OA\Get(path="/api/orders", tags={"orders"}, summary="Get orders (admin: all, customer: own)",
 *     security={{"bearerAuth":{}}},
 *     @OA\Response(response=401, description="Missing, invalid or expired token"),
 *     @OA\Response(response=200, description="List of orders"))
 */
Flight::route('GET /api/orders', function () {
    $rows = Flight::orderService()->getAllFor(current_user());
    Flight::json(['success' => true, 'data' => $rows, 'count' => count($rows)], 200);
});

/**
 * @OA\Get(path="/api/orders/user/{userId}", tags={"orders"}, summary="Get orders for a user",
 *     security={{"bearerAuth":{}}},
 *     @OA\Parameter(name="userId", in="path", required=true, @OA\Schema(type="integer")),
 *     @OA\Response(response=401, description="Missing, invalid or expired token"),
 *     @OA\Response(response=403, description="Not allowed"),
 *     @OA\Response(response=200, description="Orders"),
 *     @OA\Response(response=404, description="User not found"))
 */
Flight::route('GET /api/orders/user/@userId', function ($userId) {
    $rows = Flight::orderService()->getByUserId(path_id($userId), current_user());
    Flight::json(['success' => true, 'data' => $rows, 'count' => count($rows)], 200);
});

/**
 * @OA\Get(path="/api/orders/{id}", tags={"orders"}, summary="Get order by ID (with items)",
 *     security={{"bearerAuth":{}}},
 *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
 *     @OA\Response(response=401, description="Missing, invalid or expired token"),
 *     @OA\Response(response=403, description="Not allowed"),
 *     @OA\Response(response=200, description="Order"),
 *     @OA\Response(response=404, description="Not found"))
 */
Flight::route('GET /api/orders/@id', function ($id) {
    Flight::json(['success' => true, 'data' => Flight::orderService()->getWithItems(path_id($id), current_user())], 200);
});

/**
 * @OA\Post(path="/api/orders", tags={"orders"}, summary="Create order",
 *     security={{"bearerAuth":{}}},
 *     @OA\RequestBody(required=true, @OA\JsonContent(
 *         required={"items"},
 *         @OA\Property(property="user_id", type="integer", example=2, description="Admin only. Customers always order for themselves."),
 *         @OA\Property(property="status", type="string", example="pending", description="Admin only"),
 *         @OA\Property(
 *             property="items",
 *             type="array",
 *             @OA\Items(
 *                 @OA\Property(property="product_id", type="integer", example=2),
 *                 @OA\Property(property="quantity", type="integer", example=1)
 *             )
 *         )
 *     )),
 *     @OA\Response(response=401, description="Missing, invalid or expired token"),
 *     @OA\Response(response=201, description="Created"),
 *     @OA\Response(response=400, description="Validation error"))
 */
Flight::route('POST /api/orders', function () {
    $row = Flight::orderService()->createOrder(json_body(), current_user());
    Flight::json(['success' => true, 'message' => 'Order created', 'data' => $row], 201);
});

/**
 * @OA\Put(path="/api/orders/{id}", tags={"orders"}, summary="Update order status or total",
 *     security={{"bearerAuth":{}}},
 *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
 *     @OA\RequestBody(required=true, @OA\JsonContent(@OA\Property(property="status", type="string", example="ready"))),
 *     @OA\Response(response=401, description="Missing, invalid or expired token"),
 *     @OA\Response(response=403, description="Not allowed"),
 *     @OA\Response(response=200, description="Updated"),
 *     @OA\Response(response=404, description="Not found"))
 * @OA\Patch(path="/api/orders/{id}", tags={"orders"}, summary="Partial update order",
 *     security={{"bearerAuth":{}}},
 *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
 *     @OA\Response(response=401, description="Missing, invalid or expired token"),
 *     @OA\Response(response=403, description="Not allowed"),
 *     @OA\Response(response=200, description="Updated"))
 */
Flight::route('PUT|PATCH /api/orders/@id', function ($id) {
    $row = Flight::orderService()->updateOrder(path_id($id), json_body());
    Flight::json(['success' => true, 'message' => 'Order updated', 'data' => $row], 200);
})->addMiddleware(new RoleMiddleware('admin'));

/**
 * @OA\Delete(path="/api/orders/{id}", tags={"orders"}, summary="Delete order",
 *     security={{"bearerAuth":{}}},
 *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
 *     @OA\Response(response=401, description="Missing, invalid or expired token"),
 *     @OA\Response(response=403, description="Not allowed"),
 *     @OA\Response(response=200, description="Deleted"),
 *     @OA\Response(response=404, description="Not found"))
 */
Flight::route('DELETE /api/orders/@id', function ($id) {
    Flight::orderService()->delete(path_id($id));
    Flight::json(['success' => true, 'message' => 'Order deleted'], 200);
})->addMiddleware(new RoleMiddleware('admin'));
