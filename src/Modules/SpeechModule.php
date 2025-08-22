<?php

namespace AppAtOnce\Modules;

class SpeechModule extends BaseModule
{
    protected function getBaseEndpoint(): string
    {
        return '/speech';
    }

    public function textToSpeech(string $text, array $options = []): array
    {
        return $this->post('/tts', ['text' => $text, 'options' => $options]);
    }

    public function speechToText(string $audioId): array
    {
        return $this->post('/stt', ['audio_id' => $audioId]);
    }
}
