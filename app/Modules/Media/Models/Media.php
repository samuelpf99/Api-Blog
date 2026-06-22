<?php

namespace App\Modules\Media\Models;

use App\Modules\Shared\Constants\Operator;
use App\Modules\Shared\Traits\Filterable;
use App\Modules\User\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Media extends Model
{
    use Filterable;

    protected $table = 'media';

    protected $fillable = ['filename', 'filename_stored', 'url', 'mimetype', 'extension', 'size', 'dimension', 'owner_id'];

    public static array $relationNames = ['owner'];

    public static array $filters = [
        'filename' => Operator::Equal,
        'filename_stored' => Operator::Equal,
        'url' => Operator::Equal,
        'mimetype' => Operator::Equal,
        'extension' => Operator::Equal,
        'size' => Operator::Equal,
        'dimension' => Operator::Equal,
        'owner_id' => Operator::Equal,
        'created_at' => Operator::Equal,
        'updated_at' => Operator::Equal,

    ];

    public function owner(): HasOne
    {
        return $this->hasOne(User::class, 'id', 'owner_id');
    }
}
