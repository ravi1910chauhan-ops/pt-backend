<?php

namespace App\Http\Requests\Api\Ticket;

use App\Http\Requests\Api\FormRequest;
use App\Helpers\ConstantHelper;
use App\Models\Ticket\Ticket;
use App\Models\Ticket\TicketHistory;
use Illuminate\Support\Facades\Auth;

class TicketHistoryUpdate extends FormRequest
{
    /**
     * @return bool
     */
    public function authorize(): bool
    {
        /** @var TicketHistory $history */
        $history = $this->history;

        /** @var Ticket $ticket */
        $ticket = $history->ticket;

        /** @var TicketHistory $ticketLatestHistory */
        $ticketLatestHistory = $ticket->history()->where('message', '!=', '')->latest()->first();
        if ($ticketLatestHistory->id != $history->id || $history->created_by != Auth::id()) {
            return false;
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
            'message' => [
                'required',
                'string',
                ConstantHelper::INT_MIN_2,
                ConstantHelper::STRING_MAX_2048,
            ],
        ];
    }
}
