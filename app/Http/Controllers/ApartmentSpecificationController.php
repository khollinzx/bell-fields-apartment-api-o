<?php

namespace App\Http\Controllers;

use App\DTOs\ApartmentSpecificationDto\ApartmentSpecificationDto;
use App\Http\Requests\ApartmentSpecificationRequest;
use App\Http\Resources\PublicDataCollection;
use App\Models\ApartmentSpecification;
use App\Services\ApartmentSpecificationService;
use App\Utils\JsonResponseAPI;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ApartmentSpecificationController extends Controller
{
    /**
     * set constructor
     */
    public function __construct(protected ApartmentSpecificationService $service,
    )
    {}

    /**
     * @param ApartmentSpecificationRequest $request
     * @param string|int $id
     * @return JsonResponse
     */
    public function createRecord(ApartmentSpecificationRequest $request,string|int $id): JsonResponse
    {
        $form = $request->validated();
        try {
            $response = $this->service->create($id, ApartmentSpecificationDto::createDto(
                $form['no_of_bedroom'],
                $form['no_of_bathroom'],
                $form['no_of_sqft'],
                $form['has_laundry'],
                $form['has_gym'],
                $form['has_air_conditioning'],
                $form['has_wifi'],
                $form['has_kitchen'],
                $form['has_parking_space'],
                $form['has_swimming_pool'],
                $form['has_lounge'],
                $form['has_security']
            ));
            if(!$response->status) return JsonResponseAPI::errorResponse($response->message, JsonResponseAPI::$UNPROCESSABLE_ENTITY);
            return JsonResponseAPI::successResponse( $response->message, $response->data, JsonResponseAPI::$CREATED);
        } catch (\Exception $exception) {
            Log::error($exception);
            return JsonResponseAPI::errorResponse("Internal server error.", JsonResponseAPI::$BAD_REQUEST);
        }
    }

    /**
     * @param ApartmentSpecificationRequest $request
     * @param int|string $id
     * @return JsonResponse
     */
    public function updateRecord(ApartmentSpecificationRequest $request,int|string $id): JsonResponse
    {
        $form = $request->validated();
        try {
            $response = $this->service->update($id,
                ApartmentSpecificationDto::updateDto(
                    $form['no_of_bedroom'],
                    $form['no_of_bathroom'],
                    $form['no_of_sqft'],
                    $form['has_laundry'],
                    $form['has_gym'],
                    $form['has_air_conditioning'],
                    $form['has_wifi'],
                    $form['has_kitchen'],
                    $form['has_parking_space'],
                    $form['has_swimming_pool'],
                    $form['has_lounge'],
                    $form['has_security'],
                )
            );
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
            $collections = ApartmentSpecification::repo()->queryRecordByAttributes(['apartment_id' => $apartment_id]);
            if (!count($collections)) return JsonResponseAPI::successResponse("no record found.");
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
