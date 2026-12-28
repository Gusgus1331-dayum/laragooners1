<?php

namespace Config;

use App\Models\UserModel;
use CodeIgniter\Shield\Config\Auth as ShieldAuth;

class Auth extends ShieldAuth
{
    public bool $allowMagicLinkLogins = false;

    public array $sessionConfig = [
        'field'              => 'user',
        'allowRemembering'   => true,
        'rememberCookieName' => 'ingat',
        'rememberLength'     => 7 * DAY,
    ];

    public string $hashAlgorithm = PASSWORD_BCRYPT;

    /**
     * Tabel akun bernama `akun` karena `users` sudah dipakai data lama.
     */
    public array $tables = [
        'users'             => 'akun',
        'identities'        => 'auth_identities',
        'logins'            => 'auth_logins',
        'token_logins'      => 'auth_token_logins',
        'remember_tokens'   => 'auth_remember_tokens',
        'groups_users'      => 'auth_groups_users',
        'permissions_users' => 'auth_permissions_users',
    ];

    public string $userProvider = UserModel::class;
}
