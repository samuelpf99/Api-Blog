<?php

namespace App\Modules\User\Enums;

enum UserPermission: string
{
    // Posts
    case POST_READ_ANY = 'posts.read.any';
    case POST_READ_OWN = 'posts.read.own';
    case POST_CREATE = 'posts.create';
    case POST_UPDATE_ANY = 'posts.update.any';
    case POST_DELETE_ANY = 'posts.delete.any';

        // Comments
    case COMMENT_READ_ANY = 'comments.read.any';
    case COMMENT_READ_OWN = 'comments.read.own';
    case COMMENT_CREATE = 'comments.create';
    case COMMENT_UPDATE_ANY = 'comments.update.any';
    case COMMENT_DELETE_ANY = 'comments.delete.any';

        // Users
    case USER_READ_ANY = 'users.read.any';
    case USER_READ_OWN = 'users.read.own';
    case USER_CREATE = 'users.create';
    case USER_UPDATE_ANY = 'users.update.any';
    case USER_DELETE_ANY = 'users.delete.any';

        // Categories
    case CATEGORY_READ = 'categories.read';
    case CATEGORY_CREATE = 'categories.create';
    case CATEGORY_UPDATE = 'categories.update';
    case CATEGORY_DELETE = 'categories.delete';

        // Tags
    case TAG_READ = 'tags.read';
    case TAG_CREATE = 'tags.create';
    case TAG_UPDATE = 'tags.update';
    case TAG_DELETE = 'tags.delete';

        // Likes
    case LIKE_READ_ANY = 'likes.read.any';
    case LIKE_READ_OWN = 'likes.read.own';
    case LIKE_CREATE = 'likes.create';
    case LIKE_DELETE_ANY = 'likes.delete.any';

    public static function reader(): array
    {

        return [
            self::POST_READ_ANY->value,
            self::CATEGORY_READ->value,
            self::TAG_READ->value,
            self::COMMENT_READ_ANY->value,
            self::LIKE_READ_ANY->value,
        ];
    }

    public static function author(): array
    {
        return [
            self::POST_READ_ANY->value,
            self::POST_READ_OWN->value,
            self::POST_CREATE->value,
            self::CATEGORY_READ->value,
            self::CATEGORY_CREATE->value,
            self::CATEGORY_DELETE->value,
            self::CATEGORY_UPDATE->value,
            self::TAG_READ->value,
            self::TAG_CREATE,
            self::TAG_DELETE,
            self::COMMENT_CREATE->value,
            self::COMMENT_READ_ANY->value,
            self::LIKE_CREATE->value,
            self::LIKE_READ_ANY->value,
        ];
    }

    public static function admin(): array
    {
        return array_map(fn($case) => $case->value, self::cases());
    }

    public static function arrayNames(): array
    {
        return UserPermission::admin();
    }
}
