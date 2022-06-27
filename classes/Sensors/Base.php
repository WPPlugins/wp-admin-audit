<?php
/**
 * @copyright (C) 2021 - 2022 Holger Brandt IT Solutions
 * @license GPL2
*/

if(!defined('ABSPATH')){
    exit;
}

abstract class WADA_Sensor_Base
{
    const EVT_USER_REGISTRATION = 1;
    const EVT_USER_LOGIN = 2;
    const EVT_USER_LOGOUT = 3;
    const EVT_USER_UPDATE = 4;
    const EVT_USER_DELETE = 5;
    const EVT_POST_CREATE = 6;
    const EVT_POST_UPDATE = 7;
    const EVT_POST_DELETE = 8;
    const EVT_PLG_WADA_SENSOR_UPDATE = 9;
    const EVT_USER_LOGIN_FAILED = 10;
    const EVT_USER_PASSWORD_RESET = 11;
    const EVT_POST_TRASHED = 12;
    const EVT_POST_PUBLISHED = 13;
    const EVT_POST_UNPUBLISHED = 14;
    const EVT_PLG_WADA_SETTINGS_UPDATE = 15;
    const EVT_PLG_PSEUDO = 16;
    const EVT_PLG_WC_PRODUCT_CREATE = 17;
    const EVT_PLG_WC_PRODUCT_UPDATE = 18;
    const EVT_PLG_WC_PRODUCT_PUBLISHED = 19;
    const EVT_PLG_WC_PRODUCT_UNPUBLISHED = 20;
    const EVT_PLG_WC_PRODUCT_TRASHED = 21;
    const EVT_PLG_WC_PRODUCT_DELETED = 22;
    const EVT_PLUGIN_INSTALL = 23;
    const EVT_PLUGIN_DELETE = 24;
    const EVT_PLUGIN_ACTIVATE = 25;
    const EVT_PLUGIN_DEACTIVATE = 26;
    const EVT_THEME_INSTALL = 27;
    const EVT_THEME_DELETE = 28;
    const EVT_THEME_SWITCH = 29;
    const EVT_THEME_UPDATE = 30;
    const EVT_PLUGIN_UPDATE = 31;
    const EVT_CORE_UPDATE = 32;
    const EVT_MEDIA_CREATE = 33;
    const EVT_MEDIA_DELETE = 34;
    const EVT_MEDIA_UPDATE = 35;
    const EVT_SETTING_GENERAL_UPDATE = 36;
    const EVT_SETTING_WRITING_UPDATE = 37;
    const EVT_SETTING_READING_UPDATE = 38;
    const EVT_SETTING_DISCUSSION_UPDATE = 39;
    const EVT_SETTING_MEDIA_UPDATE = 40;
    const EVT_SETTING_PERMALINK_UPDATE = 41;
    const EVT_SETTING_PRIVACY_UPDATE = 42;

    const OBJ_TYPE_CORE_USER = 'WPU';
    const OBJ_TYPE_CORE_POST = 'WPP';
    const OBJ_TYPE_PLG_WADA_SENSOR = 'PLG_WADA_S';
    const OBJ_TYPE_PLG_WC_PRODUCT = 'PLG_WC_P';

    const GRP_CORE = 'Core';
    const GRP_MEDIA = 'Media';
    const GRP_POST = 'Post';
    const GRP_SETTING = 'Setting';
    const GRP_THEME = 'Theme';
    const GRP_USER = 'User';
    const GRP_PLUGIN = 'Plugin';
    const GRP_PLG_WADA = 'Wada';
    const GRP_PLG_WC_PRODUCT = 'Wooc_Product';

    const CAT_CORE = 'Core';
    const CAT_PLUGIN = 'Plugin';

    public $sensorGroup = null;
    public $activeSensors = array();
    public $eventTracker = array();

    public function __construct($sensorGroup = null){
        if($sensorGroup) {
            $sensorModel = new WADA_Model_Sensor();
            $sensorGroup = $sensorModel->normalizeSensorGroup($sensorGroup);
            $this->sensorGroup = $sensorGroup;
            $sensorModel->loadSensorsOfGroup($sensorGroup);
            foreach($sensorModel->_data AS $sensor){
                if($sensor->active > 0){
                    $this->activeSensors[$sensor->id] = $sensor->name;
                }
            }
        }
    }

    public function isActiveSensor($sensorId){
        return array_key_exists($sensorId, $this->activeSensors);
    }

    protected function skipEvent($sensorId, $becauseInactive = true, $reason = null){
        if($becauseInactive){
            WADA_Log::debug('Skipping event '.$sensorId . ' (active sensors in sensor group '.$this->sensorGroup.': '.implode(',', array_keys($this->activeSensors)).')');
        }else{
            WADA_Log::debug('Skipping event ' . $sensorId . ($reason ? ' ('.$reason.')' : ''));
        }
        return 0;
    }

