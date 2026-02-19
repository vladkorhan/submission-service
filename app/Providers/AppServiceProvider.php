<?php

namespace App\Providers;

use App\Models\Contest;
use App\Models\Submission;
use App\Policies\ContestPolicy;
use App\Policies\SubmissionPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        Gate::policy(Submission::class, SubmissionPolicy::class);
        Gate::policy(Contest::class, ContestPolicy::class);
    }
}
