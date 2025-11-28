<?php

namespace App\Services;

use App\DTOs\AdminDto\ChangePasswordAdminDto;
use App\DTOs\AdminDto\NewAdminDto;
use App\DTOs\AdminDto\UpdateAdminDto;
use App\DTOs\AuthDto\BookApartmentDto;
use App\DTOs\AuthDto\LoginDto;
use App\Enums\ServiceResponseMessage;
use App\Helpers\GenericServiceResponse;
use App\Http\Requests\GetInTouchRequest;
use App\Models\Admin;
use App\Models\GetInTouch;
use App\Models\OauthAccessToken;
use App\Models\ScheduleATour;
use App\Models\User;
use App\Utils\Constants;
use App\Utils\Utils;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class AdminService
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
            /** @var Admin $data */
            $data = Admin::repo()->findSingleByWhereClause(['email' => $request->email, 'phone' => $request->phone]);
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
     * @param NewAdminDto $dto
     * @return GenericServiceResponse
     */
    public function handleCreatingAdmin(NewAdminDto $dto): GenericServiceResponse
    {
        $response = new GenericServiceResponse();
        try {
            return DB::transaction(function () use ($dto, $response) {
                $passport = (new Utils)->randomPassword(6);
                /** @var Admin $user */
                $user = Admin::repo()->createModel([
                    'first_name' => $dto->firstname,
                    'last_name' => $dto->lastname,
                    'email' => $dto->email,
                    'password' => Hash::make($passport),
                    'phone' => $dto->phone,
                ]);

                (new EmailService())->sendEmail(
                    $user->email,
                    $user->first_name,
                    "Login details",
                    'emails.templates.notify-new-admin',
                    [
                        'name' => $user->first_name,
                        'email' => $user->email,
                        'passport' => $passport
                    ],
                );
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
                /** @var Admin $staff */
                $staff = Admin::repo()->findSingleByWhereClause(['email' => $loginDto->email]);
                if(! $staff) {
                    $response->message = 'No account exist with such email.';
                    return $response;
                }
                if(! Auth::guard('admin')->attempt(['email'=> $staff->email, 'password'=> $loginDto->password])) {
                    $response->message = 'Invalid login credentials.';
                    return $response;
                }
                $response->status = true;
                $response->data = OauthAccessToken::createAccessToken($staff, 'admin');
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
     * @param Authenticatable|Admin $admin
     * @param string|int $value
     * @return GenericServiceResponse
     */
    public function blockCustomer(Authenticatable|Admin $admin, string|int $value): GenericServiceResponse
    {
        try {
            $data = Admin::repo()->findSingleByWhereClause(['id' => $value]);
            if (! $data) {
                $this->response->message = ServiceResponseMessage::CAN_NOT_RETRIEVE_RECORD;
                return $this->response;
            }
            $privilege = Admin::repo()->findSingleByWhereClause(['id' => $admin->id]);
            if (! $privilege->has_all_right) {
                $this->response->message = ServiceResponseMessage::CANT_PERFORM_ACTION;
                return $this->response;
            }
            $data = Admin::repo()->updateByIdAndGetBackRecord($data->id, ['is_active' => 1]);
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
     * @param UpdateAdminDto $dto
     * @param string|int $value
     * @return GenericServiceResponse
     */
    public function editAdmin(Authenticatable|Admin $admin, UpdateAdminDto $dto, string|int $value): GenericServiceResponse
    {
        try {
            $data = Admin::repo()->findSingleByWhereClause(['id' => $value]);
            if (! $data) {
                $this->response->message = ServiceResponseMessage::CAN_NOT_RETRIEVE_RECORD;
                return $this->response;
            }
            $privilege = Admin::repo()->findSingleByWhereClause(['id' => $admin->id]);
            if (! $privilege->has_all_right) {
                $this->response->message = ServiceResponseMessage::CANT_PERFORM_ACTION;
                return $this->response;
            }
            $data = Admin::repo()->updateByIdAndGetBackRecord($data->id, [
                'first_name' => $dto->firstname,
                'last_name' => $dto->lastname,
                'phone' => $dto->phone,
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

    /**
     * this performs pulling of role records
     *
     * @param UpdateAdminDto $dto
     * @param string|int $value
     * @return GenericServiceResponse
     */
    public function updateProfile(UpdateAdminDto $dto, string|int $value): GenericServiceResponse
    {
        try {
            $data = Admin::repo()->findSingleByWhereClause(['id' => $value]);
            if (! $data) {
                $this->response->message = ServiceResponseMessage::CAN_NOT_RETRIEVE_RECORD;
                return $this->response;
            }
            $data = Admin::repo()->updateByIdAndGetBackRecord($data->id, [
                'first_name' => $dto->firstname,
                'last_name' => $dto->lastname,
                'phone' => $dto->phone,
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

    /**
     * this performs pulling of role records
     *
     * @param ChangePasswordAdminDto $dto
     * @param string|int $value
     * @return GenericServiceResponse
     */
    public function changePassword(ChangePasswordAdminDto $dto, string|int $value): GenericServiceResponse
    {
        try {
            $data = Admin::repo()->findSingleByWhereClause(['id' => $value]);
            if (! $data) {
                $this->response->message = ServiceResponseMessage::CAN_NOT_RETRIEVE_RECORD;
                return $this->response;
            }
            $data = Admin::repo()->updateByIdAndGetBackRecord($data->id, [
                'password' => Hash::make($dto->password)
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

    /**
     * this performs pulling of role records
     *
     * @param string|int $value
     * @return GenericServiceResponse
     */
    public function findRecord(string|int $value): GenericServiceResponse
    {
        try {
            $data = Admin::repo()->findSingleByWhereClause(['id' => $value]);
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
}
