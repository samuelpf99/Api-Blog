<?php

namespace App\Modules\User\Enums;

enum UserPermission: string
{
    // Posts
    case POST_READ_ANY = 'posts.read.any';
    case POST_CREATE = 'posts.create';
    case POST_UPDATE_ANY = 'posts.update.any';
    case POST_DELETE_ANY = 'posts.delete.any';

        // Comments
    case COMMENT_READ_ANY = 'comments.read.any';
    case COMMENT_CREATE = 'comments.create';
    case COMMENT_UPDATE_ANY = 'comments.update.any';
    case COMMENT_DELETE_ANY = 'comments.delete.any';

        // Users
    case USER_READ_ANY = 'users.read.any';
    case USER_CREATE = 'users.create';
    case USER_UPDATE_ANY = 'users.update.any';
    case USER_DELETE_ANY = 'users.delete.any';

        // Permissions
    case PERMISSION_READ = 'permissions.read';

        //Roles
    case ROLE_READ = 'role.read';
    case ROLE_CREATE = 'role.create';
    case ROLE_UPDATE = 'role.update.any';
    case ROLE_DELETE = 'role.delete.any';

        //Media
    case MEDIA_READ_ANY = 'media.read.any';
    case MEDIA_CREATE = 'media.create';
    case MEDIA_UPDATE_ANY = 'media.update.any';
    case MEDIA_DELETE_ANY = 'media.delete.any';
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
    case REACTION_READ_ANY = 'reactions.read.any';
    case REACTION_CREATE = 'reactions.create';
    case REACTION_UPDATE_ANY = 'reactions.update.any';
    case REACTION_DELETE_ANY = 'reactions.delete.any';

    public static function guest(): array
    {

        return [
            self::POST_READ_ANY->value,
            self::MEDIA_READ_ANY->value,
            self::CATEGORY_READ->value,
            self::TAG_READ->value,
            self::COMMENT_READ_ANY->value,
            self::REACTION_READ_ANY->value,
        ];
    }

    public static function member(): array
    {

        return [
            self::POST_READ_ANY->value,
            self::MEDIA_READ_ANY->value,
            self::CATEGORY_READ->value,
            self::TAG_READ->value,
            self::COMMENT_READ_ANY->value,
            self::COMMENT_CREATE->value,
            self::REACTION_READ_ANY->value,
            self::REACTION_CREATE->value,

        ];
    }

    public static function author(): array
    {
        return [
            self::POST_READ_ANY->value,
            self::POST_CREATE->value,
            self::CATEGORY_READ->value,
            self::MEDIA_READ_ANY->value,
            self::MEDIA_CREATE->value,
            self::TAG_READ->value,
            self::COMMENT_CREATE->value,
            self::COMMENT_READ_ANY->value,
            self::REACTION_CREATE->value,
            self::REACTION_READ_ANY->value,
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
