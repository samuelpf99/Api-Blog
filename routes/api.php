<?php

use App\Modules\Auth\Routes\AuthRoutes;
use App\Modules\Category\Routes\CategoryResourceRoutes;
use App\Modules\Comment\Routes\CommentResourceRoutes;
use App\Modules\Media\Routes\MediaResourceRoutes;
use App\Modules\Permission\Routes\PermissionResourceRoutes;
use App\Modules\Post\Routes\PostResourceRoutes;
use App\Modules\PostReaction\Routes\PostReactionResourceRoutes;
use App\Modules\Role\Routes\RoleResourceRoutes;
use App\Modules\Tag\Routes\TagResourceRoutes;
use App\Modules\User\Routes\UserResourceRoutes;

UserResourceRoutes::load();
PermissionResourceRoutes::load();
RoleResourceRoutes::load();
PostResourceRoutes::load();
PostReactionResourceRoutes::load();
CommentResourceRoutes::load();
CategoryResourceRoutes::load();
TagResourceRoutes::load();
MediaResourceRoutes::load();
AuthRoutes::load();
