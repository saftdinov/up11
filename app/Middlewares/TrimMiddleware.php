<<<<<<< HEAD
<?php

namespace Middlewares;

use Src\Request;

class TrimMiddleware
{
    public function handle(Request $request)
    {
        foreach ($request->all() as $key => $value) {
            $request->set($key, is_string($value) ? trim($value) : $value);
        }
        return $request;
    }
=======
<?php

namespace Middlewares;

use Src\Request;

class TrimMiddleware
{
    public function handle(Request $request)
    {
        foreach ($request->all() as $key => $value) {
            $request->set($key, is_string($value) ? trim($value) : $value);
        }
        return $request;
    }
>>>>>>> 2aa2f000763790b67532bb53af32dcd60c85714c
}