<?php
/*
 * Sylphen Data Bridge for OpenDXP
 * Copyright (c) Sylphen GmbH & Co. KG — https://sylphen.com
 * Based on Blackbit Data Director — Copyright (c) Blackbit digital Commerce GmbH
 * SPDX-License-Identifier: GPL-3.0-or-later
 */

namespace Sylphen\DataBridgeBundle\test;

use PHPUnit\Framework\TestCase;
use Sylphen\DataBridgeBundle\lib\Pim\AdminerPlugins;

class AdminerPluginsTest extends TestCase
{
    public static function setUpBeforeClass(): void
    {
        $adminer = dirname(__DIR__, 3).'/vendor/vrana/adminer/adminer';
        if (!is_dir($adminer)) {
            self::markTestSkipped('vrana/adminer is not installed');
        }

        $_SERVER['HTTP_ACCEPT_LANGUAGE'] = 'en';
        $_COOKIE = [];
        $_SESSION = [];

        if (!defined('Adminer\\DIR')) {
            define('Adminer\\DIR', $adminer.'/');
        }

        require_once $adminer.'/include/errors.inc.php';
        require_once $adminer.'/include/functions.inc.php';
        require_once $adminer.'/include/html.inc.php';
        require_once $adminer.'/include/lang.inc.php';
        require_once $adminer.'/lang/en.inc.php';
        require_once $adminer.'/include/design.inc.php';
    }

    public function testTablesPrintRendersSearchFilter(): void
    {
        ob_start();
        try {
            (new AdminerPlugins())->tablesPrint([]);
            $html = (string) ob_get_clean();
        } catch (\Throwable $e) {
            ob_end_clean();
            throw $e;
        }

        $this->assertStringContainsString('id="filter-field"', $html);
        $this->assertStringContainsString('Search', $html);
    }

    public function testHeadSavesMenuScrollOnPagehide(): void
    {
        unset($_GET['sql']);

        ob_start();
        try {
            (new AdminerPlugins())->head();
            $html = (string) ob_get_clean();
        } catch (\Throwable $e) {
            ob_end_clean();
            throw $e;
        }

        $this->assertStringContainsString("addEventListener('pagehide'", $html);
        $this->assertStringNotContainsString("addEventListener('unload'", $html);
    }
}
