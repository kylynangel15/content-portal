## General Code Standards

### Project Structure

* Implement a semi-DDD (Domain-Driven Design) modular approach
* Create a `Feature` folder inside the `app` folder as the primary organizational structure
* Inside the `Feature` folder, organize modules by domain (User, Company, Roles, etc.)
* Each module folder should have the following structure:

  * `Controllers` - Contains all controllers related to this feature
  * `Services` - Contains service classes that orchestrate business logic
  * `Actions` - Contains single-responsibility action classes
  * `Models` - Contains models specific to this feature
  * `Resources` - Contains API resources and resource collections
  * `Requests` - Contains form request validation classes
  * `Rules` - Contains custom validation rules
  * `Events` - Contains event classes for this feature
  * `Listeners` - Contains event listeners
  * `Notifications` - Contains notification classes
  * `Jobs` - Contains queued job classes
  * `Traits` - Contains traits used by models or other classes
  * `Interfaces` - Contains interfaces for services and repositories
  * `Exceptions` - Contains custom exceptions specific to this feature
  * `Policies` - Contains authorization policies
  * `Providers` - Contains service providers specific to this feature
* Cross-domain features should have their own feature modules (e.g., UserCompany)
* Shared functionality that spans multiple features should be placed in a `Shared` directory inside the `Feature` folder
* The main Laravel app folder should remain minimal with only application-wide classes

### API & Routing Standards

* All API routes must reside in the `routes/modules/{version}` directory (e.g., `routes/modules/v1`, `routes/modules/v2`)
* The API version used in the base route prefix (e.g., `/v1`) must reflect the version directory in which the routes are defined
* Group API routes by module within each version
* Create separate route files per module (e.g., `User.php`, `Company.php`) inside the versioned routes folder
* Use descriptive and consistent route naming conventions
* Apply middleware as needed (e.g., `auth:sanctum`, `throttle:1000,1`)
* Use resourceful routing when possible
* Support custom route patterns where applicable
* Use route model binding where applicable
* Add comments for non-obvious or complex routes
* Return standardized API responses using the Resource Helper

### API Resource Standards

* Always use API Resources for data transformation
* Use resource collections for lists
* Structure resources to match API response requirements
* Create specific resources for different response contexts if needed
* Use conditional attributes for role-based or context-based data exposure
* Keep resources focused on presentation concerns only
* Use wrap and additional metadata consistently
* Implement a centralized `Resource Helper` that:

  * Formats API responses depending on response codes (e.g., 200, 404, 422)
  * Ensures consistent response structure across all endpoints
  * Returns 404 with standardized message if model is not found in `show` actions

### Migration Standards

* Always implement rollback functionality in migrations
* Use soft deletes for all main tables
* Follow standard Laravel migration practices
* Include appropriate indexes and foreign keys
* Use descriptive names for migrations
* Group related migration changes when appropriate
* Add comments to clarify complex migration logic

### Model Standards

* Create a `BaseModel` to encapsulate shared logic across all models
* Create separate trait files for relationships (e.g., `UserRelationTrait`)
* Create separate trait files for append attributes
* Create separate trait files for model scopes
* Keep models clean and focused on their primary responsibilities
* Use appropriate property definitions (fillable, guarded, casts, etc.)
* Use observers for complex model events when appropriate
* If models require slugs, use the [spatie/laravel-sluggable](https://github.com/spatie/laravel-sluggable) package

### Controller Standards

* Controllers should not contain business logic
* Controllers should only point to services and return resources
* Limit controller methods to standard CRUD operations (index, store, show, update, destroy)
* Create separate controllers for different concerns (UserController, UserRoleController, etc.)
* Use resource controllers whenever possible
* Use Form Request classes for validation whenever possible
* If validation rules become too complex or require complex logic, create dedicated Rule classes
* In `show` methods, return a 404 response using standardized Resource Helper if the model is not found

### Service Standards

* Services handle preparation of parameters and payloads
* Services coordinate actions but don't contain core business logic
* Services call Actions to process data
* Services handle the orchestration of multiple actions if needed
* Use dependency injection for all dependencies
* Return structured responses that can be easily transformed by resources
* Handle service-level exceptions appropriately
* Use transactions for operations that modify multiple records
* Each service must have a corresponding interface defined in the `Interfaces` folder
* Services and their interfaces must be registered in the corresponding feature's service provider

### Action Standards

* Create separate action classes for each significant operation (CreateUserAction, UpdateUserAction, DeleteUserAction)
* Actions should have a single `execute` method for their main functionality
* Actions can call other actions when needed (e.g., CreateUserAction can call UpdateUserAction)
* Each action should be focused on a specific business operation
* Make actions self-contained and testable
* Use typed parameters and return values
* Document complex actions with PHPDoc comments
* Handle action-specific exceptions

### Error Handling

* Create custom exception classes for domain-specific errors
* Use consistent error response format across the application
* Log errors appropriately with context information
* Use exception handlers to centralize error processing
* Provide meaningful error messages for clients

### Caching Standards

* Create a dedicated `Cache` folder within the `Feature` directory
* Implement a `CacheHelper` class in each feature's Cache folder
* Cache all index methods of controllers by default
* Cache keys should be based on the specific request parameters
* Set default cache expiration to 1 week
* Create specific flush methods in CacheHelper to invalidate cache when data changes
* Ensure cache is flushed for both direct data changes and relationship changes
* Cache flush methods should be called from Actions after successful data modifications
* Create helper methods for generating consistent cache keys
* Use tags to group related cache items where possible
* Implement cache versioning for easy mass invalidation
* Document cache dependencies clearly in CacheHelper implementation

### Testing Standards

* Write unit tests for Actions and complex Services
* Write feature tests for API endpoints
* Use factories and seeders for test data
* Mock external dependencies in tests
* Use test coverage for critical business logic
* Test happy path and edge cases

### Configuration and Environment

* Store sensitive information in environment variables
* Use configuration files for module-specific settings
* Document required environment variables
* Use environment-specific configuration when needed
* Create custom config files for complex modules

### Documentation

* Document API endpoints using OpenAPI/Swagger
* Include README files for complex modules
* Use PHPDoc comments for classes and methods
* Document database schema changes
* Keep documentation in sync with code changes




next:
- refining other 
- enums
- activity logs 
- jobs
- mail handling
- exporting importing handling 
- filter/search/sort handling
- caching standard
- helpers standard
- nova standard

Feature code Standard
- crud per single models
- crud with relationship models
- crud with polymorphic models 
- mail 
- export import
- 