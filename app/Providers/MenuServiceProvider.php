<?php

namespace App\Providers;
use Auth;
use Illuminate\Support\ServiceProvider;

class MenuServiceProvider extends ServiceProvider
{
  /**
   * Register services.
   *
   * @return void
   */
  public function register()
  {
    //
  }

  /**
   * Bootstrap services.
   *
   * @return void
   */
  public function boot()
  {
    
    $verticalMenuJson = file_get_contents(base_path('resources/menu/verticalMenu.json'));
    $verticalMenuData = json_decode($verticalMenuJson);

    $verticalMenuJsonVendor = file_get_contents(base_path('resources/menu/verticalMenuVendor.json'));
    $verticalMenuDataVendor = json_decode($verticalMenuJsonVendor);

    // Share all menuData to all the views
    \View::share('menuData', [$verticalMenuData]);
    \View::share('menuDataVendor', [$verticalMenuDataVendor]);
  }
}
