<?php

/**
 * @OA\Post(path="/api/auth/register", tags={"auth"}, summary="Register a new customer",
 *     @OA\RequestBody(required=true, @OA\JsonContent(
 *         required={"first_name","last_name","email","password"},
 *         @OA\Property(property="first_name", type="string", example="Lana"),
 *         @OA\Property(property="last_name", type="string", example="Begic"),
 *         @OA\Property(property="email", type="string", example="lana@example.com"),
 *         @OA\Property(property="password", type="string", example="Password123!"),
 *         @OA\Property(property="phone", type="string", example="+387 61 000 000")
 *     )),
 *     @OA\Response(response=201, description="User and JWT token"),
 *     @OA\Response(response=400, description="Validation error"))
 */
Flight::route('POST /api/auth/register', function () {
    $result = Flight::authService()->register(json_body());
    Flight::json(['success' => true, 'message' => 'Account created', 'data' => $result], 201);
});

/**
 * @OA\Post(path="/api/auth/login", tags={"auth"}, summary="Log in and get a JWT token",
 *     @OA\RequestBody(required=true, @OA\JsonContent(
 *         required={"email","password"},
 *         @OA\Property(property="email", type="string", example="admin@kodkere.ba"),
 *         @OA\Property(property="password", type="string", example="Password123!")
 *     )),
 *     @OA\Response(response=200, description="User and JWT token"),
 *     @OA\Response(response=401, description="Invalid email or password"))
 */
Flight::route('POST /api/auth/login', function () {
    $result = Flight::authService()->login(json_body());
    Flight::json(['success' => true, 'message' => 'Logged in', 'data' => $result], 200);
});

/**
 * @OA\Get(path="/api/auth/me", tags={"auth"}, summary="The logged-in user",
 *     security={{"bearerAuth":{}}},
 *     @OA\Response(response=200, description="User"),
 *     @OA\Response(response=401, description="Missing, invalid or expired token"))
 */
Flight::route('GET /api/auth/me', function () {
    Flight::json(['success' => true, 'data' => Flight::userService()->getById(current_user()['id'])], 200);
})->addMiddleware(new AuthMiddleware());
