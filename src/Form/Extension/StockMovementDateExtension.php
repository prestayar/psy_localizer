<?php

declare(strict_types=1);

namespace PrestaYar\Localizer\Form\Extension;

use Module;
use PrestaShop\PrestaShop\Core\Domain\Product\Stock\QueryResult\StockMovement;
use PrestaShopBundle\Form\Admin\Sell\Product\Stock\StockMovementType;
use Symfony\Component\Form\AbstractTypeExtension;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\Form\FormRendererInterface;
use Symfony\Component\Form\FormView;

final class StockMovementDateExtension extends AbstractTypeExtension
{
    public function __construct(private readonly FormRendererInterface $formRenderer)
    {
    }

    public static function getExtendedTypes(): iterable
    {
        return [StockMovementType::class];
    }

    public function finishView(FormView $view, FormInterface $form, array $options): void
    {
        $dateView = $view->children['date'];
        $this->formRenderer->setTheme(
            $dateView,
            '@Modules/psy_localizer/views/templates/admin/form/stock_movement_date.html.twig'
        );

        if (($form->getData()['type'] ?? null) !== StockMovement::EDITION_TYPE) {
            return;
        }

        $date = $dateView->vars['value'];
        if (!is_string($date) || $date === '') {
            return;
        }

        $localizer = Module::getInstanceByName('psy_localizer');
        if (!$localizer || !$localizer->isConvertDate()) {
            return;
        }

        $dateView->vars['jalali_date'] = $localizer->getJalaliDate($date, 'Y-m-d H:i:s');
    }
}
