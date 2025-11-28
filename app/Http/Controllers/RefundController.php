<?php

namespace App\Http\Controllers;

use App\Http\Requests\ApartmentBookingRequest;
use App\Http\Requests\MaintenanceRequest;
use App\Http\Requests\VendorRequest;
use App\Http\Resources\PublicDataCollection;
use App\Models\Refund;
use App\Models\Vendor;
use App\Services\RefundService;
use App\Services\VendorService;
use App\Utils\JsonResponseAPI;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class RefundController extends Controller
{
    /**
     * set constructor
     */
    public function __construct(
        protected RefundService $service,
    )
    {}

    /**
     * @param VendorRequest $request
     * @return JsonResponse
     */
    public function createRecord(VendorRequest $request): JsonResponse
    {
        $form = $request->validated();
        try {
            $response = $this->service->create($form);
            if(!$response->status) return JsonResponseAPI::errorResponse($response->message, JsonResponseAPI::$UNPROCESSABLE_ENTITY);
            return JsonResponseAPI::successResponse( $response->message, $response->data, JsonResponseAPI::$CREATED);
        } catch (\Exception $exception) {
            return JsonResponseAPI::errorResponse("Internal server error.", JsonResponseAPI::$BAD_REQUEST);
        }
    }

    /**
     * @param VendorRequest $request
     * @param int|string $id
     * @return JsonResponse
     */
    public function updateRecord(VendorRequest $request, int|string $id): JsonResponse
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
            $collections = Refund::repo()->queryRecordByAttributes();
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
     * @param ApartmentBookingRequest $request
     * @param int|string $booking_id
     * @return JsonResponse
     */
    public function refundBooking(ApartmentBookingRequest $request, int|string $booking_id): JsonResponse
    {
        $validated = $request->validated();
        try {
            $response = $this->service->refundBooking($booking_id, $validated, $this->getUser());
            if(!$response->status) return JsonResponseAPI::errorResponse($response->message, JsonResponseAPI::$UNPROCESSABLE_ENTITY);
            return JsonResponseAPI::successResponse( $response->message, $response->data, JsonResponseAPI::$SUCCESS);
        } catch (\Exception $exception) {
            return JsonResponseAPI::errorResponse(json_encode($exception->getMessage()), JsonResponseAPI::$INTERNAL_SERVER_ERROR, "Internal server error.",);
        }
    }

    /**
     * @param ApartmentBookingRequest $request
     * @return JsonResponse
     */
    public function validateAccountDetails(Request $request): JsonResponse
    {
        try {
            if( is_null($request->get('account_number')) || is_null($request->get('bank_code')))
                return JsonResponseAPI::errorResponse("Account number is required and Bank Code is required.");
            $response = $this->service->validateAccountDetails($request->get('account_number'), $request->get('bank_code'));
            if(!$response->status) return JsonResponseAPI::errorResponse($response->message, JsonResponseAPI::$UNPROCESSABLE_ENTITY);
            return JsonResponseAPI::successResponse( $response->message, $response->data, JsonResponseAPI::$SUCCESS);
        } catch (\Exception $exception) {
            return JsonResponseAPI::errorResponse(json_encode($exception->getMessage()), JsonResponseAPI::$INTERNAL_SERVER_ERROR, "Internal server error.",);
        }
    }
}
