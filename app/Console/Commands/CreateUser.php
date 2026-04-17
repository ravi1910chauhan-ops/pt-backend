<?php
/**
 * Copyright © 2020 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Console\Commands;

use App\Services\Auth\CreateUserService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use App\Models\Auth\User;
use App\Models\Profile\UserProfile;

class CreateUser extends Command
{
    protected $name = 'user:create';

    protected $description = 'Create user';

    protected $signature = 'user:create
                        {email : Email user}
                        {password : Password user}
                        {role_id : Role: 1 - Admin, 2 - Manager, 3 - Buyer, 4 - Receiver}
                        {status : Status: 1 - New, 2 - Active, 3 - Blocked, 4 - Deleted}';
                
    /**
     * @param CreateUserService $createUserService
     * @return int
     * @throws \App\Exceptions\GeneralException
     */
    public function handle(CreateUserService $createUserService): int
    {
        $data = [
            'email' => $this->argument('email'),
            'password' => $this->argument('password'),
            'role_id' => $this->argument('role_id'),
            'status' => $this->argument('status'),
        ];
        $validator = Validator::make(
            $data,
            [
                'email' => ['required', 'email', 'unique:users'],
                'password' => ['required', 'password'],
                'role_id' => ['integer', 'required', 'in:' . implode(',', User::ROLES)],
                'status' => ['integer', 'required', 'in:' . implode(',', User::STATUSES)],
            ]
        );

        if ($validator->fails()) {
            $this->line('User not created. See error messages below:');

            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        $user = $createUserService->create($data);
        $user->uid = $user->id;
        $user->status = User::STATUS_ACTIVE;
        $user->name = strstr($user->email, '@', true);
        $user->save();
        $user->markEmailAsVerified();
        
        if ($user) {
            UserProfile::query()->create(
                [
                    'user_id' => $user->id,
                    'first_name' => $user->name,
                    'last_name' => $user->name,
                    'business_name' => null,
                    'address' => null,
                    'apt' => null,
                    'country' => UserProfile::COUNTRY_USA,
                    'cell_phone' => null,
                    'work_phone' => null,
                    'city' => null,
                    'state' => null,
                    'zip' => null,
                    'wholesaler' => false,
                    'notifications_receiving' => true,
                ]
            );
        }

        $this->info('User success created.');
        $this->line('Login: ' . $user->email);
        $this->line('Password: ' . $data['password']);
        $this->line('Role: ' . $data['role_id']);
        $this->line('Status: ' . $data['status']);

        return self::SUCCESS;
    }
}
