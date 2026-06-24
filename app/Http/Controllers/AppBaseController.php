<?php

namespace App\Http\Controllers;

use Response;

/**
 * @SWG\Swagger(
 *   basePath="/api/v1",
 *   @SWG\Info(
 *     title="Laravel Generator APIs",
 *     version="1.0.0",
 *   )
 * )
 * This class should be parent class for other API controllers
 * Class AppBaseController
 */
class AppBaseController extends Controller
{
  public function sendResponse($result = [], $message)
  {

    $contentJson = [
      'status' => true,
      'msg' => $message,
      'result' => $result,
    ];

    return Response::json($contentJson);

    // return Response::json(ResponseUtil::makeResponse($message, $result));
  }

  public function sendError($error, $code = 404)
  {
    $contentJson = [
      'status' => false,
      'msg' => $error,
      'result' => null

    ];
    return Response::json($contentJson, $code);
    // return Response::json(ResponseUtil::makeError($error), $code);
  }

  public function is_multi(array $array): bool
  {
    return is_array($array[array_key_first($array)]);
  }

  public function sendSuccess($message)
  {
    return Response::json([
      'success' => true,
      'message' => $message
    ], 200);
  }
}
