<?php

namespace App\Exceptions;


use Throwable;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Spatie\Permission\Exceptions\UnauthorizedException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
 use Illuminate\Validation\ValidationException;


class Handler extends ExceptionHandler
{
    /**
     * A list of the exception types that are not reported.
     *
     * @var array
     */
    protected $dontReport = [
           \Illuminate\Auth\AuthenticationException::class,
        \Illuminate\Auth\Access\AuthorizationException::class,
        \Symfony\Component\HttpKernel\Exception\HttpException::class,
        \Illuminate\Database\Eloquent\ModelNotFoundException::class,
        \Illuminate\Session\TokenMismatchException::class,
        \Illuminate\Validation\ValidationException::class,
    ];

    /**
     * A list of the inputs that are never flashed for validation exceptions.
     *
     * @var array
     */
    protected $dontFlash = [
        'password',
        'password_confirmation',
    ];

    /**
     * Report or log an exception.
     *
     * @param  \Throwable  $exception
     * @return void
     *
     * @throws \Throwable
     */
    public function report(Throwable $exception)
    {
        parent::report($exception);
    }

    /**
     * Render an exception into an HTTP response.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Throwable $exception
     * @return \Symfony\Component\HttpFoundation\Response
     *
     * @throws \Throwable
     */
    public function render($request, Throwable $exception)
    {


        if ($exception instanceof NotFoundHttpException) {
            if ($request->ajax() || $request->is('api/*')) {
                 return response()->json([
             'status' => false,
              'result' =>null,
              'msg' =>trans('error.page.not_found').$exception->getMessage(),

         ], 404);

               // return response()->json(['error' => trans('error.page.not_found')], 404);
            }
            return response()->view('errors.404', ['code' => 404, 'message' => trans('error.page.not_found')]);
        }
        if ($exception instanceof UnauthorizedException) {
            if ($request->ajax() || $request->is('api/*')) {
                 return response()->json([
             'status' => false,
              'result' =>null,
              'msg' => $exception->getMessage(),
              'error' => $exception->getMessage()
         ], 403);
                //return response()->json(['error' => $exception->getMessage()], 403);
            }

            return response()->view('errors.403', ['code' => 403, 'message' => $exception->getMessage()]);
        }

                if ($exception instanceof AuthenticationException) {
            if ($request->ajax() ||  $request->is('api/*')) {
                return response()->json([
             'status' => false,
              'result' =>null,
              'msg' => $exception->getMessage()
         ], 401);


                //return response()->json(['error' => $exception->getMessage()], 401);
            }
        }

              if ($request->is('api/*')) {
        $request->headers->set('Accept', 'application/json');
        $jsonResponse = parent::render($request, $exception);
      return $this->processApiException($jsonResponse);
    }

            if ($request->ajax() || $request->wantsJson() || $request->is('api/*')) {
      if ($exception instanceof QueryException) {
          // example algo for make response
          return response()->json([
             'status' => false,
              'result' =>null,
              'msg' => 'error happend'
         ], 403);
      }
   }


        return parent::render($request, $exception);
 }

    protected function processApiException($originalResponse)
{
    if($originalResponse instanceof JsonResponse){
        $data = $originalResponse->getData(true);
        $data['status'] = $originalResponse->getStatusCode();
        $data['errors'] = [Arr::get($data, 'exception', 'Something went wrong!')];
        $data['msg'] = Arr::get($data, 'message', '');
        $data['result'] =null;
        $originalResponse->setData($data);
    }

    return $originalResponse;
}
/**
     * Convert an authentication exception into an unauthenticated response.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Illuminate\Auth\AuthenticationException  $exception
     * @return \Illuminate\Http\Response
     */
    protected function unauthenticated($request, AuthenticationException $exception)
    {
        if ($request->expectsJson() ||  $request->is('api/*')) {
            return response()->json([
             'status' => false,
              'result' =>null,
              'msg' => 'Unauthenticated'
         ], 401);


        }

        return redirect()->guest(route('login'));
    }



}
