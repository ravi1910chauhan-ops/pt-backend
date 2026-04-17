<?php

namespace App\ModelFilters;

use App\Helpers\ConstantHelper;
use App\Models\Auth\User;

/**
 * Class UserFilter
 *
 * @package App\ModelFilters
 */
class UserFilter extends BaseFilter
{
    /**
     * @param string $search
     */
    public function search(string $search)
    {
        $this->related('profile', function ($query) use ($search) {
            return $query->where('first_name', 'like', '%' . $search . '%')
                ->orWhere('last_name', 'like', '%' . $search . '%')
                ->orWhere(ConstantHelper::getFullNameQuery(), 'like', '%' . $search . '%')
                ->orWhere('business_name', 'like', '%' . $search . '%')
                ->orWhere('uid', 'like', '%' . $search . '%')
                ->orWhere('email', 'like', '%' . $search . '%')
                ->orWhere('cell_phone', 'like', '%' . $search . '%');
        });
    }

    /**
     * @param int $userId
     */
    public function userId(int $userId)
    {
        $this->where('uid', 'like', '%' . $userId . '%');
    }

    /**
     * @param string $role
     */
    public function role(string $role)
    {
        $this->whereIn('role_id', explode(',', $role));
    }

    /**
     * @param string $createdDate
     */
    public function createdDate(string $createdDate)
    {
        $dates = explode(',', $createdDate);
        if (count($dates) === 1) {
            $from = (int)$dates[0];
            $this->where('users.created_at', '=', $from);
        }
        if (count($dates) === 2) {
            $from = (int)$dates[0];
            $to = (int)$dates[1];
            $this->whereBetween('users.created_at', [$from, $to]);
        }
    }

    /**
     * @param bool $enabled
     */
    public function enabled(bool $enabled)
    {
        if ($enabled) {
            $this->where('status', '=', User::STATUS_ACTIVE);
        } else {
            $this->where('status', '=', User::STATUS_BLOCKED)
                ->orWhere('status', '=', User::STATUS_NEW);
        }
    }

    /**
     * @param bool $withBussiness
     */
    public function withBussiness(bool $withBussiness)
    {
        $this->related('profile', function ($query) use ($withBussiness) {
            return $query->where('business_name', $withBussiness ? '!=' : '=', null);
        });
    }

    /**
     * @param int $userId
     */
    public function createdByUid(int $userId)
    {
        $this->where('created_by_uid', '=', $userId);
    }

    /**
     * @param string $state
     */
    public function state(string $state)
    {
        $this->related('profile', function ($query) use ($state) {
            return $query->whereIn('state', explode(',', $state));
        });
    }

    /**
     * @param int $userId
     */
    public function buyer(int $userId)
    {
        $this->where('uid', '=', $userId)->where('role_id', '=', User::ROLE_BUYER);
    }
}
