<?php

namespace App\Services;

use App\DTOs\ApartmentBookingDto\BookApartmentDto;
use App\DTOs\ApartmentDto\ApartmentDto;
use App\DTOs\ApartmentImageDto\ApartmentImageDto;
use App\DTOs\ApartmentSpecificationDto\ApartmentSpecificationDto;
use App\Enums\ServiceResponseMessage;
use App\Helpers\AwsUploadToBucket;
use App\Helpers\GenericServiceResponse;
use App\Models\Apartment;
use App\Models\ApartmentBooking;
use App\Models\ApartmentImage;
use App\Models\ApartmentSpecification;
use App\Models\ApartmentVideo;
use App\Models\GetInTouch;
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

class DashboardService
{
    protected GenericServiceResponse $response;
    public function __construct()
    {
        $this->response = new GenericServiceResponse(false, ServiceResponseMessage::ERROR_OCCURRED);
    }

    /**
     * this performs pulling of role records
     *
     * @return GenericServiceResponse
     */
    public function cardsCount(): GenericServiceResponse
    {
        try {
            $data = [
                'total_revenue' => ApartmentBooking::repo()->sumRecords('amount', ['status' => Constants::BOOKED]),
                'active_booking' => ApartmentBooking::repo()->countRecords('id', ['status' => Constants::BOOKED]),
                'properties' => Apartment::repo()->countRecords('id'),
            ];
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
     * @param string $string
     * @return GenericServiceResponse
     */
    public function getRevenueOverview(string $string): GenericServiceResponse
    {
        try {
            $number = Utils::getMonthNumber($string);
            $start_date = Carbon::now()->subMonths($number)->startOfMonth()->toDateString();
            $end_date = Carbon::now()->endOfMonth()->toDateString();

            $data = ApartmentBooking::select(
                DB::raw("DATE_FORMAT(created_at, '".Constants::MONTH."') AS month"),
                DB::raw('SUM(amount) AS amount')
            )
            ->where('status',"=", Constants::BOOKED)
            ->whereBetween('created_at',[$start_date, $end_date])
            ->groupBy('month')
            ->get()->toArray();

            $this->response->status = true;
            $this->response->data = $data;
            $this->response->message = ServiceResponseMessage::DELETE_SUCCESSFUL;
            return $this->response;
        } catch (\Exception $exception) {
            Log::error($exception->getMessage());
            return $this->response;
        }
    }

    /**
     * @return GenericServiceResponse
     */
    public function getBookingsByPropertyType(): GenericServiceResponse
    {
        try {
            $data = ApartmentBooking::select(
                DB::raw('SUM(amount) AS amount'),
                'a.name as apartment_name',
            )->join('apartments as a', 'a.id', '=', "apartment_bookings.apartment_id")
            ->where('status',"=", Constants::BOOKED)
            ->groupBy('apartment_name')
            ->orderBy('amount', 'DESC')
            ->get()->toArray();

            $this->response->status = true;
            $this->response->data = $data;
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
     * @return GenericServiceResponse
     */
    public function paymentCardsCount(): GenericServiceResponse
    {
        try {
            $data = [
                'total_revenue' => Transaction::repo()->sumRecords('amount', ['status' => Constants::SUCCESSFUL]),
                'completed' => Transaction::repo()->countRecords('id', ['status' => Constants::SUCCESSFUL]),
                'pending' => Transaction::repo()->countRecords('id', ['status' => Constants::PENDING]),
                'failed' => Transaction::repo()->countRecords('id', ['status' => Constants::FAILED]),
            ];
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
     * @param Request $request
     * @return GenericServiceResponse
     */
    public function getPaymentMethodsCount(Request $request): GenericServiceResponse
    {
        $tag = strtoupper($request->get('tag', 'successful'));
        try {

            $data = DB::table('payment_providers as p')
                ->select(
                    'p.name as providers',
                    DB::raw('COALESCE(SUM(t.amount), 0) AS amount'),
                    DB::raw('COUNT(t.id) AS count')
                )
                ->leftJoin('transactions as t', function ($join) use ($tag) {
                    $join->on('p.class', '=', 't.provider')
                        ->where('t.status', '=', $tag)
                        ->where('t.created_at', '>=', Carbon::now()->startOfMonth()->toDateString());
                })
                ->groupBy('p.name')
                ->orderBy('amount', 'DESC')
                ->get()
                ->toArray();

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
     * @param Request $request
     * @return GenericServiceResponse
     */
    public function getPaymentTrends(Request $request): GenericServiceResponse
    {
        $tag = strtoupper($request->get('tag', 'successful'));
        $interval = strtoupper($request->get('interval', 'month'));
        try {

            $data = DB::table('payment_providers as p')
                ->crossJoin(DB::raw("
                    (WITH RECURSIVE months AS (
                        SELECT DATE_FORMAT(CURDATE(), '%Y-%m') as period, CURDATE() as dt
                        UNION ALL
                        SELECT DATE_FORMAT(DATE_SUB(dt, INTERVAL 1 MONTH), '%Y-%m'), DATE_SUB(dt, INTERVAL 1 MONTH)
                        FROM months
                        WHERE dt > DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
                    ) SELECT period FROM months) as m
                "))
                ->leftJoin('transactions as t', function ($join) use ($tag) {
                    $join->on('p.class', '=', 't.provider')
                        ->where('t.status', '=', $tag)
                        ->where('t.created_at', '>=', DB::raw("STR_TO_DATE(CONCAT(m.period, '-01'), '%Y-%m-%d')"))
                        ->where('t.created_at', '<', DB::raw("DATE_ADD(STR_TO_DATE(CONCAT(m.period, '-01'), '%Y-%m-%d'), INTERVAL 1 MONTH)"));
                })
                ->select(
                    'p.name as provider',
                    'm.period',
                    DB::raw('COALESCE(SUM(t.amount), 0) AS amount'),
                    DB::raw('COUNT(t.id) AS count')
                )
                ->groupBy('p.name', 'm.period')
                ->orderBy('m.period', 'ASC')
                ->get();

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
