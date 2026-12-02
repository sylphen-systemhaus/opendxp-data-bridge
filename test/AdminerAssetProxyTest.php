<?php
/*
 * Sylphen Data Bridge for OpenDXP
 * Copyright (c) Sylphen GmbH & Co. KG — https://sylphen.com
 * Based on Blackbit Data Director — Copyright (c) Blackbit digital Commerce GmbH
 * SPDX-License-Identifier: GPL-3.0-or-later
 */

namespace Sylphen\DataBridgeBundle\test;

use Sylphen\DataBridgeBundle\Controller\AdminerController;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Request;

class AdminerAssetProxyFixture extends AdminerController
{
    public function __construct(string $adminerHome)
    {
        $this->adminerHome = $adminerHome;
    }

    public function prepare()
    {
    }
}

class AdminerAssetProxyTest extends TestCase
{
    private string $root;

    protected function setUp(): void
    {
        $this->root = sys_get_temp_dir().'/adminer-proxy-'.bin2hex(random_bytes(4));
        mkdir($this->root.'/vrana/jush', 0777, true);
        mkdir($this->root.'/vrana/adminer/adminer/static', 0777, true);
        file_put_contents($this->root.'/vrana/jush/jush.css', 'jush-ok');
        file_put_contents($this->root.'/vrana/secret.css', 'secret');
        file_put_contents($this->root.'/vrana/adminer/adminer/static/foo.css', 'static-ok');
    }

    protected function tearDown(): void
    {
        $it = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($this->root, \FilesystemIterator::SKIP_DOTS),
            \RecursiveIteratorIterator::CHILD_FIRST
        );
        foreach ($it as $file) {
            $file->isDir() ? rmdir($file->getPathname()) : unlink($file->getPathname());
        }
        rmdir($this->root);
    }

    public function testExternalJushFileIsServed(): void
    {
        $response = $this->proxy('jush/jush.css', true);

        $this->assertSame(200, $response->getStatusCode());
        $this->assertSame('jush-ok', $response->getContent());
        $this->assertSame('text/css', $response->headers->get('Content-Type'));
    }

    public function testExternalPathCannotLeaveJushRoot(): void
    {
        $response = $this->proxy('jush/../secret.css', true);

        $this->assertSame(404, $response->getStatusCode());
        $this->assertSame('', $response->getContent());
    }

    public function testMissingExternalFileIsNotFound(): void
    {
        $response = $this->proxy('jush/missing.css', true);

        $this->assertSame(404, $response->getStatusCode());
    }

    public function testStaticFileInsideAdminerIsServed(): void
    {
        $response = $this->proxy('static/foo.css', false);

        $this->assertSame(200, $response->getStatusCode());
        $this->assertSame('static-ok', $response->getContent());
    }

    public function testStaticJushFileIsServedFromSiblingPackage(): void
    {
        $response = $this->proxy('jush/jush.css', false);

        $this->assertSame(200, $response->getStatusCode());
        $this->assertSame('jush-ok', $response->getContent());
    }

    public function testStaticPathCannotLeaveAdminerHome(): void
    {
        $response = $this->proxy('../secret.css', false);

        $this->assertSame(404, $response->getStatusCode());
    }

    private function proxy(string $path, bool $external)
    {
        $controller = new AdminerAssetProxyFixture($this->root.'/vrana/adminer/');
        $request = Request::create('/');
        $request->attributes->set('path', $path);
        if ($external) {
            $request->attributes->set('type', 'external');
        }

        return $controller->proxyAction($request);
    }
}
