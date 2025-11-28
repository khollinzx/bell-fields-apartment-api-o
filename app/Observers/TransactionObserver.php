<?php

namespace App\Observers;

use App\Models\Transaction;
use App\Models\TransactionHistory;

class TransactionObserver
{

    public function created(Transaction $transaction)
    {
        TransactionHistory::repo()->createModel([
             "transaction_id" => $transaction->id,
             "booking_id" => $transaction->booking_id,
             "apartment_id" => $transaction->apartment_id,
             "user_id" => $transaction->user_id,
             "reference_no" => $transaction->reference_no,
             "status" => $transaction->status,
        ]);
    }

    public function updated(Transaction $transaction)
    {
        TransactionHistory::repo()->createModel([
             "transaction_id" => $transaction->id,
             "booking_id" => $transaction->booking_id,
             "apartment_id" => $transaction->apartment_id,
             "user_id" => $transaction->user_id,
             "reference_no" => $transaction->reference_no,
             "status" => $transaction->status,
        ]);
    }
}
