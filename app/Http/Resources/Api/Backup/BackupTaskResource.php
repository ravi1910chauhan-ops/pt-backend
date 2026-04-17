<?php
namespace App\Http\Resources\Api\Backup;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Models\Auth\User;

class BackupTaskResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param Request $request
     * @return array
     */
    public function toArray($request): array
    {
        $user = User::where('id', $this->created_by)->first();
        return [
            'id' => $this->id,
            'createdBy' => [
                'uid' => $user ? (int)$user->uid : null,
                'firstName' => $user && $user->profile ?
                    $user->profile->first_name : null,
                'lastName' => $user && $user->profile ?
                    $user->profile->last_name : null,
                'email' => $user ? $user->email : null,
            ],
            'name' => $this->getName(),
            'dbFileName' => $this->db_file_name,
            'dbFileSize' => (double)$this->getDbFileSize(),
            'status' => (int)$this->status,
            'createdAt' => $this->created_at ? $this->created_at->timestamp : null,
            'updatedAt' => $this->updated_at ? $this->updated_at->timestamp : null,
        ];
    }
}
