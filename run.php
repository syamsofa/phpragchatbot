<?php

require __DIR__ . '/vendor/autoload.php';
use App\Neuron\MyAgent;
use NeuronAI\Chat\Messages\UserMessage;

// require 'MyAgent.php';
$response = MyAgent::make()->chat(
    new UserMessage("describe to me the gdp of Indonesia in 2024 by official statistics?")
);
    
echo $response->getContent();