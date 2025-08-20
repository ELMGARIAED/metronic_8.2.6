<?php
namespace App\Exceptions;

use Exception;
use Illuminate\Http\Exceptions\ThrottleRequestsException;
use Throwable;
use Illuminate\Support\Arr;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Validation\ValidationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\{
    HttpException,
    MethodNotAllowedHttpException,
    NotFoundHttpException,
    UnauthorizedHttpException
};
use Illuminate\Session\TokenMismatchException;
use League\OAuth2\Server\Exception\OAuthServerException;
class Handler extends ExceptionHandler
{

    private int $statusCode = 500;

    protected $levels = [];

    protected $dontReport = [
        AuthenticationException::class,
        AuthorizationException::class,
        HttpException::class,
        ModelNotFoundException::class,
        TokenMismatchException::class,
        ValidationException::class,
        OAuthServerException::class,
    ];

    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     * @return void
     */
    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            // You can hook into logging here if needed
        });
    }

    /**
     * get the status code
     * @return int
     */
    public function getStatusCode(): int
    {
        return $this->statusCode;
    }

    /**
     * set status code
     * @param int $statusCode
     * @return $this
     */
    public function setStatusCode(int $statusCode): static
    {
        $this->statusCode = $statusCode;
        return $this;
    }

    /**
     * respond with error
     * @param string $message
     * @return JsonResponse
     */
    protected function respondWithError(string $message): JsonResponse
    {
        return response()->json([
            'success' => false,
            'status' => $this->getStatusCode(),
            'message' => $message,
        ], $this->getStatusCode());
    }

    /**
     * Render an exception into an HTTP response
     * @param $request
     * @param Throwable $e
     * @return Response
     */
    public function render($request, Throwable $e): Response
    {
        if ($this->isApiRequest($request)) {
            return $this->handleApiException($e);
        }

        if ($e instanceof TokenMismatchException) {
            return $this->setStatusCode(401)->respondWithError('Unauthenticated');
        }

        if ($e instanceof GeneralException) {
            session()->flash('dontHide', $e->dontHide);
            return redirect()->back()->withInput()->withFlashDanger($e->getMessage());
        }

        return parent::render($request, $e);
    }

    /**
     * @param Request $request
     * @return bool
     */
    protected function isApiRequest(Request $request): bool
    {
        return str_contains($request->url(), '/api/') || str_contains($request->url(), '/successfulness/');
    }

    /**
     * @param Throwable $e
     * @return JsonResponse
     */
    protected function handleApiException(Throwable $e): JsonResponse
    {
        return match (true) {
            $e instanceof AuthorizationException, $e instanceof GeneralException =>
            $this->setStatusCode(403)->respondWithError($e->getMessage()),

            $e instanceof MethodNotAllowedHttpException =>
            $this->setStatusCode(405)->respondWithError('Please check HTTP Request Method. - MethodNotAllowed Exception'),

            $e instanceof AuthenticationException =>
            $this->setStatusCode(401)->respondWithError('Unauthenticated'),

            $e instanceof NotFoundHttpException =>
            $this->setStatusCode(404)->respondWithError('Invalid URL. - NotFoundHttpException'),

            $e instanceof ModelNotFoundException =>
            $this->setStatusCode(403)->respondWithError('The requested item is not available'),

            $e instanceof ThrottleRequestsException =>
            $this->setStatusCode(429)->respondWithError('Too many requests, please try again later'),

            $e instanceof ValidationException =>
            $this->setStatusCode($e->status ?? 422)->respondWithError($this->extractValidationMessage($e)),

            $e instanceof UnauthorizedHttpException =>
            $this->setStatusCode($e->getStatusCode())->respondWithError('Token has not been provided.'),

            default =>
            $this->setStatusCode(500)->respondWithError($e->getMessage()),
        };
    }

    /**
     * @param ValidationException $e
     * @return string
     */
    protected function extractValidationMessage(ValidationException $e): string
    {
        $messages = $e->validator->messages()->toArray();
        return array_values($messages)[0][0] ?? 'Validation error';
    }

    /**
     * @param $request
     * @param AuthenticationException $exception
     * @return JsonResponse|RedirectResponse
     */
    protected function unauthenticated($request, AuthenticationException $exception): JsonResponse|RedirectResponse
    {
        if ($this->isApiRequest($request)) {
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
