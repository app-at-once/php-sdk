<?php

namespace AppAtOnce\Modules;

use AppAtOnce\Exceptions\ValidationException;

/**
 * Authentication module for user management and authentication
 */
class AuthModule extends BaseModule
{
    protected function getBaseEndpoint(): string
    {
        return '/auth';
    }

    /**
     * Sign in with email and password
     */
    public function signIn(array $credentials): array
    {
        if (empty($credentials['email']) || empty($credentials['password'])) {
            throw new ValidationException('Email and password are required');
        }

        return $this->post('/signin', $credentials);
    }

    /**
     * Sign up new user
     */
    public function signUp(array $userData): array
    {
        if (empty($userData['email']) || empty($userData['password'])) {
            throw new ValidationException('Email and password are required');
        }

        return $this->post('/signup', $userData);
    }

    /**
     * Sign out user
     */
    public function signOut(): array
    {
        return $this->post('/signout');
    }

    /**
     * Get current user profile
     */
    public function getUser(): array
    {
        return $this->get('/user');
    }

    /**
     * Update user profile
     */
    public function updateUser(array $userData): array
    {
        return $this->patch('/user', $userData);
    }

    /**
     * Change password
     */
    public function changePassword(string $currentPassword, string $newPassword): array
    {
        if (empty($currentPassword) || empty($newPassword)) {
            throw new ValidationException('Current password and new password are required');
        }

        return $this->post('/change-password', [
            'current_password' => $currentPassword,
            'new_password' => $newPassword,
        ]);
    }

    /**
     * Reset password
     */
    public function resetPassword(string $email): array
    {
        if (empty($email)) {
            throw new ValidationException('Email is required');
        }

        return $this->post('/reset-password', ['email' => $email]);
    }

    /**
     * Confirm password reset
     */
    public function confirmResetPassword(string $token, string $newPassword): array
    {
        if (empty($token) || empty($newPassword)) {
            throw new ValidationException('Token and new password are required');
        }

        return $this->post('/reset-password/confirm', [
            'token' => $token,
            'password' => $newPassword,
        ]);
    }

    /**
     * Verify email address
     */
    public function verifyEmail(string $token): array
    {
        if (empty($token)) {
            throw new ValidationException('Verification token is required');
        }

        return $this->post('/verify-email', ['token' => $token]);
    }

    /**
     * Resend email verification
     */
    public function resendEmailVerification(): array
    {
        return $this->post('/resend-verification');
    }

    /**
     * Enable two-factor authentication
     */
    public function enableTwoFactor(): array
    {
        return $this->post('/2fa/enable');
    }

    /**
     * Disable two-factor authentication
     */
    public function disableTwoFactor(string $code): array
    {
        if (empty($code)) {
            throw new ValidationException('2FA code is required');
        }

        return $this->post('/2fa/disable', ['code' => $code]);
    }

    /**
     * Verify two-factor authentication code
     */
    public function verifyTwoFactor(string $code): array
    {
        if (empty($code)) {
            throw new ValidationException('2FA code is required');
        }

        return $this->post('/2fa/verify', ['code' => $code]);
    }

    /**
     * Get user sessions
     */
    public function getSessions(): array
    {
        return $this->get('/sessions');
    }

    /**
     * Revoke session
     */
    public function revokeSession(string $sessionId): array
    {
        if (empty($sessionId)) {
            throw new ValidationException('Session ID is required');
        }

        return $this->delete("/sessions/{$sessionId}");
    }

    /**
     * Revoke all sessions except current
     */
    public function revokeAllSessions(): array
    {
        return $this->post('/sessions/revoke-all');
    }

    // OAuth Authentication Methods

    /**
     * Get OAuth providers list
     */
    public function getOAuthProviders(): array
    {
        return $this->get('/oauth/providers');
    }

    /**
     * Get OAuth authorization URL
     */
    public function getOAuthUrl(string $provider, array $options = []): array
    {
        if (empty($provider)) {
            throw new ValidationException('OAuth provider is required');
        }

        return $this->post("/oauth/{$provider}/url", $options);
    }

    /**
     * Complete OAuth sign in with authorization code
     */
    public function oauthSignIn(string $provider, string $code, string $state = null): array
    {
        if (empty($provider) || empty($code)) {
            throw new ValidationException('Provider and authorization code are required');
        }

        $data = ['code' => $code];
        if ($state !== null) {
            $data['state'] = $state;
        }

        return $this->post("/oauth/{$provider}/callback", $data);
    }

    /**
     * Link OAuth account to existing user
     */
    public function linkOAuthAccount(string $provider, string $code, string $state = null): array
    {
        if (empty($provider) || empty($code)) {
            throw new ValidationException('Provider and authorization code are required');
        }

        $data = ['code' => $code];
        if ($state !== null) {
            $data['state'] = $state;
        }

        return $this->post("/oauth/{$provider}/link", $data);
    }

    /**
     * Unlink OAuth account
     */
    public function unlinkOAuthAccount(string $provider): array
    {
        if (empty($provider)) {
            throw new ValidationException('OAuth provider is required');
        }

        return $this->delete("/oauth/{$provider}/unlink");
    }

    /**
     * Get linked OAuth accounts
     */
    public function getLinkedAccounts(): array
    {
        return $this->get('/oauth/accounts');
    }

    // Magic Link Authentication

    /**
     * Send magic link for authentication
     */
    public function sendMagicLink(string $email, array $options = []): array
    {
        if (empty($email)) {
            throw new ValidationException('Email is required');
        }

        return $this->post('/magic-link/send', array_merge(['email' => $email], $options));
    }

