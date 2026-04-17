<?php

namespace App\Http\Controllers\Backend\Testutil;

use App\Http\Controllers\Controller;
use App\Models\LogAction\LogAction;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;

class LogsController extends Controller
{
    public function requests(Request $request)
    {
        Paginator::useBootstrap();
        $query = LogAction::select('log_actions.*') // otherwise it uses ids from log action balance
            ->orderBy('log_actions.id', 'desc');

        if (!empty($request->input('balance_user_id'))) {
            $query->join('log_actions_balances', 'log_actions.id', '=', 'log_action_id')
                ->where('user_id', $request->input('balance_user_id'));
        }

        if (!empty($request->input('from_date'))) {
            $query->where('created_at', '>=', $request->input('from_date'));
        }

        if (!empty($request->input('to_date'))) {
            $query->where('created_at', '<=', $request->input('to_date'));
        }


        $items = $query->paginate(10)->withQueryString();

        return view('testutil.logs.requests', ['items' => $items]);
    }

    public function request(LogAction $logItem)
    {
        $prevItem = LogAction::where('id', '<', $logItem->id)
            ->where('event_entity_type', $logItem->event_entity_type)
            ->where('event_entity_id', $logItem->event_entity_id)
            ->orderBy('id', 'DESC')
            ->first();

        return view('testutil.logs.request', ['item' => $logItem, 'prevItem' => $prevItem]);
    }
}
