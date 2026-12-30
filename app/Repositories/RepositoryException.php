<?php

namespace App\Repositories;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use RuntimeException;

class RepositoryException extends RuntimeException
{
    public function render(Request $request): RedirectResponse|false
    {
        if ($request->isMethodSafe() || $request->expectsJson()) {
            return false;
        }

        Inertia::flash('toast', ['type' => 'error', 'message' => $this->getMessage()]);

        return back()->withInput($request->except(['password', 'password_confirmation', 'current_password']));
    }
}
