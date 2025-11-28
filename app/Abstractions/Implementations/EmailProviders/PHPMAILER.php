<?php

namespace App\Abstractions\Implementations\EmailProviders;

use App\Abstractions\Interfaces\EmailProviderInterface;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\PHPMailer as Mailer;

class PHPMAILER implements EmailProviderInterface
{

    /**
     * @return Mailer|null
     */
    public function initialize(): ?Mailer
    {
        try {
            //Awaiting the endpoint to reach-out to
            $mailer = new Mailer(true);
            $mailer->SMTPDebug = SMTP::DEBUG_SERVER;
            $mailer->isSMTP();  //Send using SMTP
            $mailer->Host       = config('services.yournotify.host'); //Set the SMTP server to send through
            $mailer->SMTPAuth   = true; //Enable SMTP authentication
            $mailer->Username   = config('services.yournotify.username');  //SMTP username
            $mailer->Password   = config('services.yournotify.password');  //SMTP password
            $mailer->SMTPSecure = Mailer::ENCRYPTION_STARTTLS;  //Enable implicit TLS encryption
            $mailer->Port       = config('services.yournotify.port'); //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMAILER::ENCRYPTION_STARTTLS`
            return $mailer;
        } catch (\Exception $exception) { Log::error($exception); return null; }
    }

    /**
     * @param string $to
     * @param string $name
     * @param string $subject
     * @param $body
     * @param bool $hasAttachment
     * @param null $attachment
     * @param array $addCCs
     * @param array $addBCs
     * @return bool
     */
    public function sendMail(
        string $to,
        string $name,
        string $subject,
        $body,
        bool $hasAttachment = false,
               $attachment = null,
        array $addCCs = [],
        array $addBCs = []): bool
    {
        try {
            $mailer = $this->initialize();
            //Recipients
            $mailer->setFrom(config('services.reply.info'), config('services.reply.info_name'));
            $mailer->addAddress($to, $name); //Add a recipient
            $mailer->addReplyTo(config('services.reply.help'), config('services.reply.help_desk'));
            //Attachments
            if ($hasAttachment) $mailer->addAttachment($attachment);
            if (count($addCCs)) {foreach ($addCCs as $addCC) { $mailer->addCC($addCC); } }
            if (count($addBCs)) { foreach ($addBCs as $addBC) { $mailer->addBCC($addBC);} }
            //Content
            $mailer->isHTML(true); //Set email format to HTML
            $mailer->Subject = $subject;
            $mailer->Body = $body;
            $mailer->send();
            Log::info("Email sent to $to " . json_encode($mailer, JSON_PRETTY_PRINT));
            return true;
        } catch (\Exception $exception) { Log::error($exception); return false; }
    }
}
