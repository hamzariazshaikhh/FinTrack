<?php

declare(strict_types=1);

namespace FinTrack\Support;

final class Validator
{
    /** @return array<string, string> */
    public static function validateRegistration(array $data): array
    {
        $errors = [];

        $name = trim((string) ($data['name'] ?? ''));
        if ($name === '') {
            $errors['name'] = 'Name is required.';
        } elseif (mb_strlen($name) > 120) {
            $errors['name'] = 'Name must be 120 characters or fewer.';
        }

        $email = trim((string) ($data['email'] ?? ''));
        if ($email === '') {
            $errors['email'] = 'Email is required.';
        } elseif (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            $errors['email'] = 'Email is not valid.';
        } elseif (mb_strlen($email) > 190) {
            $errors['email'] = 'Email is too long.';
        }

        $password = (string) ($data['password'] ?? '');
        if ($password === '') {
            $errors['password'] = 'Password is required.';
        } elseif (strlen($password) < 8) {
            $errors['password'] = 'Password must be at least 8 characters.';
        }

        return $errors;
    }

    /** @return array<string, string> */
    public static function validateLogin(array $data): array
    {
        $errors = [];

        $email = trim((string) ($data['email'] ?? ''));
        if ($email === '' || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            $errors['email'] = 'A valid email is required.';
        }

        if ((string) ($data['password'] ?? '') === '') {
            $errors['password'] = 'Password is required.';
        }

        return $errors;
    }

    /** @return array<string, string> */
    public static function validateProfile(string $name, string $email): array
    {
        $errors = [];

        if ($name === '') {
            $errors['name'] = 'Name is required.';
        } elseif (mb_strlen($name) > 120) {
            $errors['name'] = 'Name must be 120 characters or fewer.';
        }

        if ($email === '' || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            $errors['email'] = 'A valid email is required.';
        } elseif (mb_strlen($email) > 190) {
            $errors['email'] = 'Email is too long.';
        }

        return $errors;
    }

    /** @return array<string, string> */
    public static function validatePasswordChange(
        string $current,
        string $new,
        string $confirm,
        string $hash
    ): array {
        $errors = [];

        if ($current === '' || !password_verify($current, $hash)) {
            $errors['current_password'] = 'Current password is incorrect.';
        }

        if (strlen($new) < 8) {
            $errors['new_password'] = 'New password must be at least 8 characters.';
        }

        if ($new !== $confirm) {
            $errors['confirm_password'] = 'Passwords do not match.';
        }

        return $errors;
    }


        /** @return array<string, string> */
    public static function validateAccount(string $name, string $type): array
    {
        $errors = [];

        if ($name === '') {
            $errors['name'] = 'Account name is required.';
        } elseif (mb_strlen($name) > 120) {
            $errors['name'] = 'Account name must be 120 characters or fewer.';
        }

        if (!in_array($type, ['bank', 'credit', 'cash', 'e_wallet'], true)) {
            $errors['type'] = 'Invalid account type.';
        }

        return $errors;
    }

    /** @return array<string, string> */
    public static function validateCategory(string $name, string $type): array
    {
        $errors = [];

        if ($name === '') {
            $errors['name'] = 'Category name is required.';
        } elseif (mb_strlen($name) > 80) {
            $errors['name'] = 'Category name must be 80 characters or fewer.';
        }

        if (!in_array($type, ['income', 'expense'], true)) {
            $errors['type'] = 'Invalid category type.';
        }

        return $errors;
    }

    /** @return array<string, string> */
    public static function validateTransaction(
        int $accountId,
        string $type,
        string $amount,
        string $date
    ): array {
        $errors = [];

        if ($accountId <= 0) {
            $errors['account_id'] = 'Please select an account.';
        }

        if (!in_array($type, ['income', 'expense'], true)) {
            $errors['type'] = 'Invalid transaction type.';
        }

        if (
            $amount === ''
            || preg_match('/^\d+(\.\d{1,2})?$/', $amount) !== 1
            || (float) $amount <= 0.0
        ) {
            $errors['amount'] = 'Amount must be a number greater than zero (max 2 decimals).';
        }

        $parsed = \DateTime::createFromFormat('!Y-m-d', $date);
        if ($parsed === false || $parsed->format('Y-m-d') !== $date) {
            $errors['transaction_date'] = 'Invalid date.';
        }

        return $errors;
    }


        /** @return array<string, string> */
    public static function validateTransfer(
        int $fromAccountId,
        int $toAccountId,
        string $amount,
        string $date
    ): array {
        $errors = [];

        if ($fromAccountId <= 0) {
            $errors['from_account_id'] = 'Please select a source account.';
        }

        if ($toAccountId <= 0) {
            $errors['to_account_id'] = 'Please select a destination account.';
        }

        if (
            $amount === ''
            || preg_match('/^\d+(\.\d{1,2})?$/', $amount) !== 1
            || (float) $amount <= 0.0
        ) {
            $errors['amount'] = 'Amount must be a number greater than zero (max 2 decimals).';
        }

        $parsed = \DateTime::createFromFormat('!Y-m-d', $date);
        if ($parsed === false || $parsed->format('Y-m-d') !== $date) {
            $errors['transfer_date'] = 'Invalid date.';
        }

        return $errors;
    }

}
