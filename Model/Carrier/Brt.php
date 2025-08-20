<?php

namespace Webito\VirtualTypeTest\Model\Carrier;

use Magento\Shipping\Model\Carrier\AbstractCarrier;
use Magento\Shipping\Model\Carrier\CarrierInterface;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Quote\Model\Quote\Address\RateResult\ErrorFactory;
use Magento\Shipping\Model\Tracking\ResultFactory as TrackResultFactory;
use Magento\Shipping\Model\Tracking\Result\StatusFactory as TrackStatusFactory;
use Psr\Log\LoggerInterface;
use Magento\Quote\Model\Quote\Address\RateRequest;

class Brt extends AbstractCarrier implements CarrierInterface
{
    protected TrackResultFactory $trackResultFactory;
    protected TrackStatusFactory $trackStatusFactory;
    protected string $trackingUrl;

    public function __construct(
        ScopeConfigInterface $scopeConfig,
        ErrorFactory $rateErrorFactory,
        LoggerInterface $logger,
        TrackResultFactory $trackResultFactory,
        TrackStatusFactory $trackStatusFactory,
        string $code = 'brt',
        string $trackingUrl = 'https://www.mybrt.it/it/mybrt/my-parcels/search?lang=it&parcelNumber=<trackingNumber>',
        array $data = []
    ) {
        $this->trackResultFactory = $trackResultFactory;
        $this->trackStatusFactory = $trackStatusFactory;
        $this->_code = $code;
        $this->trackingUrl = $trackingUrl;

        parent::__construct($scopeConfig, $rateErrorFactory, $logger, $data);
    }

    /**
     * @inheritDoc
     */
    public function collectRates(RateRequest $request): \Magento\Framework\DataObject|bool|null
    {
        return false;
    }

    /**
     * @inheritDoc
     */
    public function getAllowedMethods(): array
    {
        return [$this->_code => (string)$this->getConfigData('name')];
    }

    public function isTrackingAvailable(): bool
    {
        return true;
    }

    public function getTrackingInfo($trackingNumber)
    {
        $result = $this->trackResultFactory->create();
        $status = $this->trackStatusFactory->create();

        $title = (string)$this->getConfigData('title');
        $url = str_replace('<trackingNumber>', $trackingNumber, $this->trackingUrl);

        $status->setCarrier($this->_code);
        $status->setCarrierTitle($title);
        $status->setTracking($trackingNumber);

        if ($url) {
            $status->setUrl($url);
        }

        $result->append($status);
        return $status;
    }
}
