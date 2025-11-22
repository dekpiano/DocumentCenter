<?php

namespace App\Libraries;

use App\Models\PersonnelModel;

class AuthRules
{
    /**
     * Checks if the provided username and password are valid.
     *
     * @param string $str The password string (unused directly as we get it from $data)
     * @param string $fields Comma-separated field names, e.g., 'username,password'
     * @param array $data All form data
     * @return bool
     */
    public function validateUser(string $str, string $fields, array $data): bool
    {
        // For security, always ensure that your database column 'pers_password' stores hashed passwords.
        // If not, this is a severe security vulnerability.
        // If passwords are hashed, replace `return $data['password'] === $user['pers_password'];`
        // with `return password_verify($data['password'], $user['pers_password']);`

        $model = new PersonnelModel();
        $user = $model->where('pers_username', $data['username'])
                      ->first();

        if (! $user) {
            return false; // User not found
        }

        // IMPORTANT: Assuming plaintext password for now based on context.
        // If passwords in your database are hashed (e.g., using password_hash()),
        // you MUST use `password_verify($data['password'], $user['pers_password'])`.
        // Direct comparison `===` is INSECURE for hashed passwords.
        if ($data['password'] === $user['pers_password']) {
            return true;
        }

        return false; // Password does not match
    }
}
