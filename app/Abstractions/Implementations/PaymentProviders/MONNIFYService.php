<?php


namespace App\Abstractions\Implementations\PaymentProviders;


use App\Abstractions\AbstractClasses\PaymentProvider;
use App\Abstractions\Implementations\ExternalCalls\ExternalAPIService;
use App\Helpers\AwsUploadToBucket;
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
class MONNIFYService extends PaymentProvider
{

    public function getUri(): string
    {
        return config('services.monnify.base_url');
    }

    public function getSourceAccount(): string
    {
        return config('services.monnify.source_account');
    }

    public function handleWebhookEvent(array $payload): void
    {
        try {
            Log::alert("Monnify-Webhook payment response." . json_encode($payload,JSON_PRETTY_PRINT));
            $data           = $payload['eventData'];
            # handle the different implementation
            # MONNIFY|PAYMENT|8746467373838|939399
            # kindly note that there must be a prefix for a payment reference
            # If no prefix is added to a payment reference, It would fail at this point, because the system would not find the Class
            # A new Payment prefix must be defined as a Class in the directory PaymentReferences and must extend PaymentReferenceAbstract
            switch ($payload['eventType']) {
                case 'SUCCESSFUL_TRANSACTION':
                    $this->handleSuccessfulPayment($data);
                    break;
                case 'REJECTED_PAYMENT':
                    $this->handleFailedPayment($data);
                    break;
            }
            http_response_code(200);

        } catch (\Exception $exception) { Log::error($exception); }

    }

