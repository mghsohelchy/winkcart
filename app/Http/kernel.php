protected $routeMiddleware = [
    // ...
    'is_admin' => \App\Http\Middleware\Admin::class,  // <— this key MUST be is_admin
];
