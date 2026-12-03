<?php

declare(strict_types=1);

namespace PrestaYar\Localizer\Twig\Extension;

use DateTimeImmutable;
use DateTimeInterface;
use PrestaShopBundle\Twig\Extension\LocalizationExtension;
use PrestaYar\Localizer\Native\NativeCorePrestashop;

class LocalizerLocalizationExtension extends LocalizationExtension
{
    public function dateFormatFull($date): string
    {
        $timezone = NativeCorePrestashop::getShopTimezone();
        $date = $date instanceof DateTimeInterface
            ? DateTimeImmutable::createFromInterface($date)
            : new DateTimeImmutable($date, $timezone);

        return \Tools::displayDate($date->setTimezone($timezone)->format('Y-m-d H:i:s'), true);
    }
}
