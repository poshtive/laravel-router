<?php

namespace Tests\Fixtures\NonClass\Controllers;

use Tests\Fixtures\NonClass\Controllers\Concerns\HasMembers;
use Tests\Fixtures\NonClass\Controllers\Concerns\ListsMembers;

class MemberController implements ListsMembers
{
    use HasMembers;

    public function index(): void {}
}
