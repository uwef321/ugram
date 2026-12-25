@include('errors.page', [
    'code' => 419,
    'title' => 'This page has expired',
    'message' => 'Nothing was saved. Reload the page and send the form again.',
    'href' => url()->previous(),
    'action' => 'Reload the page',
])
