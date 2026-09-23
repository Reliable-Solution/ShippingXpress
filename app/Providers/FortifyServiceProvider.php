<?php

namespace App\Providers;

use App\Actions\Fortify\CreateNewUser;
use App\Actions\Fortify\ResetUserPassword;
use App\Actions\Fortify\UpdateUserPassword;
use App\Actions\Fortify\UpdateUserProfileInformation;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\ServiceProvider;
use Laravel\Fortify\Fortify;

class FortifyServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // dd('here');
        Fortify::createUsersUsing(CreateNewUser::class);
        Fortify::updateUserProfileInformationUsing(UpdateUserProfileInformation::class);
        Fortify::updateUserPasswordsUsing(UpdateUserPassword::class);
        Fortify::resetUserPasswordsUsing(ResetUserPassword::class);

        // Custom Login Response to link pending Shopify store if merchant arrived via Shopify install
        $this->app->instance(\Laravel\Fortify\Contracts\LoginResponse::class, new class implements \Laravel\Fortify\Contracts\LoginResponse {
            public function toResponse($request)
            {
                $user = \Illuminate\Support\Facades\Auth::user();

                if ($user && $pendingShopify = \Illuminate\Support\Facades\Session::get('pending_shopify_integration')) {
                    try {
                        \Illuminate\Support\Facades\Log::info("Linking pending Shopify store on Fortify LoginResponse", [
                            'user_id' => $user->id,
                            'shop_url' => $pendingShopify['shop_url'] ?? null
                        ]);

                        // Remove old store(s) for this user to ensure only 1 active store per user
                        \App\Models\ShopifyIntegration::where('user_id', $user->id)
                            ->where('shop_url', '!=', $pendingShopify['shop_url'])
                            ->delete();

                        $integration = \App\Models\ShopifyIntegration::updateOrCreate(
                            [
                                'shop_url' => $pendingShopify['shop_url']
                            ],
                            [
                                'user_id'       => $user->id,
                                'api_key'       => config('services.shopify.api_key'),
                                'api_secret'    => config('services.shopify.api_secret'),
                                'access_token'  => $pendingShopify['access_token'],
                                'refresh_token' => $pendingShopify['refresh_token'] ?? null,
                                'expires_at'    => isset($pendingShopify['expires_in']) ? now()->addSeconds($pendingShopify['expires_in']) : null,
                                'is_active'     => true
                            ]
                        );

                        // Automatically register webhooks
                        $shopifyService = app(\App\Services\ShopifyService::class);
                        $shopifyService->registerWebhooks($integration);

                        \Illuminate\Support\Facades\Session::forget('pending_shopify_integration');

                        \Illuminate\Support\Facades\Log::info("Successfully linked Shopify store to user on Fortify LoginResponse", [
                            'user_id' => $user->id,
                            'integration_id' => $integration->id
                        ]);
                    } catch (\Exception $e) {
                        \Illuminate\Support\Facades\Log::error("Failed to link pending Shopify store on Fortify LoginResponse: " . $e->getMessage());
                    }
                }

                return redirect()->intended(config('fortify.home', '/dashboard'));
            }
        });

        // Log authentication attempts
        Fortify::authenticateUsing(function (Request $request) {
            Log::info('Fortify Login Attempt', [
                'email' => $request->email,
                'ip' => $request->ip(),
                'timestamp' => now()
            ]);
            $user = \App\Models\User::where('email', $request->email)->first();

            if (!$user) {
                Log::warning('Login Failed: User not found', [
                    'email' => $request->email,
                    'ip' => $request->ip()
                ]);
                return null;
            }

            // Check if user is active (status 1 = active, 0 = inactive)
            if ($user->status == 0) {
                Log::warning('Login Failed: User account is inactive', [
                    'email' => $request->email,
                    'user_id' => $user->id,
                    'ip' => $request->ip()
                ]);
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'email' => [__('Your account is inactive. Please contact support.')],
                ]);
            }

            if (!\Illuminate\Support\Facades\Hash::check($request->password, $user->password)) {
                Log::warning('Login Failed: Invalid password', [
                    'email' => $request->email,
                    'ip' => $request->ip()
                ]);
                return null;
            }

            Log::info('Login Successful', [
                'email' => $request->email,
                'user_id' => $user->id,
                'ip' => $request->ip()
            ]);

            return $user;
        });

        RateLimiter::for('login', function (Request $request) {
            $email = (string) $request->email;
            Log::info('Login Rate Limiter Check', [
                'email' => $email,
                'ip' => $request->ip()
            ]);

            return Limit::perMinute(5)->by($email.$request->ip());
        });

        RateLimiter::for('two-factor', function (Request $request) {
            return Limit::perMinute(5)->by($request->session()->get('login.id'));
        });
    }
}
