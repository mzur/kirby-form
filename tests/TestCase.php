<?php

namespace Jevets\Kirby\Form\Tests;

use Jevets\Kirby\Form;
use Jevets\Kirby\Flash;
use Kirby\Cms\App;

abstract class TestCase extends \PHPUnit\Framework\TestCase
{
    /**
     * Default preparation for each test.
     */
    public function setUp(): void
    {
        parent::setUp();
        $flash = Flash::getInstance();
        $flash->set(Form::FLASH_KEY_DATA, null);
        $flash->set(Form::FLASH_KEY_ERRORS, null);
        $_POST = [];
        $_FILES = [];
    }

    /**
     * Replace the Kirby instance with one using the given options.
     */
    protected function newApp(array $options): App
    {
        // The new instance picks up the session token from $_COOKIE and would block
        // forever on the file lock that the old session still holds.
        App::instance()->session()->commit();

        return new App(['options' => $options]);
    }
}
