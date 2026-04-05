<?php

use App\Modules\Category\Routes\CategoryResourceRoutes;
use App\Modules\Comment\Routes\CommentResourceRoutes;
use App\Modules\Post\Routes\PostResourceRoutes;
use App\Modules\Tag\Routes\TagResourceRoutes;
use App\Modules\User\Routes\UserResourceRoutes;

UserResourceRoutes::get();
PostResourceRoutes::get();
CommentResourceRoutes::get();
CategoryResourceRoutes::get();
TagResourceRoutes::get();
