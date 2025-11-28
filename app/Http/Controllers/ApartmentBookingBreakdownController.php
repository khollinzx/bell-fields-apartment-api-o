<?php

namespace App\Http\Controllers;

use App\Http\Requests\OnBoardRequest;
use App\Models\Apartment;
use App\Repositories\UserRepository;
use App\Utils\JsonResponseAPI;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ApartmentBookingBreakdownController extends Controller
{
    /**
     * set constructor
     */
    public function __construct(
        protected UserRepository $usersRepository,
    )
    {}
    /**
     * @param OnBoardRequest $request
     * @return JsonResponse
     */
    public function getApartments(Request $request): JsonResponse
    {
        try {
            $records = Apartment::repo()->all();
            return JsonResponseAPI::successResponse('countries', count($records)? $records : [], JsonResponseAPI::$SUCCESS);
        } catch (\Exception $exception) {
            Log::error($exception);
            return JsonResponseAPI::errorResponse("Internal server error.", JsonResponseAPI::$BAD_REQUEST);
        }
    }
}
