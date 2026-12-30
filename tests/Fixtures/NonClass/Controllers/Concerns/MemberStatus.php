<?php

namespace Tests\Fixtures\NonClass\Controllers\Concerns;

enum MemberStatus: string
{
    case Active = 'active';

    public function label(): string
    {
        return $this->value;
    }
}
