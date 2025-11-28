<?php


namespace App\Abstractions\AbstractClasses;


use App\Abstractions\Interfaces\PaymentProviderInterface;


/**
 * This class holds all the shareable functions/services which would be generic for all Payments
 * Class PaymentProvider
 * @package App\Abstractions\AbstractClasses
 */
abstract class PaymentProvider implements PaymentProviderInterface
{

    /**
     * @return array
     */
    public function getHeaders(): array
    {
        return ['Content-Type' => 'application/json', 'Accept' => 'application/json'];
    }

}
