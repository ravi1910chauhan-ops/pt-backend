<?php

namespace Tests;

use App\Models\Auth\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Routing\Middleware\ThrottleRequests;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;
use Laravel\Passport\Passport;

/**
 * Class TestCase.
 */
abstract class ApiTestCase extends BaseTestCase
{
    use CreatesApplication;
    use RefreshDatabase;
    use CalculationsTrait;


    public const METHOD_GET = 'GET';
    public const METHOD_POST = 'POST';
    public const METHOD_PUT = 'PUT';
    public const METHOD_PATCH = 'PATCH';
    public const METHOD_DELETE = 'DELETE';

    public function send(string $method, string $url, array $data = [], array $headers = [])
    {
        switch ($method) {
            case self::METHOD_GET:
                return $this->call('GET', $url, $data);
            case self::METHOD_PUT:
                return $this->put($url, $data, $headers);
            case self::METHOD_POST:
                return $this->post($url, $data, $headers);
            case self::METHOD_PATCH:
                return $this->patch($url, $data, $headers);
            case self::METHOD_DELETE:
                return $this->delete($url, $data, $headers);
            default:
                throw new \Exception("Need to implement for method: $method");
        }
    }

    /**
     * Create an administrator.
     *
     * @param array $attributes
     *
     * @return mixed
     */
    protected function createUser(array $attributes = [])
    {
        return User::factory()->create($attributes);
    }

    /**
     * Login the given administrator or create the first if none supplied.
     *
     * @param bool $user
     *
     * @return bool|mixed
     */
    protected function loginUser($user = false)
    {
        if (!$user) {
            $user = User::factory()->create();
        }
        Passport::actingAs($user);
        return $user;
    }

    public function prepareUrlForRequest($uri)
    {
        return parent::prepareUrlForRequest(config('api.prefix') . $uri);
    }

    public function addUserAndLogin($email, $password)
    {
        $user = $this->createUser([
            'email' => $email,
            'email_verified_at' => now(),
            'password' => Hash::make($password), // password
            'remember_token' => Str::random(10),
        ]);
        return $this->loginUser($user);
    }

    public function setUp(): void
    {
        parent::setUp();
        Notification::fake();
        $this->withoutMiddleware(ThrottleRequests::class);
        $this->artisan('passport:install');
    }

    /**
     * @param array $array
     * @param string|null $on
     * @param int $order
     * @return array
     */
    public function arraySort(array $array, string $on = null, $order = SORT_ASC): array
    {
        $comparer = static function ($a, $b): int {
            if (is_string($a) || is_string($b)) {
                $res = strcmp($a, $b);
            } else {
                if ($a < $b) {
                    $res = -1;
                } else if ($a > $b) {
                    $res = 1;
                } else {
                    $res = 0;
                }
            }
            return $res;
        };
        uasort($array, static function ($a, $b) use ($on, $order, $comparer) {
            if ($on !== null) {
                $a = Arr::get($a, $on);
                $b = Arr::get($b, $on);
            }
            $res = $comparer($a, $b);
            return $order === SORT_ASC ? $res : $res * -1;
        });
        return array_values($array); //reset key numbering in sorted array
    }

    /**
     * Creates a copy of the $array and sorts by the $sortByKey field & $sortDirection.
     * Compares the original $array and sorted array using the function assertEquals().
     *
     * @param string $sortByKey - name of field in the $array
     * @param int $sortDirection - SORT_ASC, SORT_DESC
     * @param array $array
     */
    public function checkArraySort(string $sortByKey, array $array): void
    {
        $sortDirection = str_starts_with($sortByKey, '-') ? SORT_DESC : SORT_ASC;
        $sortByKey = str_replace('-', '', $sortByKey);
        $sortedArray = $this->arraySort($array, $sortByKey, $sortDirection);
        $this->compareArray($sortByKey, $sortedArray, $array);
    }

    /**
     * @param string $compareKey
     * @param array $sortArray
     * @param array $comparedWith
     */
    public function compareArray(string $compareKey, array $sortArray, array $comparedWith): void
    {
        foreach ($sortArray as $key => $data) {
            // Different sort algorithms do not guarantee order for items with same value
            $this->assertEquals(
                Arr::get($data, $compareKey),
                Arr::get($comparedWith[$key], $compareKey)
            );
        }
    }
}
