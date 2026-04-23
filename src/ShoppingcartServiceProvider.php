<?php

namespace Gloudemans\Shoppingcart;

use Illuminate\Auth\Events\Logout;
use Illuminate\Session\SessionManager;
use Illuminate\Support\ServiceProvider;

class ShoppingcartServiceProvider extends ServiceProvider
{

    /**
     * Register the service provider.
     *
     * @return void
     */
    public function register()
    {
        $this->app->bind('cart', 'Gloudemans\Shoppingcart\Cart');

        $config = __DIR__ . '/../config/cart.php';
        $this->mergeConfigFrom($config, 'cart');

        $this->publishes([__DIR__ . '/../config/cart.php' => config_path('cart.php')], 'config');

        $this->app['events']->listen(Logout::class, function () {
            if ($this->app['config']->get('cart.destroy_on_logout')) {
                $this->forgetCartInstances();
            }
        });

        if ( ! class_exists('CreateShoppingcartTable')) {
            // Publish the migration
            $timestamp = date('Y_m_d_His', time());

            $this->publishes([
                __DIR__.'/../database/migrations/0000_00_00_000000_create_shoppingcart_table.php' => database_path('migrations/'.$timestamp.'_create_shoppingcart_table.php'),
            ], 'migrations');
        }
    }

    /**
     * Remove all shopping cart session entries.
     *
     * @return void
     */
    protected function forgetCartInstances()
    {
        $session = $this->app->make(SessionManager::class);
        $keys = array_keys(array_filter($session->all(), function ($value, $key) {
            return $key === 'cart' || str_starts_with($key, 'cart.');
        }, ARRAY_FILTER_USE_BOTH));

        if (!empty($keys)) {
            $session->forget($keys);
        }
    }
}
