<?php

/**
 * @OA\Get(path="/api/dashboard", tags={"dashboard"}, summary="Dashboard numbers (shop totals for admins, own numbers for customers)",
 *     security={{"bearerAuth":{}}},
 *     @OA\Response(response=200, description="Numbers"),
 *     @OA\Response(response=401, description="Missing, invalid or expired token"))
 */
Flight::route('GET /api/dashboard', function () {
    Flight::json(['success' => true, 'data' => Flight::dashboardService()->getStats(current_user())], 200);
});
