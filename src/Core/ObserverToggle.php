<?php
declare(strict_types=1);

namespace TddWizard\Fixtures\Core;

use Magento\Framework\Event\ConfigInterface as EventConfig;
use Magento\Framework\Event\Config\Data as EventConfigData;
use Magento\TestFramework\Helper\Bootstrap;

class ObserverToggle
{

    /**
     * Allows turning observers on/off.
     *
     * @param string $eventName
     * @param string $observerName
     * @param bool $isDisabled
     * @return void
     */
    public static function toggleObserverStatus(string $eventName, string $observerName, bool $isDisabled): void
    {
        $objectManager = Bootstrap::getObjectManager();
        $eventConfig = $objectManager->get(EventConfig::class);
        $dataContainer = $objectManager->get(EventConfigData::class);
        $observers = $eventConfig->getObservers($eventName);

        if (!\array_key_exists($observerName, $observers)) {
            return;
        }

        $dataContainer->merge(
            [
                $eventName => [
                    $observerName => [
                        'disabled' => $isDisabled
                    ]
                ]
            ]
        );
    }
}
