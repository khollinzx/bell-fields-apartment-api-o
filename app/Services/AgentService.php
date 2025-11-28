<?php

namespace App\Services;

use App\DTOs\ApartmentBookingDto\BookApartmentDto;
use App\DTOs\ApartmentDto\ApartmentDto;
use App\DTOs\ApartmentImageDto\ApartmentImageDto;
use App\DTOs\ApartmentSpecificationDto\ApartmentSpecificationDto;
use App\Enums\ServiceResponseMessage;
use App\Helpers\AwsUploadToBucket;
use App\Helpers\GenericServiceResponse;
use App\Models\Agent;
use App\Models\Apartment;
use App\Models\ApartmentBooking;
use App\Models\ApartmentImage;
use App\Models\ApartmentSpecification;
use App\Models\ApartmentVideo;
use App\Models\Maintenance;
use App\Models\PaymentProvider;
use App\Models\ScheduleATour;
use App\Models\Transaction;
use App\Models\User;
use App\Models\UserEmergencyContact;
use App\Utils\Constants;
use App\Utils\Utils;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Ramsey\Uuid\Uuid;

class AgentService
{
    protected GenericServiceResponse $response;
    public function __construct()
    {
        $this->response = new GenericServiceResponse(false, ServiceResponseMessage::ERROR_OCCURRED);
    }

    /**
     * this performs the creation of new roles
     *
     * @param array $dto
     * @return GenericServiceResponse
     */
    public function create(array $dto): GenericServiceResponse
    {
        try {
            /** @var Agent $data */
            $data = Agent::repo()->createModel([
                'name' => $dto['name'],
                'apartment_id' => $dto['apartment_id'],
                'priority_category_id' => $dto['priority_category_id'],
                'maintenance_category_id' => $dto['maintenance_category_id'],
                'amount' => $dto['amount'],
                'issue' => $dto['issue'],
            ]);
            if (! $data) return $this->response;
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
     * @param array $dto
     * @param string|int $id
     * @return GenericServiceResponse
     */
    public function update(array $dto, string|int $id): GenericServiceResponse
    {
        try {
            /** @var Agent $data */
            $data = Agent::repo()->updateByIdAndGetBackRecord($id, [
                'name' => $dto['name'],
                'apartment_id' => $dto['apartment_id'],
                'priority_category_id' => $dto['priority_category_id'],
                'maintenance_category_id' => $dto['maintenance_category_id'],
                'amount' => $dto['amount'],
                'issue' => $dto['issue'],
            ]);
            if (! $data) return $this->response;
            $this->response->status = true;
            $this->response->data = $data;
            $this->response->message = ServiceResponseMessage::UPDATE_ACTION_WAS_SUCCESSFULLY;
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
            $data = Agent::repo()->findSingleByWhereClause(['id' => $value]);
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
     * @param int|string $id
     * @return GenericServiceResponse
     */
    public function delete(int|string $id): GenericServiceResponse
    {
        try {
            $model = Agent::repo()->findSingleByWhereClause(['id' => $id]);
            if (! $model) {
                $this->response->message = ServiceResponseMessage::CAN_NOT_RETRIEVE_RECORD;
                return $this->response;
            };
            $this->response->status = true;
            $this->response->data = ScheduleATour::repo()->deleteById($model->id);
            $this->response->message = ServiceResponseMessage::DELETE_SUCCESSFUL;
            return $this->response;
        } catch (\Exception $exception) {
            Log::error($exception->getMessage());
            return $this->response;
        }
    }

    /**
     * Generate unique referral code that doesn't exist in database
     *
     * @param string $firstName
     * @param string $lastName
     * @param string $modelClass
     * @param string $columnName
     * @return string
     */
    public function generateUniqueReferralCode(
        string $firstName,
        string $lastName,
        string $modelClass = \App\Models\Agent::class,
        string $columnName = 'referral_code'
    ): string {
        do {
            $referralCode = Utils::generateReferralCode($firstName, $lastName);
        } while ($modelClass::where($columnName, $referralCode)->exists());

        return $referralCode;
    }
}
