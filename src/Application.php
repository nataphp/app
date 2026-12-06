<?php

namespace App;

use Nata\Http\BaseApplication;
use Nata\Http\Middleware\CsrfProtection;
use Nata\Http\Middleware\Routing;
use Nata\Http\MiddlewareQueue;

class Application extends BaseApplication {

    public function middleware(MiddlewareQueue $middlewareQueue) {
        $middlewareQueue->add(new Routing(['configDir' => $this->_configDir]));
        // After Routing: 'skip' => fn (Request $request) => ... can look at the
        // controller and action (webhooks, APIs with a key)
        $middlewareQueue->add(new CsrfProtection());
        return $middlewareQueue;
    }

}
