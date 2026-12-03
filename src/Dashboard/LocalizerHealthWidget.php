<?php

declare(strict_types=1);

namespace PrestaYar\Localizer\Dashboard;

use PrestaSDK\V071\Dashboard\Widget\HealthWidget;

final class LocalizerHealthWidget extends HealthWidget
{
    public function getTemplates(): array
    {
        $templates = parent::getTemplates();
        $templates['versionModal'] = 'file:' . dirname(__DIR__, 2)
            . '/views/templates/admin/dashboard/localizer-version-modal.tpl';

        return $templates;
    }
}
