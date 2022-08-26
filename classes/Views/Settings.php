<?php
/**
 * @copyright (C) 2021 - 2022 Holger Brandt IT Solutions
 * @license GPL2
*/

if(!defined('ABSPATH')){
    exit;
}

class WADA_View_Settings extends WADA_View_BaseForm
{
    const VIEW_IDENTIFIER = 'wada-settings';

    public function __construct() {
        add_action('admin_footer', array($this, 'loadJavascriptActions'));
        WADA_ScriptUtils::loadSelect2();
    }

    protected function saveFormSubmission(){
        $settingsPriorSaving = WADA_Settings::getAllSettings();

        $settingsSubmitted = sanitize_text_field($_POST['form-submitted']);
        if($settingsSubmitted === 'general') {
            WADA_Settings::setRetentionPeriod(intval($_POST[WADA_Settings::EVENT_LOG_RETENTION_PERIOD_NUM]), sanitize_text_field($_POST[WADA_Settings::EVENT_LOG_RETENTION_PERIOD_UNIT]));
            WADA_Settings::setIsAnonymizeIPAddress(array_key_exists(WADA_Settings::ANONYMIZE_IP_ADDRESS, $_POST));
            WADA_Settings::setIsDeleteDatabaseDataOnUninstall(array_key_exists(WADA_Settings::DELETE_DB_DATA_ON_UNINSTALL, $_POST));
            WADA_Settings::setLoggingLevel(intval($_POST[WADA_Settings::LOGGING_LEVEL]));
            WADA_Settings::setLogFileSizeWarningLevel(intval($_POST[WADA_Settings::LOGGING_LOG_FILE_WARNING_SIZE_MB]));
            WADA_Settings::setIsLoggingForced(array_key_exists(WADA_Settings::LOGGING_FORCED, $_POST));
            WADA_Settings::setLastActivitiesWidgetEnabled(array_key_exists(WADA_Settings::WIDGET_LAST_ACTIVITIES_ENABLED, $_POST));
            WADA_Settings::setLastActivitiesWidgetNrOfItems(intval($_POST[WADA_Settings::WIDGET_LAST_ACTIVITIES_NR_ITEMS]));
        }elseif($settingsSubmitted === 'useracc') {
            WADA_Settings::setUserAccountAutoAdjustEnableStatus(array_key_exists(WADA_Settings::UAC_AUTO_ADJUST_ENABLED, $_POST));
            WADA_Settings::setUserAccountAutoAdjustRolesInScope(array_key_exists(WADA_Settings::UAC_AUTO_ADJUST_ROLES_IN_SCOPE, $_POST) ? $_POST[WADA_Settings::UAC_AUTO_ADJUST_ROLES_IN_SCOPE] : array());
            WADA_Settings::setUserAccountAutoAdjustInactiveSinceDaysCriteria(array_key_exists(WADA_Settings::UAC_AUTO_ADJUST_INACTIVE_SINCE_DAYS_CRITERIA, $_POST) ? intval($_POST[WADA_Settings::UAC_AUTO_ADJUST_INACTIVE_SINCE_DAYS_CRITERIA]) : 365);
            WADA_Settings::setUserAccountAutoAdjustChangeToRole(array_key_exists(WADA_Settings::UAC_AUTO_ADJUST_CHANGE_TO_ROLE, $_POST) ? sanitize_text_field($_POST[WADA_Settings::UAC_AUTO_ADJUST_CHANGE_TO_ROLE]) : 'subscriber');
            WADA_Settings::setUserAccountEnforcePwChangeEnableStatus(array_key_exists(WADA_Settings::UAC_ENF_PW_CHG_ENABLED, $_POST));
            WADA_Settings::setUserAccountEnforcePwChangeEveryXDays(array_key_exists(WADA_Settings::UAC_ENF_PW_CHG_EVERY_X_DAYS, $_POST) ? intval($_POST[WADA_Settings::UAC_ENF_PW_CHG_EVERY_X_DAYS]) : 90);
            WADA_Settings::setUserAccountEnforcePwChangeRolesInScope(array_key_exists(WADA_Settings::UAC_ENF_PW_CHG_ROLES_IN_SCOPE, $_POST) ? $_POST[WADA_Settings::UAC_ENF_PW_CHG_ROLES_IN_SCOPE] : array());
            WADA_Settings::setUserAccountEnforcePwChangeNotifications(array_key_exists(WADA_Settings::UAC_ENF_PW_CHG_NOTIFICATIONS, $_POST) ? $_POST[WADA_Settings::UAC_ENF_PW_CHG_NOTIFICATIONS] : array());
        }elseif($settingsSubmitted === 'replica') {
            WADA_Settings::setReplicationToLogglyEnableStatus(array_key_exists(WADA_Settings::REPL_LOGGLY_ENABLED, $_POST));
            WADA_Settings::setReplicationToLogglyToken(array_key_exists(WADA_Settings::REPL_LOGGLY_TOKEN, $_POST) ? sanitize_text_field($_POST[WADA_Settings::REPL_LOGGLY_TOKEN]) : '');
            WADA_Settings::setReplicationToLogglyTags(array_key_exists(WADA_Settings::REPL_LOGGLY_TAGS, $_POST) ? sanitize_text_field($_POST[WADA_Settings::REPL_LOGGLY_TAGS]) : '');
            WADA_Settings::setReplicationToLogtailEnableStatus(array_key_exists(WADA_Settings::REPL_LOGTAIL_ENABLED, $_POST));
            WADA_Settings::setReplicationToLogtailToken(array_key_exists(WADA_Settings::REPL_LOGTAIL_TOKEN, $_POST) ? sanitize_text_field($_POST[WADA_Settings::REPL_LOGTAIL_TOKEN]) : '');
        }

        $settingsAfterSaving = WADA_Settings::getAllSettings();
        do_action('wp_admin_audit_settings_update', $settingsAfterSaving, $settingsPriorSaving);
    }

