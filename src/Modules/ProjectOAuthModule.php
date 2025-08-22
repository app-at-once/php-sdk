<?php

namespace AppAtOnce\Modules;

use AppAtOnce\Exceptions\ValidationException;

/**
 * Project OAuth module for handling end-user authentication in projects
 * This is for multi-tenant OAuth where each project can have its own OAuth providers
 */
class ProjectOAuthModule extends BaseModule
{
    protected function getBaseEndpoint(): string
    {
        return '/projects';
    }

    /**
     * Initiate OAuth flow for end-users of a project
     */
    public function initiateProjectOAuth(string $projectId, string $provider, array $options = []): array
    {
        if (empty($projectId) || empty($provider)) {
            throw new ValidationException('Project ID and provider are required');
        }

        $data = [
            'redirectUri' => $options['redirectUri'] ?? null,
            'scope' => $options['scope'] ?? null,
            'state' => $options['state'] ?? null,
            'prompt' => $options['prompt'] ?? null,
            'loginHint' => $options['loginHint'] ?? null,
            'pkce' => $options['pkce'] ?? false,
        ];

        $response = $this->post("/{$projectId}/oauth/{$provider}/initiate", array_filter($data));

        return [
            'url' => $response['url'] ?? '',
            'state' => $response['state'] ?? '',
            'provider' => $provider,
            'projectId' => $projectId,
            'codeVerifier' => $response['codeVerifier'] ?? null,
        ];
    }

    /**
     * Handle OAuth callback for project end-users
     */
    public function handleProjectOAuthCallback(string $projectId, string $provider, array $params): array
    {
        if (empty($projectId) || empty($provider)) {
            throw new ValidationException('Project ID and provider are required');
        }

        if (empty($params['code'])) {
            throw new ValidationException('Authorization code is required');
        }

        return $this->post("/{$projectId}/oauth/{$provider}/callback", $params);
    }

    /**
     * Exchange authorization code for tokens
     */
    public function exchangeProjectOAuthToken(string $projectId, string $code, string $state, array $options = []): array
    {
        if (empty($projectId) || empty($code) || empty($state)) {
            throw new ValidationException('Project ID, code, and state are required');
        }

        $data = [
            'code' => $code,
            'state' => $state,
            'codeVerifier' => $options['codeVerifier'] ?? null,
            'redirectUri' => $options['redirectUri'] ?? null,
        ];

        return $this->post("/{$projectId}/oauth/token", array_filter($data));
    }

    /**
     * Get OAuth providers configured for a project
     */
    public function getProjectOAuthProviders(string $projectId): array
    {
        if (empty($projectId)) {
            throw new ValidationException('Project ID is required');
        }

        $response = $this->get("/{$projectId}/oauth/providers");
        return $response['providers'] ?? [];
    }

    /**
     * Configure OAuth provider for a project (used by project owners)
     */
    public function configureProjectOAuthProvider(string $projectId, string $provider, array $config): array
    {
        if (empty($projectId) || empty($provider)) {
            throw new ValidationException('Project ID and provider are required');
        }

        if (empty($config['clientId']) || empty($config['clientSecret'])) {
            throw new ValidationException('Client ID and client secret are required');
        }

        return $this->post("/{$projectId}/oauth/{$provider}/configure", $config);
    }

    /**
     * Update OAuth provider configuration
     */
    public function updateProjectOAuthProvider(string $projectId, string $provider, array $config): array
    {
        if (empty($projectId) || empty($provider)) {
            throw new ValidationException('Project ID and provider are required');
        }

        return $this->patch("/{$projectId}/oauth/{$provider}/configure", $config);
    }

    /**
     * Delete OAuth provider configuration
     */
    public function deleteProjectOAuthProvider(string $projectId, string $provider): array
    {
        if (empty($projectId) || empty($provider)) {
            throw new ValidationException('Project ID and provider are required');
        }

        return $this->delete("/{$projectId}/oauth/{$provider}/configure");
    }

    /**
     * Test OAuth provider configuration
     */
    public function testProjectOAuthProvider(string $projectId, string $provider): array
    {
        if (empty($projectId) || empty($provider)) {
            throw new ValidationException('Project ID and provider are required');
        }

        return $this->post("/{$projectId}/oauth/{$provider}/test");
    }

    /**
     * Get OAuth user info
     */
    public function getProjectOAuthUserInfo(string $projectId, string $sessionToken): array
    {
        if (empty($projectId) || empty($sessionToken)) {
            throw new ValidationException('Project ID and session token are required');
        }

        return $this->get("/{$projectId}/oauth/user", ['token' => $sessionToken]);
    }

    /**
     * Refresh OAuth token
     */
    public function refreshProjectOAuthToken(string $projectId, string $refreshToken, array $options = []): array
    {
        if (empty($projectId) || empty($refreshToken)) {
            throw new ValidationException('Project ID and refresh token are required');
        }

        $data = array_merge(['refreshToken' => $refreshToken], $options);
        return $this->post("/{$projectId}/oauth/refresh", $data);
    }

    /**
     * Revoke OAuth token
     */
    public function revokeProjectOAuthToken(string $projectId, string $token): array
    {
        if (empty($projectId) || empty($token)) {
            throw new ValidationException('Project ID and token are required');
        }

        return $this->post("/{$projectId}/oauth/revoke", ['token' => $token]);
    }

