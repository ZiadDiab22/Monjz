<?php

namespace App\Providers;

use App\Models\Contract;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use App\Models\Task;
use App\Policies\TaskPolicy;
use App\Models\Report;
use App\Policies\ReportPolicy;
use App\Models\Department;
use App\Models\InternalMessage;
use App\Models\JobPosition;
use App\Models\Notification;
use App\Models\Permission;
use App\Models\TaskComment;
use App\Models\Team;
use App\Models\UserRole;
use App\Policies\ContractPolicy;
use App\Policies\DepartmentPolicy;
use App\Policies\InternalMessagePolicy;
use App\Policies\JobPositionPolicy;
use App\Policies\NotificationPolicy;
use App\Policies\PermissionPolicy;
use App\Policies\TaskCommentPolicy;
use App\Policies\TeamPolicy;
use App\Policies\UserRolePolicy;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        Task::class       => TaskPolicy::class,
        Report::class     => ReportPolicy::class,
        Department::class => DepartmentPolicy::class,
        UserRole::class         => UserRolePolicy::class,
        Team::class             => TeamPolicy::class,
        JobPosition::class      => JobPositionPolicy::class,
        Contract::class         => ContractPolicy::class,
        Permission::class       => PermissionPolicy::class,
        TaskComment::class      => TaskCommentPolicy::class,
        InternalMessage::class  => InternalMessagePolicy::class,
        Notification::class     => NotificationPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();
    }
}
