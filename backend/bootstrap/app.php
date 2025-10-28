<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
	->withRouting(
		web: __DIR__ . '/../routes/web.php',
		api: __DIR__ . '/../routes/api.php',
		commands: __DIR__ . '/../routes/console.php',
		health: '/up',
	)
	->withMiddleware(function (Middleware $middleware) {
		$middleware->redirectGuestsTo(fn() => null);
		$middleware->redirectUsersTo(fn() => null);
		$middleware->use([
			\Illuminate\Http\Middleware\HandleCors::class,
		]);
	})
	->withExceptions(function (Exceptions $exceptions) {
		$exceptions->renderable(
			fn(Illuminate\Auth\AuthenticationException $e, $request)
			=> response()->json(['message' => 'Forbidden'], 403)
		);
	})
	->create();
