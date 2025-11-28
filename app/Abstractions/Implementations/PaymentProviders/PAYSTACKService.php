<?php


namespace App\Abstractions\Implementations\PaymentProviders;


use App\Abstractions\AbstractClasses\PaymentProvider;
use App\Abstractions\Implementations\ExternalCalls\ExternalAPIService;
use App\Helpers\AwsUploadToBucket;
use App\Models\Apartment;
use App\Models\ApartmentBooking;
use App\Models\Payment;
use App\Models\Refund;
use App\Models\Status;
use App\Models\Transaction;
use App\Models\User;
use App\Models\UserCard;
use App\Models\UserSaving;
use App\Models\Withdrawal;
use App\Repositories\PaymentRepository;
use App\Repositories\UserCardRepository;
use App\Repositories\UserSavingsRepository;
use App\Repositories\WithdrawalRepository;
use App\Services\EmailService;
use App\Services\HTTPRequestService;
use App\Services\WebhookService;
use App\Utils\Constants;
use App\Utils\Utils;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

/**
 * This handles all the payment flow of Paystack.
 * It extends the service of the Abstract class and implements all the functions of the PaymentGatewayInterface
 * Class Paystack
 * @package App\Abstractions\Implementations\Payments
 */
class PAYSTACKService extends PaymentProvider
{
    /**
     * @return string
     */
    public function getUri(): string
    {
        return config('services.paystack.base_url');
    }

    /**
     * @param array $payload
     * @return void
     */
    public function handleWebhookEvent(array $payload): void
    {
        try {
            Log::alert("Paystack-Webhook payment response." . json_encode($payload,JSON_PRETTY_PRINT));
            $data           = $payload['data'];
            $status         = $data['status'];
            # handle the different implementation
            if ($payload['event'] === 'charge.success') {
                # PAYSTACK_PAYMENT-8746467373838-939399
                # kindly note that there must be a prefix for a payment reference
                # If no prefix is added to a payment reference, It would fail at this point, because the system would not find the Class
                # A new Payment prefix must be defined as a Class in the directory PaymentReferences and must extend PaymentReferenceAbstract
                switch ($status) {
                    case 'success':
                        $this->handleSuccessfulPayment($data);
                        break;
                    case 'failed':
                        $this->handleFailedPayment($data);
                        break;
                }
                # send HTTP OK
                http_response_code(200);
            }

        } catch (\Exception $exception) { Log::error($exception); }

    }

    /**
     * @param array $payload
     * @return void
     */
    public function handleSuccessfulPayment(array $payload): void
    {
        try {
            if ($payload['status'] === "success") {
                $match = explode('-', $payload['reference']);
                match ($match[0]) {
                    "PAYSTACK_PAYMENT" => self::handlePaymentSettlement($payload),
                    "PAYSTACK_REFUND" => self::handleRefundSettlement($payload),
                };
            }
        } catch (\Exception $exception) { Log::error($exception); }
    }

    /**
     * @param array $payload
     * @return void
     */
    public function handleFailedPayment(array $payload): void
    {
        try {
            if ($payload['status'] === "success") {
                $match = explode('-', $payload['reference']);
                match ($match[0]) {
                    "PAYSTACK_PAYMENT" => self::handleFailedPaymentSettlement($payload),
                    "PAYSTACK_REFUND" => self::handleFailedRefundSettlement($payload),
                };
            }
        } catch (\Exception $exception) { Log::error($exception); }
    }

    /**
     * @param array $payload
     * @return void
     */
    public static function handlePaymentSettlement(array $payload): void
    {
        /** @var Transaction $transaction */
        $transaction = Transaction::repo()->findSingleByWhereClause(['reference_no' => $payload['reference']], ['*'], (new Transaction())->relationships);
        if($transaction && (int) $transaction->amount == ($payload['amount']/100)) {
            ApartmentBooking::repo()->updateByIdAndGetBackRecord($transaction->booking_id, [
                'status' => Constants::BOOKED,
            ]);
            Transaction::repo()->updateByIdAndGetBackRecord($transaction->id, [
                'status' => Constants::SUCCESSFUL,
            ]);
            DB::transaction(function () use ($transaction) {
                Utils::performPdfandEmailNotification($transaction);
            });
        }
    }

