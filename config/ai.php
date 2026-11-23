<?php

return [
    'api_key' => env('OPENROUTER_API_KEY') ?: env('AI_API_KEY'),
    'base_url' => env('AI_BASE_URL', 'https://openrouter.ai/api'),
    'model' => env('AI_MODEL', '~openai/gpt-latest'),
];
