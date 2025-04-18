<?php

class Router
{
    private $config;

    public function __construct(array $config)
    {
        $this->config = $config;
    }

    public function handle(array $data): void
    {
        $text = $data['message']['text'] ?? '';
        $command = strtolower(trim($text));

        switch ($command) {
            case '/getcountries':
                $handler = new GetCountriesCommand($this->config);
                break;
            case '/getuser':
                $handler = new GetUserCommand($this->config);
                break;
            default:
                $handler = new class implements CommandInterface {
                    public function execute(array $data): void
                    {
                        $chatId = $data['message']['chat']['id'];
                        file_get_contents("https://api.telegram.org/botYOUR_TELEGRAM_BOT_TOKEN/sendMessage?chat_id={$chatId}&text=Команда не распознана.");
                    }
                };
        }

        $handler->execute($data);
    }
}
