<?php

require __DIR__ . '/vendor/autoload.php';
use App\Neuron\MyChatBot;
use NeuronAI\RAG\DataLoader\FileDataLoader;

MyChatBot::make()->addDocuments(
    // Use the file data loader component to load a text file into the vector store
    FileDataLoader::for(__DIR__ . '/my-article.md')->getDocuments()
);
