<?php

namespace App\Http\Requests\Api;

use App\Http\Requests\InputBag;
use Illuminate\Support\Facades\Config;

class FormRequest extends \Illuminate\Foundation\Http\FormRequest
{
    /**
     * @return InputBag
     */
    public function getParameters(): InputBag
    {
        return new InputBag($this->validated());
    }

    /**
     * @return int
     */
    public function getPerPage(): int
    {
        return (int)$this->get('perPage', Config::get('app.defaultPerPage'));
    }

    /**
     * @return string
     */
    public function getSortField(): string
    {
        return (string)$this->getFieldName($this->get('sort'));
    }

    /**
     * @return string
     */
    public function getSortOrder(): string
    {
        $value = $this->get('sort');
        return $value && $value[0] === '-' ? 'DESC' : 'ASC';
    }

    public function getRequestSortKey(): string
    {
        $string = $this->get('sort', '');
        return (strpos($string, '-') === 0) ? substr($string, 1) : $string;
    }
}
