<?php

namespace App\Providers;

use App\Models\Episode;
use App\Models\Topic;
use App\Observers\EpisodeObserver;
use App\Observers\TopicObserver;
use App\Services\Payment\PaymentGateway;
use App\Services\Payment\SandboxGateway;
use App\Services\Payment\ZarinpalGateway;
use App\Services\Sms\LogSmsSender;
use App\Services\Sms\SmsSender;
use Dedoc\Scramble\Scramble;
use Dedoc\Scramble\Support\Generator\OpenApi;
use Dedoc\Scramble\Support\Generator\SecurityScheme;
use Illuminate\Routing\Route;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(SmsSender::class, LogSmsSender::class);

        $this->app->bind(PaymentGateway::class, function () {
            return config('milad_chem.payment.sandbox')
                ? $this->app->make(SandboxGateway::class)
                : $this->app->make(ZarinpalGateway::class);
        });
    }

    public function boot(): void
    {
        Topic::observe(TopicObserver::class);
        Episode::observe(EpisodeObserver::class);

        Scramble::configure()
            ->routes(fn (Route $route) => Str::startsWith($route->uri(), 'api/v1'))
            ->withDocumentTransformers(function (OpenApi $openApi) {
                $openApi->secure(
                    SecurityScheme::http('bearer'),
                );
            });
    }
}
