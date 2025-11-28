<?php


use App\Http\Controllers\AdminController;
use App\Http\Controllers\ApartmentBookingController;
use App\Http\Controllers\ApartmentController;
use App\Http\Controllers\ApartmentImageController;
use App\Http\Controllers\ApartmentSpecificationController;
use App\Http\Controllers\ApartmentVideoController;
use App\Http\Controllers\Auth\UserOnboardController;
use App\Http\Controllers\Controller;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GetInTouchController;
use App\Http\Controllers\PaymentProviderController;
use App\Http\Controllers\ScheduleATourController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;


Route::group(['prefix' => 'admins'], function () {
    Route::get('', [AdminController::class, 'getRecord']);
    Route::post('create', [AdminController::class, 'handleCreatingAdmin']);
    Route::patch('/{admin_id}/edit', [AdminController::class, 'editAdmin']);
    Route::patch('/update', [AdminController::class, 'updateProfile']);
    Route::put('/change-password', [AdminController::class, 'changePassword']);
    Route::get('/{admin_id}', [AdminController::class, 'findOne']);
    Route::put('/{admin_id}/block', [AdminController::class, 'blockCustomer']);

    Route::group(['prefix' => 'dashboard' ], function () {
        Route::get('cards', [DashboardController::class, 'getDashboardCards']);
        Route::get('overview', [DashboardController::class, 'getRevenueOverview']);
        Route::get('property-booking', [DashboardController::class, 'getBookingsByPropertyType']);
    });

    Route::group(['prefix' => 'payment-management' ], function () {
        Route::get('cards', [DashboardController::class, 'paymentCardsCount']);
        Route::get('overview', [DashboardController::class, 'getPaymentMethods']);
        Route::get('transaction-trends', [DashboardController::class, 'getPaymentTrends']);
    });

    Route::group(['prefix' => 'apartments' ], function () {
        Route::get('/list/all', [ApartmentController::class, 'getAllRecord']);
        Route::post('create', [ApartmentController::class, 'createRecord']);
        Route::get('/{apartment_id}', [ApartmentController::class, 'findOne']);
        Route::patch('/{apartment_id}/update', [ApartmentController::class, 'updateRecord']);
        Route::put('/{apartment_id}/change_cover_image', [ApartmentController::class, 'changeCoverImage']);
        Route::delete('/{apartment_id}', [ApartmentController::class, 'deleteRecord']);

        Route::group(['prefix' => 'images' ], function () {
            Route::get('{apartment_id}', [ApartmentImageController::class, 'getAllRecord']);
            Route::get('{image_id}/get', [ApartmentImageController::class, 'findOne']);
            Route::post('{apartment_id}/create', [ApartmentImageController::class, 'createRecord']);
            Route::patch('/{image_id}/update', [ApartmentImageController::class, 'updateRecord']);
            Route::delete('/{image_id}', [ApartmentImageController::class, 'deleteRecord']);
        });

        Route::group(['prefix' => 'videos' ], function () {
            Route::get('{apartment_id}', [ApartmentVideoController::class, 'getAllRecord']);
            Route::get('{video_id}/get', [ApartmentVideoController::class, 'findOne']);
            Route::post('{apartment_id}/create', [ApartmentVideoController::class, 'createRecord']);
            Route::patch('/{video_id}/update', [ApartmentVideoController::class, 'updateRecord']);
            Route::delete('/{video_id}', [ApartmentVideoController::class, 'deleteRecord']);
        });

        Route::group(['prefix' => 'specifications' ], function () {
            Route::get('{apartment_id}', [ApartmentSpecificationController::class, 'getAllRecord']);
//                            Route::get('{specification_id}/get', [ApartmentSpecificationController::class, 'findOne']);
            Route::post('{apartment_id}/create', [ApartmentSpecificationController::class, 'createRecord']);
            Route::patch('/{specification_id}/update', [ApartmentSpecificationController::class, 'updateRecord']);
            Route::delete('/{specification_id}', [ApartmentSpecificationController::class, 'deleteRecord']);
        });
    });
//
    Route::group(['prefix' => 'payment-providers'], function () {
        Route::get('/list/all', [PaymentProviderController::class, 'getRecord']);
        Route::get('/{provider_id}', [PaymentProviderController::class, 'findOne']);
//                        Route::post('', [PaymentProviderController::class, 'create']);
//                        Route::patch('/{provider_id}', [PaymentProviderController::class, 'updateRecord']);
//                        Route::delete('/{provider_id}', [PaymentProviderController::class, 'deleteRecord']);
        Route::put('/{provider_id}/toggle', [PaymentProviderController::class, 'toggleRecord']);
    });

    Route::group(['prefix' => 'bookings' ], function () {
        Route::get('/list/all', [ApartmentBookingController::class, 'getRecord']);
        Route::get('/calender/pull', [ApartmentBookingController::class, 'fetchRecordsByGroup']);
        Route::post('', [ApartmentBookingController::class, 'bookApartmentThroughAdmin']);
        Route::get('/{booking_id}', [ApartmentBookingController::class, 'findOne']);
        Route::put('/{booking_id}/regenerate-payment-link', [ApartmentBookingController::class, 'regeneratePaymentLnk']);
        Route::put('/{booking_id}/cancel', [ApartmentBookingController::class, 'cancelBooking']);
    });

    Route::group(['prefix' => 'customers' ], function () {
        Route::get('/list/all', [CustomerController::class, 'getCustomers']);
        Route::patch('/{customer_id}/edit', [CustomerController::class, 'editCustomer']);
        Route::get('/{customer_id}', [CustomerController::class, 'findOne']);
        Route::put('/{customer_id}/block', [CustomerController::class, 'blockCustomer']);
    });

    Route::group(['prefix' => 'get-in-touches' ], function () {
        Route::get('/list/all', [GetInTouchController::class, 'getRecord']);
        Route::get('/{touch_id}', [GetInTouchController::class, 'findOne']);
    });

    Route::group(['prefix' => 'schedule-a-tours' ], function () {
        Route::get('/list/all', [ScheduleATourController::class, 'getRecord']);
        Route::get('/{tour_id}', [ScheduleATourController::class, 'findOne']);
    });

    Route::group(['prefix' => 'transactions' ], function () {
        Route::get('/list/all', [TransactionController::class, 'getRecord']);
        Route::get('/{transaction_id}', [TransactionController::class, 'findOne']);
        Route::post('/{transaction_id}/make-refund', [TransactionController::class, 'findOne']);

        Route::group(['prefix' => 'refunds' ], function () {
            Route::get('/list/all', [TransactionController::class, 'getRecord']);
            Route::get('/{refund_id}', [TransactionController::class, 'findOne']);
            Route::get('/{transaction_id}/view', [TransactionController::class, 'viewRecordByTransactionId']);
        });
    });

    Route::group(['prefix' => 'inventories' ], function () {
        Route::get('/list/all', [\App\Http\Controllers\InventoryController::class, 'getAllRecord']);
        Route::post('/create', [\App\Http\Controllers\InventoryController::class, 'createRecord']);
        Route::get('/{id}', [\App\Http\Controllers\InventoryController::class, 'findOne']);
        Route::patch('/{id}/update', [\App\Http\Controllers\InventoryController::class, 'updateRecord']);
    });

    Route::group(['prefix' => 'maintenances' ], function () {
        Route::get('/list/all', [\App\Http\Controllers\MaintenanceController::class, 'getAllRecord']);
        Route::post('/create', [\App\Http\Controllers\MaintenanceController::class, 'createRecord']);
        Route::get('/{id}', [\App\Http\Controllers\MaintenanceController::class, 'findOne']);
        Route::patch('/{id}/update', [\App\Http\Controllers\MaintenanceController::class, 'updateRecord']);
    });

    Route::group(['prefix' => 'campaigns' ], function () {
        Route::get('/list/all', [\App\Http\Controllers\BookingCampaignController::class, 'getAllRecord']);
        Route::post('/create', [\App\Http\Controllers\BookingCampaignController::class, 'createRecord']);
        Route::get('/{id}', [\App\Http\Controllers\BookingCampaignController::class, 'findOne']);
        Route::patch('/{id}/update', [\App\Http\Controllers\BookingCampaignController::class, 'updateRecord']);
        Route::put('/{id}/toggle-campaign', [\App\Http\Controllers\BookingCampaignController::class, 'toggleBookingCampaign']);

        Route::group(['prefix' => 'details' ], function () {
            Route::get('/{id}/list/all', [\App\Http\Controllers\BookingCampaignDetailController::class, 'getAllRecord']);
            Route::post('/{id}/create', [\App\Http\Controllers\BookingCampaignDetailController::class, 'createRecord']);
            Route::get('/{campaign_id}/{id}', [\App\Http\Controllers\BookingCampaignDetailController::class, 'findOne']);
            Route::patch('/{campaign_id}/{id}/update', [\App\Http\Controllers\BookingCampaignDetailController::class, 'updateRecord']);
        });
    });

    Route::group(['prefix' => 'vendors' ], function () {
        Route::get('/list/all', [\App\Http\Controllers\VendorController::class, 'getAllRecord']);
        Route::post('/create', [\App\Http\Controllers\VendorController::class, 'createRecord']);
        Route::get('/{id}', [\App\Http\Controllers\VendorController::class, 'findOne']);
        Route::patch('/{id}/update', [\App\Http\Controllers\VendorController::class, 'updateRecord']);
    });

    Route::group(['prefix' => 'agents' ], function () {
        Route::get('/list/all', [\App\Http\Controllers\AgentController::class, 'getAllRecord']);
        Route::post('/create', [\App\Http\Controllers\AgentController::class, 'createRecord']);
        Route::get('/{id}', [\App\Http\Controllers\AgentController::class, 'findOne']);
        Route::patch('/{id}/update', [\App\Http\Controllers\AgentController::class, 'updateRecord']);
    });

    Route::group(['prefix' => 'refunds' ], function () {
        Route::get('/list/all', [\App\Http\Controllers\RefundController::class, 'getAllRecord']);
        Route::get('/{id}', [\App\Http\Controllers\RefundController::class, 'findOne']);
        Route::post('/{id}/make-refund', [\App\Http\Controllers\RefundController::class, 'refundBooking']);
        Route::patch('/{id}/update', [\App\Http\Controllers\RefundController::class, 'updateRecord']);
    });

    Route::group(['prefix' => 'verify' ], function () {
        Route::get('/account-details', [\App\Http\Controllers\RefundController::class, 'validateAccountDetails']);
    });
});
