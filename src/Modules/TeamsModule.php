<?php

namespace AppAtOnce\Modules;

class TeamsModule extends BaseModule
{
    protected function getBaseEndpoint(): string
    {
        return '/teams';
    }

    public function create(array $teamData): array
    {
        return $this->post('/', $teamData);
    }

    public function list(): array
    {
        return $this->get('/');
    }

    public function get(string $teamId): array
    {
        return $this->get("/{$teamId}");
    }

    public function addMember(string $teamId, string $userId, string $role = 'member'): array
    {
        return $this->post("/{$teamId}/members", ['user_id' => $userId, 'role' => $role]);
    }

    public function removeMember(string $teamId, string $userId): array
    {
        return $this->delete("/{$teamId}/members/{$userId}");
    }

    public function updateMemberRole(string $teamId, string $userId, string $role): array
    {
        return $this->patch("/{$teamId}/members/{$userId}", ['role' => $role]);
    }
}
