<?php

/**
 * @OA\Get(path="/api/reviews", tags={"reviews"}, summary="Get all reviews",
 *     @OA\Response(response=200, description="List of reviews"))
 */
Flight::route('GET /api/reviews', function () {
    $rows = Flight::reviewService()->getAll();
    Flight::json(['success' => true, 'data' => $rows, 'count' => count($rows)], 200);
});

/**
 * @OA\Get(path="/api/reviews/product/{productId}", tags={"reviews"}, summary="Get reviews for a product",
 *     @OA\Parameter(name="productId", in="path", required=true, @OA\Schema(type="integer")),
 *     @OA\Response(response=200, description="Reviews"),
 *     @OA\Response(response=404, description="Product not found"))
 */
Flight::route('GET /api/reviews/product/@productId', function ($productId) {
    $rows = Flight::reviewService()->getByProductId(path_id($productId));
    Flight::json(['success' => true, 'data' => $rows, 'count' => count($rows)], 200);
});

/**
 * @OA\Get(path="/api/reviews/{id}", tags={"reviews"}, summary="Get review by ID",
 *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
 *     @OA\Response(response=200, description="Review"),
 *     @OA\Response(response=404, description="Not found"))
 */
Flight::route('GET /api/reviews/@id', function ($id) {
    Flight::json(['success' => true, 'data' => Flight::reviewService()->getById(path_id($id))], 200);
});

/**
 * @OA\Post(path="/api/reviews", tags={"reviews"}, summary="Create review",
 *     security={{"bearerAuth":{}}},
 *     @OA\RequestBody(required=true, @OA\JsonContent(
 *         required={"rating"},
 *         @OA\Property(property="product_id", type="integer", example=2),
 *         @OA\Property(property="rating", type="integer", example=5),
 *         @OA\Property(property="comment", type="string", example="Excellent coffee")
 *     )),
 *     @OA\Response(response=401, description="Missing, invalid or expired token"),
 *     @OA\Response(response=201, description="Created"),
 *     @OA\Response(response=400, description="Validation error"))
 */
Flight::route('POST /api/reviews', function () {
    $row = Flight::reviewService()->createReview(json_body(), current_user());
    Flight::json(['success' => true, 'message' => 'Review created', 'data' => $row], 201);
})->addMiddleware(new AuthMiddleware());

/**
 * @OA\Put(path="/api/reviews/{id}", tags={"reviews"}, summary="Update review",
 *     security={{"bearerAuth":{}}},
 *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
 *     @OA\RequestBody(required=true, @OA\JsonContent(@OA\Property(property="rating", type="integer", example=4))),
 *     @OA\Response(response=401, description="Missing, invalid or expired token"),
 *     @OA\Response(response=403, description="Not allowed"),
 *     @OA\Response(response=200, description="Updated"),
 *     @OA\Response(response=404, description="Not found"))
 * @OA\Patch(path="/api/reviews/{id}", tags={"reviews"}, summary="Partial update review",
 *     security={{"bearerAuth":{}}},
 *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
 *     @OA\Response(response=401, description="Missing, invalid or expired token"),
 *     @OA\Response(response=403, description="Not allowed"),
 *     @OA\Response(response=200, description="Updated"))
 */
Flight::route('PUT|PATCH /api/reviews/@id', function ($id) {
    $row = Flight::reviewService()->updateReview(path_id($id), json_body(), current_user());
    Flight::json(['success' => true, 'message' => 'Review updated', 'data' => $row], 200);
})->addMiddleware(new AuthMiddleware());

/**
 * @OA\Delete(path="/api/reviews/{id}", tags={"reviews"}, summary="Delete review",
 *     security={{"bearerAuth":{}}},
 *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
 *     @OA\Response(response=401, description="Missing, invalid or expired token"),
 *     @OA\Response(response=403, description="Not allowed"),
 *     @OA\Response(response=200, description="Deleted"),
 *     @OA\Response(response=404, description="Not found"))
 */
Flight::route('DELETE /api/reviews/@id', function ($id) {
    Flight::reviewService()->deleteReview(path_id($id), current_user());
    Flight::json(['success' => true, 'message' => 'Review deleted'], 200);
})->addMiddleware(new AuthMiddleware());
