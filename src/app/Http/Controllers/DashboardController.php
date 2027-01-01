<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('cms.dashboard', [
            'userCount' => Gate::allows('manage-users') ? User::query()->count() : null,
        ]);
    }
}
