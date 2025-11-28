<?php

namespace App\Abstractions\Interfaces;

use App\Models\Refund;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

/**
 * This declares all the functions needed for all email providers
 */
interface PaymentProviderInterface
{

    /**
     * @return string
     */
    public function getUri(): string;


    /**
     * @param array $payload
     */
    public function handleWebhookEvent(array $payload): void;


    /**
     * @param Transaction $transaction
     * @param User $user
     * @return array
     */
    public function performTransaction(Transaction $transaction, User $user): object|array;
    public function makeDisbursement(Refund $refund): void;

}
