<?php

namespace App\Modules\Shared\Traits;

use App\Modules\Shared\Constants\Operator;
use Illuminate\Database\Eloquent\Builder;

trait Filterable
{
    public static array $filters;

    public function filter(Builder $query, array $filters)
    {
        if (empty($filters)) {
            return;
        } else {
            foreach ($filters as $name => $value) {
                if ($this::$filters[$name] == Operator::Like) {
                    $query->where($name, Operator::Like->value, "%$value%");
                } else {
                    $query->where($name, Operator::Equal->value, $value);
                }
            }
        }

        return $query;
    }
}
