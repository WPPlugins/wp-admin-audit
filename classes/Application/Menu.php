<?php
/**
 * @copyright (C) 2021 - 2022 Holger Brandt IT Solutions
 * @license GPL2
*/

if(!defined('ABSPATH')){
    exit;
}

class WADA_Menu
{
    public static function adminMenu() {

        $capabilityMainMenu = 'manage_options';
        $slugMainMenu = 'wp-admin-audit';

        /* Based on icon-only.svg from WADA logo set */
        $iconBase64 = 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iOTEuODM5IiBoZWlnaHQ9IjEwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KCiA8Zz4KICA8dGl0bGU+TGF5ZXIgMTwvdGl0bGU+CiAgPHBhdGggaWQ9InN2Z18xIiBkPSJtNDUuOTcyNjQsMGw0My4wMjczNiwyNC44MzA1NWwwLDQ5LjYzMTc3bC00Mi45NDMzMiwyNC44MzA1NWwtNDMuMDI5MzIsLTI0LjgwMzE4bC0wLjAyNzM2LC00OS42MzE3N2w0Mi45NzI2NCwtMjQuODU3OTF6bTAuMDI3MzYsMTQuNTE4MzZsLTMwLjQzMjI3LDE3LjU4NTA1bDAsMzUuMTcyMDVsMzAuNDg4OTYsMTcuNTgzMDlsMzAuNDAyOTYsLTE3LjYxMDQ1bC0wLjAyNzM2LC0zNS4xNzAwOWwtMzAuNDMyMjcsLTE3LjU1OTY0em0tMC4wMDE5NSwxMC41NjA0MWwyMS4zMTgyMywxMi4zMTc1NWwwLDI0LjU1MTA1bC0yMS4zMTgyMywxMi4zMTc1NWwtMjEuMjkwODYsLTEyLjI5MDE4bC0wLjAyOTMyLC0yNC41Nzg0MWwyMS4zMjIxNCwtMTIuMzE5NWwtMC4wMDE5NSwwLjAwMTk1eiIgZmlsbC1ydWxlPSJldmVub2RkIiBmaWxsPSJjdXJyZW50Q29sb3IiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyIvPgogPC9nPgo8L3N2Zz4=';

        $pageTitleSuffix =  ' - ' . __('WP Admin Audit', 'wp-admin-audit');
        $mainPageHookSuffix = add_menu_page(
            'WP Admin Audit',
            __( 'WP Admin Audit', 'wp-admin-audit' ),
            $capabilityMainMenu,
            $slugMainMenu,
            array( __CLASS__, 'mainPage' ),
            $iconBase64,
            3
        );

        $eventLogPageHookSuffix = add_submenu_page(
            $slugMainMenu,
            __('Event Log', 'wp-admin-audit') . $pageTitleSuffix,
            __('Event Log', 'wp-admin-audit'),
            $capabilityMainMenu,
            $slugMainMenu.'-events',
            array( __CLASS__, 'eventsPage' )
        );

        $sensorConfigPageHookSuffix = add_submenu_page(
            $slugMainMenu,
            __('Sensors', 'wp-admin-audit') . $pageTitleSuffix,
            __('Sensors', 'wp-admin-audit'),
            $capabilityMainMenu,
            $slugMainMenu.'-sensors',
            array( __CLASS__, 'sensorsPage' )
        );

        $notificationPageHookSuffix = add_submenu_page(
            $slugMainMenu,
            __('Notifications','wp-admin-audit') . $pageTitleSuffix,
            __('Notifications', 'wp-admin-audit'),
            $capabilityMainMenu,
            $slugMainMenu.'-notifications',
            array( __CLASS__, 'notificationsPage' )
        );

        $settingsPageHookSuffix = add_submenu_page(
            $slugMainMenu,
            __('Settings','wp-admin-audit') . $pageTitleSuffix,
            __('Settings', 'wp-admin-audit'),
            $capabilityMainMenu,
            $slugMainMenu.'-general-settings',
            array( __CLASS__, 'settingsPage' )
        );

        $infoPageHookSuffix = add_submenu_page(
            $slugMainMenu,
            __('Info','wp-admin-audit') . $pageTitleSuffix,
            __('Info', 'wp-admin-audit'),
            $capabilityMainMenu,
            $slugMainMenu.'-info',
            array( __CLASS__, 'infoPage' )
        );

        add_action('load-' . $mainPageHookSuffix, array('WADA_Menu', 'loadScreenOptions_mainPage'));
        add_action('load-' . $eventLogPageHookSuffix, array('WADA_Menu', 'loadScreenOptions_eventsPage'));
        add_action('load-' . $sensorConfigPageHookSuffix, array('WADA_Menu', 'loadScreenOptions_sensorsPage'));
        add_action('load-' . $settingsPageHookSuffix, array('WADA_Menu', 'loadScreenOptions_settingsPage'));
        add_action('load-' . $infoPageHookSuffix, array('WADA_Menu', 'loadScreenOptions_infoPage'));
    }

