## Install

[![Latest Stable Version](https://img.shields.io/packagist/v/nimbly/entitle.svg?style=flat-square)](https://packagist.org/packages/nimbly/entitle)
[![GitHub Workflow Status](https://img.shields.io/github/actions/workflow/status/nimbly/entitle/coverage.yml?style=flat-square)](https://github.com/nimbly/Entitle/actions/workflows/coverage.yml)
[![Codecov branch](https://img.shields.io/codecov/c/github/nimbly/entitle/master?style=flat-square)](https://app.codecov.io/github/nimbly/Entitle)
[![License](https://img.shields.io/github/license/nimbly/entitle.svg?style=flat-square)](https://packagist.org/packages/nimbly/entitle)


```bash
composer require nimbly/entitle
```

Entitle is a simple and quick way to gate your HTTP service with roles or entitlements. It supports simple role names or more advanced resource scopes (eg, `books:read,write`.)

## Requires

* PHP 8.2+
* PSR-15: HTTP Server Request Handlers compatible framework

### Implement HasEntitlements

It doesn't matter what entity or object you are trying to authorize, as long as it implements the `HasEntitlements` interface. This interface has a single method that needs to be implemented: `getEntitlements` that returns an array of strings representing entitlements, resource grants, or role names.

The entitlement, resoure grant, or role name can be _any_ string you like. For example, it could be a literal role name like `admin` or `user`. It could be a resource scope like `widgets:read`. It could even be a compound resource scope like `widgets:read,write`.

For example, say your User model has a relationship named roles that HasMany Role entity instances. Each Role instance has a name and it is from this role name we would like to build the user's entitlements.

```php
class User extends Model implements HasEntitlements
{
	public function getEntitlements(): array
	{
		return \array_map(
			$this->roles,
			fn(Role $role) => $role->name
		);
	}
}
```

These entitlements will be used later in the middleware you attach to your routes.

### Attach attribute

In order for the middleware to process the authorization check, you must attach the entity to be checked to the `ServerRequestInterface` attribute. For example, if you are checking against a `User` entity (as we created above), you probably already have a middleware that authenticates the user, retrieves the User instance, and attaches that instance to the `ServerRequestInterface` instance. The entity you attach _must_ implement the `HasEntitlements` interface.

```php
class AuthenticateUser implements MiddlewareInterface
{
	public function process(ServerRequestInterface $request, RequestHandlerInterface $handler): ResponseInterface
	{
		$token = $request->getHeaderLine("Authorization");

		$user = User::findByToken($token);

		if( empty($user) ){
			throw new UnauthorizedHttpException("Please authenticate to continue.");
		}

		/**
		 * Attach the User to the ServerRequest instance as an attribute.
		 */
		$request = $request->setAttribute(User::class, $user);

		return $handler->handle($request);
	}
}
```

### Attach AutorizeMiddleware to your routes

Now add the `AuthorizeMiddleware` to your routes with the rules you need. The `AuthorizeMiddleware` requires the attribute name of the object instance that will be authorized as well as the validators to apply to that object instance.

```php
$router->group(
	middleware: [
		new AuthorizeMiddleware(
			User::class,
			new RequireAllOf("admin")
		)
	],
	routes: function(Router $router) {
		$router->post("/widgets", "WidgetsController@create");
		$router->patch("/widgets/{id:uuid}", "WidgetsController@update");
		$router->delete("/widgets/{id:uuid}", "WidgetsController@delete");
	}
);

$router->group(
	middleware: [
		new AuthorizeMiddleware(
			User::class,
			new RequireAnyOf("user", "admin")
		)
	],
	routes: function(Router $router) {
		$router->patch("/account/{id:uuid}", "AccountsController@update");
	}
);
```

## Validators

Validators are the entitlement validation rules that are applied within your middleware when using the `AuthorizedMiddleware`.

### RequireAnyOf

The `RequireAnyOf` validator requires _any_ one (or more) of the given entitlements be granted to the entity.

```php
$validator = new RequireAnyOf("user", "admin");

$validator->validate("user"); // TRUE
$validator->validate("admin"); // TRUE
$validator->validate("operator"); // FALSE
```

### RequireAllOf

The `RequireAllOf` validator requires that _all_ given entitlements must be granted to the entity.

```php
$validator = new RequireAllOf("books:read,write");

$validator->validate("books:read", "books:write"); // TRUE
$validator->validate("books:read,write"); // TRUE
$validator->validate("books:read"); // FALSE
```

### RequireAnyExcept

The `RequireAnyExcept` validator requires _none_ of the given entitlements be granted to the entity.

```php
$validator = new RequireAnyExcept("books:read,write");

$validator->validate("authors:read"); // TRUE
$validator->validate("authors:read", "books:read"); // FALSE
```

### RequireExactlyOneOf

The `RequireExactlyOneOf` validator requires one and _only_ one of the given entitlements be granted to the entity.

```php
$validator = new RequireExactlyOneOf("books:read,write");

$validator->validate("authors:read", "books:read"); // TRUE
$validator->validate("authors:read"); // FALSE
$validator->validate("authors:read", "books:read,write"); // FALSE
```