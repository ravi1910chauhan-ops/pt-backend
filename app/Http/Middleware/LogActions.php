<?php

namespace App\Http\Middleware;

use App\Models\LogAction\LogAction;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

class LogActions
{
    /**
     * We are not logging GET and OPTIONS in order not to store a big amount of logs for these operations
     * @var string[]
     */
    private $allowedMethods = ['POST', 'PATCH', 'PUT', 'DELETE'];

    /**
     * Handle an incoming request.
     *
     * @param Request $request
     * @param \Closure $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        // no need in logging for unit tests
        if (App::runningUnitTests()) {
            return $next($request);
        }

        if (!in_array($request->getMethod(), $this->allowedMethods)) {
            return $next($request);
        }

        try {
            $model = new LogAction();
            $model->request_method = $request->getMethod();
            $model->request_url = $request->getUri();
            // todo skip keys
            //  $hiddenKeys = ['password'];  $data['request'] = $request->except($hiddenKeys);
            $model->request_body = $request->getContent();
            $model->request_user_id = auth()->user()->id;
            $model->event_entity_id = $model->getEntityIdFromRequest($request);
            $model->event_user_id = $model->defineEventUserId($request);
            $model->event_triggered = 'middleware';

            $model->save();

            // this $currentActionId is used to be able to attach user balance change to this request
            // see UserBalanceService::recalculateBalance
            // TODO: alternatively we can think about storing it in the service container
            // or we can use $request->attributes->set('log_action_id', $model->id);
            LogAction::$currentActionId = $model->id;

            $response = $next($request);
            $responseData = $this->getResponseData($response); // get decoded response array
            $model->entity_after_request = $responseData ? json_encode($responseData) : null;
            $model->event_entity_type = $model->defineEventEntityType($request);
            if (empty($model->event_entity_id)) {
                $model->event_entity_id = isset($responseData['id']) ? $responseData['id'] : null;
            }

            if (empty($model->event_user_id)) {
                $model->event_user_id = $model->defineEventUserId($request);
            }

            $model->save();
        } catch (\Throwable $e) {
            // if prod env then save exception to Sentry. Otherwise, rethrow it
            if (app()->environment(['production', 'live'])) {
                \Sentry\captureException($e);
            } else {
                throw $e;
            }
        }

        return $response;
    }

    private function getResponseData($response)
    {
        $decodedResponse = null;
        if ($response) {
            $decodedResponse = json_decode($response->getContent(), true);
            // By default, response is wrapped inside "resource_data".
            // We are interested only in  data that is inside it so we take only value of this "resource_data" key
            if (isset($decodedResponse['resource_data'])) {
                $decodedResponse = $decodedResponse['resource_data'];
            }
        }
        return $decodedResponse;
    }
}
