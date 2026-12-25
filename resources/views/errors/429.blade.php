@include('errors.page', [
    'code' => 429,
    'title' => 'Too many requests',
    'message' => 'Wait a minute, then try again.',
    'href' => url()->previous(),
    'action' => 'Go back',
])
