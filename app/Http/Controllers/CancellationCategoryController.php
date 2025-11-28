<?php

namespace App\Http\Controllers;

use App\Helpers\JsonResponseAPI;
use App\Models\Cancellation;
use App\Models\PriorityCategory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CancellationCategoryController extends Controller
{
    /**
     * set constructor
     */
    public function __construct(
    )
    {}

    /**
     * @return JsonResponse
     */
    public function getRecords(Request $request): JsonResponse
    {
        try {
            $records = Cancellation::repo()->all();
            return JsonResponseAPI::successResponse('records', count($records)? $records : [], JsonResponseAPI::$SUCCESS);
        } catch (\Exception $exception) {
            Log::error($exception);
            return JsonResponseAPI::errorResponse("Internal server error.", JsonResponseAPI::$BAD_REQUEST);
        }
    }
}
