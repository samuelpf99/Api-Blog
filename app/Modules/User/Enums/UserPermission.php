<?php

namespace App\Modules\User\Enums;

enum UserPermission: string
{
    // Posts
    case POST_READ_ANY = 'post.read.any';
    case POST_READ_OWN = 'post.read.own';
    case POST_CREATE_OWN = 'post.create.own';
    case POST_UPDATE_ANY = 'post.update.any';
    case POST_UPDATE_OWN = 'post.update.own';
    case POST_DELETE_ANY = 'post.delete.any';
    case POST_DELETE_OWN = 'post.delete.own';

        // Comments
    case COMMENT_READ_ANY = 'comments.read.any';
    case COMMENT_READ_OWN = 'comments.read.own';
    case COMMENT_CREATE_OWN = 'comments.create.own';
    case COMMENT_UPDATE_ANY = 'comments.update.any';
    case COMMENT_UPDATE_OWN = 'comments.update.own';
    case COMMENT_DELETE_ANY = 'comments.delete.any';
    case COMMENT_DELETE_OWN = 'comments.delete.own';

        // Users
    case USER_READ_ANY = 'users.read.any';
    case USER_READ_OWN = 'users.read.own';
    case USER_CREATE_ANY = 'users.create.any';
    case USER_UPDATE_ANY = 'users.update.any';
    case USER_UPDATE_OWN = 'users.update.own';
    case USER_DELETE_ANY = 'users.delete.any';
    case USER_DELETE_OWN = 'users.delete.own';

        // Categories
    case CATEGORY_READ_ANY = 'categories.read.any';
    case CATEGORY_READ_OWN = 'categories.read.own';
    case CATEGORY_CREATE_ANY = 'categories.create.any';
    case CATEGORY_UPDATE_ANY = 'categories.update.any';
    case CATEGORY_UPDATE_OWN = 'categories.update.own';
    case CATEGORY_DELETE_ANY = 'categories.delete.any';
    case CATEGORY_DELETE_OWN = 'categories.delete.own';

        // Tags
    case TAG_READ_ANY = 'tags.read.any';
    case TAG_READ_OWN = 'tags.read.own';
    case TAG_CREATE_ANY = 'tags.create.any';
    case TAG_UPDATE_ANY = 'tags.update.any';
    case TAG_UPDATE_OWN = 'tags.update.own';
    case TAG_DELETE_ANY = 'tags.delete.any';
    case TAG_DELETE_OWN = 'tags.delete.own';

        // Notifications
    case NOTIFICATION_READ_ANY = 'notifications.read.any';
    case NOTIFICATION_READ_OWN = 'notifications.read.own';
    case NOTIFICATION_CREATE_ANY = 'notifications.create.any';
    case NOTIFICATION_UPDATE_ANY = 'notifications.update.any';
    case NOTIFICATION_UPDATE_OWN = 'notifications.update.own';
    case NOTIFICATION_DELETE_ANY = 'notifications.delete.any';
    case NOTIFICATION_DELETE_OWN = 'notifications.delete.own';

        // Likes
    case LIKE_READ_ANY = 'likes.read.any';
    case LIKE_READ_OWN = 'likes.read.own';
    case LIKE_CREATE_OWN = 'likes.create.own';
    case LIKE_UPDATE_ANY = 'likes.update.any';
    case LIKE_UPDATE_OWN = 'likes.update.own';
    case LIKE_DELETE_ANY = 'likes.delete.any';
    case LIKE_DELETE_OWN = 'likes.delete.own';

    public function defaults(): array
    {

        return [];
    }
}