    /**
     * Verify magic link token
     */
    public function verifyMagicLink(string $token): array
    {
        if (empty($token)) {
            throw new ValidationException('Magic link token is required');
        }

        return $this->post('/magic-link/verify', ['token' => $token]);
    }

    // Multi-Factor Authentication (MFA)

    /**
     * Get MFA setup information
     */
    public function getMfaSetup(): array
    {
        return $this->get('/mfa/setup');
    }

    /**
     * Enable MFA with TOTP
     */
    public function enableMfaTotp(string $code): array
    {
        if (empty($code)) {
            throw new ValidationException('TOTP code is required');
        }

        return $this->post('/mfa/totp/enable', ['code' => $code]);
    }

    /**
     * Disable MFA
     */
    public function disableMfa(string $code): array
    {
        if (empty($code)) {
            throw new ValidationException('MFA code is required');
        }

        return $this->post('/mfa/disable', ['code' => $code]);
    }

    /**
     * Verify MFA code during sign in
     */
    public function verifyMfa(string $code, string $mfaToken): array
    {
        if (empty($code) || empty($mfaToken)) {
            throw new ValidationException('MFA code and token are required');
        }

        return $this->post('/mfa/verify', [
            'code' => $code,
            'mfa_token' => $mfaToken,
        ]);
    }

    /**
     * Generate MFA backup codes
     */
    public function generateMfaBackupCodes(): array
    {
        return $this->post('/mfa/backup-codes/generate');
    }

    /**
     * Verify MFA backup code
     */
    public function verifyMfaBackupCode(string $code, string $mfaToken): array
    {
        if (empty($code) || empty($mfaToken)) {
            throw new ValidationException('Backup code and MFA token are required');
        }

        return $this->post('/mfa/backup-codes/verify', [
            'code' => $code,
            'mfa_token' => $mfaToken,
        ]);
    }

    // Tenant Management

    /**
     * Get current tenant information
     */
    public function getTenant(): array
    {
        return $this->get('/tenant');
    }

    /**
     * Create new tenant
     */
    public function createTenant(array $tenantData): array
    {
        if (empty($tenantData['name'])) {
            throw new ValidationException('Tenant name is required');
        }

        return $this->post('/tenant', $tenantData);
    }

    /**
     * Update tenant information
     */
    public function updateTenant(array $tenantData): array
    {
        return $this->patch('/tenant', $tenantData);
    }

    /**
     * Switch to different tenant
     */
    public function switchTenant(string $tenantId): array
    {
        if (empty($tenantId)) {
            throw new ValidationException('Tenant ID is required');
        }

        return $this->post('/tenant/switch', ['tenant_id' => $tenantId]);
    }

    /**
     * Get user's tenants
     */
    public function getUserTenants(): array
    {
        return $this->get('/tenant/list');
    }

    /**
     * Invite user to tenant
     */
    public function inviteUserToTenant(string $email, array $roles = []): array
    {
        if (empty($email)) {
            throw new ValidationException('Email is required');
        }

        return $this->post('/tenant/invite', [
            'email' => $email,
            'roles' => $roles,
        ]);
    }

    /**
     * Accept tenant invitation
     */
    public function acceptTenantInvitation(string $invitationToken): array
    {
        if (empty($invitationToken)) {
            throw new ValidationException('Invitation token is required');
        }

        return $this->post('/tenant/invite/accept', ['token' => $invitationToken]);
    }

    /**
     * Get tenant members
     */
    public function getTenantMembers(): array
    {
        return $this->get('/tenant/members');
    }

    /**
     * Remove user from tenant
     */
    public function removeUserFromTenant(string $userId): array
    {
        if (empty($userId)) {
            throw new ValidationException('User ID is required');
        }

        return $this->delete("/tenant/members/{$userId}");
    }

    /**
     * Update user roles in tenant
     */
    public function updateUserRoles(string $userId, array $roles): array
    {
        if (empty($userId)) {
            throw new ValidationException('User ID is required');
        }

        return $this->patch("/tenant/members/{$userId}/roles", ['roles' => $roles]);
    }

    // Additional Authentication Methods

    /**
     * Check if email is available
     */
    public function checkEmailAvailability(string $email): array
    {
        if (empty($email)) {
            throw new ValidationException('Email is required');
        }

        return $this->post('/check-email', ['email' => $email]);
    }

    /**
     * Check if username is available
     */
    public function checkUsernameAvailability(string $username): array
    {
        if (empty($username)) {
            throw new ValidationException('Username is required');
        }

        return $this->post('/check-username', ['username' => $username]);
    }

    /**
     * Get user permissions
     */
    public function getUserPermissions(): array
    {
        return $this->get('/user/permissions');
    }

    /**
     * Get user roles
     */
    public function getUserRoles(): array
    {
        return $this->get('/user/roles');
    }

    /**
     * Refresh authentication token
     */
    public function refreshToken(string $refreshToken): array
    {
        if (empty($refreshToken)) {
            throw new ValidationException('Refresh token is required');
        }

        return $this->post('/refresh-token', ['refresh_token' => $refreshToken]);
    }

    /**
     * Validate authentication token
     */
    public function validateToken(string $token): array
    {
        if (empty($token)) {
            throw new ValidationException('Token is required');
        }

        return $this->post('/validate-token', ['token' => $token]);
    }

    /**
     * Delete user account
     */
    public function deleteAccount(string $password): array
    {
        if (empty($password)) {
            throw new ValidationException('Password is required to delete account');
        }

        return $this->delete('/user', ['password' => $password]);
    }
}