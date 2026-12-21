# Router

The `Router` integrates [FastRoute](https://github.com/nikic/FastRoute) and resolves handlers and middleware.

## Overview
- Dispatches incoming requests
- Resolves handlers like `"BaseApp\\Controller\\UsersController@index"`
- Binds route params to controller method arguments
- Executes middleware chain before action

## Public API
```php
void dispatch()
```

## Handler Resolution
- `"Namespace\\Class@method"` → instantiate class and invoke method
- Return values:
  - `array` → sent as JSON
  - `string`/`void` → treated as already rendered

## Middleware
Each middleware must implement a `handle(): bool` method. If any returns `false`, the request is halted.

## Example
```php
$router = new Router();
$router->dispatch();
```

## Controller Error Handler

`Router::setControllerErrorHandler()` registers a callable invoked when a controller throws. The handler receives the `Throwable` and may return a custom response:

```php
Router::setControllerErrorHandler(function (\Throwable $e): array {
    // e.g. capture to error monitoring, then return a generic body
    return ['status' => 500, 'body' => ['error' => 'Internal Server Error']];
});
```

If the handler throws or returns anything other than `['status' => int, 'body' => array]` (`status` optional, 100–599, default 500), the Router renders a generic `{"error":"Server Error"}` HTTP 500 response — the original exception is never exposed. With no handler registered, the default `{"error":"Server Error","message":...}` behaviour (plus `trace` under `DEV`) is unchanged.
