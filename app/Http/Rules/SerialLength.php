<?php

/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Http\Rules;

use App\Models\Item\Item;
use App\Validators\ErrorList;

/**
 * Class SerialLength
 *
 * @package App\Http\Rules
 */
class SerialLength implements ValidationCodeRule
{
    private mixed $attribute;
    
    private mixed $value;
    
    private ?Item $item;

    private bool $lengthRequired;

    public const MAX_SERIAL_LENGTH = 63;

    /**
     * SerialLength constructor.
     * @param mixed $sku
     */
    public function __construct(mixed $sku = null)
    {
        /** @var Item item */
        $this->item = Item::where('sku', $sku)->first();
        $this->lengthRequired = true;
    }

    /**
     * @param $attribute
     * @param $value
     *
     * @return bool
     */
    public function passes($attribute, $value): bool
    {
        $this->value = $value;
        $this->attribute = $attribute;
        if (!$this->item || ($this->item->required_serial_length === null ||
                $this->item->required_serial_length === 0)) {
            $this->lengthRequired = false;
        }

        if ($this->lengthRequired && mb_strlen((string)$value) != (int)$this->item->required_serial_length) {
            return false;
        }

        if (!$this->lengthRequired && mb_strlen((string)$value) > self::MAX_SERIAL_LENGTH) {
            return false;
        }

        return true;
    }

    /**
     * @return string
     */
    public function message(): string
    {
        if ($this->lengthRequired) {
            return ErrorList::createErrorMessage(
                ErrorList::STRING_SIZE,
                [
                    'attribute' => implode(' ', array_map('strtolower', preg_split('/(?=[A-Z])/', $this->attribute))),
                    'value' => $this->value,
                    'size' => $this->item->required_serial_length,
                ],
                'upc'
            );
        }

        return __('validation.max.string', ['max' => self::MAX_SERIAL_LENGTH]);
    }

    /**
     * @inheritDoc
     */
    public static function getValidationErrorKey(): string
    {
        return 'validation.size.string';
    }
}
