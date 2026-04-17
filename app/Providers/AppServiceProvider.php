<?php

namespace App\Providers;

use App\Models\File\FileRelation;
use App\Models\Ticket\Ticket;
use App\Models\Ticket\TicketHistory;
use App\Observers\FileRelationObserver;
use App\Observers\ReceiptItemObserver;
use App\Observers\ReceiptObserver;
use App\Observers\TicketHistoryObserver;
use App\Observers\TicketObserver;
use App\Services\Image\CreateImageService;
use App\Services\Image\ImageRelationService;
use App\Services\Image\ImageService;
use App\Services\Item\CheckUpcService;
use App\Services\Item\UpdateItemService;
use App\Validators\Validator;
use GuzzleHttp\Client;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Validator as FacadesValidator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->singleton(CheckUpcService::class, function () {
            return new CheckUpcService(new Client(['base_uri' => CheckUpcService::getUrl()]));
        });

        $this->app->singleton(CreateImageService::class, function () {
            return new CreateImageService(new ImageService());
        });

        $this->app->singleton(UpdateItemService::class, function () {
            return new UpdateItemService(
                new ImageRelationService(),
                new CheckUpcService(new Client(['base_uri' => CheckUpcService::getUrl()]))
            );
        });
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        FacadesValidator::resolver(
            function ($translator, $data, $rules, $messages) {
                return new Validator($translator, $data, $rules, $messages);
            }
        );
        JsonResource::wrap('resource_data');
        $this->app['request']->server->set('HTTPS', 'on');
        URL::forceScheme('https');

        Ticket::observe(new TicketObserver());
        TicketHistory::observe(new TicketHistoryObserver());
        FileRelation::observe(new FileRelationObserver());
    }
}
