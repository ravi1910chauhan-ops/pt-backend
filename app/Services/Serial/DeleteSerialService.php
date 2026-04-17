<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Services\Serial;

use App\Models\Serial\Serial;

/**
 * Class DeleteSerialService
 * @package App\Services\Serial
 */
class DeleteSerialService
{
    /**
     * @param Serial $serial
     * @return bool
     */
    public function delete(Serial $serial): bool
    {
        return $serial->delete();
    }
}
