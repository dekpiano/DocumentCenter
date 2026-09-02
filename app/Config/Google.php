<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Google extends BaseConfig
{
    public string $clientId;
    public string $clientSecret;
    public string $redirectUri;
    public string $authUrl;

    public function __construct()
    {
        parent::__construct();

        // Load credentials from .env
        $this->clientId     = env('GOOGLE_CLIENT_ID', '112583025699-4qiv5d413kebk4s53cc1450fopts7n3m.apps.googleusercontent.com');
        $this->clientSecret = env('GOOGLE_CLIENT_SECRET', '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');
        $this->redirectUri  = base_url('auth/google/callback'); // This will be the redirect URI for Google OAuth
        $this->authUrl      = base_url('auth/google'); // This will be the initial login button URL
    }
}
