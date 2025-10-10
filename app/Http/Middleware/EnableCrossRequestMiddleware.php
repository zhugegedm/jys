<?php

namespace App\Http\Middleware;

use Closure;

class EnableCrossRequestMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
     public function handle($request, Closure $next)
     {
        // // $response = $next($request);
        // $origin = $request->server('HTTP_ORIGIN') ? $request->server('HTTP_ORIGIN') : '';
        // $allow_origin = [
        //     'http://localhost:8000',
        //     'http://192.168.28.73:8080',
        //     'http://192.168.2.185:8080',
        //     'http://192.168.2.184:8080',
        //     'http://172.20.10.2:8080',
        // ];
        // if (in_array($origin, $allow_origin)) {

        // }
        // $response->header('Access-Control-Allow-Origin', '*');
        // $response->header('Access-Control-Allow-Headers', 'Origin, Content-Type, Cookie, X-CSRF-TOKEN, Accept, Authorization, LANG, X-XSRF-TOKEN,lang');
        // $response->header('Access-Control-Expose-Headers', 'Authorization, authenticated');
        // $response->header('Access-Control-Allow-Methods', 'GET, POST, PATCH, PUT, OPTIONS');
        // $response->header('Access-Control-Allow-Credentials', 'true');
        
        // dump($request);exit;
        // return $response;
        
        

//         header('Access-Control-Allow-Origin:*');

//         header("Access-Control-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept,authorization, Connection, User-Agent, Cookie,token,lang");

//         header('Access-Control-Allow-Methods: PUT,POST,GET,DELETE,OPTIONS');

//         if($request->method() === "OPTIONS"){

//             exit;

//         }

// dd($next($request));exit;
        return $next($request);
     }
}
