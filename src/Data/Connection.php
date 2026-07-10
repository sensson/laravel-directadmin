<?php

namespace Sensson\DirectAdmin\Data;

use SensitiveParameter;
use Spatie\LaravelData\Data;

class Connection extends Data
{
    public function __construct(
        public string $server,
        public string $username,
        #[SensitiveParameter]
        public string $password,
    ) {
        //
    }
}
