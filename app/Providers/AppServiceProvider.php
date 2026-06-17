<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;

use App\Models\Assignment;
use App\Models\FileRepository;
use App\Models\Skill;
use App\Models\Certificate;
use App\Models\Project;
use App\Models\Chat;
use App\Models\ChatSession;
use App\Models\Schedule;

use App\Policies\AssignmentPolicy;
use App\Policies\FileRepositoryPolicy;
use App\Policies\SkillPolicy;
use App\Policies\CertificatePolicy;
use App\Policies\ProjectPolicy;
use App\Policies\ChatPolicy;
use App\Policies\ChatSessionPolicy;
use App\Policies\SchedulePolicy;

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
        Gate::policy(Schedule::class, SchedulePolicy::class);
        Gate::policy(Assignment::class, AssignmentPolicy::class);
        Gate::policy(FileRepository::class, FileRepositoryPolicy::class);
        Gate::policy(Skill::class, SkillPolicy::class);
        Gate::policy(Certificate::class, CertificatePolicy::class);
        Gate::policy(Project::class, ProjectPolicy::class);
        Gate::policy(Chat::class, ChatPolicy::class);
        Gate::policy(ChatSession::class, ChatSessionPolicy::class);
    }
}
