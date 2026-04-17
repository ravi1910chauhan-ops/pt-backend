<?php

namespace App\Exceptions;

use Exception;
use Throwable;

/**
 * Class GeneralException.
 */
class GeneralException extends Exception
{
    /**
     * @var
     */
    public $message;

    /**
     * GeneralException constructor.
     *
     * @param string         $message
     * @param string         $realMessage
     * @param int            $code
     * @param Throwable|null $previous
     */
    public function __construct(
        $message = '',
        $realMessage = null,
        $code = 0,
        Throwable $previous = null
    ) {
        if ($realMessage) {
            $body = json_decode(request()->getContent(), true);
            if (is_array($body)) {
                foreach ($body as $key => $value) {
                    if (stripos($key, 'pass') !== false) {
                        $value = null;
                        unset($body[$key]);
                    }
                }
            }
            $realMessage .= '  '.strtoupper(request()->method()).
                ' Url: ' . url()->current() . ' Data: ' . json_encode($body);
            \Sentry\captureMessage($realMessage);
        }

        parent::__construct($message, $code, $previous);
    }

    /**
     * Report the exception.
     */
    public function report()
    {
        //
    }

    /**
     * Render the exception into an HTTP response.
     *
     * @param  \Illuminate\Http\Request
     * @return \Illuminate\Http\Response
     */
//    public function render()
//    {
//        // All instances of GeneralException redirect back with a flash message to show a bootstrap alert-error
//        return redirect()
//            ->back()
//            ->withInput()
//            ->withError($this->message);
//    }
}
