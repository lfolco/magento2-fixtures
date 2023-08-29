<?php
declare(strict_types=1);

namespace TddWizard\Fixtures\Core;

use Magento\Framework\Event\ConfigInterface as EventObserverConfig;
use Magento\TestFramework\ObjectManager;
use PHPUnit\Framework\TestCase;

/**
 * @magentoAppIsolation enabled
 * @magentoDbIsolation enabled
 */
class ObserverToggleTest extends TestCase
{
    /**
     * @magentoAppArea frontend
     */
    public function testObserverToggle(): void
    {
        ObserverToggle::toggleObserverStatus(
            'controller_action_predispatch',
            'customer_visitor',
            true
        );
        /** @var EventObserverConfig $observerConfig */
        $observerConfig = ObjectManager::getInstance()->create(EventObserverConfig::class);
        $observers = $observerConfig->getObservers('controller_action_predispatch');
        $this->assertArrayHasKey('customer_visitor', $observers);
        $observerConfig = $observers['customer_visitor'];
        $this->assertTrue($observerConfig['disabled']);

        ObserverToggle::toggleObserverStatus(
            'controller_action_predispatch',
            'customer_visitor',
            false
        );
        /** @var EventObserverConfig $observerConfig */
        $observerConfig = ObjectManager::getInstance()->create(EventObserverConfig::class);
        $observers = $observerConfig->getObservers('controller_action_predispatch');
        $this->assertArrayHasKey('customer_visitor', $observers);
        $observerConfig = $observers['customer_visitor'];
        $this->assertFalse($observerConfig['disabled']);
    }
}
