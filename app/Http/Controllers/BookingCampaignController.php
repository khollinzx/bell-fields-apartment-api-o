<?php

namespace App\Http\Controllers;

use App\Http\Requests\BookingCampaignRequest;
use App\Http\Requests\MaintenanceRequest;
use App\Http\Resources\PublicDataCollection;
use App\Models\BookingCampaign;
use App\Services\BookingCampaignService;
use App\Utils\JsonResponseAPI;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class BookingCampaignController extends Controller
{
    /**
     * set constructor
     */
    public function __construct(
        protected BookingCampaignService $service,
    )
    {}

    /**
     * @param BookingCampaignRequest $request
     * @return JsonResponse
     */
    public function createRecord(BookingCampaignRequest $request): JsonResponse
    {
        $form = $request->validated();
        try {
            $response = $this->service->create($form, $this->getUser());
            if(!$response->status) return JsonResponseAPI::errorResponse($response->message, JsonResponseAPI::$UNPROCESSABLE_ENTITY);
            return JsonResponseAPI::successResponse( $response->message, $response->data, JsonResponseAPI::$CREATED);
        } catch (\Exception $exception) {
            return JsonResponseAPI::errorResponse("Internal server error.", JsonResponseAPI::$BAD_REQUEST);
        }
    }

    /**
     * @param BookingCampaignRequest $request
     * @param int|string $id
     * @return JsonResponse
     */
    public function updateRecord(BookingCampaignRequest $request, int|string $id): JsonResponse
    {
        $form = $request->validated();
        try {
            $response = $this->service->update($form, $id);
            if(!$response->status) return JsonResponseAPI::errorResponse($response->message, JsonResponseAPI::$UNPROCESSABLE_ENTITY);
            return JsonResponseAPI::successResponse( $response->message, $response->data, JsonResponseAPI::$CREATED);
        } catch (\Exception $exception) {
            Log::error($exception);
            return JsonResponseAPI::errorResponse("Internal server error.", JsonResponseAPI::$BAD_REQUEST);
        }
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function getAllRecord(Request $request): JsonResponse
    {
        try {
            $collections = BookingCampaign::repo()->queryRecordByAttributes();
            if (!count($collections)) return JsonResponseAPI::successResponse("no record found.");
            $collections = new PublicDataCollection($this->arrayPaginator($collections, $request));
            return JsonResponseAPI::successResponse( "all records.", $collections);
        } catch (\Exception $exception) {
            Log::error($exception);
            return JsonResponseAPI::errorResponse("Internal server error.", JsonResponseAPI::$BAD_REQUEST);
        }
    }

    /**
     * @param Request $request
     * @param int|string $id
     * @return JsonResponse
     */
    public function findOne(Request $request, int|string $id): JsonResponse
    {
        try {
            $response = $this->service->findRecord($id);
            if(!$response->status) return JsonResponseAPI::errorResponse("no record found.");
            return JsonResponseAPI::successResponse( "record.", $response->data);
        } catch (\Exception $exception) {
            Log::error($exception);
            return JsonResponseAPI::errorResponse("Internal server error.", JsonResponseAPI::$BAD_REQUEST);
        }
    }

    /**
     * @param Request $request
     * @param int|string $id
     * @return JsonResponse
     */
    public function deleteRecord(Request $request, int|string $id): JsonResponse
    {
        try {
            $response = $this->service->delete($id);
            if(!$response->status) return JsonResponseAPI::errorResponse("record not found.");
            return JsonResponseAPI::successResponse( "record.", $response->data);
        } catch (\Exception $exception) {
            Log::error($exception);
            return JsonResponseAPI::errorResponse("Internal server error.", JsonResponseAPI::$BAD_REQUEST);
        }
    }

    /**
     * @param Request $request
     * @param int|string $id
     * @return JsonResponse
     */
    public function toggleBookingCampaign(Request $request, int|string $id): JsonResponse
    {
        try {
            $response = $this->service->toggleBookingCampaign($id);
            if(!$response->status) return JsonResponseAPI::errorResponse($response->message);
            return JsonResponseAPI::successResponse( "record.", $response->data);
        } catch (\Exception $exception) {
            Log::error($exception);
            return JsonResponseAPI::errorResponse("Internal server error.", JsonResponseAPI::$BAD_REQUEST);
        }
    }
}
