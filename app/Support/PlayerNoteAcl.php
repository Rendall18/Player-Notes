<?php

namespace App\Support;

final class PlayerNoteAcl
{
    public const PERMISSION_VIEW = 'view player notes';
    public const PERMISSION_VIEW_AUDIT = 'view player note audit';
    public const PERMISSION_CREATE = 'create player notes';
    public const PERMISSION_VIEW_CONFIDENTIAL = 'view confidential player notes';
    public const PERMISSION_DELETE = 'delete player notes';

    public const ROLE_ADMIN = 'admin';
    public const ROLE_AGENT = 'agent';
    public const ROLE_AGENT_VIEWER = 'agent_viewer';
    public const ROLE_SUPERVISOR = 'supervisor';
    public const ROLE_PLAYER = 'player';

    /**
     * @return array<int, string>
     */
    public static function permissions(): array
    {
        return [
            self::PERMISSION_VIEW,
            self::PERMISSION_VIEW_AUDIT,
            self::PERMISSION_CREATE,
            self::PERMISSION_VIEW_CONFIDENTIAL,
            self::PERMISSION_DELETE,
        ];
    }

    /**
     * @return array<int, string>
     */
    public static function staffRoles(): array
    {
        return [
            self::ROLE_ADMIN,
            self::ROLE_AGENT,
            self::ROLE_AGENT_VIEWER,
            self::ROLE_SUPERVISOR,
        ];
    }
}
