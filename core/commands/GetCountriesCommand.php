<?php

class GetCountriesCommand implements CommandInterface
{
    private $config;
    private $apiUrl = 'http://api.leads.su/webmaster/geo/getCountries?token=';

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
        $countries = json_decode($response, true);

        if (!is_array($countries)) {
            $this->sendMessage($chatId, 'Ошибка получения данных о странах.');
            return;
        }

        usort($countries, function ($a, $b) {
            return strcmp($b['name'], $a['name']);
        });

        $top10 = array_slice($countries, 0, 10);
        $list = array_map(fn($country) => $country['name'], $top10);

        $message = "Топ 10 стран (в обратном алфавитном порядке):\n\n" . implode("\n", $list);
        $this->sendMessage($chatId, $message);
    }

    private function sendMessage($chatId, $text): void
    {
        $botToken = $this->config['telegram_bot_token'];
        $text = urlencode($text);
        file_get_contents("https://api.telegram.org/bot{$botToken}/sendMessage?chat_id={$chatId}&text={$text}");
    }
}