    protected function handleFormSubmissions(){
        if(isset($_POST['submit'])){
            check_admin_referer(self::VIEW_IDENTIFIER);
            $this->saveFormSubmission();
            $this->enqueueMessage(__('Settings saved', 'wp-admin-audit'), 'success');
        }
    }

    public function cleanupEventLogAjaxResponse(){
        WADA_Log::debug('cleanupEventLogAjaxResponse');
        check_ajax_referer(self::VIEW_IDENTIFIER);

        $res = WADA_Maintenance::cleanupEventLog();

        $response = array('success' => $res);

        die( json_encode( $response ) );
    }

    protected function displayForm(){
        $tab = isset($_GET['tab']) ? sanitize_text_field($_GET['tab']) : 'tab-general';
        $periodNumMeta = WADA_Settings::getMetadataForSetting(WADA_Settings::EVENT_LOG_RETENTION_PERIOD_NUM);
        $periodUnitMeta = WADA_Settings::getMetadataForSetting(WADA_Settings::EVENT_LOG_RETENTION_PERIOD_UNIT);
        $retentionPeriodNum = WADA_Settings::getRetentionPeriodNum();
        $retentionPeriodUnit = WADA_Settings::getRetentionPeriodUnit();
        $retentionPeriodInDays = WADA_Settings::getRetentionPeriodInDays();
        $maxRetention = WADA_Version::getFtSetting(WADA_Version::FT_ID_RET);
        WADA_Log::debug('num: '.$retentionPeriodNum.' unit: '.$retentionPeriodUnit.' = '.$retentionPeriodInDays.' days '.' in context of '.$maxRetention);
        $norm = false;
        $lt = ($maxRetention < 100000);
        $ltSubMonth = ($maxRetention <= 31);
        if(($retentionPeriodInDays > $maxRetention) || (($retentionPeriodInDays == 0) && $lt)){
            $norm = true;
            if($ltSubMonth){
                $retentionPeriodNum = $maxRetention;
                $retentionPeriodUnit = 'd';
            }else{
                $retentionPeriodNum = floor($maxRetention/12);
                $retentionPeriodUnit = 'm';
            }
            WADA_Log::debug('Changed to num: '.$retentionPeriodNum.' unit '.$retentionPeriodUnit);
        }
    ?>
        <div class="wrap">
            <h1><?php _e('Settings', 'wp-admin-audit'); ?></h1>
                <h2 class="nav-tab-wrapper">
                    <a href="<?php echo admin_url('/admin.php?page=wp-admin-audit-settings'); ?>&tab=tab-general" class="nav-tab<?php echo ( $tab === 'tab-general' ? ' nav-tab-active' : '' ); ?>" data-slug="tab-general"><?php esc_html_e( 'General', 'wp-admin-audit' ); ?></a>
                    <a href="<?php echo admin_url('/admin.php?page=wp-admin-audit-settings'); ?>&tab=tab-sensors" class="nav-tab<?php echo ( $tab === 'tab-sensors' ? ' nav-tab-active' : '' ); ?>" data-slug="tab-sensors"><?php esc_html_e( 'Sensors', 'wp-admin-audit' ); ?></a>
                    <a href="<?php echo admin_url('/admin.php?page=wp-admin-audit-settings'); ?>&tab=tab-useracc" class="nav-tab<?php echo ( $tab === 'tab-useracc' ? ' nav-tab-active' : '' ); ?>" data-slug="tab-useracc"><?php esc_html_e( 'User accounts', 'wp-admin-audit' ); ?></a>
                    <a href="<?php echo admin_url('/admin.php?page=wp-admin-audit-settings'); ?>&tab=tab-replica" class="nav-tab<?php echo ( $tab === 'tab-replica' ? ' nav-tab-active' : '' ); ?>" data-slug="tab-replica"><?php esc_html_e( 'Replication', 'wp-admin-audit' ); ?></a>
                </h2>
                <div class="nav-tab-content<?php echo ( $tab === 'tab-general' ? ' nav-tab-content-active' : '' ); ?>" id="nav-tab-content-tab-general">
                    <form id="<?php echo self::VIEW_IDENTIFIER; ?>" method="post">
                        <?php wp_nonce_field(self::VIEW_IDENTIFIER); ?>
                        <input type="hidden" name="page" value="<?php echo esc_attr($this->getCurrentPage()); ?>" />
                        <input type="hidden" name="form-submitted" value="general" />
                        <table class="form-table wada-settings-table">
                            <tbody>
                                <tr>
                                    <th scope="row"><label><?php echo esc_html($periodNumMeta->label); echo ($lt ? ' <br/><em class="wada-greyed-out" title="'.esc_attr__('You need to upgrade your WP Admin Audit product edition to get a higher or unlimited retention period', 'wp-admin-audit').'">'.sprintf(__('Maximum', 'wp-admin-audit').': '.__('%d days', 'wp-admin-audit'), intval($maxRetention)).'</em>' : ''); ?></label></th>
                                    <td><fieldset><?php
                                            WADA_HtmlUtils::boolToggleField('unlimited_retention', __('Keep event log indefinitely', 'wp-admin-audit'), $retentionPeriodNum == 0, ($lt ? array('input_class' => 'wada-hidden', 'label_class' => 'wada-hidden') : array()));
                                            ?></fieldset><fieldset class="limited_retention"><label><?php _e('Keep events for:', 'wp-admin-audit'); ?></label><?php
                                            WADA_HtmlUtils::inputField(WADA_Settings::EVENT_LOG_RETENTION_PERIOD_NUM, '', $retentionPeriodNum, array('omit_label'=>true,'id'=>('setting'.WADA_Settings::EVENT_LOG_RETENTION_PERIOD_NUM)));
                                            WADA_HtmlUtils::hiddenField('setting-prior-'.WADA_Settings::EVENT_LOG_RETENTION_PERIOD_NUM, $retentionPeriodNum);
                                            WADA_HtmlUtils::hiddenField('retention-days-on-file', $retentionPeriodInDays);
                                            $disOpt = array_merge((($norm||$lt) ? array('y') : array()), ((($norm||$lt) && $ltSubMonth) ? array('m') : array()));
                                            WADA_Log::debug('disOpt: '.print_r($disOpt, true));
                                            WADA_HtmlUtils::selectField(WADA_Settings::EVENT_LOG_RETENTION_PERIOD_UNIT, '', $retentionPeriodUnit, $periodUnitMeta->selectOptions, $disOpt, false, array('omit_label'=>true,'id'=>('setting'.WADA_Settings::EVENT_LOG_RETENTION_PERIOD_UNIT)));
                                            echo '<span class="hTip" title="'.esc_attr__('Determines how long the records should be kept in the event log (before they are deleted)', 'wp-admin-audit').'"><span class="dashicons dashicons-info"></span></span>';
                                            echo '<div id="retentionWarning" class="notice notice-warning" style="display: none;padding:10px;">'.__('The new retention period is smaller than the previous one. If you save the settings, all events before the new retention period will be deleted', 'wp-admin-audit').'</div>';
                                            ?></fieldset>
                                        <?php if(isset($_GET['cleanup'])): ?><a id="cleanupEventLog" href="#"><?php _e('Cleanup event log', 'wp-admin-audit'); ?></a></td><?php endif; ?>
                                </tr>
                                <?php WADA_Settings::renderSettingField(WADA_Settings::WIDGET_LAST_ACTIVITIES_ENABLED); ?>
                                <?php WADA_Settings::renderSettingField(WADA_Settings::WIDGET_LAST_ACTIVITIES_NR_ITEMS); ?>
                                <?php WADA_Settings::renderSettingField(WADA_Settings::ANONYMIZE_IP_ADDRESS); ?>
                                <?php WADA_Settings::renderSettingField(WADA_Settings::DELETE_DB_DATA_ON_UNINSTALL); ?>
                                <?php WADA_Settings::renderSettingField(WADA_Settings::LOGGING_LEVEL); ?>
                                <?php WADA_Settings::renderSettingField(WADA_Settings::LOGGING_LOG_FILE_WARNING_SIZE_MB); ?>
                                <?php WADA_Settings::renderSettingField(WADA_Settings::LOGGING_FORCED); ?>
                            </tbody>
                        </table>
                        <p class="submit"><input type="submit" name="submit" id="submit" class="button button-primary" value="<?php esc_attr_e('Save general settings', 'wp-admin-audit'); ?>"></p>
                    </form>
                </div>


                <div class="nav-tab-content<?php echo ( $tab === 'tab-sensors' ? ' nav-tab-content-active' : '' ); ?>" id="nav-tab-content-tab-sensors">
                    <?php
                    $view = new WADA_View_Sensors(array(
                        'subview-mode' => true
                    ));
                    $view->execute();
                    ?>
                </div>
                <div class="nav-tab-content<?php echo ( $tab === 'tab-useracc' ? ' nav-tab-content-active' : '' ); ?>" id="nav-tab-content-tab-useracc">
                    <form id="<?php echo self::VIEW_IDENTIFIER; ?>" method="post">
                        <?php wp_nonce_field(self::VIEW_IDENTIFIER); ?>
                        <input type="hidden" name="page" value="<?php echo esc_attr($this->getCurrentPage()); ?>" />
                        <input type="hidden" name="form-submitted" value="useracc" />

                        <?php
                        /* @@REMOVE_START_WADA_startup@@ */
                        /*  */
                        /* @@REMOVE_END_WADA_startup@@ */
                        ?>

                        <?php
                        /* @@REMOVE_START_WADA_enterprise@@ */
                        /* @@REMOVE_START_WADA_business@@ */
                        // Set "demo" values to show in product editions where this is not available
                        WADA_Settings::setUserAccountAutoAdjustEnableStatus(1);
                        WADA_Settings::setUserAccountAutoAdjustRolesInScope(array('administrator'));
                        WADA_Settings::setUserAccountAutoAdjustInactiveSinceDaysCriteria(30);
                        WADA_Settings::setUserAccountAutoAdjustChangeToRole('subscriber');
                        ?>
                        <table class="form-table wada-settings-table">
                            <tbody>
                            <tr><td colspan="2"><h3><?php _e('Auto-adjust / auto-disable inactive accounts', 'wp-admin-audit'); ?> <span class="available-in-pro-edition"><?php echo ' &mdash; '.sprintf(__('Available in %s', 'wp-admin-audit'), WADA_Version::getMinV4Ft(WADA_Version::FT_ID_UAC_AUTO_A)); ?></span></h3></td></tr>
                            <?php WADA_Settings::renderDisabledSettingField(WADA_Settings::UAC_AUTO_ADJUST_ENABLED); ?>
                            <?php WADA_Settings::renderDisabledSettingField(WADA_Settings::UAC_AUTO_ADJUST_ROLES_IN_SCOPE); ?>
                            <?php WADA_Settings::renderDisabledSettingField(WADA_Settings::UAC_AUTO_ADJUST_INACTIVE_SINCE_DAYS_CRITERIA); ?>
                            <?php WADA_Settings::renderDisabledSettingField(WADA_Settings::UAC_AUTO_ADJUST_CHANGE_TO_ROLE); ?>
                            </tbody>
                        </table>
                        <?php
                        WADA_Settings::setUserAccountAutoAdjustEnableStatus(0); // disable again
                        /* @@REMOVE_END_WADA_business@@ */
                        /* @@REMOVE_END_WADA_enterprise@@ */
                        ?>




                        <?php
                        /* @@REMOVE_START_WADA_startup@@ */
                        /*  */
                        /* @@REMOVE_END_WADA_startup@@ */
                        ?>

                        <?php
                        /* @@REMOVE_START_WADA_enterprise@@ */
                        /* @@REMOVE_START_WADA_business@@ */
                        // Set "demo" values to show in product editions where this is not available
                        WADA_Settings::setUserAccountEnforcePwChangeEnableStatus(1);
                        WADA_Settings::setUserAccountEnforcePwChangeEveryXDays(90);
                        WADA_Settings::setUserAccountEnforcePwChangeRolesInScope(array('administrator'));
                        WADA_Settings::setUserAccountEnforcePwChangeNotifications(array('30','7','1'));
                        ?>
                        <table class="form-table wada-settings-table">
                            <tbody>
                            <tr><td colspan="2"><h3><?php _e('Enforce periodic password change', 'wp-admin-audit'); ?> <span class="available-in-pro-edition"><?php echo ' &mdash; '.sprintf(__('Available in %s', 'wp-admin-audit'), WADA_Version::getMinV4Ft(WADA_Version::FT_ID_UAC_AUTO_A)); ?></span></h3></td></tr>
                            <?php WADA_Settings::renderDisabledSettingField(WADA_Settings::UAC_ENF_PW_CHG_ENABLED); ?>
                            <?php WADA_Settings::renderDisabledSettingField(WADA_Settings::UAC_ENF_PW_CHG_EVERY_X_DAYS); ?>
                            <?php WADA_Settings::renderDisabledSettingField(WADA_Settings::UAC_ENF_PW_CHG_ROLES_IN_SCOPE); ?>
                            <?php WADA_Settings::renderDisabledSettingField(WADA_Settings::UAC_ENF_PW_CHG_NOTIFICATIONS); ?>
                            </tbody>
                        </table>
                        <?php
                        WADA_Settings::setUserAccountEnforcePwChangeEnableStatus(0); // disable again
                        /* @@REMOVE_END_WADA_business@@ */
                        /* @@REMOVE_END_WADA_enterprise@@ */
                        ?>
                        <p class="submit"><input type="submit" name="submit" id="submit" class="button button-primary" value="<?php esc_attr_e('Save user account settings', 'wp-admin-audit'); ?>"></p>
                    </form>
                </div>
                <div class="nav-tab-content<?php echo ( $tab === 'tab-replica' ? ' nav-tab-content-active' : '' ); ?>" id="nav-tab-content-tab-replica">
                    <form id="<?php echo self::VIEW_IDENTIFIER; ?>" method="post">
                        <?php wp_nonce_field(self::VIEW_IDENTIFIER); ?>
                        <input type="hidden" name="page" value="<?php echo esc_attr($this->getCurrentPage()); ?>" />
                        <input type="hidden" name="form-submitted" value="replica" />

                        <?php
                        /* @@REMOVE_START_WADA_startup@@ */
                        /*  */
                        /* @@REMOVE_END_WADA_startup@@ */
                        ?>

                        <?php
                        /* @@REMOVE_START_WADA_enterprise@@ */
                        /* @@REMOVE_START_WADA_business@@ */
                        // Set "demo" values to show in product editions where this is not available
                        WADA_Settings::setReplicationToLogglyEnableStatus(1);
                        WADA_Settings::setReplicationToLogglyToken('xxxxxxxx-xxxx-xxxx-xxxx-xxxxxxxxxxxx');
                        WADA_Settings::setReplicationToLogglyTags('wp-admin-audit', 'wordpress');
                        WADA_Settings::setReplicationToLogtailEnableStatus(1);
                        WADA_Settings::setReplicationToLogtailToken('AbcDEFghIjkLmNOpQrstUv1w');
                        ?>
                        <h3><?php esc_html_e( 'Replication', 'wp-admin-audit' ); ?><span class="available-in-pro-edition"><?php echo ' &mdash; '.sprintf(__('Available in %s', 'wp-admin-audit'), WADA_Version::getMinV4Ft(WADA_Version::FT_ID_REPLICATE)); ?></span></h3>
                        <table class="form-table wada-settings-table">
                            <tbody>
                            <tr><td colspan="2"><h3><?php _e('Loggly', 'wp-admin-audit'); ?></h3></td></tr>
                            <?php WADA_Settings::renderDisabledSettingField(WADA_Settings::REPL_LOGGLY_ENABLED); ?>
                            <?php WADA_Settings::renderDisabledSettingField(WADA_Settings::REPL_LOGGLY_TOKEN); ?>
                            <?php WADA_Settings::renderDisabledSettingField(WADA_Settings::REPL_LOGGLY_TAGS); ?>
                            </tbody>
                        </table>
                        <table class="form-table wada-settings-table">
                            <tbody>
                            <tr><td colspan="2"><h3><?php _e('Logtail', 'wp-admin-audit'); ?></h3></td></tr>
                            <?php WADA_Settings::renderDisabledSettingField(WADA_Settings::REPL_LOGTAIL_ENABLED); ?>
                            <?php WADA_Settings::renderDisabledSettingField(WADA_Settings::REPL_LOGTAIL_TOKEN); ?>
                            </tbody>
                        </table>
                        <?php
                        WADA_Settings::setReplicationToLogglyEnableStatus(0); // disable again
                        WADA_Settings::setReplicationToLogglyToken('');
                        WADA_Settings::setReplicationToLogtailEnableStatus(0); // disable again
                        WADA_Settings::setReplicationToLogtailToken('');
                        /* @@REMOVE_END_WADA_business@@ */
                        /* @@REMOVE_END_WADA_enterprise@@ */
                        ?>

                        <p class="submit"><input type="submit" name="submit" id="submit" class="button button-primary" value="<?php esc_attr_e('Save replication settings', 'wp-admin-audit'); ?>"></p>
                    </form>
                </div>

        </div>
    <?php
    }


