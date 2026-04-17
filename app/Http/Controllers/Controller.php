<?php

namespace App\Http\Controllers;

use App\Components\Fractal\CustomFractalArraySerializer;
use App\Components\Fractal\PaginationArraySerializer;
use App\Helpers\ConstantRoleHelper;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use League\Fractal\Manager;
use League\Fractal\Pagination\IlluminatePaginatorAdapter;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use League\Fractal\TransformerAbstract;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Database\Eloquent\Collection as DatabaseCollection;
use App\Services\Permissions\RoleService;
use Illuminate\Support\Facades\Auth;
use App\Exceptions\MessagesList;

/**
 * Class Controller
 *
 * @package App\Http\Controllers
 */
class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    public const PER_PAGE = 10;

    /**
     * @var int
     */
    protected $statusCode = 200;

    /**
     * @return int
     */
    public function getStatusCode(): int
    {
        return $this->statusCode;
    }

    /**
     * @param int $statusCode
     *
     * @return $this
     */
    public function setStatusCode(int $statusCode): self
    {
        $this->statusCode = $statusCode;

        return $this;
    }

    /**
     * @param array $data
     * @param array $headers
     *
     * @return JsonResponse
     */
    public function respond(array $data = [], array $headers = []): Response
    {
        return response()->json($data, $this->getStatusCode(), $headers);
    }

    /**
     * @param Model|array|null    $model
     * @param TransformerAbstract $transformer
     *
     * @return array
     */
    protected function createItem($model, TransformerAbstract $transformer): array
    {
        $fractal = $this->fractal()->setSerializer(new CustomFractalArraySerializer());
        $item = new Item($model, $transformer);

        return $fractal->createData($item)->toArray();
    }

    /**
     * @param Model|array|null    $model
     * @param TransformerAbstract $transformer
     *
     * @return array
     */
    protected function createItemData($model, TransformerAbstract $transformer): array
    {
        $item = new Item($model, $transformer);

        return $this->fractal()->createData($item)->toArray();
    }

    /**
     * @param DatabaseCollection $collection
     * @param TransformerAbstract $transformer
     * @param string|null $resourceKey
     * @return array
     */
    protected function createCollection(
        DatabaseCollection $collection,
        TransformerAbstract $transformer,
        string $resourceKey = null
    ): array {
        $fractal = $this->fractal()->setSerializer(new CustomFractalArraySerializer());
        $collection = new Collection($collection, $transformer, $resourceKey);

        return $fractal->createData($collection)->toArray();
    }

    /**
     * @param array $collection
     * @param TransformerAbstract $transformer
     * @param string $resourceKey
     * @return array
     */
    protected function createCollectionFromArray(
        array $collection,
        TransformerAbstract $transformer,
        string $resourceKey = null
    ): array {
        return $this->createCollection($collection, $transformer, $resourceKey);
    }

    /**
     * @param DatabaseCollection  $collection
     * @param TransformerAbstract $transformer
     * @param null|string         $resourceKey
     *
     * @return array
     */
    protected function createCollectionData(
        DatabaseCollection $collection,
        TransformerAbstract $transformer,
        string $resourceKey = null
    ): array {
        $collection = new Collection($collection, $transformer, $resourceKey);

        return $this->fractal()->createData($collection)->toArray();
    }

    /**
     * @return Manager
     */
    protected function fractal(): Manager
    {
        $fractal = app(Manager::class);
        $request = app(Request::class);

        if ($request->filled('include')) {
            $fractal->parseIncludes($request->input('include'));
        }

        return $fractal;
    }

    /**
     * @param LengthAwarePaginator|array $items
     * @param TransformerAbstract        $transformer
     * @param array                      $extraData
     *
     * @return array
     */
    protected function createCollectionDataPaginated(
        $items,
        TransformerAbstract $transformer,
        array $extraData = []
    ): array {
        $fractal = $this->fractal()->setSerializer(new PaginationArraySerializer());
        $collection = new Collection($items, $transformer, 'data');
        $resource = $collection->setPaginator(new IlluminatePaginatorAdapter($items));
        $this->setMeta($resource, $extraData);

        return $fractal->createData($resource)->toArray();
    }

    /**
     * @param       $resource
     * @param array $extraData
     */
    private function setMeta($resource, array $extraData)
    {
        if ($this->isArrayAssoc($extraData)) {
            foreach ($extraData as $key => $value) {
                $resource->setMetaValue($key, $value);
            }
        } else {
            $resource->setMetaValue('extra', $extraData);
        }
    }

    /**
     * @param array $array
     *
     * @return bool
     */
    private function isArrayAssoc(array $array): bool
    {
        return is_array($array) && array_keys($array) !== range(0, count($array) - 1);
    }

    /**
     * @param mixed $item
     * @param RoleService $roleService
     * @param string $action
     * @return void
     */
    public function checkIsOwnPermission(mixed $item, RoleService $roleService, string $action): void
    {
        $user = Auth::user();
        $isOwnOnly = $roleService->isOwnPermission($user, $action);
        $param = match ($action) {
            ConstantRoleHelper::VIEW_PAYMENT => $item->user_id,
            ConstantRoleHelper::DELETE_TRACKING_NUMBER, ConstantRoleHelper::VIEW_TRACKING_NUMBER => $item->buyer_id,
            default => $item->created_by,
        };
        if ($isOwnOnly && (int)$param !== (int)$user->id) {
            abort(404, MessagesList::NOT_FOUND);
        }
    }
}
