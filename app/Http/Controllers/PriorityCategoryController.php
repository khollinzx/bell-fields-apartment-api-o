<?php

namespace App\Http\Controllers;

use App\Helpers\JsonResponseAPI;
use App\Models\PriorityCategory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PriorityCategoryController extends Controller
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
            $records = PriorityCategory::repo()->all();
            return JsonResponseAPI::successResponse('records', count($records)? $records : [], JsonResponseAPI::$SUCCESS);
        } catch (\Exception $exception) {
            Log::error($exception);
            return JsonResponseAPI::errorResponse("Internal server error.", JsonResponseAPI::$BAD_REQUEST);
        }
    }
}
