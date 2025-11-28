<?php

namespace App\Http\Controllers\Auth;

use App\Caches\BranchCache;
use App\Caches\TitleCache;
use App\DTOs\AuthDto\BookApartmentDto;
use App\DTOs\AuthDto\LoginDto;
use App\DTOs\AuthDto\SignUpDto;
use App\Http\Controllers\Controller;
use App\Http\Requests\GetInTouchRequest;
use App\Http\Requests\OnBoardRequest;
use App\Http\Requests\ScheduleATourRequest;
use App\Models\Branch;
use App\Models\Country;
use App\Models\Currency;
use App\Models\FellowshipCell;
use App\Models\Gender;
use App\Models\MaritalStatus;
use App\Models\Title;
use App\Repositories\UserRepository;
use App\Services\AdminService;
use App\Services\UserService;
use App\Utils\JsonResponseAPI;
use App\Utils\Utils;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class UserOnboardController extends Controller
{

    /**
     * set constructor
     */
    public function __construct(
        protected UserRepository $usersRepository, protected AdminService $service,
    )
    {}

    /** login users
     * @param OnBoardRequest $request
     * @return JsonResponse
     */
    public function login(OnBoardRequest $request): JsonResponse
    {
        $validated = $request->validated();
        try {
            $response = $this->service->handleUserLogin(LoginDto::loginDto($validated['email'], $validated['password']));
            if (!$response->status) return JsonResponseAPI::errorResponse($response->message);
            return JsonResponseAPI::successResponse('Login succeeded', $response->data, JsonResponseAPI::$SUCCESS);
        } catch (\Exception $exception) {
            Log::error($exception);
            return JsonResponseAPI::errorResponse("Internal server error.", JsonResponseAPI::$BAD_REQUEST);
        }
    }

    /**
     * @param OnBoardRequest $request
     * @return JsonResponse
     */
    public function checkUserDetails(Request $request): JsonResponse
    {
        try {
            $response = $this->service->checkUserDetails($request);
            if(!$response->status) return JsonResponseAPI::errorResponse($response->message, JsonResponseAPI::$UNPROCESSABLE_ENTITY);
            return JsonResponseAPI::successResponse( $response->message, $response->data, JsonResponseAPI::$SUCCESS);
        } catch (\Exception $exception) {
            return JsonResponseAPI::errorResponse(json_encode($exception->getMessage()), self::class, "Internal server error.",);
        }
    }

    /**
     * @param GetInTouchRequest $request
     * @return JsonResponse
     */
    public function getInTouch(GetInTouchRequest $request): JsonResponse
    {
        $validated = $request->validated();
        try {
            $response = $this->service->getInTouch($request);
            if(!$response->status) return JsonResponseAPI::errorResponse($response->message, JsonResponseAPI::$UNPROCESSABLE_ENTITY);
            return JsonResponseAPI::successResponse( $response->message, $response->data, JsonResponseAPI::$SUCCESS);
        } catch (\Exception $exception) {
            return JsonResponseAPI::errorResponse(json_encode($exception->getMessage()), self::class, "Internal server error.",);
        }
    }

    /**
     * @param ScheduleATourRequest $request
     * @return JsonResponse
     */
    public function sendScheduleTour(ScheduleATourRequest $request): JsonResponse
    {
        $validated = $request->validated();
        try {
            $response = $this->service->scheduleATour($request);
            if(!$response->status) return JsonResponseAPI::errorResponse($response->message, JsonResponseAPI::$UNPROCESSABLE_ENTITY);
            return JsonResponseAPI::successResponse( $response->message, $response->data, JsonResponseAPI::$SUCCESS);
        } catch (\Exception $exception) {
            return JsonResponseAPI::errorResponse(json_encode($exception->getMessage()), self::class, "Internal server error.",);
        }
    }
}
