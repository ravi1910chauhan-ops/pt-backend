<?php
namespace App\Exceptions;

use App\Validators\ErrorList;

class ErrorMessage
{
    /** @var string */
    private $message;

    /** @var int */
    private $code;

    /** @var array */
    private $params = [];

    /**
     * ValidationError constructor.
     * @param string $message
     * @param int $code
     */
    public function __construct(string $message, int $code = ErrorList::ERR_BASIC, array $params = [])
    {
        $this->message = $message;
        $this->code = $code;
        $this->params = $params;
    }

    /**
     * @param string|null $message
     * @param array $params
     * @return array
     */
    public function formatMessageData(?string $message = null, array $params = [], ?string $field = null): array
    {
        $placeholders = [];
        foreach ($params as $name => $value) {
            $placeholders['{' . $name . '}'] = $value;
        }
        $value = $message ?? $this->message;
        $value = ($placeholders === []) ? $value : strtr($value, $placeholders);

        if ($field) {
            return [
                'code' => $this->code,
                'field' => $field,
                'message' => $value,
            ];
        }

        return [
            'code' => $this->code,
            'message' => $value,
        ];
    }

    /**
     * Get error message
     * @return string
     */
    public function getMessage(): string
    {
        return $this->message;
    }

    /**
     * @return int
     */
    public function getCode(): int
    {
        return $this->code;
    }

    /**
     * @return array
     */
    public function getParams(): array
    {
        return $this->params;
    }

    /**
     * @param array $params
     * @return $this
     */
    public function setParams(array $params): self
    {
        $this->params = $params;
        return $this;
    }
}
