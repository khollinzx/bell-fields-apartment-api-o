<?php

namespace App\Http\Controllers;

use App\DTOs\ApartmentBookingDto\BookApartmentDto;
use App\Http\Requests\ApartmentBookingRequest;
use App\Http\Resources\PublicDataCollection;
use App\Models\ApartmentBooking;
use App\Models\ApartmentBookingBreakdown;
use App\Services\ApartmentBookingService;
use App\Utils\JsonResponseAPI;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ApartmentBookingController extends Controller
{
    /**
     * set constructor
     */
    public function __construct(
        protected ApartmentBookingService $bookingService,
    )
    {}

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function getAllRecord(Request $request): JsonResponse
    {
        $validated = $request->validated();
        try {
            $collections = ApartmentBookingBreakdown::repo()->getAvailableApartments($validated);
            if (!count($collections)) return JsonResponseAPI::successResponse("no record found.");
            $collections = new PublicDataCollection($this->arrayPaginator($collections, $request), );
            return JsonResponseAPI::successResponse( "all records.", $collections);
        } catch (\Exception $exception) {
            Log::error($exception);
            return JsonResponseAPI::errorResponse("Internal server error.", JsonResponseAPI::$BAD_REQUEST);
        }
    }

    /**
     * @param Request $request
     * @param string $uuid
     * @return JsonResponse
     */
    public function getBookingSummary(Request $request, string $uuid): JsonResponse
    {
        try {
            $response = $this->bookingService->getBookingSummary($request, $uuid);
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
    public function bookApartment(ApartmentBookingRequest $request): JsonResponse
    {
        $validated = $request->validated();
        try {
            $response = $this->bookingService->bookApartment(BookApartmentDto::set_request(
                $validated['first_name'],
                $validated['last_name'],
                $validated['email'],
                $validated['phone'],
                $validated['payment_provider'],
                $validated['apartment_uuid'],
                $validated['check_in'],
                $validated['check_out'],
                $validated['no_of_guest'],
                $validated['address'],
                $validated['document'],
                $validated['emergency_name'],
                $validated['emergency_phone'],
                $validated['agent_referral_code'] ?? null,
            ));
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
    public function checkForAvailableApartment(Request $request): JsonResponse
    {
        try {
            $response = $this->bookingService->checkForAvailableApartment($request);
            if(!$response->status) return JsonResponseAPI::errorResponse($response->message, JsonResponseAPI::$UNPROCESSABLE_ENTITY);
            return JsonResponseAPI::successResponse( $response->message, $response->data, JsonResponseAPI::$SUCCESS);
        } catch (\Exception $exception) {
            return JsonResponseAPI::errorResponse(json_encode($exception->getMessage()), JsonResponseAPI::$INTERNAL_SERVER_ERROR, "Internal server error.",);
        }
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function getRecord(Request $request): JsonResponse
    {
        try {
            $collections = ApartmentBooking::repo()->queryRecordByAttributes();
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
            $response = $this->bookingService->findRecord($id);
            if(!$response->status) return JsonResponseAPI::errorResponse($response->message);
            return JsonResponseAPI::successResponse( $response->message, $response->data);
        } catch (\Exception $exception) {
            Log::error($exception);
            return JsonResponseAPI::errorResponse("Internal server error.", JsonResponseAPI::$BAD_REQUEST);
        }
    }

    /**
     * @param ApartmentBookingRequest $request
     * @return JsonResponse
     */
    public function bookApartmentThroughAdmin(ApartmentBookingRequest $request): JsonResponse
    {
        $validated = $request->validated();
        try {
            $response = $this->bookingService->bookApartmentThroughAdmin(BookApartmentDto::set_request(
                $validated['first_name'],
                $validated['last_name'],
                $validated['email'],
                $validated['phone'],
                $validated['payment_provider'],
                $validated['apartment_uuid'],
                $validated['check_in'],
                $validated['check_out'],
                $validated['no_of_guest'],
                $validated['address'],
                $validated['document'],
                $validated['emergency_name'],
                $validated['emergency_phone'],
                $validated['agent_referral_code'] ?? null,
            ), $this->getUser());
            if(!$response->status) return JsonResponseAPI::errorResponse($response->message, JsonResponseAPI::$UNPROCESSABLE_ENTITY);
            return JsonResponseAPI::successResponse( $response->message, $response->data, JsonResponseAPI::$SUCCESS);
        } catch (\Exception $exception) {
            return JsonResponseAPI::errorResponse(json_encode($exception->getMessage()), JsonResponseAPI::$INTERNAL_SERVER_ERROR, "Internal server error.",);
        }
    }

    /**
     * @param ApartmentBookingRequest $request
     * @param int $booking_id
     * @return JsonResponse
     */
    public function regeneratePaymentLnk(ApartmentBookingRequest $request, int $booking_id): JsonResponse
    {
        $validated = $request->validated();
        try {
            $response = $this->bookingService->regeneratePaymentLnk($booking_id, $validated, $this->getUser());
            if(!$response->status) return JsonResponseAPI::errorResponse($response->message, JsonResponseAPI::$UNPROCESSABLE_ENTITY);
            return JsonResponseAPI::successResponse( $response->message, $response->data, JsonResponseAPI::$SUCCESS);
        } catch (\Exception $exception) {
            return JsonResponseAPI::errorResponse(json_encode($exception->getMessage()), JsonResponseAPI::$INTERNAL_SERVER_ERROR, "Internal server error.",);
        }
    }

    /**
     * @param ApartmentBookingRequest $request
     * @param int|string $booking_id
     * @return JsonResponse
     */
    public function cancelBooking(ApartmentBookingRequest $request, int|string $booking_id): JsonResponse
    {
        $validated = $request->validated();
        try {
            $response = $this->bookingService->cancelBooking($booking_id, $validated, $this->getUser());
            if(!$response->status) return JsonResponseAPI::errorResponse($response->message, JsonResponseAPI::$UNPROCESSABLE_ENTITY);
            return JsonResponseAPI::successResponse( $response->message, $response->data, JsonResponseAPI::$SUCCESS);
        } catch (\Exception $exception) {
            return JsonResponseAPI::errorResponse(json_encode($exception->getMessage()), JsonResponseAPI::$INTERNAL_SERVER_ERROR, "Internal server error.",);
        }
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function fetchRecordsByGroup(Request $request): JsonResponse
    {
        try {
            $response = $this->bookingService->fetchRecordsByGroup();
            if(!$response->status) return JsonResponseAPI::errorResponse($response->message, JsonResponseAPI::$UNPROCESSABLE_ENTITY);
            return JsonResponseAPI::successResponse( $response->message, $response->data, JsonResponseAPI::$SUCCESS);
        } catch (\Exception $exception) {
            return JsonResponseAPI::errorResponse(json_encode($exception->getMessage()), JsonResponseAPI::$INTERNAL_SERVER_ERROR, "Internal server error.",);
        }
    }
}