    function loadJavascriptActions(){
        ?>
        <script type="text/javascript">
            (function ($) {
                function onUnlimitedRetentionToggle(){
                    let unlimitedRetentionActive = $('#unlimited_retention').prop('checked');
                    let unitInputId = '#setting<?php echo wp_json_encode(WADA_Settings::EVENT_LOG_RETENTION_PERIOD_UNIT); ?>';
                    let retentionInputId = '#setting<?php echo wp_json_encode(WADA_Settings::EVENT_LOG_RETENTION_PERIOD_NUM); ?>';
                    let priorRetentionInputId = '#setting-prior-<?php echo wp_json_encode(WADA_Settings::EVENT_LOG_RETENTION_PERIOD_NUM); ?>';
                    let retentionNum = jQuery(retentionInputId).val();
                    let priorRetentionNum = jQuery(priorRetentionInputId).val();
                    if(unlimitedRetentionActive){
                        jQuery('label[for="unlimited_retention"]').removeClass('wada-greyed-out');
                        $('.limited_retention').hide();
                        jQuery(priorRetentionInputId).val(retentionNum);
                        jQuery(retentionInputId).val(0);
                    }else{
                        if(priorRetentionNum == 0){ // come up with some reasonable defaults
                            if(jQuery(unitInputId).val() == 'd'){
                                priorRetentionNum = 30;
                            }else{
                                priorRetentionNum = 1;
                            }
                        }
                        jQuery(retentionInputId).val(priorRetentionNum);
                        $('.limited_retention').show();
                        jQuery('label[for="unlimited_retention"]').addClass('wada-greyed-out');
                    }
                }
                function onRetentionPeriodUpdate(){
                    let numInputId = '#setting<?php echo wp_json_encode(WADA_Settings::EVENT_LOG_RETENTION_PERIOD_NUM); ?>';
                    let unitInputId = '#setting<?php echo wp_json_encode(WADA_Settings::EVENT_LOG_RETENTION_PERIOD_UNIT); ?>';
                    let retentionNum = jQuery(numInputId).val();
                    let retentionPeriodUnit = jQuery(unitInputId).val();
                    let newRetentionInDays = getRetentionDays(retentionNum, retentionPeriodUnit);
                    let retentionDaysOnFile = parseInt(jQuery('#retention-days-on-file').val());
                    console.log('new period: '+newRetentionInDays);
                    console.log('on file is: '+retentionDaysOnFile);
                    let isPeriodShortened = false;
                    if(retentionDaysOnFile != newRetentionInDays){
                        if(retentionDaysOnFile == 0){ // prev. unlimited, now limited
                            isPeriodShortened = true;
                        }
                        if(newRetentionInDays > 0 && newRetentionInDays < retentionDaysOnFile){ // new period smaller than previous
                            isPeriodShortened = true;
                        }
                    }
                    if(isPeriodShortened){
                        $('#retentionWarning').show();
                    }else{
                        $('#retentionWarning').hide();
                    }
                }
                function updateHideLikes(){
                    $("[data-hide-like]").each(function() {
                        let controllingId = '#'+jQuery(this).attr('data-hide-like-controlling');
                        let valueToShow = jQuery(this).attr('data-hide-like-value-to-show');
                        let isCurrentlyVisible = jQuery(this).is(":visible");
                        let controllingElement = jQuery(controllingId);
                        let controllingElementType = controllingElement[0].type;
                        let actualValue = null;

                        if(controllingElementType == 'checkbox'){
                            let isChecked = jQuery(controllingElement[0]).is(':checked');
                            if(isChecked){
                                actualValue = jQuery(controllingId).val();
                            }
                        }else if(controllingElementType == 'select'){
                            actualValue = jQuery(controllingId).val();
                        }

                        if(actualValue == valueToShow && !isCurrentlyVisible){
                            jQuery(this).closest('tr').show();
                        }else if(actualValue != valueToShow && isCurrentlyVisible){
                            jQuery(this).closest('tr').hide();
                        }
                    });
                }
                $('#unlimited_retention').on('change', function (e) {
                    onUnlimitedRetentionToggle();
                    onRetentionPeriodUpdate();
                });
                $('#setting<?php echo wp_json_encode(WADA_Settings::EVENT_LOG_RETENTION_PERIOD_NUM); ?>').on('change', function (e) {
                    onRetentionPeriodUpdate();
                });
                $('#setting<?php echo wp_json_encode(WADA_Settings::EVENT_LOG_RETENTION_PERIOD_UNIT); ?>').on('change', function (e) {
                    onRetentionPeriodUpdate();
                });
                $('input, select').on('change', function(e){
                   updateHideLikes();
                });
                $('#cleanupEventLog').on('click', function (e) {
                    e.preventDefault();
                    let data = {};
                    jQuery.ajax({
                            url: ajaxurl,
                            data: jQuery.extend({
                            _wpnonce: jQuery('#_wpnonce').val(),
                            action: '_wada_ajax_cleanup_event_log'
                    }, data),
                        success: function (response) {
                            var resp = jQuery.parseJSON(response);
                            if(resp && resp.success){
                                console.log(data);
                            }else{
                                console.log(response);
                                console.log(resp);
                            }
                        }
                    });
                });

                function getRetentionDays(retentionNum, retentionPeriodUnit){
                    retentionNum = Math.abs(parseInt(retentionNum));
                    let res = 0;
                    switch(retentionPeriodUnit){
                        case 'd':
                            res = retentionNum;
                            break;
                        case 'm':
                            res = retentionNum*31;
                            break;
                        case 'y':
                            res = retentionNum*365;
                            break;
                        default:
                            res = retentionNum;
                    }
                    return res;
                }
                onUnlimitedRetentionToggle(); // for init
                updateHideLikes(); // for init

            })(jQuery);


            jQuery(document).ready(function() {
                jQuery('#setting<?php echo esc_js(WADA_Settings::UAC_AUTO_ADJUST_ROLES_IN_SCOPE); ?>, #setting<?php echo esc_js(WADA_Settings::UAC_ENF_PW_CHG_ROLES_IN_SCOPE); ?>').select2({
                    width: 'auto',
                    closeOnSelect: false,
                    multiple: true,
                    dropdownAutoWidth: true,
                    placeholder: '<?php echo esc_js(__('Select the user role(s)', 'wp-admin-audit')); ?>'
                });
                jQuery('#setting<?php echo esc_js(WADA_Settings::UAC_ENF_PW_CHG_NOTIFICATIONS); ?>').select2({
                    width: 'auto',
                    closeOnSelect: false,
                    multiple: true,
                    dropdownAutoWidth: true,
                    placeholder: '<?php echo esc_js(__('Select days prior to send a notification in advance', 'wp-admin-audit')); ?>'
                });
            });
        </script>
        <?php
    }

}