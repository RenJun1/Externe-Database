<?php
class ApiService
{
    private string $baseurl = 'https://www.cheapshark.com/api/1.0/';

    public function getData(string $endpoint): array
    { 
    $url = $this->baseurl . $endpoint;
    $context = stream_context_create([
    'http' => ['header' => "User-Agent: GameApiLes/1.0\r\n"]
    ]);
    $json = file_get_contents($url, false, $context); 
    return json_decode($json, true) ?? [];
    }
}
