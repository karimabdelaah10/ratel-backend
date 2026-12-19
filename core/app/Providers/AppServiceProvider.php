<?php

namespace App\Providers;

use App\Support\FeminineAgreementValidator;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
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
        // Arabic dates in the dashboard ("منذ دقيقتين", "١٦ ديسمبر")
        \Carbon\Carbon::setLocale(config('app.locale'));
        // lang/ar/validation.php messages: numbers as Arabic-Indic digits, and feminine fields get feminine wording
        Validator::resolver(fn ($translator, $data, $rules, $messages, $attributes) => new FeminineAgreementValidator($translator, $data, $rules, $messages, $attributes));
    }
}
