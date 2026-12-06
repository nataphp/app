<?php

namespace App\Controller;

use Nata\Controller\Controller;

class App extends Controller {

/**
 * Runs before every action (components, layout, view vars). CSRF is checked
 * by the CsrfProtection middleware (src/Application.php).
 *
 * @return void
 */
    public function beforeFilter() {
        parent::beforeFilter();
    }

}
