<?php

namespace App\Repositories;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use RuntimeException;

/** Falha no banco de dados. A mensagem pode ser exibida ao usuário; o erro original fica em getPrevious(). */
class RepositoryException extends RuntimeException
{
    /** Em leituras e em respostas JSON, devolve false para o Laravel gerar a página de erro 500. */
    public function render(Request $request): RedirectResponse|false
    {
        if ($request->isMethodSafe() || $request->expectsJson()) {
            return false;
        }

        Inertia::flash('toast', ['type' => 'error', 'message' => $this->getMessage()]);

        return back()->withInput($request->except(['password', 'password_confirmation', 'current_password']));
    }
}
