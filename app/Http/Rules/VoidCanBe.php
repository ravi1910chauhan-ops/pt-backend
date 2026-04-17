<?php
declare(strict_types=1);

namespace App\Http\Rules;

use App\Models\Receipt\Receipt;

/**
 * Class VoidCanBe
 *
 * @package App\Http\Rules
 */
class VoidCanBe implements ValidationCodeRule
{
    private $void;

    /**
     * @param int|null $void
     */
    public function __construct(null|int|string $void)
    {
        $this->void = $void;
    }
    
    /**
     * @param $attribute
     * @param $value
     *
     * @return bool
     */
    public function passes($attribute, $value): bool
    {
        if ($this->void !== null &&
                $value == Receipt::STATUS_VERIFIED && $this->void == true) {
            return false;
        }

        return true;
    }

    /**
     * @return string
     */
    public function message(): string
    {
        return __('validation.void_can_be');
    }

    /**
     * @inheritDoc
     */
    public static function getValidationErrorKey(): string
    {
        return 'validation.void_can_be';
    }
}
