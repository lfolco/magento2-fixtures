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
    public function testDisabledObserverIsDisabled(): void
    {
        ObserverToggle::toggleObserverStatus(
            'controller_action_predispatch',
            \Magento\Customer\Observer\Visitor\InitByRequestObserver::class,
            true
        );
        /** @var EventObserverConfig $observerConfig */
        $observerConfig = ObjectManager::getInstance()->create(EventObserverConfig::class);
        $observers = $observerConfig->getObservers('controller_action_predispatch');
        $this->assertArrayNotHasKey('customer_visitor', $observers);
        $this->assertSame(
            ltrim(\Magento\Customer\Observer\Visitor\InitByRequestObserver::class, '\\'),
            $observers['customer_visitor']['instance']
        );
    }
}