    /**
     * @param array $payload
     * @return void
     */
    public function handleSuccessfulPayment(array $payload): void
    {
        try {
            if ($payload['paymentStatus'] === "PAID") {
                /** @var Transaction $transaction */
                $transaction = Transaction::repo()->findSingleByWhereClause(['reference_no' => $payload['paymentReference']], ['*'], (new Transaction())->relationships);
                if($transaction && (int) $transaction->amount == $payload['amountPaid']) {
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
        } catch (\Exception $exception) { Log::error($exception); }
    }

    /**
     * @param array $payload
     * @return void
     */
    public function handleFailedPayment(array $payload): void
    {
        try {
            /** @var Transaction $transaction */
            $transaction = Transaction::repo()->findSingleByWhereClause(['reference_no' => $payload['paymentReference']], ['*'], (new Transaction())->relationships);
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
     * @param array $data
     * @return array
     * @return {
     * "requestSuccessful": true,
     * "responseMessage": "success",
     * "responseCode": "0",
     * "responseBody": {
     * "accessToken": "eyJhbGciOiJSUzI1NiIsInR5cCI6IkpXVCJ9.eyJhdWQiOlsibW9ubmlmeS12YWx1ZS1hZGRlZC1zZXJ2aWNlIiwibW9ubmlmeS1wYXltZW50LWVuZ2luZSIsIm1vbm5pZnktZGlzYnVyc2VtZW50LXNlcnZpY2UiLCJtb25uaWZ5LW9mZmxpbmUtcGF5bWVudC1zZXJ2aWNlIl0sInNjb3BlIjpbInByb2ZpbGUiXSwiZXhwIjoxNjU4MjIwNTk1LCJhdXRob3JpdGllcyI6WyJNUEVfTUFOQUdFX0xJTUlUX1BST0ZJTEUiLCJNUEVfVVBEQVRFX1JFU0VSVkVEX0FDQ09VTlQiLCJNUEVfSU5JVElBTElaRV9QQVlNRU5UIiwiTVBFX1JFU0VSVkVfQUNDT1VOVCIsIk1QRV9DQU5fUkVUUklFVkVfVFJBTlNBQ1RJT04iLCJNUEVfUkVUUklFVkVfUkVTRVJWRURfQUNDT1VOVCIsIk1QRV9ERUxFVEVfUkVTRVJWRURfQUNDT1VOVCIsIk1QRV9SRVRSSUVWRV9SRVNFUlZFRF9BQ0NPVU5UX1RSQU5TQUNUSU9OUyJdLCJqdGkiOiJhZmYwMTMyMi1kMmNmLTQzOGYtYWVkMC0wOGY0NTBhNmVhZWYiLCJjbGllbnRfaWQiOiJNS19URVNUX0pSUUFaUkZEMlcifQ.KOkMyFJIMKc6aZViDB3ekoiCPU2647eW_1RpySy9t_OXzfDSER2nn2QzXZsGPn8GlPJ4ZdhtuhevHQCLnEKQYIScgB9EQTPHTldiBG7uf9ta3NQK6Sxzq2pkM8heuO1v87tqtPLbBF7LlmI21liUPAPrxJVnw5PhCAOKbInIG-sj0BWbwMXJ2E8Cgz6yUeQ46-C0bmkyc0U6-FqENPSNl7oNXNY-nWaQfXd7tw2ybE4YoEzoRXcLTy0KLjlf3sxA5PizyT3nh9YqjVIRli-3sggnpvdjmIzw8784g_knNYmA8rj1Of7ROa_enDYmH6dWHbB1luchU9Y67FMhlBDWLg",
     * "expiresIn": 3567
     * }
     * }
     * @throws ConnectionException
     */
    protected function getApiKey(): array
    {
        $response = Http::withHeaders([
            ...$this->getHeaders(),
            'Authorization' => 'Basic '. base64_encode(config('services.monnify.api_key').":".config('services.monnify.secret_key'))
        ])
            ->post($this->getUri(). "/api/v1/auth/login", [
                "username" => config('services.monnify.username'),
                "password" => config('services.monnify.password')
            ])
            ->json();
        Log::info(json_encode($response, JSON_PRETTY_PRINT));
        return $response;
    }

    public function performTransaction(Transaction $transaction, User $user): array
    {
        $token_response = $this->getApiKey();
        try {
            if (isset($token_response['requestSuccessful']) && $token_response['requestSuccessful'] && $token_response['responseMessage'] == 'success' && $token_response['responseCode'] == '0') {
                $payload = [
                    "amount" => (int)$transaction->amount,
                    "customerName" => "{$user->first_name} {$user->last_name}",
                    "customerEmail" => $user->email,
                    "transactionReference" => $transaction->reference_no,
                    "paymentReference" => $transaction->reference_no,
                    "paymentDescription" => $transaction->remark ?? "Apartment Booking",
                    "currencyCode" => "NGN",
                    "contractCode" => config('services.monnify.contract_code'),
                    "paymentMethods" => [
                        "CARD",
                        "BANK",
                        "ACCOUNT_TRANSFER"
                    ]
                ];
                $response = Http::withHeaders([...$this->getHeaders(), 'Authorization' => 'Bearer ' . $token_response['responseBody']['accessToken']])
                    ->post($this->getUri() . "/api/v1/merchant/transactions/init-transaction", $payload)
                    ->json();
                Log::info(json_encode($response, JSON_PRETTY_PRINT));
                if (isset($response['requestSuccessful']) && $response['requestSuccessful'] === false && $response['responseMessage'] !== 'success' && $response['responseCode'] !== '0')
                    return $this->transformFailedResponse($response);
                return $this->transformResponse($response);
            }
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
            "message" => $response['responseMessage'] ?? "Sorry!, your request can not be processed at this time. Please kindly try again later.",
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
            "message" => $response['responseMessage'] ?? "Data was successfully retrieved.",
            "link" => $response['responseBody']['checkoutUrl'],
        ];
    }

    public function makeDisbursement(Refund $refund): void
    {
        try {
            $token_response = $this->getApiKey();
            $payload = [
                'amount' => $refund->refundable_amount,
                'reference' => $refund->reference_no,
                'narration' => $refund->reason,
                'destinationBankCode' => $refund->bank->code,
                'destinationAccountNumber' => $refund->account_number,
                'currency' => 'NGN',
                'sourceAccountNumber' => $this->getSourceAccount()
            ];
            $response = Http::withHeaders([...$this->getHeaders(), 'Authorization' => 'Bearer ' . $token_response['responseBody']['accessToken']])
                ->post($this->getUri() . "/api/v2/disbursements/single", $payload)
                ->json();
            Log::info(json_encode($response, JSON_PRETTY_PRINT));
            (isset($response['requestSuccessful']) && $response['requestSuccessful'] === false && $response['responseMessage'] !== 'success' && $response['responseCode'] !== '0')
                ? Refund::repo()->updateByIdAndGetBackRecord($refund->id, ['status' => Constants::FAILED])
                : Refund::repo()->updateByIdAndGetBackRecord($refund->id, ['status' => Utils::setStatus($response['responseBody']['status'])]);
        } catch (\Exception $exception) {
            Log::error($exception->getMessage());
        }
    }
}
