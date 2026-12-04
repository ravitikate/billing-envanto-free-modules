<?php

namespace App\Providers;

use Carbon\Carbon;
use App\Models\User;
use App\Models\Company;
use App\Scopes\ActiveScope;
use Illuminate\Http\Request;
use Laravel\Fortify\Fortify;
use App\Models\GlobalSetting;
use Laravel\Fortify\Features;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Hash;
use App\Actions\Fortify\CreateNewUser;
use Illuminate\Support\ServiceProvider;
use App\Actions\Fortify\ResetUserPassword;
use App\Actions\Fortify\UpdateUserPassword;
use Laravel\Fortify\Contracts\LogoutResponse;
use App\Actions\Fortify\AttemptToAuthenticate;
use Illuminate\Validation\ValidationException;
use App\Actions\Fortify\RedirectIfTwoFactorConfirmed;
use App\Actions\Fortify\UpdateUserProfileInformation;
use Laravel\Fortify\Actions\EnsureLoginIsNotThrottled;
use Laravel\Fortify\Actions\PrepareAuthenticatedSession;

class FortifyServiceProvider extends ServiceProvider
{

    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->instance(LogoutResponse::class, new class implements LogoutResponse {

            public function toResponse($request)
            {
                session()->flush();
                return redirect()->route('login');
            }

        });
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        Fortify::authenticateThrough(function (Request $request) {

            return array_filter([
                config('fortify.limiters.login') ? null : EnsureLoginIsNotThrottled::class,
                Features::enabled(Features::twoFactorAuthentication()) ? RedirectIfTwoFactorConfirmed::class : null,
                AttemptToAuthenticate::class,
                PrepareAuthenticatedSession::class,
            ]);
        });
        Fortify::createUsersUsing(CreateNewUser::class);
        Fortify::updateUserProfileInformationUsing(UpdateUserProfileInformation::class);
        Fortify::updateUserPasswordsUsing(UpdateUserPassword::class);
        Fortify::resetUserPasswordsUsing(ResetUserPassword::class);

        // Fortify::authenticateThrough();
        // Fortify::authenticateUsing(function (Request $request) {
        //     $rules = [
        //         'employee_login_id' => 'required'
        //     ];

        //     $request->validate($rules);

        //     $user = User::withoutGlobalScope(ActiveScope::class)
        //         ->where('employee_login_id', $request->employee_login_id)
        //         ->first();


        //     if ($user && Hash::check($request->password, $user->password)) {

        //         if ($user->status === 'deactive') {
        //             throw ValidationException::withMessages([
        //                 'email' => __('auth.failedBlocked')
        //             ]);
        //         }

        //         if ($user->login === 'disable') {
        //             throw ValidationException::withMessages([
        //                 'email' => __('auth.failedLoginDisabled')
        //             ]);
        //         }

        //         session()->forget('locale');

        //         return $user;
        //     }
        // });

        Fortify::authenticateUsing(function (Request $request) {
            \Log::info('Login attempt', $request->all());
            $request->validate([
                'employee_login_id' => 'required',
                'password' => 'required',
            ]);

            $user = User::withoutGlobalScope(ActiveScope::class)
                ->where('employee_login_id', $request->employee_login_id)
                ->first();

                // print_r($user);exit;
            if ($user && Hash::check($request->password, $user->password)) {
                if ($user->status === 'deactive') {
                    throw ValidationException::withMessages([
                        'employee_login_id' => __('auth.failedBlocked')
                    ]);
                }

                if ($user->login === 'disable') {
                    throw ValidationException::withMessages([
                        'employee_login_id' => __('auth.failedLoginDisabled')
                    ]);
                }

                return $user;
            }

            throw ValidationException::withMessages([
                'employee_login_id' => __('auth.failed')
            ]);
        });


        Fortify::requestPasswordResetLinkView(function () {
            $globalSetting = $this->getGlobalSetting();
            $this->setLocaleFromGlobalSetting($globalSetting);

            return view('auth.passwords.forget', ['globalSetting' => $globalSetting]);
        });

        Fortify::loginView(function () {

            $this->checkMigrateStatus();
            $globalSetting = $this->getGlobalSetting();
            // Apply the single-tenant app behavior.
            $company = Company::withCount('users')->first();
            $this->setLocaleFromGlobalSetting($globalSetting);

            $userTotal = $company?->users_count;

            if ($userTotal == 0) {
                return view('auth.account_setup', ['global' => $globalSetting, 'setting' => $globalSetting]);
            }

            $socialAuthSettings = social_auth_setting();
            $languages = language_setting();

            return view('auth.login', [
                'globalSetting' => $globalSetting,
                'socialAuthSettings' => $socialAuthSettings,
                'company' => $company,
                'languages' => $languages,
            ]);

        });

        Fortify::resetPasswordView(function ($request) {
            $globalSetting = $this->getGlobalSetting();
            $this->setLocaleFromGlobalSetting($globalSetting);

            return view('auth.passwords.reset-password', ['request' => $request, 'globalSetting' => $globalSetting]);
        });

        Fortify::confirmPasswordView(function ($request) {
            $globalSetting = $this->getGlobalSetting();
            $this->setLocaleFromGlobalSetting($globalSetting);

            return view('auth.password-confirm', ['request' => $request, 'globalSetting' => $globalSetting]);
        });

        Fortify::twoFactorChallengeView(function () {
            $globalSetting = $this->getGlobalSetting();
            $this->setLocaleFromGlobalSetting($globalSetting);

            return view('auth.two-factor-challenge', ['globalSetting' => $globalSetting]);
        });

        Fortify::registerView(function () {

            // Apply the single-tenant app behavior.
            $company = Company::first();
            $globalSetting = $this->getGlobalSetting();

            if (!$company?->allow_client_signup) {
                return redirect(route('login'));
            }

            $this->setLocaleFromGlobalSetting($globalSetting);

            return view('auth.register', ['globalSetting' => $globalSetting]);

        });

    }

    private function getGlobalSetting(): GlobalSetting
    {
        return global_setting();
    }

    private function setLocaleFromGlobalSetting(GlobalSetting $globalSetting): void
    {
        $locale = $globalSetting->locale ?: config('app.locale', 'en');

        App::setLocale($locale);
        Carbon::setLocale($locale);
        setlocale(LC_TIME, $locale . '_' . mb_strtoupper($locale));
    }

    public function checkMigrateStatus()
    {
        return check_migrate_status();
    }

}
