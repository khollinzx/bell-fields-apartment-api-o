<?php

namespace App\Http\Controllers;

use App\DTOs\ApartmentVideoDto\ApartmentVideoDto;
use App\Http\Requests\ApartmentUploadRequest;
use App\Http\Resources\PublicDataCollection;
use App\Models\ApartmentVideo;
use App\Services\ApartmentVideoService;
use App\Utils\JsonResponseAPI;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ApartmentVideoController extends Controller
{
    /**
     * set constructor
     */
    public function __construct(protected ApartmentVideoService $service,
    )
    {}

    /**
     * @param ApartmentUploadRequest $request
     * @param string|int $id
     * @return JsonResponse
     */
    public function createRecord(ApartmentUploadRequest $request,string|int $id): JsonResponse
    {
        $form = $request->validated();
        try {
            $response = $this->service->create($id, ApartmentVideoDto::createDto($form['url']));
            if(!$response->status) return JsonResponseAPI::errorResponse($response->message, JsonResponseAPI::$UNPROCESSABLE_ENTITY);
            return JsonResponseAPI::successResponse( $response->message, $response->data, JsonResponseAPI::$CREATED);
        } catch (\Exception $exception) {
            Log::error($exception);
            return JsonResponseAPI::errorResponse("Internal server error.", JsonResponseAPI::$BAD_REQUEST);
        }
    }

    /**
     * @param ApartmentUploadRequest $request
     * @param int|string $id
     * @return JsonResponse
     */
    public function updateRecord(ApartmentUploadRequest $request,int|string $id): JsonResponse
    {
        $form = $request->validated();
        try {
            $response = $this->service->update($id, ApartmentVideoDto::updateDto($form['url']));
            if(!$response->status) return JsonResponseAPI::errorResponse($response->message, JsonResponseAPI::$UNPROCESSABLE_ENTITY);
            return JsonResponseAPI::successResponse( $response->message, $response->data, JsonResponseAPI::$CREATED);
        } catch (\Exception $exception) {
            Log::error($exception);
            return JsonResponseAPI::errorResponse("Internal server error.", JsonResponseAPI::$BAD_REQUEST);
        }
    }

    /**
     * @param Request $request
     * @param string|int $apartment_id
     * @return JsonResponse
     */
    public function getAllRecord(Request $request, string|int $apartment_id): JsonResponse
    {
        try {
            $collections = ApartmentVideo::repo()->queryRecordByAttributes(['apartment_id' => $apartment_id]);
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
    public function deleteRecord(Request $request, int|string $id): JsonResponse
    {
        try {
            $response = $this->service->delete($id);
            if(!$response->status) return JsonResponseAPI::errorResponse($response->message);
            return JsonResponseAPI::successResponse( $response->message, $response->data);
        } catch (\Exception $exception) {
            Log::error($exception);
            return JsonResponseAPI::errorResponse("Internal server error.", JsonResponseAPI::$BAD_REQUEST);
        }
    }
}
