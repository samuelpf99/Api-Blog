<?php

namespace App\Modules\Shared\Traits;

trait LogExceptionTrait
{
    public function getMessageToLog(): string
    {
        $previousMessage = $this->getPrevious() ? $this->getPrevious()->getMessage() : 'No previous exception';
        $file = $this->getFile();
        $line = $this->getLine();
        $class = get_class($this);
        $stackTrace = $this->getPrevious()?->getTraceAsString() ?? 'No previous trace';
        $trace = $this->getTrace();
        $traceHasString = $this->getTraceAsString();
        $originClass = $trace[0]['class'] ?? 'UnknownClass';
        $originMethod = $trace[0]['function'] ?? 'UnknownMethod';

        return <<<LOG
Whoops! There was an error
Message: {$this->getMessage()}
Context Exception: $class
Thrown in: {$originClass}::{$originMethod}()
File: $file
Line: $line
Trace: {$traceHasString}

Caused by:
Message: $previousMessage
Exception: {$this->getPrevious()}
LOG;
    }
}
