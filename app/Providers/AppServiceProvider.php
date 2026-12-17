<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Route::aliasMiddleware('admin', \App\Http\Middleware\AdminMiddleware::class);

        // S3 driver that never sends x-amz-acl. Flysystem always adds "x-amz-acl: private" to uploads,
        // which Supabase Storage lists as unsupported. Visibility is a bucket setting there anyway.
        Storage::extend('s3-compat', function ($app, array $config) {
            $config['driver'] = 's3';
            $disk = Storage::build($config);

            $disk->getClient()->getHandlerList()->appendBuild(
                \Aws\Middleware::mapRequest(
                    fn (\Psr\Http\Message\RequestInterface $request) => $request->withoutHeader('x-amz-acl')
                ),
                'stylemuse-strip-acl'
            );

            return $disk;
        });

        if (str_starts_with((string) config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }
    }
}
