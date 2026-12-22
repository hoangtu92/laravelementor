<?php

namespace LaravElementor\Support;

use RuntimeException;

/** Where WordPress would end the process. The controller turns it into a response. */
class Halt extends RuntimeException
{
    public function __construct(public readonly string $body = '', public readonly int $status = 200)
    {
        parent::__construct('WordPress request ended.');
    }
}
