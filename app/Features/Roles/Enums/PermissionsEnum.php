<?php

namespace App\Features\Roles\Enums;

enum PermissionsEnum: string
{
    // Main module permissions

    // Home module permissions
    case HomeView = 'home.view';

    // Search module permissions
    case SearchView = 'search.view';
    case SearchPerform = 'search.perform';

    // Favorites module permissions
    case FavoritesView = 'favorites.view';
    case FavoritesAdd = 'favorites.add';
    case FavoritesRemove = 'favorites.remove';

    // Collections module permissions
    case CollectionsView = 'collections.view';

    // Document Viewer module permissions
    case DocumentViewerView = 'document-viewer.view';
    case DocumentViewerSearch = 'document-viewer.search';
    case DocumentViewerShare = 'document-viewer.share';
    case DocumentViewerDownload = 'document-viewer.download';

    // Settings module permissions
    case SettingsView = 'settings.view';

    // Settings - Organization submodule permissions
    case SettingsOrganizationView = 'settings.organization.view';
    case SettingsOrganizationCreate = 'settings.organization.create';
    case SettingsOrganizationEdit = 'settings.organization.edit';
    case SettingsOrganizationDelete = 'settings.organization.delete';

    // Settings - Collections submodule permissions
    case SettingsCollectionsView = 'settings.collections.view';
    case SettingsCollectionsCreate = 'settings.collections.create';
    case SettingsCollectionsEdit = 'settings.collections.edit';
    case SettingsCollectionsDelete = 'settings.collections.delete';
    case SettingsCollectionsAssignToOrganizations = 'settings.collections.assign-to-organizations';
    case SettingsCollectionsRemoveFromOrganization = 'settings.collections.remove-from-organization';
    case SettingsCollectionsAssignToOrganizationRoles = 'settings.collections.assign-to-organization-roles';
    case SettingsCollectionsRemoveFromOrganizationRole = 'settings.collections.remove-from-organization-role';

    // Settings - Documents submodule permissions
    case SettingsDocumentsView = 'settings.documents.view';
    case SettingsDocumentsCreate = 'settings.documents.create';
    case SettingsDocumentsEdit = 'settings.documents.edit';
    case SettingsDocumentsDelete = 'settings.documents.delete';

    // Settings - Users submodule permissions
    case SettingsUsersView = 'settings.users.view';
    case SettingsUsersCreate = 'settings.users.create';
    case SettingsUsersEdit = 'settings.users.edit';
    case SettingsUsersDelete = 'settings.users.delete';
    case SettingsUsersBulkImport = 'settings.users.bulk-import';

    // Settings - Requests submodule permissions
    case SettingsRequestsView = 'settings.requests.view';
    case SettingsRequestsApprove = 'settings.requests.approve';
    case SettingsRequestsReject = 'settings.requests.reject';

    // Settings - Roles submodule permissions
    case SettingsRolesView = 'settings.roles.view';
    case SettingsRolesCreate = 'settings.roles.create';
    case SettingsRolesEdit = 'settings.roles.edit';
    case SettingsRolesDelete = 'settings.roles.delete';

    // Settings - Bulk User Import submodule permissions
    case SettingsBulkUserImportView = 'settings.bulk-user-import.view';
    case SettingsBulkUserImportUpload = 'settings.bulk-user-import.upload';

    // Settings - Watermarks submodule permissions
    case SettingsWatermarksView = 'settings.watermarks.view';
    case SettingsWatermarksCreate = 'settings.watermarks.create';
    case SettingsWatermarksEdit = 'settings.watermarks.edit';
    case SettingsWatermarksDelete = 'settings.watermarks.delete';

    // Settings - Departments submodule permissions
    case SettingsDepartmentsView = 'settings.departments.view';
    case SettingsDepartmentsCreate = 'settings.departments.create';
    case SettingsDepartmentsEdit = 'settings.departments.edit';
    case SettingsDepartmentsDelete = 'settings.departments.delete';

    // Settings - Doc Types submodule permissions
    case SettingsDocTypesView = 'settings.doc-types.view';
    case SettingsDocTypesCreate = 'settings.doc-types.create';
    case SettingsDocTypesEdit = 'settings.doc-types.edit';
    case SettingsDocTypesDelete = 'settings.doc-types.delete';

    public static function all(): array
    {
        return array_map(fn ($case) => $case->value, self::cases());
    }

