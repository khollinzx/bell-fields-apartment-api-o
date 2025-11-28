<?php
namespace App\Helpers;


use App\Abstractions\Interfaces\SMSGatewayInterface;
use App\Jobs\HandleSMSJob;
use App\Models\SMSProvider;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class SMS {

    /*
    |--------------------------------------------------------------------------
    | The SMS Repository Pattern
    |--------------------------------------------------------------------------
    |
    | The below interface enables the currently active SMS Service provider be selected
    | on the fly, when a new SMS is to be dispatched
    |
    */

    /**
     * @var string
     */
    protected string $path = '\App\Abstractions\Implementations\SMSs\\';

    /**
     * @var null|SMSGatewayInterface
     */
    protected SMSGatewayInterface|null $SMSProvider = null;

    public function __construct()
    {
        $this->setProvider();
    }

    /**
     * @return void
     */
    private function setProvider(): void
    {
        # get the active service provider from Database
        /** @var SMSProvider $provider */
        $provider = SMSProvider::repo()->getActiveProvider();
        $service = $this->path . $provider?->getClassName();

        if (class_exists($service)) {
            $this->SMSProvider = new $service();
        }
    }

    /**
     * Example implementation
     *
     *
     */
    public function getProvider(): ?SMSGatewayInterface
    {
        return new $this->SMSProvider();
    }

    /**
     * @param $to : format: 23480***** or [23480*****]
     * @param string|null $code
     * @param string $message
     * @param bool $isArray
     * @return void
     */
    public function sendOTP($to, string $code = null, string $message = 'Your TreeKle confirmation number is: ', bool $isArray = false): void
    {
        Log::alert("Sending SMS before a Job...");
        # add to Queue
        dispatch(new HandleSMSJob($to, $code, $message, $isArray))->delay(Carbon::now()->addSeconds(2));
    }
}
