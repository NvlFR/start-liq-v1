<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;

class WelcomeController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        // Perintah ini akan mencari dan me-render file:
        // resources/js/Pages/Welcome.vue
        return Inertia::render('Welcome');
    }
}
