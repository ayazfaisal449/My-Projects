<?php

namespace App\Providers;

use App\Models\DropboxSetting;
use Illuminate\Support\ServiceProvider;
use Illuminate\Contracts\Foundation\Application;

use Illuminate\Filesystem\FilesystemAdapter;

use Illuminate\Support\Facades\Storage;

use League\Flysystem\Filesystem;

use Spatie\Dropbox\Client as DropboxClient;

use Spatie\FlysystemDropbox\DropboxAdapter;
use Illuminate\Support\Facades\Config;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
    //     $dropboxAccessToken = DropboxSetting::first()?->access_token ?? env('DROPBOX_AUTH_TOKEN');

    // // Set the configuration dynamically
    // Config::set('filesystems.disks.dropbox.authorization_token', $dropboxAccessToken);

    //     Storage::extend('dropbox', function (Application $app, array $config) {

    //         $adapter = new DropboxAdapter(new DropboxClient(

    //             $config['authorization_token']

    //         ));



    //         return new FilesystemAdapter(

    //             new Filesystem($adapter, $config),

    //             $adapter,

    //             $config

    //         );

    //     });
    }
}
