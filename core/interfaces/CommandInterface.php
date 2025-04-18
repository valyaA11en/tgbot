<?php

interface CommandInterface
{
    public function execute(array $data): void;
}
