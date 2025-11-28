<?php

namespace App\Http\Controllers;

use App\Http\Requests\BookingCampaignDetailRequest;
use App\Http\Resources\PublicDataCollection;
use App\Models\BookingCampaignDetail;
use App\Services\BookingCampaignDetailService;
use App\Utils\JsonResponseAPI;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class BookingCampaignDetailController extends Controller
{
    /**
     * set constructor
     */
    public function __construct(
        protected BookingCampaignDetailService $service,
    )
    {}

    /**
     * @param BookingCampaignDetailRequest $request
     * @return JsonResponse
     */
    public function createRecord(BookingCampaignDetailRequest $request, int|string $campaign_id): JsonResponse
    {
        $form = $request->validated();
        try {
            $response = $this->service->create($form, $campaign_id);
            if(!$response->status) return JsonResponseAPI::errorResponse($response->message, JsonResponseAPI::$UNPROCESSABLE_ENTITY);
            return JsonResponseAPI::successResponse( $response->message, $response->data, JsonResponseAPI::$CREATED);
        } catch (\Exception $exception) {
            return JsonResponseAPI::errorResponse("Internal server error.", JsonResponseAPI::$BAD_REQUEST);
        }
    }

    /**
     * @param BookingCampaignDetailRequest $request
     * @param int|string $id
     * @return JsonResponse
     */
    public function updateRecord(BookingCampaignDetailRequest $request, int|string $campaign_id, int|string $id): JsonResponse
    {
        $form = $request->validated();
        try {
            $response = $this->service->update($form, $campaign_id, $id);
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
    public function getAllRecord(Request $request, int|string $id): JsonResponse
    {
        try {
            $collections = BookingCampaignDetail::repo()->queryRecordByAttributes(['booking_campaign_id' => $id]);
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
    public function findOne(Request $request, int|string $campaign_id, int|string $id): JsonResponse
    {
        try {
            $response = $this->service->findRecord($campaign_id, $id);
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
}