    abstract function registerSensor();

    public static function getEventInfoElement($key, $value, $prior = null, $onlyIfValueIsNotNull = true){
        if(!is_null($value) || !$onlyIfValueIsNotNull){
            return array('info_key' => $key, 'info_value' => $value, 'prior_value' => $prior);
        }
        return null;
    }

    protected static function cleanupEventInfoArray($infos){
        $cleanedInfos = array();
        WADA_Log::debug('cleanupEventInfoArray infos: '.print_r($infos, true));
        if(is_null($infos)
            || !is_array($infos)
            || (is_array($infos) && (count($infos) == 0))
        ){
            WADA_Log::debug('cleanupEventInfoArray return empty array');
            return $cleanedInfos;
        }
        //WADA_Log::debug('cleanupEventInfoArray infos: '.print_r($infos, true));
        foreach($infos AS $info){
            if($info && is_array($info)
                && array_key_exists('info_key', $info)
                && array_key_exists('info_value', $info)
                && array_key_exists('prior_value', $info)
            ){
                $cleanedInfos[] = $info;
            }
        }
        WADA_Log::debug('cleanupEventInfoArray cleanedInfos: '.print_r($cleanedInfos, true));
        return $cleanedInfos;
    }

    /**
     * @param int $sensorId
     * @param object $event
     * @return bool
     */
    protected function storeEvent($sensorId, $event){
        $event->sensor_id = $sensorId;
        $event->infos = (property_exists($event, 'infos') ? self::cleanupEventInfoArray($event->infos) : array());
        $event->check_value_head = WADA_Model_Event::getHeaderCheckValue($event);
        $eventModel = new WADA_Model_Event();
        if($eventModel->store($event)){
            return true;
        }
        return false;
    }

    protected function getEventDefaults($userId = 0, $targetObjectId = 0, $targetObjectType = null){
        $userName = $userEmail = null;
        if($userId) {
            $wpUser = get_user_by('id', $userId);
        }else{
            $wpUser = wp_get_current_user();
        }

        if($wpUser instanceof WP_User){
            WADA_Log::debug('getEventDefaults wpUser '.print_r($wpUser, true));
            $userId = $wpUser->ID;
            $userName = $wpUser->user_login;
            $userEmail = $wpUser->user_email ;
        }

        $ipAddress = array_key_exists('REMOTE_ADDR', $_SERVER) ? $_SERVER['REMOTE_ADDR'] : null;
        if($ipAddress && WADA_Settings::isAnonymizeIPAddress()){
            $ipAddress = wp_privacy_anonymize_ip($ipAddress);
        }

        $data = array();
        $data['id'] = null;
        $data['occurred_on'] = WADA_DateUtils::getUTCforMySQLTimestamp();
        $data['site_id'] = (function_exists('get_current_blog_id') ? get_current_blog_id() : 0);
        $data['user_id'] = $userId;
        $data['user_name'] = $userName;
        $data['user_email'] = $userEmail;
        $data['object_type'] = $targetObjectType;
        $data['object_id'] = $targetObjectId;
        $data['source_ip'] = $ipAddress;
        $data['source_client'] = sanitize_text_field(array_key_exists('HTTP_USER_AGENT', $_SERVER) ? $_SERVER['HTTP_USER_AGENT'] : null);
        $data['check_value_head'] = null;
        $data['check_value_full'] = null;
        $data['replication_done'] = 0;
        $data['infos'] = null;
        WADA_Log::debug('getEventDefaults data '.print_r($data, true).', context/current_action: '.current_action());

        return $data;
    }

    public static function matchEvent($keyValuesToMatch, $searchArray, $logic = 'AND'){
        $logic = strtoupper($logic);
        if($logic === 'OR'){
            $res = false;
        }else{
            $logic = 'AND';
            $res = true;
        }

        if(count($keyValuesToMatch) && (!$searchArray || !is_array($searchArray))){
            return false; // nothing to find like that
        }
        if(count($keyValuesToMatch) == 0 && count($searchArray) == 0){
            return true; // both empty = all good
        }

        foreach($keyValuesToMatch AS $key => $value){
            $valInSearchArray = (array_key_exists($key, $searchArray)) ? $searchArray[$key] : null;
            if($logic === 'OR'){
                $res = ($res || ($valInSearchArray === $value));
                if($res === true) break;
            }else{
                $res = ($res && ($valInSearchArray === $value));
                if($res === false) break;
            }
        }
        return $res;
    }

}