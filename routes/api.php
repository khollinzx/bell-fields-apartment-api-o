<?php


use App\Http\Controllers\ApartmentBookingController;
use App\Http\Controllers\ApartmentController;
use App\Http\Controllers\ApartmentImageController;
use App\Http\Controllers\ApartmentSpecificationController;
use App\Http\Controllers\ApartmentVideoController;
use App\Http\Controllers\Auth\UserOnboardController;
use App\Http\Controllers\Controller;
use App\Http\Controllers\GetInTouchController;
use App\Http\Controllers\PaymentProviderController;
use App\Http\Controllers\ScheduleATourController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'v1'], function () {
    Route::get('welcome', [Controller::class, 'welcome']);
    Route::group(['middleware' => ['validate.headers']], function () {
        Route::group(['prefix' => 'onboard' ], function () {
            Route::post('login', [UserOnboardController::class, 'login']);
        });

        /**  */
        Route::group(['prefix' => 'selectable'], function () {
            Route::get('payment-providers', [PaymentProviderController::class, 'getProviders']);
            Route::get('condition-categories', [\App\Http\Controllers\ConditionCategoryController::class, 'getRecords']);
            Route::get('maintenance-categories', [\App\Http\Controllers\MaintenanceCategoryController::class, 'getRecords']);
            Route::get('inventory-categories', [\App\Http\Controllers\InventoryCategoryController::class, 'getRecords']);
            Route::get('priority-categories', [\App\Http\Controllers\PriorityCategoryController::class, 'getRecords']);
            Route::get('cancellation-categories', [\App\Http\Controllers\CancellationCategoryController::class, 'getRecords']);
            Route::get('banks', [\App\Http\Controllers\BankController::class, 'getRecords']);
        });

        /**  */
        Route::group(['prefix' => 'properties'], function () {
            Route::get('', [ApartmentController::class, 'getApartments']);
            Route::get('{uuid}', [ApartmentController::class, 'viewApartment']);
        });

        /**  */
        Route::group(['prefix' => 'check-user-details'], function () {
            Route::get('', [UserOnboardController::class, 'checkUserDetails']);
        });

        /**  */
        Route::group(['prefix' => 'get-in-touch'], function () {
            Route::post('', [UserOnboardController::class, 'getInTouch']);
        });

        /**  */
        Route::group(['prefix' => 'schedule-a-tour'], function () {
            Route::post('', [UserOnboardController::class, 'sendScheduleTour']);
        });

        /**  */
        Route::group(['prefix' => 'book-apartments'], function () {
            Route::get('check-for-available-apartment', [ApartmentBookingController::class, 'checkForAvailableApartment']);
            Route::post('proceed', [ApartmentBookingController::class, 'bookApartment']);
        });

        /**  */
        Route::group(['prefix' => 'book-summary'], function () {
            Route::get('{uuid}', [ApartmentBookingController::class, 'getBookingSummary']);
        });

        /** ********************************** AUTH ****************************************** */

        Route::group(['middleware' => ['manage.access']], function () {
            Route::group(['middleware' => ['auth:api']], function () {
                require __DIR__.'/protected/protected.php';
            });
        });
    });

    /**  */
    Route::group(['prefix' => 'webhooks'], function () {
        Route::post('paystack', [PaymentProviderController::class, 'resolvePaystackWebhookEvents']);
        Route::post('monnify', [PaymentProviderController::class, 'resolveMonnifyWebhookEvents']);
        Route::post('flutterwave', [PaymentProviderController::class, 'resolveFlutterwaveWebhookEvents']);
        Route::post('paypal', [PaymentProviderController::class, 'resolvePaypalWebhookEvents']);
        Route::post('stripe', [PaymentProviderController::class, 'resolveStripeWebhookEvents']);
    });
});
