<?php

namespace App\Features\Roles\Enums;

enum ModulesEnum: string
{
    // Main modules
    case Home = 'home';
    case Search = 'search';
    case Favorites = 'favorites';
    case Collections = 'collections';
    case DocumentViewer = 'document-viewer';
    case Settings = 'settings';

    // Settings submodules
    case SettingsOrganization = 'settings.organization';
    case SettingsCollections = 'settings.collections';
    case SettingsDocuments = 'settings.documents';
    case SettingsUsers = 'settings.users';
    case SettingsRequests = 'settings.requests';
    case SettingsRoles = 'settings.roles';
    case SettingsBulkUserImport = 'settings.bulk-user-import';
    case SettingsWatermarks = 'settings.watermarks';
    case SettingsDepartments = 'settings.departments';
    case SettingsDocTypes = 'settings.doc-types';

    public static function all(): array
    {
        return array_map(fn ($case) => $case->value, self::cases());
    }

    /**
     * Get all modules with their display names
     * 
     * @return array
     */
    public static function getAllWithDisplayNames(): array
    {
        $modules = [];

        foreach (self::cases() as $case) {
            // Replace dots with ' - ' and hyphens with spaces
            $displayName = str_replace('.', ' - ', $case->value);
            $displayName = str_replace('-', ' ', $displayName);

            // Capitalize each word
            $displayName = ucwords($displayName);

            $modules[] = [
                'name' => $case->value,
                'display_name' => $displayName,
            ];
        }

        return $modules;
    }

    /**
     * Get all main modules (not submodules)
     * 
     * @return array
     */
    public static function getMainModules(): array
    {
        $mainModules = [
            self::Home->value,
            self::Search->value,
            self::Favorites->value,
            self::Collections->value,
            self::DocumentViewer->value,
            self::Settings->value,
        ];

        return $mainModules;
    }

    /**
     * Get submodules for a given main module
     * 
     * @param string $mainModule
     * @return array
     */
    public static function getSubmodules(string $mainModule): array
    {
        return match ($mainModule) {
            self::Settings->value => [
                self::SettingsOrganization->value,
                self::SettingsCollections->value,
                self::SettingsDocuments->value,
                self::SettingsUsers->value,
                self::SettingsRequests->value,
                self::SettingsRoles->value,
                self::SettingsBulkUserImport->value,
                self::SettingsWatermarks->value,
                self::SettingsDepartments->value,
                self::SettingsDocTypes->value,
            ],
            default => [],
        };
    }

    /**
     * Check if a module is a submodule
     * 
     * @param string $module
     * @return bool
     */
    public static function isSubmodule(string $module): bool
    {
        return str_contains($module, '.');
    }

    /**
     * Get the main module for a submodule
     * 
     * @param string $submodule
     * @return string|null
     */
    public static function getMainModuleForSubmodule(string $submodule): ?string
    {
        if (!self::isSubmodule($submodule)) {
            return null;
        }

        $parts = explode('.', $submodule);
        return $parts[0];
    }
}
