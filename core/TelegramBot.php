<?php

class TelegramBot
{
    private $config;
    private $router;

    public function __construct(array $config)
    {
        $this->config = $config;
        $this->router = new Router($this->config);
    }

    public function handleRequest(array $data): void
    {
        if (isset($data['message']['text'])) {
            $this->router->handle($data);
        }
    }
}
