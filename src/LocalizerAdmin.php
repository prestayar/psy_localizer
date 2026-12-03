<?php
/**
 * Prestashop localizer
 * Comprehensive localization of Prestashop specifically tailored for the Persian language and the Iranian market.
 *
 * @author Hashem Afkhami <hashemafkhami89@gmail.com>
 * @copyright (c) 2025 - PrestaYar Team
 * @website https://prestayar.com
 */
namespace PrestaYar\Localizer;

if (!defined('_PS_VERSION_')) {
    exit;
}

use PrestaSDK\V071\Controller\AdminController;
use PrestaYar\Localizer\Api\Service\ProductInfoManager;

class LocalizerAdmin extends AdminController
{
    /**
     * @var string
     */
    protected $translationClass;

    /**
     * @var ProductInfoManager
     */
    private $productInfoManager;    

    protected $sidebarOrientation = 'horizontal';

    /**
     * Initialize the controller
     */
    public function __construct()
    {
        parent::__construct();
        $this->translationClass = 'localizeradmin';
    }
    
    public function getmenuItems()
    {
        $menuItems = [
            'position_info' => [
                'configure' => [
                    'title' => $this->module->l('Configure', 'localizeradmin'),
                    'link' => $this->module->getModuleAdminLink($this->module->configsAdminController, 'configure'),
                    'icon' => 'icon-gear',
                ],
                'document' => [
                    'title' => $this->module->l('Document', 'localizeradmin'),
                    'link' => $this->module->getModuleAdminLink($this->module->configsAdminController, 'document'),
                    'icon' => 'icon-support',
                ]
            ],
        ];

        if (!empty(self::$webServiceResponse['product_info']['help_link'])){
            $menuItems['position_info']['help'] = [
                'title' => $this->module->l('Help', 'localizeradmin'),
                'link' => self::$webServiceResponse['product_info']['help_link'],
                'icon' => 'icon-question-circle',
            ];
        }

        return $menuItems;
    }    

    public function setMedia($isNewTheme = false)
    {
        parent::setMedia($isNewTheme);

        $this->context->controller->addCSS($this->module->getPathUri() . '/views/css/admin/localizer-init.css');
    }


    /**
     * Initialize SDK Panel with module information
     */
    public function initSDKPanel()
    {
        $this->initInfoModule();

        // Set module about URL
        $controller = $this->module->configsAdminController ?? null;
        if (!empty($controller)) {
            $this->pushPanelVar('module_about_url', $this->module->getModuleAdminLink($controller, 'dashboard'));  
        }        

        parent::initSDKPanel();
    }    

    /**
     * Initialize ProductInfoManager
     */
    private function initInfoModule(): void
    {
        // Set module information for SDK panel
        set_error_handler(static function (int $severity, string $message, string $file, int $line): bool {
            if (!(error_reporting() & $severity)) {
                return false;
            }

            throw new \ErrorException($message, 0, $severity, $file, $line);
        });

        try {
            $moduleInfo = $this->getProductInfoManager()->getModuleInfo();
        } catch (\Throwable $e) {
            $moduleInfo = [
                'data' => null,
                'errors' => [
                    [
                        'type' => 'api_error',
                        'message' => $e->getMessage(),
                        'code' => 'API_REQUEST_FAILED',
                    ],
                ],
            ];
        } finally {
            restore_error_handler();
        }

        // Apply visibility after reading the cache so debug errors never leak into production.
        if (!defined('_PS_MODE_DEV_') || !_PS_MODE_DEV_) {
            $moduleInfo['errors'] = [];
        }

        $this->pushPanelVar('module_info', $moduleInfo);   
        
        if (isset($moduleInfo['data']['update_info']['version'])) {
            if (version_compare($this->module->version, $moduleInfo['data']['update_info']['version'], '>=')) {
                $this->pushPanelVar('status_update', 'success');
            } else {
                $this->pushPanelVar('status_update', 'warning');
                $this->pushPanelVar('tooltip_message', $this->module->l('A new version of the module has been released, please update!', $this->translationClass));
            }
        }
    }    

    /**
     * Get ProductInfoManager instance
     */
    protected function getProductInfoManager(): ProductInfoManager
    {
        if (!$this->productInfoManager) {
            $this->productInfoManager = new ProductInfoManager(
                $this->module,
                \Tools::getShopDomain(true),
            );
        }
        
        return $this->productInfoManager;
    }
}