    /**
     * @param array $payload
     * @return void
     */
    public static function handleRefundSettlement(array $payload): void
    {
        /** @var Refund $refund */
        $refund = Refund::repo()->findSingleByWhereClause(['reference_no' => $payload['reference']], ['*'], (new Refund())->relationships);
        if($refund && (int) $refund->refundable_amount == ($payload['amount']/100)) {
            $booking = ApartmentBooking::repo()->updateByIdAndGetBackRecord($refund->booking_id, [
                'status' => Constants::REFUNDED,
            ]);
            $transaction = Transaction::repo()->findSingleByWhereClause(['booking_id' => $booking->id]);
            Transaction::repo()->updateByIdAndGetBackRecord($transaction->id, [
                'status' => Constants::REFUNDED,
            ]);
            Refund::repo()->updateByIdAndGetBackRecord($refund->id, ['status' => Constants::REFUNDED]);
//            DB::transaction(function () use ($transaction) {
//                Utils::performPdfandEmailNotification($transaction);
//            });
        }
    }

    /**
     * @param array $payload
     * @return void
     */
    public function handleFailedPaymentSettlement(array $payload): void
    {
        try {
            /** @var Transaction $transaction */
            $transaction = Transaction::repo()->findSingleByWhereClause(['reference_no' => $payload['reference']], ['*'], (new Transaction())->relationships);
            if($transaction) {
                ApartmentBooking::repo()->updateById($transaction->booking_id, [
                    'status' => Constants::FAILED,
                ]);
                Transaction::repo()->updateById($transaction->id, [
                    'status' => Constants::FAILED,
                ]);
                DB::transaction(function () use ($transaction) {
                    Utils::sendFailedBookingMail($transaction);
                });
            }
        } catch (\Exception $exception) { Log::error($exception); }
    }

    /**
     * @param array $payload
     * @return void
     */
    public static function handleFailedRefundSettlement(array $payload): void
    {
        /** @var Refund $refund */
        $refund = Refund::repo()->findSingleByWhereClause(['reference_no' => $payload['reference']], ['*'], (new Refund())->relationships);
        if($refund && (int) $refund->refundable_amount == ($payload['amount']/100)) {
            $booking = ApartmentBooking::repo()->updateByIdAndGetBackRecord($refund->booking_id, [
                'status' => Constants::FAILED_REFUNDED,
            ]);
            $transaction = Transaction::repo()->findSingleByWhereClause(['booking_id' => $booking->id]);
            Transaction::repo()->updateByIdAndGetBackRecord($transaction->id, [
                'status' => Constants::FAILED_REFUNDED,
            ]);
            Refund::repo()->updateByIdAndGetBackRecord($refund->id, ['status' => Constants::FAILED_REFUNDED]);
//            DB::transaction(function () use ($transaction) {
//                Utils::performPdfandEmailNotification($transaction);
//            });
        }
    }

    /**
     * @param Transaction $transaction
     * @param User $user
     * @return object|array
     */
    public function performTransaction(Transaction $transaction, User $user): object|array
    {
        try {
            $payload = [
                "amount" => ((int)$transaction->amount * 100),
                "email" => $user->email,
                "reference" => $transaction->reference_no,
            ];
            $response = Http::withHeaders([...$this->getHeaders(), 'Authorization' => 'Bearer ' . config('services.paystack.secret_key')])
                ->post($this->getUri() . "/transaction/initialize", $payload)
                ->json();
            Log::info(json_encode($response, JSON_PRETTY_PRINT));
            if (isset($response->status) && !$response->status)
                return $this->transformFailedResponse($response);
            return $this->transformResponse($response);
        } catch (\Exception $exception) {
            Log::error($exception->getMessage());
            return $this->transformFailedResponse();
        }
    }

    /**
     * @param string $account_number
     * @param string $bank_code
     * @return object|array
     */
    public function validateAccount(string $account_number, string $bank_code): object|array
    {
        try {
            $response = Http::withHeaders([...$this->getHeaders(), 'Authorization' => 'Bearer ' . config('services.paystack.secret_key')])
                ->get($this->getUri() . "/bank/resolve?account_number={$account_number}&bank_code={$bank_code}")
                ->json();
            Log::info(json_encode($response, JSON_PRETTY_PRINT));
            if (isset($response->status) && !$response->status)
                return $this->transformFailedResponse($response);
            return $this->transformAccountVerificationResponse($response);
        } catch (\Exception $exception) {
            Log::error($exception->getMessage());
            return $this->transformFailedResponse();
        }
    }

