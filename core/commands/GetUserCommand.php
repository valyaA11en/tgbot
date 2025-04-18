<?php

class GetUserCommand implements CommandInterface
{
    private $config;
    private $apiUrl = 'http://api.leads.su/webmaster/account?token=';

    public function __construct(array $config)
    {
        $this->config = $config;
    }

    public function execute(array $data): void
    {
        $chatId = $data['message']['chat']['id'] ?? null;
        if (!$chatId) {
            return;
        }

        $token = $this->config['leads_api_token'];
        $url = $this->apiUrl . urlencode($token);

        $response = file_get_contents($url);
        $user = json_decode($response, true);

        if (!is_array($user) || !isset($user['id'], $user['name'])) {
            $this->sendMessage($chatId, 'Ошибка получения информации о пользователе.');
            return;
        }

        $message = "Пользователь:\nID: {$user['id']}\nИмя: {$user['name']}";
        $this->sendMessage($chatId, $message);
    }

    private function sendMessage($chatId, $text): void
    {
        $botToken = $this->config['telegram_bot_token'];
        $text = urlencode($text);
        file_get_contents("https://api.telegram.org/bot{$botToken}/sendMessage?chat_id={$chatId}&text={$text}");
    }
}
