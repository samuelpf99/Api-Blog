<?php

namespace App\Modules\Shared\Base;

class BaseDto
{
    static array $x = ['counts', 'relations'];
    public array $relations;
    public array $counts;
    public array $data;

    public function __construct(array $data)
    {
        $this->data = collect($data)->except($this::$x)->all();
        $this->relations = $data['relations'] ?? [];
        $this->counts = $data['counts'] ?? [];
    }
}
