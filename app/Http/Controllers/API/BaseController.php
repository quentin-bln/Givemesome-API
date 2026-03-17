<?php


namespace App\Http\Controllers\API;

use Closure;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller as Controller;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class BaseController extends Controller
{
    /**
     * success response method.
     *
     * @return \Illuminate\Http\Response
     */
    public function sendResponse($result, $message)
    {
        $response = [
            'success' => true,
            'data'    => $result,
            'message' => $message,
        ];
        Log::debug(request()->fullUrl(),['method:'=> request()->method(),'ip:' => request()->ip(),'token:' => request()->bearerToken(),'success:' => $result]);
        Log::debug('The route '.request()->route()->uri(). ' has been accessed :'.request()->route()->action['uses']);
        return response()->json($response, 200);

    }

    /**
     * return error response.
     *
     * @return \Illuminate\Http\Response
     */

    public function sendError($error, $errorMessages = [], $code = 404)
    {
        $response = [
            'success' => false,
            'message' => $error,
        ];

        if(!empty($errorMessages)){
            $response['data'] = $errorMessages;
        }

        return response()->json($response, $code);

    }
}
