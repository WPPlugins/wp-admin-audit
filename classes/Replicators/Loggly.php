<?php
/**
 * @copyright (C) 2021 - 2022 Holger Brandt IT Solutions
 * @license GPL2
 */

if(!defined('ABSPATH')){
    exit;
}

class WADA_Replicator_Loggly extends WADA_Replicator_Base
{
    protected $apiUrl = 'https://logs-01.loggly.com/inputs/{TOKEN}/tag/{TAGS}/';

    protected function setup(){
        $token = WADA_Settings::getReplicationToLogglyToken();
        if($token){ // token is required
            $this->apiUrl = str_replace('{TOKEN}', $token, $this->apiUrl);
            $tags = WADA_Settings::getReplicationToLogglyTags();
            $this->apiUrl = str_replace('{TAGS}', $tags, $this->apiUrl);
            WADA_Log::debug('Loggly->setup apiUrl: ' . $this->apiUrl);
        }else{
            $this->apiUrl = null; // not possible without token
        }
    }

    protected function send($severity, $message){
        if(!$this->apiUrl){
            WADA_Log::warning('Loggly->send Not possible, setup not complete');
            return false;
        }
        WADA_Log::debug('Loggly->send severity: '.$severity.', message: '.$message);
        list($res, $httpCode, $error) = $this->doLogglySendRequest($message);
        if($res){
            $resObj = json_decode($res);
            if($resObj && property_exists($resObj, 'response') && $resObj->response == 'ok') {
                WADA_Log::debug('Loggly->send response=ok');
                return true;
            }
        }
        WADA_Log::error('Loggly->send res: '.$res);
        WADA_Log::error('Loggly->send error: '.$error);
        WADA_Log::error('Loggly->send error: '.$error);
        return false;
    }

    protected function doLogglySendRequest($jsonData){
        $curl = curl_init($this->apiUrl);
        curl_setopt($curl, CURLOPT_POST, 1);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($curl, CURLOPT_POSTFIELDS, $jsonData);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
        // TODO MAKE SSL VERIFICATION A SETTING THAT CAN BE TURNED ON/OFF
        if('false' === 'true') {
            curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
            curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
        }
        curl_setopt($curl, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
        $result = curl_exec($curl);
        $httpCode = curl_getinfo($curl, CURLINFO_RESPONSE_CODE);
        $curlError = curl_error($curl);
        curl_close($curl);
        WADA_Log::debug('doLogglySendRequest curlError: '.$curlError);
        WADA_Log::debug('doLogglySendRequest httpCode: '.$httpCode);
        WADA_Log::debug('doLogglySendRequest result: '.$result);
        return array($result, $httpCode, $curlError);
    }

}