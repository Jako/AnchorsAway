<?php
/**
 * @package anchorsaway
 * @subpackage plugin
 */

namespace TreehillStudio\AnchorsAway\Plugins\Events;

use modResource;
use TreehillStudio\AnchorsAway\Plugins\Plugin;

class OnDocFormPrerender extends Plugin
{
    public function process()
    {
        $this->modx->controller->addLexiconTopic('anchorsaway:default');

        if ($this->modx->user && $this->modx->user->hasSessionContext('mgr')) {
            $assetsUrl = $this->anchorsaway->getOption('assetsUrl');
            $jsUrl = $this->anchorsaway->getOption('jsUrl') . 'mgr/';
            $jsSourceUrl = $assetsUrl . '../../../source/js/mgr/';

            if ($this->anchorsaway->getOption('debug') && ($this->anchorsaway->getOption('assetsUrl') != MODX_ASSETS_URL . 'components/anchorsaway/')) {
                $this->modx->controller->addJavascript($jsSourceUrl . 'anchorsaway.js?v=v' . $this->anchorsaway->version);
                $this->modx->controller->addJavascript($jsSourceUrl . 'helper/combo.js?v=v' . $this->anchorsaway->version);
            } else {
                $this->modx->controller->addJavascript($jsUrl . 'anchorsaway.min.js?v=v' . $this->anchorsaway->version);
            }

            /** @var modResource $resource */
            $resource = $this->modx->controller->resource;
            // The unsaved form value is set as resource field, when the form is reloaded (e.g. after a template change)
            $generateUrl = $resource->get('generate_url') ?? $resource->getProperty('generate_url', 'anchorsaway', '1');
            // Normalize the value, since it is inserted into the script below
            $generateUrl = in_array($generateUrl, ['true', true, '1', 1], true) ? '1' : '0';

            $this->modx->controller->addHtml(<<<HTML
<script type="text/javascript">
    var AnchorsAwaySettingLoaded = false;
    MODx.on('ready',function() {
        if (!AnchorsAwaySettingLoaded) {
            var settingsRight = Ext.getCmp('modx-page-settings-right'),
                fld = {
                    xtype: 'anchorsaway-combo-boolean',
                    name: 'generate_url',
                    hiddenName: 'generate_url',
                    fieldLabel: _('anchorsaway.generate_url'),
                    description: _('anchorsaway.generate_url_desc'),
                    value: '$generateUrl',
                    anchor: '100%'
                };
    
            if (settingsRight) {
                settingsRight.add([fld]);
                settingsRight.doLayout();
            }
            AnchorsAwaySettingLoaded = true;
        }
    });
</script>
HTML
            );
        }
    }
}
