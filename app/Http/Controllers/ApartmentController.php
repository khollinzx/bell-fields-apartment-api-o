<?php

namespace App\Http\Controllers;

use App\DTOs\ApartmentDto\ApartmentDto;
use App\Http\Requests\ApartmentRequest;
use App\Http\Requests\OnBoardRequest;
use App\Http\Resources\PublicDataCollection;
use App\Models\Apartment;
use App\Repositories\ApartmentRepository;
use App\Repositories\UserRepository;
use App\Services\ApartmentService;
use App\Utils\JsonResponseAPI;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ApartmentController extends Controller
{
    /**
     * set constructor
     */
    public function __construct(
        protected UserRepository $usersRepository, protected ApartmentService $apartmentService,
    )
    {}

    /**
     * @param OnBoardRequest $request
     * @return JsonResponse
     */
    public function getApartments(Request $request): JsonResponse
    {
        try {
            $records = Apartment::repo()->queryRecordByAttributes(['is_active' => 1]);
            Log::error(json_encode($records, JSON_PRETTY_PRINT));
            return JsonResponseAPI::successResponse('apartment', count($records)? $records : [], JsonResponseAPI::$SUCCESS);
        } catch (\Exception $exception) {
            Log::error($exception);
            return JsonResponseAPI::errorResponse("Internal server error.", JsonResponseAPI::$BAD_REQUEST);
        }
    }

    /**
     * @param OnBoardRequest $request
     * @param string|int $uuid
     * @return JsonResponse
     */
    public function viewApartment(Request $request, string|int $uuid): JsonResponse
    {
        try {
            $apartment = Apartment::repo()->findSingleByWhereClause(['uuid' => $uuid]);
            return JsonResponseAPI::successResponse( "record.", $apartment);
        } catch (\Exception $exception) {
            Log::error($exception);
            return JsonResponseAPI::errorResponse("Internal server error.", JsonResponseAPI::$BAD_REQUEST);
        }
    }

    /**
     * @param ApartmentRequest $request
     * @return JsonResponse
     */
    public function createRecord(ApartmentRequest $request): JsonResponse
    {
        $form = $request->validated();
        try {
            if(!$request->hasFile('cover_image'))
                return JsonResponseAPI::errorResponse("Sorry, this is not uploaded image.", JsonResponseAPI::$BAD_REQUEST);
            $response = $this->apartmentService->create(
                ApartmentDto::createApartmentDto(
                    $form['name'],
                    $form['guest_capacity'],
                    $form['description'],
                    $form['price'],
                    $form['address'],
                    $form['no_of_bedroom'],
                    $form['no_of_bathroom'],
                    $form['has_laundry'],
                    $form['has_gym'],
                    $form['has_air_conditioning'],
                    $form['has_wifi'],
                    $form['has_kitchen'],
                    $form['has_parking_space'],
                    $form['has_swimming_pool'],
                    $form['has_lounge'],
                    $form['has_security']
                ),
                $request
            );
            if(!$response->status) return JsonResponseAPI::errorResponse($response->message, JsonResponseAPI::$UNPROCESSABLE_ENTITY);
            return JsonResponseAPI::successResponse( $response->message, $response->data, JsonResponseAPI::$CREATED);
        } catch (\Exception $exception) {
            return JsonResponseAPI::errorResponse("Internal server error.", JsonResponseAPI::$BAD_REQUEST);
        }
    }

    /**
     * @param ApartmentRequest $request
     * @param int|string $id
     * @return JsonResponse
     */
    public function updateRecord(ApartmentRequest $request, int|string $id): JsonResponse
    {
        $form = $request->validated();
        try {
            $response = $this->apartmentService->update($id,
                ApartmentDto::updateApartmentDto(
                    $form['name'],
                    $form['guest_capacity'],
                    $form['description'],
                    $form['price'],
                    $form['address'],
                    $form['no_of_bedroom'],
                    $form['no_of_bathroom'],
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
     * @param ApartmentRequest $request
     * @param int|string $id
     * @return JsonResponse
     */
    public function changeCoverImage(ApartmentRequest $request, int|string $id): JsonResponse
    {
        $form = $request->validated();
        try {
            if(!$request->hasFile('cover_image'))
                return JsonResponseAPI::errorResponse("Sorry, this is not uploaded image.", JsonResponseAPI::$BAD_REQUEST);
            $response = $this->apartmentService->changeCoverImage($id, $request);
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
            $collections = Apartment::repo()->queryRecordByAttributes();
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
     * @param int|string $apartment_id
     * @return JsonResponse
     */
    public function findOne(Request $request, int|string $apartment_id): JsonResponse
    {
        try {
            $response = $this->apartmentService->findRecord($apartment_id);
            if(!$response->status) return JsonResponseAPI::errorResponse("apartment not found.");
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
            $response = $this->apartmentService->delete($id);
            if(!$response->status) return JsonResponseAPI::errorResponse("record not found.");
            return JsonResponseAPI::successResponse( "record.", $response->data);
        } catch (\Exception $exception) {
            Log::error($exception);
            return JsonResponseAPI::errorResponse("Internal server error.", JsonResponseAPI::$BAD_REQUEST);
        }
    }
}
