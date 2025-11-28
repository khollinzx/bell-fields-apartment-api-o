<?php

namespace App\Services;

use App\Abstractions\Implementations\PaymentProviders\PAYSTACKService;
use App\Enums\ServiceResponseMessage;
use App\Helpers\GenericServiceResponse;
use App\Models\Admin;
use App\Models\Maintenance;
use App\Models\PaymentProvider;
use App\Models\Refund;
use App\Models\ScheduleATour;
use App\Models\Vendor;
use App\Utils\Constants;
use App\Utils\Utils;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Support\Facades\Log;

class RefundService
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
            /** @var Vendor $data */
            $data = Vendor::repo()->createModel([
                'name' => $dto['name'],
                'phone' => $dto['phone'],
                'email' => $dto['email'],
                'maintenance_category_id' => $dto['maintenance_category_id'],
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
            /** @var Vendor $data */
            $data = Vendor::repo()->updateByIdAndGetBackRecord($id, [
                'name' => $dto['name'],
                'phone' => $dto['phone'],
                'email' => $dto['email'],
                'maintenance_category_id' => $dto['maintenance_category_id'],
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
            $data = Refund::repo()->findSingleByWhereClause(['id' => $value]);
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
            $model = ScheduleATour::repo()->findSingleByWhereClause(['id' => $id]);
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
     * this performs pulling of role records
     *
     * @param string $account_number
     * @param string $bank_code
     * @return GenericServiceResponse
     */
    public function validateAccountDetails(string $account_number, string $bank_code): GenericServiceResponse
    {
        try {
            Log::error(json_encode([$account_number, $bank_code], JSON_PRETTY_PRINT));
            $result = (new PAYSTACKService())->validateAccount($account_number, $bank_code);
            if (! $result['status']) return $this->response;
            $this->response->status = true;
            $this->response->data = $result['data'];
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
     * @param int|string $refund_id
     * @param array $validate
     * @return GenericServiceResponse
     */
    public function refundBooking(int|string $refund_id, array $validate, Authenticatable|Admin $admin): GenericServiceResponse
    {
        try {

            /** @var Refund $refund */
            $refund = Refund::repo()->findSingleByWhereClause(['id' => $refund_id]);
            if (! $refund) {
                $this->response->message = "Sorry!, the refund is has already been refunded.";
                return $this->response;
            }

            /** @var PaymentProvider $payment_provider */
            $payment_provider = PaymentProvider::repo()->findSingleByWhereClause(['id' => $validate['payment_provider_id'], 'is_active' => 1]);
            if (! $payment_provider) {
                $this->response->message = "Sorry!, the payment provider selected is not available at the time, kindly select another payment provider.";
                return $this->response;
            }
            /** @var Refund $data */
            $data = Refund::repo()->updateByIdAndGetBackRecord($refund_id, [
                'status' => Constants::IN_PROGRESS,
                'reference_no' => Utils::makeTransactionReferenceNumberForRefunds($payment_provider->class, true),
                'payment_provider_id' => $payment_provider->id,
                'bank_id' => $validate['bank_id'],
                'account_name' => $validate['account_name'],
                'account_number' => $validate['account_number'],
                'initiator' => $admin->id,
            ]);

            $provider = (new PaymentGatewayService())->getProvider($payment_provider->class);
            $provider?->makeDisbursement($data);
            if (! $data) return $this->response;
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
