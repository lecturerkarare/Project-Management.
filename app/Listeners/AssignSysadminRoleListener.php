<?php

namespace App\Listeners;

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Spatie\Permission\Models\Role;
class AssignSysadminRoleListener
{
    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     *
     * @param  object  $event
     * @return void
     */
    public function handle(Registered $event)
    {
        $user = $event->user;

        // Check if this is the first user
        if (User::count() === 1) {
            $user->assignRole('SYSADMIN');
        } else {
            $user->assignRole('USER');
        }
    }
}
