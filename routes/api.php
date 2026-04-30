<?php

use App\Modules\Auth\Routes\AuthRoutes;
use App\Modules\Category\Routes\CategoryResourceRoutes;
use App\Modules\Comment\Routes\CommentResourceRoutes;
use App\Modules\Post\Routes\PostReactionsRoutes;
use App\Modules\Post\Routes\PostResourceRoutes;
use App\Modules\Post\Routes\PostRoutes;
use App\Modules\Tag\Routes\TagResourceRoutes;
use App\Modules\User\Routes\UserResourceRoutes;

UserResourceRoutes::load();
PostResourceRoutes::load();
CommentResourceRoutes::load();
CategoryResourceRoutes::load();
TagResourceRoutes::load();

AuthRoutes::load();
PostReactionsRoutes::load();
