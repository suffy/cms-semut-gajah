<?php

namespace App\Providers;

use Google\Client as GoogleClient;
use Google\Service\Drive as GoogleDrive;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\ServiceProvider;
use League\Flysystem\Filesystem;
use Masbug\Flysystem\GoogleDriveAdapter;

class GoogleDriveServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        Storage::extend('google', function ($app, $config) {
            $client = new GoogleClient();
            $client->setClientId($config['clientId']);
            $client->setClientSecret($config['clientSecret']);
            $client->refreshToken($config['refreshToken']);

            $service = new GoogleDrive($client);

            // folderId (ID folder, bukan nama) dipakai sebagai root, sama seperti adapter lama.
            // Masbug memperlakukan argumen $root sebagai *path tampilan* (nama folder), jadi
            // ID folder harus diberikan lewat opsi 'sharedFolderId' agar dipakai langsung
            // sebagai root ID. Path di dalam disk tetap berupa nama file (display path).
            $options = empty($config['folderId']) ? [] : ['sharedFolderId' => $config['folderId']];
            $adapter = new GoogleDriveAdapter($service, null, $options);
            $driver  = new Filesystem($adapter);

            return new FilesystemAdapter($driver, $adapter, $config);
        });
    }
}
