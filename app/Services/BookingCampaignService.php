<?php

namespace App\Services;

use App\DTOs\ApartmentBookingDto\BookApartmentDto;
use App\DTOs\ApartmentDto\ApartmentDto;
use App\DTOs\ApartmentImageDto\ApartmentImageDto;
use App\DTOs\ApartmentSpecificationDto\ApartmentSpecificationDto;
use App\Enums\ServiceResponseMessage;
use App\Helpers\AwsUploadToBucket;
use App\Helpers\GenericServiceResponse;
use App\Models\Admin;
use App\Models\Apartment;
use App\Models\ApartmentBooking;
use App\Models\ApartmentImage;
use App\Models\ApartmentSpecification;
use App\Models\ApartmentVideo;
use App\Models\BookingCampaign;
use App\Models\BookingCampaignDetail;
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
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Ramsey\Uuid\Uuid;

class BookingCampaignService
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
     * @param Authenticatable|Admin $admin
     * @return GenericServiceResponse
     */
    public function create(array $dto, Authenticatable|Admin $admin): GenericServiceResponse
    {
        try {
            /** @var BookingCampaign $data */
            $data = BookingCampaign::repo()->createModel([
                'creator_id' => $admin->id,
                'name' => $dto['name'],
                'description' => $dto['description'],
                'start_date' => $dto['start_date'],
                'end_date' => $dto['end_date'],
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
            /** @var BookingCampaign $data */
            $data = BookingCampaign::repo()->updateByIdAndGetBackRecord($id, [
                'name' => $dto['name'],
                'description' => $dto['description'],
                'start_date' => $dto['start_date'],
                'end_date' => $dto['end_date'],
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
            $data = BookingCampaign::repo()->findSingleByWhereClause(['id' => $value]);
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
            $model = BookingCampaign::repo()->findSingleByWhereClause(['id' => $id]);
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
     * @param int|string $id
     * @return GenericServiceResponse
     */
    public function toggleBookingCampaign(int|string $id): GenericServiceResponse
    {
        try {
            $model = BookingCampaign::repo()->findSingleByWhereClause(['id' => $id]);
            if (! $model) {
                $this->response->message = ServiceResponseMessage::CAN_NOT_RETRIEVE_RECORD;
                return $this->response;
            };
            if (!count($model->campaign_details)) {
                $this->response->message = ServiceResponseMessage::CAN_NOT_TOGGLE;
                return $this->response;
            };
            BookingCampaign::repo()->updateByIdWhereNot('id', $model->id, ['is_active' => 0]);
            $data = BookingCampaign::repo()->updateByIdAndGetBackRecord($model->id, ['is_active' => !$model->is_active]);
            BookingCampaignDetail::where('booking_campaign_id', $data->id)->update(['is_active' => $data->is_active]);
            $this->response->status = true;
            $this->response->data = $data;
            $this->response->message = ServiceResponseMessage::UPDATE_ACTION_WAS_SUCCESSFULLY;
            return $this->response;
        } catch (\Exception $exception) {
            Log::error($exception->getMessage());
            return $this->response;
        }
    }
}
