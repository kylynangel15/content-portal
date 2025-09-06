<?php

namespace App\Providers;

use App\Features\AccessRequests\Services\Interfaces\AccessRequestServiceInterface;
use App\Features\AccessRequests\Services\AccessRequestService;
use App\Features\Collections\Models\Collection;
use App\Features\Collections\Policies\CollectionPolicy;
use App\Features\Auth\Services\ForgotPasswordService;
use App\Features\Auth\Services\Interfaces\ForgotPasswordServiceInterface;
use App\Features\Collections\Services\CollectionCoverService;
use App\Features\Collections\Services\CollectionOrganizationService;
use App\Features\Collections\Services\CollectionPublicationService;
use App\Features\Collections\Services\CollectionRoleService;
use App\Features\Collections\Services\CollectionService;
use App\Features\Collections\Services\Interfaces\CollectionCoverServiceInterface;
use App\Features\Collections\Services\Interfaces\CollectionOrganizationServiceInterface;
use App\Features\Collections\Services\Interfaces\CollectionPublicationServiceInterface;
use App\Features\Collections\Services\Interfaces\CollectionRoleServiceInterface;
use App\Features\Collections\Services\Interfaces\CollectionServiceInterface;
use App\Features\Departments\Models\Department;
use App\Features\Departments\Policies\DepartmentPolicy;
use App\Features\Users\Services\Interfaces\UserServiceInterface;
use App\Features\Users\Services\UserService;
use App\Features\Departments\Services\DepartmentService;
use App\Features\Departments\Services\Interfaces\DepartmentServiceInterface;
use App\Features\DocTypes\Services\DocTypeService;
use App\Features\DocTypes\Services\Interfaces\DocTypeServiceInterface;
use App\Features\Favorites\Services\FavoriteService;
use App\Features\Favorites\Services\Interfaces\FavoriteServiceInterface;
use App\Features\Feedbacks\Services\FeedbackService;
use App\Features\Feedbacks\Services\Interfaces\FeedbackServiceInterface;
use App\Features\Notifications\Services\Interfaces\NotificationServiceInterface;
use App\Features\Notifications\Services\NotificationService;
use App\Features\Organizations\Models\Organization;
use App\Features\Organizations\Policies\OrganizationPolicy;
use App\Features\Organizations\Services\Interfaces\OrganizationRoleServiceInterface;
use App\Features\Organizations\Services\Interfaces\OrganizationServiceInterface;
use App\Features\Organizations\Services\OrganizationRoleService;
use App\Features\Organizations\Services\OrganizationService;
use App\Features\Publications\Models\Publication;
use App\Features\Publications\Services\AssociatePublicationService;
use App\Features\Packages\Services\Interfaces\PackageServiceInterface;
use App\Features\Packages\Services\PackageService;
use App\Features\Publications\Events\PublicationCreatedEvent;
use App\Features\Publications\Events\PublicationUpdatedEvent;
use App\Features\Publications\Listeners\HandlePublicationStatusAfterParsing;
use App\Features\Publications\Listeners\NotifyUserOfParsingStatusListener ;
use App\Features\Publications\Listeners\SendPublicationCreatedNotificationListener;
use App\Features\Publications\Listeners\SendPublicationUpdatedNotificationListener;
use App\Features\Publications\Policies\PublicationPolicy;
use App\Features\Publications\Services\FileUploadService;
use App\Features\Publications\Services\Interfaces\AssociatePublicationServiceInterface;
use App\Features\Publications\Services\Interfaces\FileUploadServiceInterface;
use App\Features\Publications\Services\Interfaces\PublicationRenditionPageServiceInterface;
use App\Features\Publications\Services\Interfaces\PublicationSearchServiceInterface;
use App\Features\Publications\Services\Interfaces\PublicationServiceInterface;
use App\Features\Publications\Services\PublicationRenditionPageService;
use App\Features\Publications\Services\PublicationSearchService;
use App\Features\Publications\Services\PublicationService;
use App\Features\Renditions\Models\Rendition;
use App\Features\Renditions\Models\RenditionPage;
use App\Features\Renditions\Policies\RenditionPagePolicy;
use App\Features\Renditions\Policies\RenditionPolicy;
use App\Features\Renditions\Services\Interfaces\RenditionPageServiceInterface;
use App\Features\Renditions\Services\Interfaces\RenditionServiceInterface;
use App\Features\Renditions\Services\RenditionPageService;
use App\Features\Renditions\Services\RenditionService;
use App\Features\Roles\Enums\RolesEnum;
use App\Features\Roles\Models\Permission;
use App\Features\Roles\Models\Role;
use App\Features\Roles\Policies\PermissionPolicy;
use App\Features\Roles\Policies\RolePolicy;
use App\Features\Roles\Services\Interfaces\PermissionServiceInterface;
use App\Features\Roles\Services\Interfaces\RoleServiceInterface;
use App\Features\Roles\Services\Interfaces\ModulePermissionServiceInterface;
use App\Features\Roles\Services\Interfaces\RoleUserServiceInterface;
use App\Features\Roles\Services\ModulePermissionService;
use App\Features\Roles\Services\PermissionService;
use App\Features\Roles\Services\RoleService;
use App\Features\Roles\Services\RoleUserService;
use App\Features\Supersedes\Services\Interfaces\SupersedeServiceInterface;
use App\Features\Supersedes\Services\SupersedeService;
use App\Features\Tocs\Services\Interfaces\TocServiceInterface;
use App\Features\Tocs\Services\TocService;
use App\Features\Users\Models\User;
use App\Features\Users\Policies\UserPolicy;
use App\Features\Users\Services\BulkImportService;
use App\Features\Users\Services\Interfaces\BulkImportServiceInterface;
use App\Features\Users\Services\Interfaces\InviteServiceInterface;
use App\Features\Users\Services\Interfaces\ProfileServiceInterface;
use App\Features\Users\Services\InviteService;
use App\Features\Users\Services\ProfileService;
use App\Features\Versions\Services\Interfaces\VersionServiceInterface;
use App\Features\Versions\Services\VersionService;
use App\Features\Watermarks\Services\Interfaces\WatermarkPublicationServiceInterface;
use App\Features\Watermarks\Services\Interfaces\WatermarkServiceInterface;
use App\Features\Watermarks\Services\WatermarkPublicationService;
use App\Features\Watermarks\Services\WatermarkService;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Shakewellagency\ContentPortalPdfParser\Events\ParsingFailedEvent;
use Shakewellagency\ContentPortalPdfParser\Events\ParsingFinishedEvent;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->register(\App\Features\ParserEssentials\Providers\ParserEssentialsServiceProvider::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->bindServiceInterfaces();

        $this->registerModelPolicies();

        $this->registerEventListeners();

        $this->handleIntelsatAdminRole();
    }

    private function bindServiceInterfaces(): void
    {
        $this->app->bind(AccessRequestServiceInterface::class, AccessRequestService::class);
        $this->app->bind(UserServiceInterface::class, UserService::class);
        $this->app->bind(DepartmentServiceInterface::class, DepartmentService::class);
        $this->app->bind(InviteServiceInterface::class, InviteService::class);
        $this->app->bind(WatermarkServiceInterface::class, WatermarkService::class);
        $this->app->bind(CollectionServiceInterface::class, CollectionService::class);
        $this->app->bind(PublicationServiceInterface::class, PublicationService::class);
        $this->app->bind(DocTypeServiceInterface::class, DocTypeService::class);
        $this->app->bind(AssociatePublicationServiceInterface::class, AssociatePublicationService::class);
        $this->app->bind(CollectionPublicationServiceInterface::class, CollectionPublicationService::class);
        $this->app->bind(WatermarkPublicationServiceInterface::class, WatermarkPublicationService::class);
        $this->app->bind(PackageServiceInterface::class, PackageService::class);
        $this->app->bind(FavoriteServiceInterface::class, FavoriteService::class);
        $this->app->bind(CollectionCoverServiceInterface::class, CollectionCoverService::class);
        $this->app->bind(VersionServiceInterface::class, VersionService::class);
        $this->app->bind(RenditionServiceInterface::class, RenditionService::class);
        $this->app->bind(RenditionPageServiceInterface::class, RenditionPageService::class);
        $this->app->bind(ForgotPasswordServiceInterface::class, ForgotPasswordService::class);
        $this->app->bind(FileUploadServiceInterface::class, FileUploadService::class);
        $this->app->bind(PublicationRenditionPageServiceInterface::class, PublicationRenditionPageService::class);
        $this->app->bind(RoleServiceInterface::class, RoleService::class);
        $this->app->bind(PermissionServiceInterface::class, PermissionService::class);
        $this->app->bind(RoleUserServiceInterface::class, RoleUserService::class);
        $this->app->bind(FeedbackServiceInterface::class, FeedbackService::class);
        $this->app->bind(NotificationServiceInterface::class, NotificationService::class);
        $this->app->bind(OrganizationServiceInterface::class, OrganizationService::class);
        $this->app->bind(OrganizationRoleServiceInterface::class, OrganizationRoleService::class);
        $this->app->bind(BulkImportServiceInterface::class, BulkImportService::class);
        $this->app->bind(CollectionOrganizationServiceInterface::class, CollectionOrganizationService::class);
        $this->app->bind(CollectionRoleServiceInterface::class, CollectionRoleService::class);
        $this->app->bind(ModulePermissionServiceInterface::class, ModulePermissionService::class);
        $this->app->bind(TocServiceInterface::class, TocService::class);
        $this->app->bind(SupersedeServiceInterface::class, SupersedeService::class);
        $this->app->bind(ProfileServiceInterface::class, ProfileService::class);
        $this->app->bind(PublicationSearchServiceInterface::class, PublicationSearchService::class);
    }

    private function registerModelPolicies(): void
    {
        Gate::policy(User::class, UserPolicy::class);
        Gate::policy(Role::class, RolePolicy::class);
        Gate::policy(Permission::class, PermissionPolicy::class);
        Gate::policy(Publication::class, PublicationPolicy::class);
        Gate::policy(Collection::class, CollectionPolicy::class);
        Gate::policy(Department::class, DepartmentPolicy::class);
        Gate::policy(Rendition::class, RenditionPolicy::class);
        Gate::policy(RenditionPage::class, RenditionPagePolicy::class);
        Gate::policy(Organization::class, OrganizationPolicy::class);
    }

    private function registerEventListeners(): void
    {
        Event::listen(
            ParsingFinishedEvent::class,
            HandlePublicationStatusAfterParsing::class,
        );

        Event::listen(
            ParsingFinishedEvent::class,
            NotifyUserOfParsingStatusListener::class,
        );

        Event::listen(
            ParsingFailedEvent::class,
            HandlePublicationStatusAfterParsing::class,
        );

        Event::listen(
            ParsingFailedEvent::class,
            NotifyUserOfParsingStatusListener::class,
        );

        Event::listen(
            PublicationCreatedEvent::class,
            SendPublicationCreatedNotificationListener::class,
        );

        Event::listen(
            PublicationUpdatedEvent::class,
            SendPublicationUpdatedNotificationListener::class,
        );
    }

    private function handleIntelsatAdminRole(): void
    {
        Gate::before(function ($user, $ability) {
            return $user->hasRole(RolesEnum::IntelsatAdmin->value) ? true : null;
        });
    }
}
