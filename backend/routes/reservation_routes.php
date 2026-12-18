<?php

/**
 * @OA\Get(path="/api/reservations", tags={"reservations"}, summary="Get reservations (admin: all, customer: own)",
 *     security={{"bearerAuth":{}}},
 *     @OA\Response(response=401, description="Missing, invalid or expired token"),
 *     @OA\Response(response=200, description="List of reservations"))
 */
Flight::route('GET /api/reservations', function () {
    $rows = Flight::reservationService()->getAllFor(current_user());
    Flight::json(['success' => true, 'data' => $rows, 'count' => count($rows)], 200);
});

/**
 * @OA\Get(path="/api/reservations/user/{userId}", tags={"reservations"}, summary="Get reservations for a user",
 *     security={{"bearerAuth":{}}},
 *     @OA\Parameter(name="userId", in="path", required=true, @OA\Schema(type="integer")),
 *     @OA\Response(response=401, description="Missing, invalid or expired token"),
 *     @OA\Response(response=403, description="Not allowed"),
 *     @OA\Response(response=200, description="Reservations"),
 *     @OA\Response(response=404, description="User not found"))
 */
Flight::route('GET /api/reservations/user/@userId', function ($userId) {
    $rows = Flight::reservationService()->getByUserId(path_id($userId), current_user());
    Flight::json(['success' => true, 'data' => $rows, 'count' => count($rows)], 200);
});

/**
 * @OA\Get(path="/api/reservations/{id}", tags={"reservations"}, summary="Get reservation by ID",
 *     security={{"bearerAuth":{}}},
 *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
 *     @OA\Response(response=401, description="Missing, invalid or expired token"),
 *     @OA\Response(response=403, description="Not allowed"),
 *     @OA\Response(response=200, description="Reservation"),
 *     @OA\Response(response=404, description="Not found"))
 */
Flight::route('GET /api/reservations/@id', function ($id) {
    Flight::json(['success' => true, 'data' => Flight::reservationService()->getOne(path_id($id), current_user())], 200);
});

/**
 * @OA\Post(path="/api/reservations", tags={"reservations"}, summary="Create reservation",
 *     security={{"bearerAuth":{}}},
 *     @OA\RequestBody(required=true, @OA\JsonContent(
 *         required={"reservation_date","reservation_time","party_size"},
 *         @OA\Property(property="user_id", type="integer", example=2, description="Admin only. Customers always book for themselves."),
 *         @OA\Property(property="reservation_date", type="string", example="2026-12-01"),
 *         @OA\Property(property="reservation_time", type="string", example="18:00:00"),
 *         @OA\Property(property="party_size", type="integer", example=2),
 *         @OA\Property(property="notes", type="string", example="Window table")
 *     )),
 *     @OA\Response(response=401, description="Missing, invalid or expired token"),
 *     @OA\Response(response=201, description="Created"),
 *     @OA\Response(response=400, description="Validation error"))
 */
Flight::route('POST /api/reservations', function () {
    $row = Flight::reservationService()->createReservation(json_body(), current_user());
    Flight::json(['success' => true, 'message' => 'Reservation created', 'data' => $row], 201);
});

/**
 * @OA\Put(path="/api/reservations/{id}", tags={"reservations"}, summary="Update reservation",
 *     security={{"bearerAuth":{}}},
 *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
 *     @OA\RequestBody(required=true, @OA\JsonContent(@OA\Property(property="status", type="string", example="confirmed"))),
 *     @OA\Response(response=401, description="Missing, invalid or expired token"),
 *     @OA\Response(response=403, description="Not allowed"),
 *     @OA\Response(response=200, description="Updated"),
 *     @OA\Response(response=404, description="Not found"))
 * @OA\Patch(path="/api/reservations/{id}", tags={"reservations"}, summary="Partial update reservation",
 *     security={{"bearerAuth":{}}},
 *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
 *     @OA\Response(response=401, description="Missing, invalid or expired token"),
 *     @OA\Response(response=403, description="Not allowed"),
 *     @OA\Response(response=200, description="Updated"))
 */
Flight::route('PUT|PATCH /api/reservations/@id', function ($id) {
    $row = Flight::reservationService()->updateReservation(path_id($id), json_body(), current_user());
    Flight::json(['success' => true, 'message' => 'Reservation updated', 'data' => $row], 200);
});

/**
 * @OA\Delete(path="/api/reservations/{id}", tags={"reservations"}, summary="Delete reservation",
 *     security={{"bearerAuth":{}}},
 *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
 *     @OA\Response(response=401, description="Missing, invalid or expired token"),
 *     @OA\Response(response=403, description="Not allowed"),
 *     @OA\Response(response=200, description="Deleted"),
 *     @OA\Response(response=404, description="Not found"))
 */
Flight::route('DELETE /api/reservations/@id', function ($id) {
    Flight::reservationService()->delete(path_id($id));
    Flight::json(['success' => true, 'message' => 'Reservation deleted'], 200);
})->addMiddleware(new RoleMiddleware('admin'));
