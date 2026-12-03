<?php
/**
 * Prestashop localizer
 * Comprehensive localization of Prestashop specifically tailored for the Persian language and the Iranian market.
 *
 * @author Hashem Afkhami <hashemafkhami89@gmail.com>
 * @copyright (c) 2025 - PrestaYar Team
 * @website https://prestayar.com
 */
declare(strict_types=1);

namespace PrestaYar\Localizer\Traits;

use Carbon\Carbon;
use DateTimeImmutable;
use PrestaYar\Localizer\Native\NativeCorePrestashop;

trait UseDate
{
    /**
     * Overrile Tools::displayDate
     *
     * @param $date
     * @param bool $full
     * @return mixed|string
     * @throws \PrestaShopException
     */
    public function displayDate($date, $full = false): mixed
    {
        if (!$date) {
            return $date;
        }

        if (is_numeric($date)) {
            $dateTime = (new DateTimeImmutable('@' . (int) $date))->setTimezone(NativeCorePrestashop::getShopTimezone());
            $date = $dateTime->format('Y-m-d H:i:s');
        } else {
            $dateTime = NativeCorePrestashop::parseShopDate($date);
        }

        if ($dateTime === false || $dateTime->getTimestamp() === 0) {
            return $date;
        }

        if ($date == '0000-00-00 00:00:00' || $date == '0000-00-00') {
            return '';
        }

        if (!\Validate::isDate($date) || !\Validate::isBool($full)) {
            throw new \PrestaShopException('Invalid date');
        }

        $context = \Context::getContext();
        $date_format = ($full ? $context->language->date_format_full : $context->language->date_format_lite);


        if ($this->isConvertDate()) {
            return self::getJalaliDate($date, $date_format);
        }

        return $dateTime->format($date_format);
    }

    /**
     * Display datetime based on custom format
     * Module::getInstanceByName('psy_localizer')->getJalaliDate($dateTime, $format);
     *
     * @param $dateTime
     * @param null $format
     * @return mixed|string
     */
    public static function getJalaliDate($dateTime, $format = null): mixed
    {
        $format = !empty($format) ? $format : \Context::getContext()->language->date_format_full;

        if (empty($dateTime)) {
            $date = Carbon::now(NativeCorePrestashop::getShopTimezone())->toDateTimeImmutable();
        } else {
            $date = NativeCorePrestashop::parseShopDate($dateTime);
            if ($date === false || $date->getTimestamp() <= 0) {
                return $dateTime;
            }
        }

        // 3000 year jalali
        if ($date->getTimestamp() < 32503667400) {
            return NativeCorePrestashop::formatJalaliDate($date, $format);
        }

        return $date->format($format);
    }

    /**
     * Display datetime based on custom format (jalali or gregorian)
     * Module::getInstanceByName('psy_localizer')->displayDateCustom($dateTime, $format, $gregorian);
     * {Tools::displayDateCustom($dateTime,$format,$gregorian)}
     *
     * @param $date
     * @param string $format
     * @param bool $gregorian
     * @return mixed|string
     */
    public function displayDateCustom($date, string $format = 'd F Y', bool $gregorian = false): mixed
    {
        if (!empty($gregorian)) {
            $dateTime = NativeCorePrestashop::parseShopDate($date);

            return $dateTime === false ? $date : $dateTime->format($format);
        }

        return self::getJalaliDate($date, $format);
    }
}
