<?php

namespace Plandalf\Statamic;

use Statamic\Providers\AddonServiceProvider;

class ServiceProvider extends AddonServiceProvider
{
    protected $viewNamespace = 'plandalf';

    protected $tags = [Plandalf::class];

    protected $middlewareGroups = ['statamic.web' => [LoadSdk::class]];

    public function bootAddon()
    {
        $this->app->scoped(Elements::class, function () {
            $addon = $this->getAddon();

            return new Elements(method_exists($addon, 'settings') ? $addon->settings()->raw() : config('plandalf', []));
        });
    }
}
