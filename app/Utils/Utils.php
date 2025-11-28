<?php

namespace App\Utils;

use App\Helpers\AwsUploadToBucket;
use App\Models\ApartmentBooking;
use App\Models\ApartmentBookingBreakdown;
use App\Models\Transaction;
use App\Services\EmailService;
use App\Traits\HasPhoneFieldTrait;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Ramsey\Uuid\Uuid;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class  Utils
{
    use HasPhoneFieldTrait;

    /**
     * @param int $length
     * @return string
     */
    public function randomPassword(int $length = 8): string
    {
        $password   = '';
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $limit      = strlen($characters) - 1;
        for ($i = 0; $i < $length; $i++) {
            $password .= $characters[rand(0, $limit)];
        }

        return $password;
    }

    /**
     * @param int $length
     * @return string
     */
    public static function generateRandomNiN(int $length = 10): string
    {
        $password   = '';
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $limit      = strlen($characters) - 1;
        for ($i = 0; $i < $length; $i++) {
            $password .= $characters[rand(0, $limit)];
        }

        return $password;
    }

    /**
     * @param int $length
     * @return string
     */
    public static function generateRandomNumbers(int $length = 10): string
    {
        $nin   = '';
        $characters = '0123456789';
        $limit      = strlen($characters) - 1;
        for ($i = 0; $i < $length; $i++) {
            $nin .= $characters[rand(0, $limit)];
        }

        return $nin;
    }

    /**
     * @return string
     */
    static function generateTransactionReference(): string
    {
        return mt_rand(100000, 999999) . time();
    }

    /**
     * @return string
     */
    static function generateVendSequence(): string
    {
        return mt_rand(100000, 999999) . time();
    }

    /**
     * @return string
     */
    static function generateFourDigitCode(): string
    {
        return rand(1000, 9999);
    }


    /**
     * @param $query
     * @param array $filters
     * @param array $acceptedFilters
     * @return mixed
     */
    public static function returnFilteredSearchedKeys($query, array $filters, array $acceptedFilters): mixed
    {
        #check that the $key exists in the array of $acceptedFilters
        foreach ($filters as $key => $value)
            if (in_array($key, $acceptedFilters) && $value)
                $query->where($key, 'LIKE', "%$value%");

        return $query;
    }

    /**
     * This saves a model records
     *
     * @param Model $model
     * @param array $records
     * @param bool $returnModel
     * @return Model|void
     */
    public static function saveModelRecord(Model $model, array $records = [], bool $returnModel = true)
    {
        if (count($records)) {
            foreach ($records as $k => $v)
                $model->$k = $v;

            $model->save();
        }

        if($returnModel) return $model;
    }

    /**
     * @param Model $model
     * @param Model $polymorphicModel
     * @param string $polymorphicMethod
     * @param array $records
     * @return Model
     */
    public static function savePolymorphicRecord(Model $model, Model $polymorphicModel, string $polymorphicMethod, array $records): Model
    {
        if (count($records)) {
            foreach ($records as $k => $v) {
                $model->$k = $v;
            }
            $polymorphicModel->$polymorphicMethod()->save($model);
        }
        return $model;
    }

    /**
     * @param $query
     * @param array $filters
     * @return mixed
     */
    public static function getRecordUsingWhereArrays($query, array $filters): mixed
    {
        #check that the $key exists in the array of $acceptedFilters
        foreach ($filters as $column => $value)
            $query->where($column, '=', $value);

        return $query;
    }

    /**
     *
     * @param array $arguments
     * @param string $prefix
     * @return array
     */
    public static function joinPrefixToArrayKeys(array $arguments, string $prefix): array
    {
        try {

            $data = [];

            foreach ($arguments as $key => $value)
                $data = array_merge($data, ["{$prefix}.{$key}" => $value]);

            return $data;

        } catch (\Exception $exception) {
            Log::error($exception);

            return [];
        }
    }

    /**
     *
     * @param array $references
     * @param string|null $prefix
     * @param string|null $ref
     * @return string|null
     */
    public static function generateUniqueReferenceWithOrWithoutPrefix(array $references, ?string $prefix = null, ?string $ref = null): ?string
    {
        $started = true;
        $reference = null;
        try {
            while ($started) {
                $ref = $ref ?? date('Ymd') . str_replace('-', '', Str::uuid()) . '_' . random_int(1000000000, 9999999999);
                # generate the transaction reference e.g. "2022110115:49:15"
                $reference = $prefix ? "{$prefix}{$ref}" : $ref;
                if (! in_array($reference, $references)) $started = false;
            }
            return $reference;
        } catch (\Exception $exception) {
            Log::error($exception);
            return null;
        }
    }

    /**
     *
     * @param array $references
     * @param string|null $prefix
     * @return string|null
     */
    public static function generateUniqueNumberRef(array $references, ?string $prefix = null): ?string
    {
        $started = true;
        $ref = null;
        try {
            while ($started) {
                $ref = $prefix . random_int(1000000000000000, 9999999999999999);
                if (! in_array($ref, $references)) {
                    $started = false;
                }
            }
            return $ref;
        } catch (\Exception $exception) {
            Log::error($exception);
            return null;
        }
    }

    /**
     * @param string $name
     * @return string
     */
    public static function createServiceClassNameByName(string $name): string
    {
        return Str::of(str_replace(' ', '', ucwords(strtolower($name))))->studly(). "Service";
    }

    /**
     * @param string $lookupKey
     * @param string $keyValue
     * @param array|null $arguments [
     *    {
     * "code": "PRWFRNSE36",
     * "name": "DStv Premium French",
     * "amount": 29300,
     * "isAddon": 0
     * } PRWFRNSE36
     * ]
     * @return array
     */
    public static function returnMatchingValueFromArrayOfObjects(
        string $lookupKey,
        string $keyValue,
        ?array $arguments = null
    ): array
    {
        if (!$arguments || ! count($arguments)) return [];
        foreach ($arguments as $argument) {
            if ($argument[$lookupKey] === $keyValue) return $argument;
        }
        return [];
    }

    /**
     *
     * @param string $customerIdentifier
     * @param array $data
     * @return void
     */
    public static function keepArrayDataOnSession(string $customerIdentifier, array $data): void
    {
        # get or initialize a new array
        $session_data   = Session::get("{$customerIdentifier}") ?? [];
        $session_data[] = $data;

        Session::put($customerIdentifier, $session_data);
    }

    /**
     *
     * @param string $customerIdentifier
     * @param array $data
     * @return void
     */
    public static function keepArrayDataOnCache(string $customerIdentifier, array $data): void
    {
        # get or initialize a new array
        $session_data   = Cache::get("{$customerIdentifier}") ?? [];
        $session_data[] = $data;

        Cache::put($customerIdentifier, $session_data);
    }

    /**
     *
     * @param string $customerIdentifier
     * @param array $data
     * @return void
     */
    public static function keepArrayDataInRedisCache(string $customerIdentifier, array $data): void
    {
        # get or initialize a new array
        $session_data   = json_decode(Redis::get("{$customerIdentifier}"), true) ?? [];
        $session_data[] = $data;

        Redis::set($customerIdentifier, json_encode($session_data));
    }

    /**
     *
     * @param string $customerIdentifier
     * @return void
     */
    public static function flushCacheData(string $customerIdentifier): void
    {
        if (Cache::has("$customerIdentifier")) {
            Cache::forget("$customerIdentifier");
        }
    }

    /**
     *
     * @param string $customerIdentifier
     * @return void
     */
    public static function flushRedisData(string $customerIdentifier): void
    {
        if (Redis::get($customerIdentifier)) {
            Redis::del($customerIdentifier);
        }
    }
    /**
     * This returns the percentage deduction of a loan
     *
     * @param float $amountPaid
     * @param float $totalBalanceLeft
     * @return float
     */
    public static function getLoanPercentageDeduction(float $amountPaid, float $totalBalanceLeft): float
    {
        return self::convert_to_2_decimal_places($amountPaid / $totalBalanceLeft);
    }

    /**
     *
     * @param array $dbRecords
     * @param string $prefix
     * @param bool $isSpace
     * @return string|null
     */
    public static function generateSN(array $dbRecords = [], string $prefix = 'TR-', bool $isSpace = false): ?string
    {
        $serial = null;
        $started = true;
        # loop through all records
        while ($started) {
            $serial      = date('dm Y ') . mt_rand(1000, 9999) . " " . mt_rand(1000, 9999);
            if (! in_array($serial, $dbRecords)) {
                $started = false;
            }
        }
        return $prefix . str_replace(' ', $isSpace ? ' ' : '', $serial); # TR-3101-2023-1857-4262
    }

    /**
     *
     * @param float $amount
     * @return float
     */
    public static function convert_to_2_decimal_places(float $amount): float
    {
        return number_format($amount,2, '.', '');
    }

    /**
     *
     * @return array
     * expected
     */
    public static function getArrayOfUnionResultWithoutDuplicates(array $topListArrayElements, array $allArrayElements): array
    {
        return array_unique(array_merge($topListArrayElements, $allArrayElements));
    }

    /**
     *
     * @param string $subject
     * @param string $search
     * @param string $replace
     * @return string expected
     * expected
     */
    public static function searchAndReplace(string $subject, string $search, string $replace): string
    {
        return str_replace($search, $replace, $subject);
    }
    /**
     *
     * @param int $counts
     * @return array
     */
    public static function randomizeThriftSlots(int $counts): array
    {
        $data = [];
        for ($i = 1; $i <= $counts; $i++) {
            $data[] = $i;
        }

        shuffle($data);
        return $data;
    }

    /**
     *
     * @param array $payload
     * @param string $key
     * @return array
     */
    public static function extractArrayValues(array $payload, string $key = "id"): array
    {
       return array_map(function($item) use ($key) {return $item[$key] ?? [];}, $payload);
    }

    /**
     * @param array $payload
     * @param string|int $valueToRemove
     * @param string $key
     * @return array
     */
    public static function removeValueFromArray(array $payload, string|int $valueToRemove, string $key = 'id'): array
    {
        return array_values(array_filter($payload, function ($item) use ($key, $valueToRemove) {
            return isset($item[$key]) && $item[$key] !== $valueToRemove;
        }));
    }

    /**
     *
     * @param string $pascalString
     * @return string
     */
    public static function convertPascalCaseToSnakeCase(string $pascalString): string
    {
        $pascalString = strtolower($pascalString);
        return str_replace(' ', '_', preg_replace('/(?<!^)[A-Z]/', '_$0', $pascalString));
    }

    /**
     *
     * @param array $pascalKeyValues
     * @return array
     */
    public static function convertArrayOfPascalCaseKeysToSnakeCase(array $pascalKeyValues): array
    {
        $response = [];
        foreach ($pascalKeyValues as $key => $value) {
            $response[self::convertPascalCaseToSnakeCase($key)] = $value;
        }
        return $response;
    }

    /**
     *
     * @param string $snakeString
     * @return string
     */
    public static function convertSnakeCaseToPascalCase(string $snakeString): string
    {
        $snakeString = strtolower($snakeString);
        return lcfirst(str_replace('_', '', ucwords($snakeString, '_')));
    }

    /**
     *
     * @param array $payload
     * @param string $key
     * @return string
     */
    public static function sortByHighestNestedArray(array $payload, string $key): string
    {
        usort($payload, function($a, $b) use ($key) {
            return count($b[$key]) <=> count($a[$key]);
        });
    }

    /**
     * Translates an array to pagination
     * @param array $collections
     * @param Request $request
     * @return LengthAwarePaginator
     */
    public function arrayPaginator(array $collections, Request $request): LengthAwarePaginator
    {
        $page = $request->get('page', 1);
        $limit = $request->get('limit', 5);
        $limit = !$limit ? 5 : $limit; //if limit was not available or set to 0
        $offset = ($page * $limit) - $limit;

        return new LengthAwarePaginator(
            array_slice($collections, $offset, $limit, false),
            count($collections),
            $limit,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );
    }

    /**
     * @return string
     */
    public static function generateQR(): string
    {
        $barCode = QrCode::size(300)->format('png')->margin(5)->color(10, 90, 80)->generate('https://church-app.com/register');
        return "data:image/png;base64,".base64_encode($barCode);
    }

    /**
     * @param string $class
     * @param bool $is_refund
     * @return string
     */
    public static function makeTransactionReferenceNumber(string $class, bool $is_refund = false): string
    {
        $code = $is_refund
            ? "{$class}-PAYMENT-".self::generateRandomNumbers(14)."-".self::generateRandomNumbers(6)
            : "{$class}|PAYMENT|".self::generateRandomNumbers(14)."|".self::generateRandomNumbers(6);
        return match ($class) {
            'MONNIFY' => $code,
            default => "{$class}_PAYMENT-".Uuid::uuid4(),
        };
    }

    /**
     * @param string $class
     * @param bool $is_refund
     * @return string
     */
    public static function makeTransactionReferenceNumberForRefunds(string $class, bool $is_refund = false): string
    {
        return match ($class) {
            'MONNIFY' => "{$class}-REFUND-".self::generateRandomNumbers(14)."-".self::generateRandomNumbers(6),
            default => "{$class}_REFUND-".Uuid::uuid4(),
        };
    }

    /**
     * @param Transaction $transaction
     * @return void
     */
    public static function performPdfandEmailNotification(Transaction $transaction): void
    {
        $booking = ApartmentBooking::repo()->findSingleByWhereClause(['id' => $transaction->booking_id]);
        $duration = Carbon::parse($booking->check_in)->diffInDays($booking->check_out);
        for ($i = 0; $i <= $duration; $i++) {
            ApartmentBookingBreakdown::repo()->createModel([
                'booking_id' => $booking->id,
                'apartment_id' => $booking->apartment_id,
                'user_id' => $booking->user_id,
                'date' => Carbon::parse($booking->check_in)->addDays($i)->format('Y-m-d'),
            ]);
        }
        $pdf = PDF::loadView('emails.pdfs.invoice', [
            "invoice_number" => $transaction->invoice_no,
            "invoice_date" => $transaction->created_at,
            "recipient_name" => "{$transaction->user->first_name} {$transaction->user->last_name}",
            "recipient_email" => $transaction->user->email,
            "recipient_phone" => $transaction->user->phone,
            "check_in" => $transaction->booking->check_in,
            "check_out" => $transaction->booking->check_out,
            "discount" => number_format(0, 2),
            "caution_fee" => number_format($transaction->booking->service_charge_fee, 2),
            "total" => number_format($transaction->booking->total_price, 2),
            "items" => [[
                "apartment_name" => $transaction->apartment->name,
                "guests" => $transaction->booking->no_of_guest,
                "price" => number_format($transaction->booking->amount, 2),
                "duration" => $transaction->booking->duration,
                "amount" => number_format($transaction->booking->total_price, 2)
            ]]
        ]);

        $pdf = (new AwsUploadToBucket())->setAndUploadPDF($pdf, Str::uuid()->toString());

        (new EmailService())->sendEmail(
            $transaction->user->email,
            $transaction->user->first_name ?? explode("@", $transaction->user->email)[0],
            "Bell Field Apartment Booking Receipt",
            'emails.templates.booking-confirmation',
            [
                "link" => $pdf,
                "invoice_number" => $transaction->invoice_no,
                "invoice_date" => $transaction->created_at,
                "name" => $transaction->user->first_name,
                "recipient_name" => "{$transaction->user->first_name} {$transaction->user->last_name}",
                "recipient_email" => $transaction->user->email,
                "recipient_phone" => $transaction->user->phone,
                "check_in" => $transaction->booking->check_in,
                "check_out" => $transaction->booking->check_out,
                "apartment_image" => $transaction->booking->check_out,
                "duration" => $transaction->booking->check_out,
                "guest" => $transaction->booking->duration,
                "amount" => number_format($transaction->booking->amount, 2),
                "price" => number_format($transaction->booking->total_price, 2),
                "discount" => number_format(0, 2),
                "service_fee" => number_format($transaction->booking->service_charge_fee, 2),
                "caution_fee" => number_format($transaction->booking->service_charge_fee, 2),
                "total" => number_format($transaction->booking->total_price, 2),
                "items" => [[
                    "apartment_name" => $transaction->apartment->name,
                    "guests" => $transaction->booking->no_of_guest,
                    "price" => number_format($transaction->booking->amount, 2),
                    "duration" => $transaction->booking->duration,
                    "amount" => number_format($transaction->booking->total_price, 2)
                ]]
            ],
        );
    }

    /**
     * @param Transaction $transaction
     * @return string
     */
    public static function sendFailedBookingMail(Transaction $transaction): void
    {
        (new EmailService())->sendEmail(
            $transaction->user->email,
            $transaction->user->first_name ?? explode("@", $transaction->user->email)[0],
            "Bell Field Apartment Booking",
            'emails.templates.booking-failed',
            ['name' => $transaction->user->first_name ?? explode("@", $transaction->user->email)[0]],
        );
    }

    /**
     * @param string $string
     * @return int
     */
    public static function getMonthNumber(string $string): int
    {
        return match ($string) {
            "LAST_2_MONTH" => 2,
            "LAST_3_MONTH" => 3,
            "LAST_4_MONTH" => 4,
            "LAST_5_MONTH" => 5,
            "LAST_6_MONTH" => 6,
            "LAST_7_MONTH" => 7,
            "LAST_8_MONTH" => 8,
            "LAST_9_MONTH" => 9,
            "LAST_10_MONTH" => 10,
            "LAST_11_MONTH" => 11,
            "LAST_12_MONTH" => 12,
            default => 1,
        };
    }

    /**
     * @param string $string
     * @return int
     */
    public static function setStatus(string $string): string
    {
        return match ($string) {
            "SUCCESS" => Constants::SUCCESSFUL,
            "NEW" => Constants::IN_PROGRESS,
            "PENDING_AUTHORIZATION", "OTP" => Constants::OTP_REQUIRED,
            default => Constants::PENDING,
        };
    }

    /**
     * Generate a referral code from user's name
     *
     * @param string $firstName
     * @param string $lastName
     * @return string
     */
    public static function generateReferralCode(string $firstName, string $lastName): string
    {
        // Get initials from first name and last name
        $firstInitial = strtoupper(substr(trim($firstName), 0, 1));
        $lastInitial = strtoupper(substr(trim($lastName), 0, 1));

        // Generate 6-character alphanumeric code
        $alphanumericCode = strtoupper(Str::random(6));

        // Combine initials with alphanumeric code
        return "{$firstInitial}{$lastInitial}-{$alphanumericCode}";
    }

}
