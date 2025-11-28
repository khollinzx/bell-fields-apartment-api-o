<?php


namespace App\Helpers;


use App\Abstractions\Interfaces\EmailProviderInterface;
use App\Jobs\HandleEmailJob;
use App\Models\EmailProvider;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class EmailService
{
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
    protected string $path = '\App\Abstractions\Implementations\EmailProviders\\';

    /**
     * @var null|EmailProviderInterface
     */
    protected EmailProviderInterface|null $EmailProvider = null;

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
        /** @var EmailProvider $provider */
        $provider = EmailProvider::repo()->getActiveProvider();
        $service = $this->path . $provider?->getClassName();
        if (class_exists($service)) {
            $this->EmailProvider = new $service();
        }
    }

    /**
     * Example implementation
     *
     *
     */
    public function getProvider(): ?EmailProviderInterface
    {
        return new $this->EmailProvider();
    }

    /**
     * @param string $to : format: 23480***** or [23480*****]
     * @param string $name
     * @param string $subject
     * @param string $emailTemplate
     * @param array $templateData
     * @param bool $hasAttachment
     * @param null $attachment
     * @param array $addCCs
     * @param array $addBCs
     * @return void
     */
    public function sendEmail(
        string $to,
        string $name,
        string $subject,
        string $emailTemplate = 'emails.templates.welcome-to-toon-central',
        array $templateData = [],
        bool $hasAttachment = false,
        $attachment = null,
        array $addCCs = [],
        array $addBCs = []): void
    {
        Log::alert("Sending Email before a Job...");
        # add to Queue
        dispatch(new HandleEmailJob(
            $to,
            $name,
            $subject,
            $emailTemplate,
            $templateData,
            $hasAttachment,
            $attachment,
            $addCCs,
            $addBCs
        ))->delay(Carbon::now()->addSeconds(2));
    }
}
