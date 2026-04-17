<?php

/**
 * Copyright © 2020 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Services\Parser\config;

use App\Models\Auth\User;
use App\Models\Profile\UserProfile;

return [
    'tables' => [
        'users' => [
            'modelClass' => 'App\Models\Auth\User',
            'uniqueField' => 'email',
            'fieldsMap' => [
                'status' => 'enabled',
                'email' => 'email',
                'role_id' => 'role',
                'created_at' => 'created',
                'updated_at' => 'modified',
                'uid' => 'id',
                'email_verified_at' => 'created',
            ],
            'fieldsValueMap' => [
                'status' => [
                    '' => User::STATUS_NEW,
                    '0' => User::STATUS_BLOCKED,
                    '1' => User::STATUS_ACTIVE,
                ],
                'role_id' => [
                    'USER' => User::ROLE_BUYER,
                    'ADMIN' => User::ROLE_ADMIN,
                    'WHOLESALER' => User::ROLE_BUYER,
                    'RECEIVER' => User::ROLE_RECEIVER,
                    'BLOCKED' => User::ROLE_BUYER,
                    'PICKUP' => User::ROLE_BUYER,
                    'MANAGER' => User::ROLE_MANAGER,
                    'SUPER' => User::ROLE_ADMIN,
                    'SHIPPER' => User::ROLE_BUYER,
                ],
            ],
            'fieldsAssignDefaultFilters' => [
                'password' => [
                    [
                        'filterType' => 'assign',
                        'filterName' => 'filterGenerateUserPassword',
                    ]
                ],
            ],
            'fieldsMapCallable' => [
                [
                    'fieldName' => 'status',
                    'fieldValueFrom' => 'role',
                    'filterType' => 'void',
                    'callable' => function (string $fieldName, string $fieldValueFrom, mixed $model) {
                        if ($fieldValueFrom == 'BLOCKED') {
                            $model->status = User::STATUS_BLOCKED;
                        }
                    },
                ],
                [
                    'fieldName' => 'name',
                    'fieldValueFrom' => 'email',
                    'filterType' => 'void',
                    'callable' => function (string $fieldName, string $fieldValueFrom, mixed $model) {
                        $explode = explode('@', $fieldValueFrom);
                        if (isset($explode[0])) {
                            $model->name = $explode[0];
                        }
                    },
                ],
            ],
        ],
        'user_profiles' => [
            'modelClass' => 'App\Models\Profile\UserProfile',
            'fieldsMap' => [
                'first_name' => 'first name',
                'last_name' => 'last name',
                'company_name' => 'company',
                'address' => 'address',
                'address2' => 'address2',
                'apt' => 'apt',
                'city' => 'city',
                'state' => 'state',
                'zip' => 'zip',
                'country' => 'country',
                'cell_phone' => 'phone mobile',
                'work_phone' => 'phone work',
            ],
            'fieldsValueMap' => [
                'country' => [
                    'United States of America' => UserProfile::COUNTRY_USA,
                    'Canada' => UserProfile::CANADA,
                    'Austria' => UserProfile::AUSTRIA,
                    'United Kingdom' => UserProfile::UNITED_KINGDOM,
                    'France' => UserProfile::FRANCE,
                    'Japan' => UserProfile::JAPAN,
                    'Netherlands' => UserProfile::NETHERLANDS,
                    'Israel' => UserProfile::ISRAEL,
                    'Uruguay' => UserProfile::URUGUAY,
                    'Singapore' => UserProfile::SINGAPORE,
                    'China' => UserProfile::CHINA,
                    'Taiwan' => UserProfile::TAIWAN,
                    'India' => UserProfile::INDIA,
                    'Saudi Arabia' => UserProfile::SAUDI_ARABIA,
                    'Hong Kong' => UserProfile::HONG_KONG,
                    'Brazil' => UserProfile::BRAZIL,
                    'Pakistan' => UserProfile::PAKISTAN,
                    'Mexico' => UserProfile::MEXICO,
                    'Nigeria' => UserProfile::NIGERIA,
                    'Jordan' => UserProfile::JORDAN,
                ],
            ],
            'fieldsFilters' => [
                'cell_phone' => [
                    'filterPhoneNumber',
                    'filterPhoneUSA',
                ],
                'work_phone' => [
                    'filterPhoneNumber',
                    'filterPhoneUSA',
                ],
            ],
            'fieldsMapCallable' => [
                [
                    'fieldName' => 'wholesaler',
                    'fieldValueFrom' => 'role',
                    'filterType' => 'assign',
                    'callable' => function (string $fieldName, string $fieldValueFrom, mixed $model) {
                        if (strtolower($fieldValueFrom) == 'wholesaler') {
                            return true;
                        }
                        return false;
                    },
                ],
            ],
        ],
    ],
    'modelsRelations' => [
        'App\Models\Profile\UserProfile' => [
            'relation' => 'App\Models\Auth\User',
            'primaryField' => 'id',
            'relationField' => 'user_id',
        ],
    ],
];
