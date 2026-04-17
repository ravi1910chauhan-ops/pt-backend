<?php

namespace App\Transformers;

use App\Models\Profile\UserProfile;
use League\Fractal\TransformerAbstract;

/**
 * Class UserTransformer
 *
 * @package App\Transformers
 */
class UserProfileTransformer extends TransformerAbstract
{
    /**
     * @param UserProfile $userProfile
     *
     * @return array
     */
    public function transform(UserProfile $userProfile): array
    {
        return [
            'id'    => $userProfile->id,
            'email' => $userProfile->firts_name,
            'name'  => $userProfile->compony_name,
        ];
    }
}
