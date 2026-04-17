<?php
/**
 * Copyright © 2020 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Services\Auth;

use App\Exceptions\GeneralException;
use App\Models\Auth\User;
use App\Models\Auth\UserDeviceToken;
use Sinergi\BrowserDetector\Os;
use Sinergi\BrowserDetector\Device;

class DeviceTokenService
{
    /**
     * @return string
     */
    public static function getDeviceInfo(): string
    {
        $os = new Os();
        $device = new Device();
        return $os->getName().'-'.$os->getVersion().'-'.$device->getName();
    }
    
    /**
     * @param User $user
     * @return UserDeviceToken
     * @throws GeneralException
     */
    public function generateToken(User $user): UserDeviceToken
    {
        $userDeviceToken = UserDeviceToken::query()->create(
            [
                'expires_at' => time() + config('api.expiresAutoLoginTime'),
                'user_id' => $user->id,
                'device_info' => self::getDeviceInfo(),
            ]
        );
        if ($userDeviceToken) {
            return $userDeviceToken;
        }
        throw new GeneralException(__('exceptions.common.not_created', ['name' => 'Token']));
    }
}
