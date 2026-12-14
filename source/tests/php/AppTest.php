<?php

namespace {{BPREPLACENAMESPACE}};

use AcfService\AcfService;
use PHPUnit\Framework\TestCase;
use WpService\Implementations\FakeWpService;
use WpUtilService\Features\Enqueue\EnqueueManager;

class AppTest extends TestCase
{
    public function testAddHooks(): void
    {
        $wpService = new FakeWpService(['addAction' => true]);
        $app       = new App($this->createMock(EnqueueManager::class), $wpService, $this->createMock(AcfService::class));

        $hooks = array_map(fn ($call) => [$call[0], $call[1]], $wpService->methodCalls['addAction']);

        self::assertContains(['admin_enqueue_scripts', [$app, 'enqueueStyles']], $hooks);
        self::assertContains(['admin_enqueue_scripts', [$app, 'enqueueScripts']], $hooks);
    }

    public function testEnqueueStyles(): void
    {
        $wpEnqueue = $this->createMock(EnqueueManager::class);
        $wpEnqueue->expects(self::once())->method('add')->with('css/{{BPREPLACESLUG}}.css')->willReturnSelf();

        $app = new App($wpEnqueue, new FakeWpService(['addAction' => true]), $this->createMock(AcfService::class));
        $app->enqueueStyles();
    }

    public function testEnqueueScripts(): void
    {
        $wpEnqueue = $this->createMock(EnqueueManager::class);
        $wpEnqueue->expects(self::once())->method('add')->with('js/{{BPREPLACESLUG}}.js')->willReturnSelf();

        $app = new App($wpEnqueue, new FakeWpService(['addAction' => true]), $this->createMock(AcfService::class));
        $app->enqueueScripts();
    }
}
