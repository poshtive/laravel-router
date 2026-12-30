<?php

// Intentionally declares the wrong namespace: including this file twice is a fatal error.

namespace Tests\Fixtures\NonClass\Misplaced;

class MisplacedController
{
    public function index(): void {}
}
