<?php
/**
 * Date: 15.01.2024
 */

namespace App\Services\Sellercloud\exceptions;

class SellercloudException extends \Exception
{
    public function __construct(public $message)
    {
        parent::__construct($message);
    }
}
