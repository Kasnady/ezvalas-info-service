<?php

namespace App\Traits;

use Illuminate\Http\Response;

trait ApiResponser
{
	/**
	 * Building success response
	 * @param $data
	 * @param int $code
	 * @return \Illuminate\Http\JsonResponse
	 */
	public function successResponse($data, $statusCode=Response::HTTP_OK, $code = Response::HTTP_OK)
	{
		return $this->response($code, $statusCode, $data);
	}

	/**
	 * Building error response
	 * @param $data
	 * @param int $code
	 * @return \Illuminate\Http\JsonResponse
	 */
	public function errorResponse($message, $code)
	{
		return \response()->json(['error' => $message, 'code' => $code], $code);
	}


	/**
	 * Building success response
	 * @param int    $httpCode
	 * @param String $stsCode
	 * @param        $data
	 * @return \Illuminate\Http\JsonResponse
	 */
	private static function response($httpCode, $stsCode, $data) {
		return \response()->json([
				'status'		=> $stsCode,
				'data'			=> $data,
			], $httpCode);
	}
}