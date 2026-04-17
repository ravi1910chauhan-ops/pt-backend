<?php

namespace App\Http\Requests\Api\Ticket;

use App\Http\Requests\Api\FormRequest;
use App\Models\Ticket\Ticket;

class TicketDelete extends FormRequest
{
    /**
     * @return bool
     */
    public function authorize(): bool
    {
        /** @var Ticket $ticket */
        $ticket = Ticket::query()->where('id', $this->input('id'))->first();
        if ($ticket && !$ticket->canBeDeleted()) {
            abort(403, "This ticket cannot be deleted.");
        }
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'id' => ['required', 'integer', 'exists:tickets,id'],
        ];
    }
}