    /**
     * @param array $response
     * @return array
     */
    public function transformFailedResponse(array $response = []): array
    {
        return [
            "status" => false,
            "message" => $response['message'] ?? "Sorry!, your request can not be processed at this time. Please kindly try again later.",
        ];
    }

    /**
     * @param array $response
     * @return array
     */
    public function transformResponse(array $response = []): array
    {
        return [
            "status" => true,
            "message" => $response['message'] ?? "Data was successfully retrieved.",
            "link" => $response['data']['authorization_url'],
        ];
    }

    /**
     * @param array $response
     * @return array
     */
    public function transformAccountVerificationResponse(array $response = []): array
    {
        return [
            "status" => true,
            "message" => $response['message'] ?? "Data was successfully retrieved.",
            "data" => $response['data'],
        ];
    }

    /**
     * @param Refund $refund
     * @return void
     */
    public function makeDisbursement(Refund $refund): void
    {
        try {
            Log::error(json_encode($refund, JSON_PRETTY_PRINT));
            $payload = [
                "type" => "nuban",
                "name" => $refund->account_name,
                "account_number" => $refund->account_number,
                "bank_code" => $refund->bank->code,
                "currency" => "NGN",
            ];
            $response = Http::withHeaders([...$this->getHeaders(), 'Authorization' => 'Bearer ' . config('services.paystack.secret_key')])
                ->post($this->getUri() . "/transferrecipient", $payload)
                ->json();
            Log::info(json_encode($response, JSON_PRETTY_PRINT));
            (isset($response->status) && !$response->status)
                ? Refund::repo()->updateByIdAndGetBackRecord($refund->id, ['status' => Constants::FAILED])
                : $this->proceedToInitiateTransfer($refund, $response['data']);
        } catch (\Exception $exception) {
            Log::error($exception->getMessage());
        }
    }

    /**
     * @param Refund $refund
     * @param array $response
     * @return void
     */
    public function proceedToInitiateTransfer(Refund $refund, array $response): void
    {
        try {
            $refund = Refund::repo()->updateByIdAndGetBackRecord($refund->id, [
                'recipient_code' => $response['recipient_code']
            ]);
            $payload = [
                "source" => "balance",
                "amount" => ((int)$refund->refundable_amount * 100),
                "reference" => $refund->reference_no,
                "recipient" => $refund->recipient_code,
                "reason" => $refund->reason,
            ];
            $response = Http::withHeaders([...$this->getHeaders(), 'Authorization' => 'Bearer ' . config('services.paystack.secret_key')])
                ->post($this->getUri() . "/transfer", $payload)
                ->json();
            Log::info(json_encode($response, JSON_PRETTY_PRINT));
            (isset($response->status) && !$response->status)
                ? Refund::repo()->updateByIdAndGetBackRecord($refund->id, ['status' => Constants::FAILED])
                : Refund::repo()->updateByIdAndGetBackRecord($refund->id, [
                    'status' => Utils::setStatus($response['data']['status']),
                    'transfer_code' => $response['data']['transfer_code']
                  ]);
        } catch (\Exception $exception) {
            Log::error($exception->getMessage());
        }
    }

    /**
     * @param Refund $refund
     * @param string|int $otp
     * @return void
     */
    public function finalizeTransfer(Refund $refund, string|int $otp): void
    {
        try {
            $payload = [
                "transfer_code" => $refund->transfer_code,
                "otp" => $otp,
            ];
            $response = Http::withHeaders([...$this->getHeaders(), 'Authorization' => 'Bearer ' . config('services.paystack.secret_key')])
                ->post($this->getUri() . "/transfer/finalize_transfer", $payload)
                ->json();
            Log::info(json_encode($response, JSON_PRETTY_PRINT));
            (isset($response->status) && !$response->status)
                ? Refund::repo()->updateByIdAndGetBackRecord($refund->id, ['status' => Constants::FAILED])
                : Refund::repo()->updateByIdAndGetBackRecord($refund->id, [
                    'status' => Utils::setStatus($response['data']['status']),
                ]);

        } catch (\Exception $exception) {
            Log::error($exception->getMessage());
        }
    }
}