    /**
     * Get project user sessions
     */
    public function getProjectUserSessions(string $projectId, array $filters = []): array
    {
        if (empty($projectId)) {
            throw new ValidationException('Project ID is required');
        }

        return $this->get("/{$projectId}/oauth/sessions", $filters);
    }

    /**
     * Get single project user session
     */
    public function getProjectUserSession(string $projectId, string $sessionId): array
    {
        if (empty($projectId) || empty($sessionId)) {
            throw new ValidationException('Project ID and session ID are required');
        }

        return $this->get("/{$projectId}/oauth/sessions/{$sessionId}");
    }

    /**
     * Invalidate project user session
     */
    public function invalidateProjectUserSession(string $projectId, string $sessionId): array
    {
        if (empty($projectId) || empty($sessionId)) {
            throw new ValidationException('Project ID and session ID are required');
        }

        return $this->delete("/{$projectId}/oauth/sessions/{$sessionId}");
    }

    /**
     * Get OAuth provider status
     */
    public function getProjectOAuthProviderStatus(string $projectId, string $provider): array
    {
        if (empty($projectId) || empty($provider)) {
            throw new ValidationException('Project ID and provider are required');
        }

        return $this->get("/{$projectId}/oauth/{$provider}/status");
    }

    /**
     * Enable OAuth provider
     */
    public function enableProjectOAuthProvider(string $projectId, string $provider): array
    {
        if (empty($projectId) || empty($provider)) {
            throw new ValidationException('Project ID and provider are required');
        }

        return $this->post("/{$projectId}/oauth/{$provider}/enable");
    }

    /**
     * Disable OAuth provider
     */
    public function disableProjectOAuthProvider(string $projectId, string $provider): array
    {
        if (empty($projectId) || empty($provider)) {
            throw new ValidationException('Project ID and provider are required');
        }

        return $this->post("/{$projectId}/oauth/{$provider}/disable");
    }

    /**
     * Get OAuth provider templates
     */
    public function getOAuthProviderTemplates(): array
    {
        return $this->get("/oauth/templates");
    }

    /**
     * Get OAuth provider template
     */
    public function getOAuthProviderTemplate(string $provider): array
    {
        if (empty($provider)) {
            throw new ValidationException('Provider is required');
        }

        return $this->get("/oauth/templates/{$provider}");
    }

    /**
     * Get project OAuth analytics
     */
    public function getProjectOAuthAnalytics(string $projectId, array $options = []): array
    {
        if (empty($projectId)) {
            throw new ValidationException('Project ID is required');
        }

        return $this->get("/{$projectId}/oauth/analytics", $options);
    }

    /**
     * Get OAuth error details
     */
    public function getProjectOAuthError(string $projectId, string $errorId): array
    {
        if (empty($projectId) || empty($errorId)) {
            throw new ValidationException('Project ID and error ID are required');
        }

        return $this->get("/{$projectId}/oauth/errors/{$errorId}");
    }

    /**
     * Bulk configure OAuth providers
     */
    public function bulkConfigureProjectOAuthProviders(string $projectId, array $providers): array
    {
        if (empty($projectId)) {
            throw new ValidationException('Project ID is required');
        }

        if (empty($providers)) {
            throw new ValidationException('At least one provider configuration is required');
        }

        return $this->post("/{$projectId}/oauth/bulk-configure", ['providers' => $providers]);
    }

    /**
     * Export OAuth configuration
     */
    public function exportProjectOAuthConfig(string $projectId): array
    {
        if (empty($projectId)) {
            throw new ValidationException('Project ID is required');
        }

        return $this->get("/{$projectId}/oauth/export");
    }

    /**
     * Import OAuth configuration
     */
    public function importProjectOAuthConfig(string $projectId, array $config): array
    {
        if (empty($projectId)) {
            throw new ValidationException('Project ID is required');
        }

        if (empty($config)) {
            throw new ValidationException('Configuration is required');
        }

        return $this->post("/{$projectId}/oauth/import", $config);
    }

    /**
     * Validate OAuth configuration
     */
    public function validateProjectOAuthConfig(string $projectId, string $provider, array $config): array
    {
        if (empty($projectId) || empty($provider)) {
            throw new ValidationException('Project ID and provider are required');
        }

        if (empty($config)) {
            throw new ValidationException('Configuration is required');
        }

        return $this->post("/{$projectId}/oauth/{$provider}/validate", $config);
    }

    /**
     * Get OAuth connection logs
     */
    public function getProjectOAuthLogs(string $projectId, array $filters = []): array
    {
        if (empty($projectId)) {
            throw new ValidationException('Project ID is required');
        }

        return $this->get("/{$projectId}/oauth/logs", $filters);
    }

    /**
     * Clear OAuth cache
     */
    public function clearProjectOAuthCache(string $projectId, string $provider = null): array
    {
        if (empty($projectId)) {
            throw new ValidationException('Project ID is required');
        }

        $endpoint = $provider ? "/{$projectId}/oauth/{$provider}/cache" : "/{$projectId}/oauth/cache";
        return $this->delete($endpoint);
    }
}