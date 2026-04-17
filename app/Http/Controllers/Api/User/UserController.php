<?php

namespace App\Http\Controllers\Api\User;

use App\Exceptions\GeneralException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Csv\UserProfileExport;
use App\Http\Requests\Api\User\EnableUser;
use App\Http\Requests\Api\User\UpdateCurrentUser;
use App\Http\Requests\Api\User\UpdateUser;
use App\Http\Requests\Api\User\UserDelete;
use App\Http\Requests\Api\User\UserProfileList;
use App\Http\Resources\Api\Csv\CsvResource;
use App\Http\Resources\Api\Csv\User\UserCsvResource;
use App\Http\Resources\Api\User\UserProfileListResource;
use App\Http\Resources\Api\User\UserProfileResource;
use App\Http\Resources\Traits\ExportTrait;
use App\Models\Auth\User;
use App\Models\Auth\UserToken;
use App\Models\Csv\Csv;
use App\Services\Auth\UpdateUserService;
use Carbon\Carbon;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\Routing\ResponseFactory;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{

    /**
     * @param UserProfileList $userProfileListRequest
     * @return AnonymousResourceCollection
     */
    public function list(UserProfileList $userProfileListRequest): AnonymousResourceCollection
    {
        $query = User::filter($userProfileListRequest->all())->withAll()
            ->select(
                DB::raw(
                    'users.id,users.uid,users.name,users.email,users.role_id,users.email_verified_at,
                users.phone_verified_at,users.password,users.remember_token,users.created_by,users.total_logins,
                users.created_at,users.updated_at,users.status,users.balance,
                CASE WHEN users.status = 1 THEN true WHEN users.status = 4 then true
                WHEN users.status = 3 then true ELSE false END as disabled,
                user_profiles.first_name as first_name,
                user_profiles.notifications_receiving as notifications_receiving,
                user_profiles.business_name as business_name'
                )
            )
            ->leftJoin('user_profiles', 'users.id', 'user_profiles.user_id')
            ->byOrder(
                'users.created_at',
                $userProfileListRequest->getSortOrder(),
                $userProfileListRequest->getSortField()
            );

        if ($userProfileListRequest->get('wholesaler') !== null) {
            $query->byWholesaler($userProfileListRequest->get('wholesaler'));
        }

        $data = $query->paginate($userProfileListRequest->getPerPage());

        return UserProfileListResource::collection($data);
    }

    /**
     * @param UserProfileExport $userProfileListRequest
     * @return CsvResource
     * @throws GeneralException
     */
    public function export(UserProfileExport $userProfileListRequest): CsvResource
    {
        $resource = new Csv();
        $search = !empty($userProfileListRequest->get('search')) ? ' ' . $userProfileListRequest->get('search') : '';
        $fileName = ExportTrait::removeRestrictedChars(Carbon::now()->format('m-d-Y') . ' User list' . $search);
        $resource->url = UserCsvResource::exportCSV(
            User::leftJoin('user_profiles', 'users.id', 'user_profiles.user_id')
                ->filter($userProfileListRequest->all())
                ->withAll()
                ->byOrder(
                    'users.created_at',
                    $userProfileListRequest->getSortOrder(),
                    $userProfileListRequest->getSortField()
                )->get(),
            $fileName
        );
        return new CsvResource($resource);
    }

    /**
     * @param EnableUser $enableUser
     * @return Response
     */
    public function enableUser(EnableUser $enableUser): Response
    {
        $currentUser = Auth::user();
        $user = User::where('id', $enableUser->get('id'))->first();
        if (($user && !$currentUser->canEnableUser()) || !$user) {
            $user = $currentUser;
        }
        $user->status = $enableUser->get('enable') === false ? User::STATUS_BLOCKED : User::STATUS_ACTIVE;
        $user->save();

        return response("", 204);
    }

    /**
     * @param $id
     * @return UserProfileResource|Application|ResponseFactory|Response
     */
    public function getUser($id)
    {
        $user = User::where('id', $id)->first();
        if (!$user) {
            return response("Not found.", 404);
        }
        return new UserProfileResource($user);
    }

    /**
     * @param UpdateUser $updateUser
     * @param $uid
     * @param UpdateUserService $updateUserService
     * @return UserProfileResource|Application|ResponseFactory|Response
     * @throws GeneralException
     */
    public function updateUser(UpdateUser $updateUser, User $user, UpdateUserService $updateUserService)
    {
        $user = $updateUserService->update($user, $updateUser->all());
        return new UserProfileResource($user);
    }

    /**
     * @return UserProfileResource
     */
    public function getCurrent()
    {
        $user = Auth::user();
        return new UserProfileResource($user);
    }

    /**
     * @param UpdateCurrentUser $updateCurrentUser
     * @param UpdateUserService $updateUserService
     * @return UserProfileResource
     * @throws GeneralException
     */
    public function updateCurrent(UpdateCurrentUser $updateCurrentUser, UpdateUserService $updateUserService)
    {
        /** @var User $user */
        $user = Auth::user();
        $user = $updateUserService->updateCurrent($user, $updateCurrentUser->all());
        return new UserProfileResource($user);
    }

    /**
     * @param UserDelete $userDelete
     * @return Response
     */
    public function deleteUser(UserDelete $userDelete): Response
    {
        $user = User::where('id', $userDelete->get('id'))->first();
        foreach ($user->tokens as $token) {
            $token->revoke();
        }
        UserToken::where('user_id', $user->id)->delete();
        $user->delete();

        return response("", 204);
    }
}
