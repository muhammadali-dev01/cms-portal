<?php

namespace App\Support;

use App\Models\Setting;
use Illuminate\Support\Facades\Schema;
use Throwable;

class Installation
{
    public static function complete(): bool
    {
        try {
            if (! Schema::hasTable('settings')) {
                return false;
            }

            if (! self::isTruthy(config('installer.installed'))) {
                return false;
            }

            if (! self::hasInstallationMarker()) {
                return false;
            }

            return self::requiredTablesExist();
        } catch (Throwable) {
            return false;
        }
    }

    private static function hasInstallationMarker(): bool
    {
        return filled(Setting::getValue('installed_at'))
            || filled(Setting::getValue('installed_version'));
    }

    private static function requiredTablesExist(): bool
    {
        $requiredTables = (array) config('installer.database.required_tables', []);

        foreach ($requiredTables as $table) {
            if (! Schema::hasTable($table)) {
                return false;
            }
        }

        return true;
    }

    private static function isTruthy(mixed $value): bool
    {
        return filter_var($value, FILTER_VALIDATE_BOOL, FILTER_NULL_ON_FAILURE) === true;
    }
}
