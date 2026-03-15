<?php

namespace App\Modules\Shared\Interfaces;

interface LogExceptionInterface
{
    public function getMessageToLog(): string;
}
