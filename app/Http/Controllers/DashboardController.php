<?php

namespace App\Http\Controllers;

use App\Services\ApartmentBookingService;
use App\Services\DashboardService;
use App\Utils\JsonResponseAPI;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class DashboardController extends Controller
{
    /**
     * set constructor
     */
    public function __construct(
        protected ApartmentBookingService $bookingService,
        protected DashboardService $dashboardService,
    )
    {}

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function getDashboardCards(Request $request): JsonResponse
    {
        try {
            $response = $this->dashboardService->cardsCount();
            return JsonResponseAPI::successResponse( "all records.", $response->data);
        } catch (\Exception $exception) {
            Log::error($exception);
            return JsonResponseAPI::errorResponse("Internal server error.", JsonResponseAPI::$BAD_REQUEST);
        }
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function getRevenueOverview(Request $request): JsonResponse
    {
        try {
            $response = $this->dashboardService->getRevenueOverview($request->tag ?? "LAST_1_MONTH");
            return JsonResponseAPI::successResponse( "all records.", $response->data);
        } catch (\Exception $exception) {
            Log::error($exception);
            return JsonResponseAPI::errorResponse("Internal server error.", JsonResponseAPI::$BAD_REQUEST);
        }
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function getBookingsByPropertyType(Request $request): JsonResponse
    {
        try {
            $response = $this->dashboardService->getBookingsByPropertyType();
            return JsonResponseAPI::successResponse( "all records.", $response->data);
        } catch (\Exception $exception) {
            Log::error($exception);
            return JsonResponseAPI::errorResponse("Internal server error.", JsonResponseAPI::$BAD_REQUEST);
        }
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function getPaymentMethods(Request $request): JsonResponse
    {
        try {
            $response = $this->dashboardService->getPaymentMethodsCount($request);
            return JsonResponseAPI::successResponse( "all records.", $response->data);
        } catch (\Exception $exception) {
            Log::error($exception);
            return JsonResponseAPI::errorResponse("Internal server error.", JsonResponseAPI::$BAD_REQUEST);
        }
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function paymentCardsCount(Request $request): JsonResponse
    {
        try {
            $response = $this->dashboardService->paymentCardsCount($request);
            return JsonResponseAPI::successResponse( "all records.", $response->data);
        } catch (\Exception $exception) {
            Log::error($exception);
            return JsonResponseAPI::errorResponse("Internal server error.", JsonResponseAPI::$BAD_REQUEST);
        }
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function getPaymentTrends(Request $request): JsonResponse
    {
        try {
            $response = $this->dashboardService->getPaymentTrends($request);
            return JsonResponseAPI::successResponse( "all records.", $response->data);
        } catch (\Exception $exception) {
            Log::error($exception);
            return JsonResponseAPI::errorResponse("Internal server error.", JsonResponseAPI::$BAD_REQUEST);
        }
    }
}