    public static function getByModule(string $module): array
    {
        // For main modules
        if (!ModulesEnum::isSubmodule($module)) {
            return match ($module) {
                ModulesEnum::Home->value => [
                    self::HomeView->value,
                ],
                ModulesEnum::Search->value => [
                    self::SearchView->value,
                    self::SearchPerform->value,
                ],
                ModulesEnum::Favorites->value => [
                    self::FavoritesView->value,
                    self::FavoritesAdd->value,
                    self::FavoritesRemove->value,
                ],
                ModulesEnum::Collections->value => [
                    self::CollectionsView->value,
                ],
                ModulesEnum::DocumentViewer->value => [
                    self::DocumentViewerView->value,
                    self::DocumentViewerSearch->value,
                    self::DocumentViewerShare->value,
                    self::DocumentViewerDownload->value,
                ],
                ModulesEnum::Settings->value => [
                    self::SettingsView->value,
                ],
                default => [],
            };
        }

        // For submodules
        return match ($module) {
            // Settings submodules
            ModulesEnum::SettingsOrganization->value => [
                self::SettingsOrganizationView->value,
                self::SettingsOrganizationCreate->value,
                self::SettingsOrganizationEdit->value,
                self::SettingsOrganizationDelete->value,
            ],
            ModulesEnum::SettingsCollections->value => [
                self::SettingsCollectionsView->value,
                self::SettingsCollectionsCreate->value,
                self::SettingsCollectionsEdit->value,
                self::SettingsCollectionsDelete->value,
                self::SettingsCollectionsAssignToOrganizations->value,
                self::SettingsCollectionsRemoveFromOrganization->value,
                self::SettingsCollectionsAssignToOrganizationRoles->value,
                self::SettingsCollectionsRemoveFromOrganizationRole->value,
            ],
            ModulesEnum::SettingsDocuments->value => [
                self::SettingsDocumentsView->value,
                self::SettingsDocumentsCreate->value,
                self::SettingsDocumentsEdit->value,
                self::SettingsDocumentsDelete->value,
            ],
            ModulesEnum::SettingsUsers->value => [
                self::SettingsUsersView->value,
                self::SettingsUsersCreate->value,
                self::SettingsUsersEdit->value,
                self::SettingsUsersDelete->value,
                self::SettingsUsersBulkImport->value,
            ],
            ModulesEnum::SettingsRequests->value => [
                self::SettingsRequestsView->value,
                self::SettingsRequestsApprove->value,
                self::SettingsRequestsReject->value,
            ],
            ModulesEnum::SettingsRoles->value => [
                self::SettingsRolesView->value,
                self::SettingsRolesCreate->value,
                self::SettingsRolesEdit->value,
                self::SettingsRolesDelete->value,
            ],
            ModulesEnum::SettingsBulkUserImport->value => [
                self::SettingsBulkUserImportView->value,
                self::SettingsBulkUserImportUpload->value,
            ],
            ModulesEnum::SettingsWatermarks->value => [
                self::SettingsWatermarksView->value,
                self::SettingsWatermarksCreate->value,
                self::SettingsWatermarksEdit->value,
                self::SettingsWatermarksDelete->value,
            ],
            ModulesEnum::SettingsDepartments->value => [
                self::SettingsDepartmentsView->value,
                self::SettingsDepartmentsCreate->value,
                self::SettingsDepartmentsEdit->value,
                self::SettingsDepartmentsDelete->value,
            ],
            ModulesEnum::SettingsDocTypes->value => [
                self::SettingsDocTypesView->value,
                self::SettingsDocTypesCreate->value,
                self::SettingsDocTypesEdit->value,
                self::SettingsDocTypesDelete->value,
            ],
            default => [],
        };
    }

    /**
     * Get all permissions for a module including its submodules
     * 
     * @param string $mainModule
     * @return array
     */
    public static function getAllForModuleWithSubmodules(string $mainModule): array
    {
        if (ModulesEnum::isSubmodule($mainModule)) {
            return self::getByModule($mainModule);
        }

        $permissions = self::getByModule($mainModule);

        // Add permissions from submodules
        foreach (ModulesEnum::getSubmodules($mainModule) as $submodule) {
            $permissions = array_merge($permissions, self::getByModule($submodule));
        }

        return $permissions;
    }
}
