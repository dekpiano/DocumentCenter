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
        $this->clientId     = $_ENV['GOOGLE_CLIENT_ID'] ?? 'YOUR_GOOGLE_CLIENT_ID';
        $this->clientSecret = $_ENV['GOOGLE_CLIENT_SECRET'] ?? 'YOUR_GOOGLE_CLIENT_SECRET';
        $this->redirectUri  = base_url('auth/google/callback'); // This will be the redirect URI for Google OAuth
        $this->authUrl      = base_url('auth/google'); // This will be the initial login button URL
    }
}
