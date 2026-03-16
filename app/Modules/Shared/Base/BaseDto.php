<?php

namespace App\Modules\Shared\Base;

class BaseDto
{
    static array $relations = ['counts', 'relations'];
    public array $with;
    public array $counts;
    public array $data;

    public function __construct(array $data)
    {
        $this->with = $data['with'] ?? [];
        $this->counts = $data['counts'] ?? [];
        $this->data = collect($data)->except($this::$relations)->all();
    }
}
