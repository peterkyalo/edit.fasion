<?php

namespace App\Http\Controllers\Store;

use Illuminate\Contracts\View\View;

class PageController
{
    public function info(): View
    {
        return view('store.info');
    }
}
