<?php

namespace App\Abstractions\Interfaces;

/**
 * This declares all the functions needed for all email providers
 */
interface EmailProviderInterface
{


    /**
     * @return mixed
     */
    public function sendMail(
        string $to,
        string $name,
        string $subject,
        string $body,
        bool $hasAttachment = false,
        $attachment = null,
        array $addCCs = [],
        array $addBCs = []
    ): bool;
}
