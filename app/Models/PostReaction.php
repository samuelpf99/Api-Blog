<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Model;

#[UsePolicy(PostReaction::class)]
class PostReaction extends Model
{

    protected $table = 'post_reactions';

    protected $fillable = ['post_id', 'user_id', 'reaction_type'];
}
