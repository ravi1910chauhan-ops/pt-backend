<?php

namespace App\Listeners\Backend\Auth;

use App\Events\Backend\Auth\User\UserCreated;
use App\Events\Backend\Auth\User\UserDeleted;
use App\Events\Backend\Auth\User\UserPasswordChanged;

/**
 * Class UserEventListener.
 */
class UserEventListener
{
    public function onCreated()
    {
        logger('User Created');
    }

    public function onUpdated()
    {
        logger('User Updated');
    }

    public function onDeleted()
    {
        logger('User Deleted');
    }

    public function onPasswordChanged()
    {
        logger('User Password Changed');
    }

    /**
     * Register the listeners for the subscriber.
     *
     * @param \Illuminate\Events\Dispatcher $events
     */
    public function subscribe($events)
    {
        $events->listen(
            UserCreated::class,
            'App\Listeners\Backend\Auth\UserEventListener@onCreated'
        );

        $events->listen(
            UserDeleted::class,
            'App\Listeners\Backend\Auth\UserEventListener@onDeleted'
        );

        $events->listen(
            UserPasswordChanged::class,
            'App\Listeners\Backend\Auth\UserEventListener@onPasswordChanged'
        );
    }
}
