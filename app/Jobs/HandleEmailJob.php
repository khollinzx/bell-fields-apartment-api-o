<?php

namespace App\Jobs;

use App\Helpers\EmailService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class HandleEmailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct(
        protected string $to,
        protected string $name,
        protected string $subject,
        protected string $emailTemplate,
        protected array $templateData = [],
        protected bool $hasAttachment = false,
        protected        $attachment = null,
        protected array $addCCs = [],
        protected array $addBCs = []
    )
    {}

    /**
     * This loads up the email template to be sent
     * @return string
     */
    private function loadEmailTemplate(): string
    {
        return view($this->emailTemplate, $this->templateData)->render();
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        # use the default Email Service Provider
        (new EmailService())->getProvider()->sendMail($this->to, $this->name, $this->subject, $this->loadEmailTemplate(), $this->hasAttachment, $this->attachment, $this->addCCs, $this->addBCs);
    }
}
