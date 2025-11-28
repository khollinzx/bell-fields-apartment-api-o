<?php

namespace App\Http\Controllers;

use App\Http\Requests\OnBoardRequest;
use App\Models\ConditionCategory;
use App\Models\MaintenanceCategory;
use App\Utils\JsonResponseAPI;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class MaintenanceCategoryController extends Controller
{
    /**
     * set constructor
     */
    public function __construct(
    )
    {}

    /**
     * @param OnBoardRequest $request
     * @return JsonResponse
     */
    public function getRecords(Request $request): JsonResponse
    {
        try {
            $records = MaintenanceCategory::repo()->all();
            return JsonResponseAPI::successResponse('records', count($records)? $records : [], JsonResponseAPI::$SUCCESS);
        } catch (\Exception $exception) {
            Log::error($exception);
            return JsonResponseAPI::errorResponse("Internal server error.", JsonResponseAPI::$BAD_REQUEST);
        }
    }

}
