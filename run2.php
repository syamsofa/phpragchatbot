<?php

require __DIR__ . '/vendor/autoload.php';
use App\Neuron\MyChatBot;
use NeuronAI\Chat\Messages\UserMessage;

$response = MyChatBot::make()->chat(
    new UserMessage('Jumlah penduduk laki-laki tahun 2024 untuk kelompok umur 0-4 ?')
);

echo $response->getContent();

// Sure, Inspector AI Bug Fix is an agentic monitoring tool 
// that provides bug fix proposals in real-time as an error occurs 
// in your application.