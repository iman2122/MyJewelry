<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

use Illuminate\Auth\AuthenticationException;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {

        /*
         * Les routes API doivent toujours retourner du JSON,
         * même si le client n'envoie pas Accept: application/json.
         */
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request, Throwable $e) =>
                $request->is('api/*') || $request->expectsJson(),
        );

        /*
         * Gestion centralisée des erreurs API.
         */
        $exceptions->render(function (Throwable $e, Request $request) {

            // Ne pas modifier le comportement des pages Web.
            if (!$request->is('api/*')) {
                return null;
            }

            $status = 500;
            $message = 'Une erreur interne est survenue.';
            $errors = [];

            /*
             * 422 — Erreurs de validation.
             */
            if ($e instanceof ValidationException) {

                $status = 422;
                $message = 'Les données fournies sont invalides.';
                $errors = $e->errors();

            }

            /*
             * 401 — Utilisateur non authentifié.
             */
            elseif ($e instanceof AuthenticationException) {

                $status = 401;
                $message = 'Authentification requise. Veuillez vous connecter.';

            }

            /*
             * 403 — Action non autorisée.
             */
            elseif ($e instanceof AuthorizationException) {

                $status = 403;
                $message = 'Vous n\'êtes pas autorisé à effectuer cette action.';

            }

            /*
             * 404 — Modèle introuvable.
             */
            elseif ($e instanceof ModelNotFoundException) {

                $status = 404;
                $message = 'Ressource introuvable.';

            }

            /*
             * Erreurs HTTP : 400, 403, 404, 405, 409, 422, 429...
             */
            elseif ($e instanceof HttpExceptionInterface) {

                $status = $e->getStatusCode();

                $message = match ($status) {
                    400 => 'Requête incorrecte.',
                    401 => 'Authentification requise.',
                    403 => 'Accès interdit.',
                    404 => 'Ressource introuvable.',
                    405 => 'Méthode HTTP non autorisée.',
                    409 => 'Un conflit empêche cette opération.',
                    422 => 'Les données fournies ne peuvent pas être traitées.',
                    429 => 'Trop de requêtes. Veuillez réessayer plus tard.',
                    default => $status >= 500
                        ? 'Une erreur interne est survenue.'
                        : 'La requête ne peut pas être traitée.',
                };

                // Préserver les messages métier envoyés avec abort(409/422).
                if (
                    in_array($status, [409, 422], true)
                    && $e->getMessage() !== ''
                ) {
                    $message = $e->getMessage();
                }
            }

            /*
             * Toutes les autres exceptions :
             * on ne révèle pas les détails techniques au client.
             */
            else {

                $status = 500;
                $message = 'Une erreur interne est survenue.';

            }

            return response()->json([
                'success' => false,
                'message' => $message,
                'errors' => $errors,
            ], $status, $e instanceof HttpExceptionInterface
                ? $e->getHeaders()
                : []);
        });

    })->create();
