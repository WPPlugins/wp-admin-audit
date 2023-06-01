<?php
/**
 * @copyright (C) 2021 - 2023 Holger Brandt IT Solutions
 * @license GPL2
*/

if(!defined('ABSPATH')){
    exit;
}

class WADA_Layout_FileEvent extends WADA_Layout_EventDetailsBase
{
    const LAYOUT_IDENTIFIER = 'wada-layout-file-event';

    public function getEventTitleAndSubtitle(){ // overwrites parent
        if($this->event->object_id > 0) {
            $title = sprintf(__('%s ID %d', 'wp-admin-audit'), __('File', 'wp-admin-audit'), $this->event->object_id);
        }else{
            $title = sprintf(__('%s event', 'wp-admin-audit'),  __('File', 'wp-admin-audit'));
        }
        $subtitle = '';
        $fileName = '';
        $fileNameInfo = $this->extractEventInfoFromArray($this->event->infos, 'file');
        if($fileNameInfo){
            $fileName = $fileNameInfo->info_value;
        }

        switch($this->event->sensor_id){
            case WADA_Sensor_Base::EVT_FILE_THEME_FILE_EDIT:
                $title = sprintf(__('Theme file %s edited', 'wp-admin-audit'), $fileName);
                break;
            case WADA_Sensor_Base::EVT_FILE_PLUGIN_FILE_EDIT:
                $title = sprintf(__('Plugin file %s edited', 'wp-admin-audit'), $fileName);
                break;
        }
        return array($title, $subtitle);
    }

    public function renderFileContentDiff($field, $infoValue, $priorValue){
        $infoValue = (base64_decode($infoValue));
        $priorValue = (base64_decode($priorValue));

        $pluginBaseName = basename(realpath(__DIR__.'/../../../'));
        $pathToFineDiffLib = '/'.$pluginBaseName.'/classes/Lib/PHP-FineDiff-multibyte/GorHill/FineDiff/';
        require_once(WP_PLUGIN_DIR . $pathToFineDiffLib . 'FineDiff.php');
        require_once(WP_PLUGIN_DIR . $pathToFineDiffLib . 'FineDiffOp.php');
        require_once(WP_PLUGIN_DIR . $pathToFineDiffLib . 'FineDiffOps.php');
        require_once(WP_PLUGIN_DIR . $pathToFineDiffLib . 'FineDiffInsertOp.php');
        require_once(WP_PLUGIN_DIR . $pathToFineDiffLib . 'FineDiffCopyOp.php');
        require_once(WP_PLUGIN_DIR . $pathToFineDiffLib . 'FineDiffDeleteOp.php');
        require_once(WP_PLUGIN_DIR . $pathToFineDiffLib . 'FineDiffReplaceOp.php');
        require_once(WP_PLUGIN_DIR . $pathToFineDiffLib . 'FineDiffHtml.php');

        $opcodes = GorHill\FineDiff\FineDiff::getDiffOpcodes($priorValue, $infoValue, GorHill\FineDiff\FineDiff::$sentenceGranularity);
        $renderedDiff = GorHill\FineDiff\FineDiffHTML::renderDiffToHTMLFromOpcodes($priorValue, $opcodes);

        $innerHtml = '<tr class="show-text-diff">';
        $innerHtml .= '<td class="label" style="">' . esc_html($field) . '</td>';
        $innerHtml .= '<td class="value curr-value" title="" style="">' . '<pre>' . $renderedDiff . '</pre>' . '</td>';
        $innerHtml .= '<td class="value prior-value" title="" style="">' . '<pre>' . esc_html($priorValue) . '</pre>' . '</td>';
        $innerHtml .= '</tr>';
        return $innerHtml;
    }

    public function getSpecialInfoKeys(){
        return array(
            array('info_key' => 'content', 'callback' => array($this, 'renderFileContentDiff'))
        );
    }

    public function display($returnAsString = false){
        if($returnAsString){
            ob_start();
        }
    ?>
        <div class="<?php echo self::LAYOUT_IDENTIFIER; ?>">
            <?php
            list($title, $subtitle) = $this->getEventTitleAndSubtitle();
            $specialInfoKeys = $this->getSpecialInfoKeys();

            $additionalParams = array();
            switch($this->event->sensor_id){
                case WADA_Sensor_Base::EVT_FILE_THEME_FILE_EDIT:
                case WADA_Sensor_Base::EVT_FILE_PLUGIN_FILE_EDIT:
               //     $additionalParams[] = 'ONLY_SINGLE_VALUE';
            }

            $this->renderTitleAndDefaultEventInfos($title, $subtitle, $specialInfoKeys, $additionalParams);
            ?>
        </div>
    <?php
        return WADA_HtmlUtils::returnAsStringOrRender($returnAsString);
    }
}