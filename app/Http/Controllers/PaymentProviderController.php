<?php

namespace App\Http\Controllers;

use App\Abstractions\Implementations\PaymentProviders\FLUTTERWAVEService;
use App\Abstractions\Implementations\PaymentProviders\MONNIFYService;
use App\Abstractions\Implementations\PaymentProviders\PAYPALService;
use App\Abstractions\Implementations\PaymentProviders\PAYSTACKService;
use App\Abstractions\Implementations\PaymentProviders\STRIPEService;
use App\Http\Resources\PublicDataCollection;
use App\Models\PaymentProvider;
use App\Repositories\PaymentProviderRepository;
use App\Repositories\UserRepository;
use App\Services\PaymentGatewayService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Utils\JsonResponseAPI;
use Illuminate\Support\Facades\Log;

class PaymentProviderController extends Controller
{
    /**
     * set constructor
     */
    public function __construct(
        protected PaymentGatewayService $service,
    )
    {}

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function getProviders(Request $request): JsonResponse
    {
        try {
            $records = PaymentProvider::repo()->queryRecordByAttributes(['is_active' => true]);
            return JsonResponseAPI::successResponse('apartment', count($records)? $records : [], JsonResponseAPI::$SUCCESS);
        } catch (\Exception $exception) {
            Log::error($exception);
            return JsonResponseAPI::errorResponse("Internal server error.", JsonResponseAPI::$BAD_REQUEST);
        }
    }

    /**
     *
     * @param Request $request
     */
    public function resolvePaystackWebhookEvents(Request $request)
    {
        try {
            $webhook_payload = json_decode($request->getContent(), true);
            Log::error($webhook_payload);
            if (! $webhook_payload || strtoupper($_SERVER['REQUEST_METHOD']) !== "POST") {
                http_response_code(200);
                exit(0);
            }
            # handle the payment webhook through Gateway Services
            (new PAYSTACKService())->handleWebhookEvent($webhook_payload);
            # terminates the reception of this transaction
            http_response_code(200);
        } catch (\Exception $exception) { Log::error($exception); }
    }

    /**
     *
     * @param Request $request
     */
    public function resolveMonnifyWebhookEvents(Request $request)
    {
        try {
            $webhook_payload = json_decode($request->getContent(), true);
            Log::error($webhook_payload);
            if (! $webhook_payload || strtoupper($_SERVER['REQUEST_METHOD']) !== "POST") {
                http_response_code(200);
                exit(0);
            }
            # handle the payment webhook through Gateway Services
            (new MONNIFYService())->handleWebhookEvent($webhook_payload);
            # terminates the reception of this transaction
            http_response_code(200);
        } catch (\Exception $exception) { Log::error($exception); }
    }

    /**
     *
     * @param Request $request
     */
    public function resolvePaypalWebhookEvents(Request $request)
    {
        try {
            $webhook_payload = json_decode($request->getContent(), true);
            Log::error($webhook_payload);
            if (! $webhook_payload || strtoupper($_SERVER['REQUEST_METHOD']) !== "POST") {
                http_response_code(200);
                exit(0);
            }
            # handle the payment webhook through Gateway Services
            (new PAYPALService())->handleWebhookEvent($webhook_payload);
            # terminates the reception of this transaction
            http_response_code(200);
        } catch (\Exception $exception) { Log::error($exception); }
    }

    /**
     *
     * @param Request $request
     */
    public function resolveFlutterwaveWebhookEvents(Request $request)
    {
        try {
            $webhook_payload = json_decode($request->getContent(), true);
            Log::error($webhook_payload);
            if (! $webhook_payload || strtoupper($_SERVER['REQUEST_METHOD']) !== "POST") {
                http_response_code(200);
                exit(0);
            }
            # handle the payment webhook through Gateway Services
            (new FLUTTERWAVEService())->handleWebhookEvent($webhook_payload);
            # terminates the reception of this transaction
            http_response_code(200);
        } catch (\Exception $exception) { Log::error($exception); }
    }

    /**
     *
     * @param Request $request
     */
    public function resolveStripeWebhookEvents(Request $request)
    {
        try {
            $webhook_payload = json_decode($request->getContent(), true);
            Log::error($webhook_payload);
            if (! $webhook_payload || strtoupper($_SERVER['REQUEST_METHOD']) !== "POST") {
                http_response_code(200);
                exit(0);
            }
            # handle the payment webhook through Gateway Services
            (new STRIPEService())->handleWebhookEvent($webhook_payload);
            # terminates the reception of this transaction
            http_response_code(200);
        } catch (\Exception $exception) { Log::error($exception); }
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function getRecord(Request $request): JsonResponse
    {
        try {
            $collections = PaymentProvider::repo()->queryRecordByAttributes();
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
            if(!$response->status) return JsonResponseAPI::errorResponse($response->message);
            return JsonResponseAPI::successResponse( $response->message, $response->data);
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
    public function toggleRecord(Request $request, int|string $id): JsonResponse
    {
        try {
            $response = $this->service->toggleRecord($id);
            if(!$response->status) return JsonResponseAPI::errorResponse($response->message);
            return JsonResponseAPI::successResponse( $response->message, $response->data);
        } catch (\Exception $exception) {
            Log::error($exception);
            return JsonResponseAPI::errorResponse("Internal server error.", JsonResponseAPI::$BAD_REQUEST);
        }
    }
}
