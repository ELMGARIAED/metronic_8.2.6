<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Session\TokenMismatchException;
use Illuminate\Support\Arr;
use Illuminate\Validation\ValidationException;
use League\OAuth2\Server\Exception\OAuthServerException;
use Psr\Log\LogLevel;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\UnauthorizedHttpException;
use Throwable;

class Handler extends ExceptionHandler
{

    /**
     * status code variable
     * @var int
     */
    private int $statusCode;

    /**
     * get the status code
     * @return integer
     */
    public function getStatusCode(): int
    {
        return $this->statusCode;
    }

    /**
     * set the status code
     * @param $statusCode
     * @return $this
     */
    public function setStatusCode($statusCode): static
    {
        $this->statusCode = $statusCode;
        return $this;
    }

    /**
     * A list of exception types with their corresponding custom log levels.
     *
     * @var array<class-string<Throwable>, LogLevel::*>
     */
    protected $levels = [
        //
    ];

    /**
     * A list of the exception types that are not reported.
     *
     * @var array<int, class-string<Throwable>>
     */
    protected $dontReport = [
        //
        AuthenticationException::class,
        AuthorizationException::class,
        HttpException::class,
        ModelNotFoundException::class,
        TokenMismatchException::class,
        ValidationException::class,
        OAuthServerException::class,
    ];

    /**
     * A list of the inputs that are never flashed to the session on validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     *
     * @return void
     */
    public function register(): void
    {
        $this->reportable(static function (Throwable $e) {
            //
        });
    }

    /**
     * respond with error
     * @param $message
     * @return JsonResponse
     */
    protected function respondWithError($message): JsonResponse
    {
        return $this->respond([
            'success' => false,
            'status' => $this->getStatusCode(),
            'message' => $message,
        ]);
    }

    /**
     * Respond
     * @param array $data
     * @param array $headers
     * @return JsonResponse
     */
    public function respond(array $data, array $headers = []): JsonResponse
    {
        return response()->json($data, $this->getStatusCode(), $headers);
    }

    /**
     * Report or log an exception.
     *
     * @param Throwable $e
     * @return void
     *
     * @throws Throwable
     */
    public function report(Throwable $e): void
    {
        parent::report($e);
    }

    /**
     * Render an exception into an HTTP response
     * @param Request $request
     * @param Throwable $e
     * @return Response
     * @throws Throwable
     */
    public function render($request, Throwable $e): Response
    {
        /**
         * API Exceptions Render
         */
        if (str_contains($request->url(), '/api/') || str_contains($request->url(), '/successfulness/')) {

            /**
             * Return Authorization Exception Error
             */
            if ($e instanceof AuthorizationException) {
                return $this->setStatusCode(403)->respondWithError($e->getMessage());
            }

            /**
             * Return Method Not Allowed Exception Error
             */
            if ($e instanceof MethodNotAllowedHttpException) {
                return $this->setStatusCode(405)->respondWithError('Please check HTTP Request Method. - MethodNotAllowedHttpException');
            }

            /**
             * Return Authentication Exception Error
             */
            if ($e instanceof AuthenticationException) {
                return $this->setStatusCode(401)->respondWithError('Unauthenticated');
            }

            /**
             * Return Not Found Exception Error
             */
            if ($e instanceof NotFoundHttpException) {
                return $this->setStatusCode(404)->respondWithError('Please check your URL to make sure request is formatted properly. - NotFoundHttpException');
            }

            /**
             * Return Model Not Found Exception Error
             */
            if ($e instanceof ModelNotFoundException) {
                return $this->setStatusCode(403)->respondWithError('The requested item is not available');
            }

            /**
             * Return General Exception Error
             */
            if ($e instanceof GeneralException) {
                return $this->setStatusCode(403)->respondWithError($e->getMessage());
            }

            /**
             * Return Validation Exception Error
             */
            if ($e instanceof ValidationException) {
                $error = "";
                if ($e->validator->fails()) {
                    $messages = $e->validator->messages()->toArray();
                    $error = array_values($messages)[0][0];
                }
                return $this->setStatusCode(422)->respondWithError($error);
            }

            /**
             * Return Unauthorized Http Exception Error
             */
            if (($e instanceof UnauthorizedHttpException)) {
                return $this->setStatusCode($e->getStatusCode())->respondWithError('Token has not been provided.');
            }

            /**
             * Return Anthers Exception Error
             */
            return $this->setStatusCode(500)->respondWithError($e->getMessage());
        }

        /**
         * Redirect if token mismatch error
         * Usually because user stayed on the same screen too long and their session expired
         */
        if (($e instanceof TokenMismatchException) && str_contains($request->url(), '/api/')) {
            return $this->setStatusCode(401)->respondWithError('Unauthenticated');
        }

        /**
         *
         * All instances of GeneralException redirect back with a flash message to show a bootstrap alert-error
         */
        if ($e instanceof GeneralException) {
            session()->flash('dontHide', $e->dontHide);
            return redirect()->back()->withInput()->withFlashDanger($e->getMessage());
        }

        return parent::render($request, $e);
    }

    /**
     * @param $request
     * @param AuthenticationException $exception
     * @return RedirectResponse|JsonResponse
     */
    protected function unauthenticated($request, AuthenticationException $exception): JsonResponse|RedirectResponse
    {
        if (str_contains($request->url(), '/api/')){
            return $this->setStatusCode(401)->respondWithError('Unauthenticated');
        }
        $guard = Arr::get($exception->guards(), 0);
        $login = match ($guard) {
            'admin' => '/admin/login',
            default => '/',
        };
        return redirect()->guest($login);
    }
}
