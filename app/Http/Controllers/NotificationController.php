<?php

namespace App\Http\Controllers;

use App\Actions\Notifications\ViewAlerts;
use App\Notifications\Alert;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(Request $request, ViewAlerts $viewAlerts): View
    {
        $alerts = $viewAlerts($request->user());

        return view('notifications.index', [
            'alerts' => $alerts,
            'days' => $alerts->getCollection()->groupBy(fn (Alert $alert) => $alert->day()),
        ]);
    }
}
