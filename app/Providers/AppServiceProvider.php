<?php

namespace App\Providers;

use App\Modules\Auth\Gates\AuthGates;
use App\Modules\Category\Gates\CategoryGates;
use App\Modules\Comment\Gates\CommentGates;
use App\Modules\Media\Gates\MediaGates;
use App\Modules\Permission\Gates\PermissionGates;
use App\Modules\Post\Gates\PostGates;
use App\Modules\PostReaction\Gates\PostReactionGates;
use App\Modules\Role\Gates\RoleGates;
use App\Modules\Tag\Gates\TagGates;
use App\Modules\User\Gates\UserGates;
use Illuminate\Support\Facades\Auth;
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
        UserGates::load();
        PermissionGates::load();
        RoleGates::load();
        PostGates::load();
        PostReactionGates::load();
        CategoryGates::load();
        TagGates::load();
        CommentGates::load();
        AuthGates::load();
        MediaGates::load();
    }
}
