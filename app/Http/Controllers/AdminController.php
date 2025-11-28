<?php

namespace App\Http\Controllers;

use App\Base\Helpers\Utils;
use App\DTOs\AdminDto\ChangePasswordAdminDto;
use App\DTOs\AdminDto\NewAdminDto;
use App\DTOs\AdminDto\UpdateAdminDto;
use App\DTOs\ApartmentBookingDto\BookApartmentDto;
use App\DTOs\UserDto\UserDto;
use App\Http\Requests\AdminRequest;
use App\Http\Requests\ApartmentBookingRequest;
use App\Http\Requests\UserRequest;
use App\Http\Resources\PublicDataCollection;
use App\Models\Admin;
use App\Models\ApartmentBooking;
use App\Models\ApartmentBookingBreakdown;
use App\Models\User;
use App\Repositories\UserRepository;
use App\Services\AdminService;
use App\Services\ApartmentBookingService;
use App\Services\UserService;
use App\Utils\JsonResponseAPI;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class AdminController extends Controller
{
    /**
     * set constructor
     */
    public function __construct(
        protected AdminService $service,
    )
    {}

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function getRecord(Request $request): JsonResponse
    {
        try {
            $collections = Admin::repo()->queryRecordByAttributes();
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
    public function blockCustomer(Request $request, int|string $id): JsonResponse
    {
        try {
            $response = $this->service->blockCustomer($this->getUser(), $id);
            if(!$response->status) return JsonResponseAPI::errorResponse($response->message);
            return JsonResponseAPI::successResponse( $response->message, $response->data);
        } catch (\Exception $exception) {
            Log::error($exception);
            return JsonResponseAPI::errorResponse("Internal server error.", JsonResponseAPI::$BAD_REQUEST);
        }
    }

    /**
     * @param AdminRequest $request
     * @param string|int $id
     * @return JsonResponse
     */
    public function handleCreatingAdmin(AdminRequest $request): JsonResponse
    {
        $validated = $request->validated();
        try {
            $response = $this->service->handleCreatingAdmin(NewAdminDto::set_request(
                $validated['first_name'],
                $validated['last_name'],
                $validated['email'],
                $validated['phone'],
            ));
            if(!$response->status) return JsonResponseAPI::errorResponse($response->message, JsonResponseAPI::$UNPROCESSABLE_ENTITY);
            return JsonResponseAPI::successResponse( $response->message, $response->data, JsonResponseAPI::$SUCCESS);
        } catch (\Exception $exception) {
            return JsonResponseAPI::errorResponse(json_encode($exception->getMessage()), JsonResponseAPI::$INTERNAL_SERVER_ERROR, "Internal server error.",);
        }
    }

    /**
     * @param AdminRequest $request
     * @param string|int $id
     * @return JsonResponse
     */
    public function editAdmin(AdminRequest $request, string|int $id): JsonResponse
    {
        $validated = $request->validated();
        try {
            $response = $this->service->editAdmin($this->getUser(), UpdateAdminDto::set_request(
                $validated['first_name'],
                $validated['last_name'],
                $validated['phone'],
            ), $id);
            if(!$response->status) return JsonResponseAPI::errorResponse($response->message, JsonResponseAPI::$UNPROCESSABLE_ENTITY);
            return JsonResponseAPI::successResponse( $response->message, $response->data, JsonResponseAPI::$SUCCESS);
        } catch (\Exception $exception) {
            return JsonResponseAPI::errorResponse(json_encode($exception->getMessage()), JsonResponseAPI::$INTERNAL_SERVER_ERROR, "Internal server error.",);
        }
    }

    /**
     * @param AdminRequest $request
     * @return JsonResponse
     */
    public function updateProfile(AdminRequest $request): JsonResponse
    {
        $validated = $request->validated();
        try {
            $response = $this->service->updateProfile(UpdateAdminDto::set_request(
                $validated['first_name'],
                $validated['last_name'],
                $validated['phone'],
            ), $this->getUser()->id);
            if(!$response->status) return JsonResponseAPI::errorResponse($response->message, JsonResponseAPI::$UNPROCESSABLE_ENTITY);
            return JsonResponseAPI::successResponse( $response->message, $response->data, JsonResponseAPI::$SUCCESS);
        } catch (\Exception $exception) {
            return JsonResponseAPI::errorResponse(json_encode($exception->getMessage()), JsonResponseAPI::$INTERNAL_SERVER_ERROR, "Internal server error.",);
        }
    }

    /**
     * @param AdminRequest $request
     * @return JsonResponse
     */
    public function changePassword(AdminRequest $request): JsonResponse
    {
        $validated = $request->validated();
        try {
            $response = $this->service->changePassword(ChangePasswordAdminDto::set_request(
                $validated['password']
            ), $this->getUser()->id);
            if(!$response->status) return JsonResponseAPI::errorResponse($response->message, JsonResponseAPI::$UNPROCESSABLE_ENTITY);
            return JsonResponseAPI::successResponse( $response->message, $response->data, JsonResponseAPI::$SUCCESS);
        } catch (\Exception $exception) {
            return JsonResponseAPI::errorResponse(json_encode($exception->getMessage()), JsonResponseAPI::$INTERNAL_SERVER_ERROR, "Internal server error.",);
        }
    }
}
