<?php

declare(strict_types=1);

namespace App\Providers;

use App\Models\AnalysisRule;
use App\Models\Dialog;
use App\Policies\AnalysisRulePolicy;
use App\Policies\DialogPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Dialog::class => DialogPolicy::class,
        AnalysisRule::class => AnalysisRulePolicy::class,
    ];
}
