<?php

namespace App\Services;

use App\DTOs\AuthDto\BookApartmentDto;
use App\DTOs\AuthDto\LoginDto;
use App\DTOs\AuthDto\SignUpDto;
use App\DTOs\UserDto\UserDto;
use App\Enums\ServiceResponseMessage;
use App\Helpers\GenericServiceResponse;
use App\Http\Requests\GetInTouchRequest;
use App\Models\Apartment;
use App\Models\ApartmentBooking;
use App\Models\GetInTouch;
use App\Models\OauthAccessToken;
use App\Models\ScheduleATour;
use App\Models\Staff;
use App\Models\User;
use App\Utils;
use App\Utils\Constants;
use Carbon\Carbon;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class UserService
{
    protected GenericServiceResponse $response;
    public function __construct()
    {
        $this->response = new GenericServiceResponse(false, ServiceResponseMessage::ERROR_OCCURRED);
    }

    /**
     * this performs the creation of new roles
     *
     * @param Request $request
     * @return GenericServiceResponse
     */
    public function checkUserDetails(Request $request): GenericServiceResponse
    {
        try {
            if(is_null($request->email) || is_null($request->phone)) {
                $this->response->message = ServiceResponseMessage::NO_EMAIL_AND_PHONE_PASSED;
                return $this->response;
            }
            /** @var User $data */
            $data = User::repo()->findSingleByWhereClause(['email' => $request->email, 'phone' => $request->phone]);
            if (! $data) {
                $this->response->message = ServiceResponseMessage::CAN_NOT_RETRIEVE_RECORD;
                return $this->response;
            }

            $this->response->status = true;
            $this->response->data = $data;
            $this->response->message = ServiceResponseMessage::DATA_RETRIEVED;
            return $this->response;
        } catch (\Exception $exception) {
            Log::error($exception->getMessage());
            return $this->response;
        }
    }

    /**
     * To handle registration activities
     * @param SignUpDto $signUpDto
     * @return \App\Utils\GenericServiceResponse
     */
    public function handleUserRegistration(SignUpDto $signUpDto): GenericServiceResponse
    {
        $response = new GenericServiceResponse();
        try {
            return DB::transaction(function () use ($signUpDto, $response) {
                /** @var User $user */
                $user = User::repo()->createModel([
                    'first_name' => $signUpDto->firstname,
                    'last_name' => $signUpDto->lastname,
                    'email' => $signUpDto->email,
                    'password' => Hash::make($signUpDto->password),
                ]);
                $response->status = true;
                $response->message = 'Congratulations, Your account has been created, Kindly login.';
                $response->data = $user;
                return $response;
            }, Constants::ATTEMPT);
        } catch (\Exception $exception) {
            Log::error($exception->getMessage());
            return $response;
        }
    }

    /**
     * To handle login activities
     * @param LoginDto $loginDto
     * @return GenericServiceResponse
     */
    public function handleUserLogin(LoginDto $loginDto): GenericServiceResponse
    {
        $response = new GenericServiceResponse();
        try {
            return DB::transaction(function () use ($loginDto, $response) {
                /** @var User $user */
                $user = User::repo()->findSingleByWhereClause(['email' => $loginDto->email]);
                if(! $user) {
                    $response->message = 'No account exist with such email.';
                    return $response;
                }
                if(! Auth::guard('admin')->attempt(['email'=> $user->email, 'password'=> $loginDto->password])) {
                    $response->message = 'Invalid login credentials.';
                    return $response;
                }
                $response->status = true;
                $response->data = OauthAccessToken::createAccessToken($user);
                $response->message = 'Login successful.';
                return $response;
            }, Constants::ATTEMPT);
        } catch (\Exception $exception) {
            Log::error($exception->getMessage());
            return $response;
        }
    }

    /**
     * this performs the creation of new roles
     *
     * @param GetInTouchRequest $request
     * @return GenericServiceResponse
     */
    public function getInTouch(Request $request): GenericServiceResponse
    {
        try {
            /** @var User $data */
            $data = GetInTouch::repo()->createModel([
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'email' => $request->email,
                'phone' => $request->phone,
                'message' => $request->message
            ]);
            if (! $data) {
                $this->response->message = ServiceResponseMessage::CAN_NOT_RETRIEVE_RECORD;
                return $this->response;
            }

            (new EmailService())->sendEmail(
                "collins.benson@princepsfinance.com",
                "Collins",
                "Get In Touch",
                'emails.templates.get-in-touch',
                [
                    'name' => $data->first_name ." ".$data->last_name,
                    'email' => $data->email,
                    'phone' => $data->phone,
                    'message' => $data->message,
                    'admin_name' => "Collins",
                ],
            );
            $this->response->status = true;
            $this->response->data = $data;
            $this->response->message = ServiceResponseMessage::CREATE_ACTION_WAS_SUCCESSFULLY;
            return $this->response;
        } catch (\Exception $exception) {
            Log::error($exception->getMessage());
            return $this->response;
        }
    }

    /**
     * this performs the creation of new roles
     *
     * @param GetInTouchRequest $request
     * @return GenericServiceResponse
     */
    public function scheduleATour(Request $request): GenericServiceResponse
    {
        try {
            /** @var User $data */
            $data = ScheduleATour::repo()->createModel([
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'email' => $request->email,
                'phone' => $request->phone,
                'time' => $request->time,
                'date' => $request->date,
                'apartment' => $request->apartment
            ]);
            if (! $data) {
                $this->response->message = ServiceResponseMessage::CAN_NOT_RETRIEVE_RECORD;
                return $this->response;
            }

            (new EmailService())->sendEmail(
                "collins.benson@princepsfinance.com",
                "Collins",
                "Schedule a Tour",
                'emails.templates.schedule-tour',
                [
                    'name' => $data->first_name ." ".$data->last_name,
                    'email' => $data->email,
                    'phone' => $data->phone,
                    'time' => $data->time,
                    'date' => $data->date,
                    'apartment' => $data->apartment,
                    'admin_name' => "Collins",
                ],
            );
            $this->response->status = true;
            $this->response->data = $data;
            $this->response->message = ServiceResponseMessage::CREATE_ACTION_WAS_SUCCESSFULLY;
            return $this->response;
        } catch (\Exception $exception) {
            Log::error($exception->getMessage());
            return $this->response;
        }
    }

    /**
     * this performs pulling of role records
     *
     * @param string|int $value
     * @return GenericServiceResponse
     */
    public function findRecord(string|int $value): GenericServiceResponse
    {
        try {
            $data = User::repo()->findSingleByWhereClause(['id' => $value]);
            if (! $data) {
                $this->response->message = ServiceResponseMessage::CAN_NOT_RETRIEVE_RECORD;
                return $this->response;
            }
            $this->response->status = true;
            $this->response->data = $data;
            $this->response->message = ServiceResponseMessage::RETRIEVED_DATA_SUCCESSFULLY;
            return $this->response;
        } catch (\Exception $exception) {
            Log::error($exception->getMessage());
            return $this->response;
        }
    }

    /**
     * this performs pulling of role records
     *
     * @param string|int $value
     * @return GenericServiceResponse
     */
    public function blockCustomer(string|int $value): GenericServiceResponse
    {
        try {
            $data = User::repo()->findSingleByWhereClause(['id' => $value]);
            if (! $data) {
                $this->response->message = ServiceResponseMessage::CAN_NOT_RETRIEVE_RECORD;
                return $this->response;
            }
            $data = User::repo()->updateByIdAndGetBackRecord($data->id, ['is_blocked' => 1]);
            $this->response->status = true;
            $this->response->data = $data;
            $this->response->message = ServiceResponseMessage::ACTION_WAS_SUCCESSFULLY;
            return $this->response;
        } catch (\Exception $exception) {
            Log::error($exception->getMessage());
            return $this->response;
        }
    }

    /**
     * this performs pulling of role records
     *
     * @param UserDto $dto
     * @param string|int $value
     * @return GenericServiceResponse
     */
    public function editCustomer(UserDto $dto, string|int $value): GenericServiceResponse
    {
        try {
            $data = User::repo()->findSingleByWhereClause(['id' => $value]);
            if (! $data) {
                $this->response->message = ServiceResponseMessage::CAN_NOT_RETRIEVE_RECORD;
                return $this->response;
            }
            $data = User::repo()->updateByIdAndGetBackRecord($data->id, [
                'first_name' => $dto->first_name,
                'last_name' => $dto->last_name,
                'email' => $dto->email,
                'phone' => $dto->phone,
                'address' => $dto->address,
            ]);
            $this->response->status = true;
            $this->response->data = $data;
            $this->response->message = ServiceResponseMessage::RETRIEVED_DATA_SUCCESSFULLY;
            return $this->response;
        } catch (\Exception $exception) {
            Log::error($exception->getMessage());
            return $this->response;
        }
    }
}
