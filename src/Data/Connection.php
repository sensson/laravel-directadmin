<?php

namespace Sensson\DirectAdmin\Data;

use Spatie\LaravelData\Data;

class Connection extends Data
{
    public function __construct(
        public string $server,
        public string $username,
        public string $password,
    ) {
        //
    }
}
