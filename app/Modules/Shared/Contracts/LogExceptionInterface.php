<?php

namespace App\Modules\Shared\Contracts;

interface LogExceptionInterface
{
    public function getMessageToLog(): string;
}
