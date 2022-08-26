<?php
/**
 * @copyright (C) 2021 - 2022 Holger Brandt IT Solutions
 * @license GPL2
 */

if(!defined('ABSPATH')){
    exit;
}

class WADA_Replicator_Logtail extends WADA_Replicator_Base
{
    protected $apiUrl = 'https://in.logtail.com';
    protected $token = null;

    protected function setup(){
        $token = WADA_Settings::getReplicationToLogtailToken();
        if($token){ // token is required
            $this->token = $token;
        }else{
            $this->apiUrl = null; // not possible without token
        }
    }

    protected function send($severity, $message){
        if(!$this->apiUrl){
            WADA_Log::warning('Logtail->send Not possible, setup not complete');
            return false;
        }
        WADA_Log::debug('Logtail->send severity: '.$severity.', message: '.$message);
        list($res, $httpCode, $error) = $this->doLogtailSendRequest($message);
        if($httpCode === 200 || $httpCode === 201 || $httpCode === 202){
            WADA_Log::debug('Logtail->send response=ok');
            return true;
        }
        WADA_Log::error('Logtail->send res: '.$res);
        WADA_Log::error('Logtail->send httpCode: '.$httpCode);
        WADA_Log::error('Logtail->send error: '.$error);
        return false;
    }

    protected function doLogtailSendRequest($jsonData){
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
        curl_setopt($curl, CURLOPT_HTTPHEADER, array(
            'Content-Type: application/json' ,
            "Authorization: Bearer ".$this->token
        ));
        $result = curl_exec($curl);
        $httpCode = curl_getinfo($curl, CURLINFO_RESPONSE_CODE);
        $curlError = curl_error($curl);
        curl_close($curl);
        WADA_Log::debug('doLogtailSendRequest curlError: '.$curlError);
        WADA_Log::debug('doLogtailSendRequest httpCode: '.$httpCode);
        WADA_Log::debug('doLogtailSendRequest result: '.$result);
        return array($result, $httpCode, $curlError);
    }

}