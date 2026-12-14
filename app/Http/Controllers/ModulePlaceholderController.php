<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class ModulePlaceholderController extends Controller
{
    /**
     * Stand-in page for catalogue features whose module has not been built yet.
     */
    public function __invoke(string $module, string $feature): View
    {
        return view('modules.placeholder', [
            'module' => $module,
            'feature' => $feature,
        ]);
    }
}
