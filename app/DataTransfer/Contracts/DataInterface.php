<?php

namespace App\DataTransfer\Contracts;

/**
 * Interface DataInterface
 *
 * @package App\DataTransfer\Contracts
 */
interface DataInterface
{
    /**
     * @return array
     */
    public function getTemplate(): array;
}