    public static function loadScreenOptions_mainPage(){
    }

    public static function loadScreenOptions_eventsPage(){
    }

    public static function loadScreenOptions_sensorsPage(){
    }

    public static function loadScreenOptions_settingsPage(){
    }

    public static function loadScreenOptions_infoPage(){
    }

    public static function mainPage() {
        $view = new WADA_View_Dashboard();
        $view->execute();
    }

    public static function eventsPage(){
        if(self::getSubpage() === 'details'){
            $view = new WADA_View_EventDetails(self::getIdFromRequest());
        }else {
            $view = new WADA_View_Events();
        }
        $view->execute();
    }

    public static function sensorsPage(){
        if(self::getSubpage() === 'sensor'){
           $view = new WADA_View_Sensor(self::getIdFromRequest());
        }else {
            $view = new WADA_View_Sensors();
        }
        $view->execute();
    }

    public static function notificationsPage(){
        $view = new WADA_View_Notifications();
        $view->execute();
    }


    public static function settingsPage(){
        $view = new WADA_View_Settings();
        $view->execute();
    }

    public static function infoPage(){
        if(self::getSubpage() === 'diagnosis'){
            $view = new WADA_View_Diagnosis();
        }else {
            $view = new WADA_View_Info();
        }
        $view->execute();
    }

    public static function adminAssets() {
        $includeAdminStyles = false;
        $page = '';
        if ( isset( $_GET['page'] ) && ! empty( $_GET['page'] )){
            $page = sanitize_text_field($_GET['page']);

            // include on known admin pages as well as pages starting with "wp-admin-audit-"
            if ($page === 'wp-admin-audit'
                || $page === 'wp-admin-audit-events'
                || $page === 'wp-admin-audit-general-settings'
                || $page === 'wp-admin-audit-info'
                || (strpos( $page , 'wp-admin-audit-') === 0)) {
                $includeAdminStyles = true;
            }
        }

        if($includeAdminStyles){
            WADA_Log::debug('adminAssets Include admin styles (page: '.$page.')');
            $pluginPath = 'wp-admin-audit';
            $assetsUrl = trailingslashit( plugins_url($pluginPath) );
            wp_register_style('wada_admin_style', $assetsUrl . 'assets/css/wada.admin.css');
            wp_register_style('wada_toggle_style', $assetsUrl . 'assets/css/wada.toggle.css');
            wp_enqueue_style('wada_admin_style');
            wp_enqueue_style('wada_toggle_style');

            switch($page){
                case 'wp-admin-audit-info':
                    WADA_ScriptUtils::loadTabs();
                    break;
                case 'wp-admin-audit-events':
                    add_thickbox(); // for modal (used for CSV export)
                    break;
            }
        }
    }

    protected static function getSubpage(){
        if (isset($_GET['subpage'])){
            return sanitize_text_field($_GET['subpage']);
        }
        return null;
    }

    protected static function getIdFromRequest($idAttr='sid', $default = 0){
        if (isset($_GET[$idAttr])){
            return absint($_GET[$idAttr]);
        }
        return $default;
    }
}