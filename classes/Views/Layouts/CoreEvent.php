<?php
/**
 * @copyright (C) 2021 - 2022 Holger Brandt IT Solutions
 * @license GPL2
*/

if(!defined('ABSPATH')){
    exit;
}

class WADA_Layout_CoreEvent extends WADA_Layout_EventDetailsBase
{
    const LAYOUT_IDENTIFIER = 'wada-layout-core-event';

    public function display($returnAsHtml = false){
        if($returnAsHtml){
            ob_start();
        }
    ?>
        <div class="<?php echo self::LAYOUT_IDENTIFIER; ?>">
            <?php
            $title = __('WordPress core', 'wp-admin-audit');
            $subtitle = '';

            switch($this->event->sensor_id){
                case WADA_Sensor_Base::EVT_CORE_UPDATE:
                    $versionAfter = $this->extractValueFromInfoArray($this->event->infos, 'CORE_VERSION');
                    $versionPrior = $this->extractPriorValueFromInfoArray($this->event->infos, 'CORE_VERSION');
                    if($versionAfter && $versionPrior){
                        $title = sprintf(__('WordPress core updated from version %s to %s', 'wp-admin-audit'), $versionPrior, $versionAfter);
                    }else if($versionAfter){
                        $title = sprintf(__('WordPress core updated to version %s', 'wp-admin-audit'), $versionAfter);
                    }else if($versionPrior){
                        $title = sprintf(__('WordPress core updated from version %s', 'wp-admin-audit'), $versionPrior);
                    }else{
                        $title = __('WordPress core updated', 'wp-admin-audit');
                    }
                    $updateSuccess = $this->extractValueFromInfoArray($this->event->infos, 'OP_SUCCESS');
                    $subtitle = (!is_null($updateSuccess) ? ((intval($updateSuccess) > 0) ? __('Update successful', 'wp-admin-audit') : __('Update failed', 'wp-admin-audit')) : '');
                    break;
            }

            $specialInfoKeys = array(
                array('info_key' => 'OP_SUCCESS', 'callback' => array($this, 'skipLine'))
            );
            $this->renderTitleAndDefaultEventInfos($title, $subtitle, $specialInfoKeys);
            ?>
        </div>
    <?php
        if($returnAsHtml){
            $html = ob_get_contents();
            ob_end_clean();
            return $html;
        }
    }
}