<?php
/**
 * @copyright (C) 2021 - 2022 Holger Brandt IT Solutions
 * @license GPL2
*/

if(!defined('ABSPATH')){
    exit;
}

class WADA_View_Diagnosis extends WADA_View_BaseForm
{
    const VIEW_IDENTIFIER = 'wada-diagnosis';

    protected function handleFormSubmissions(){
        if(isset($_POST['submit'])){
            check_admin_referer(self::VIEW_IDENTIFIER);
        }
    }

    protected function displayForm(){
        global $wpdb, $wp_version;
        $allSettings = WADA_Settings::getAllSettings(true);
    ?>
        <div class="wrap">
            <h1><?php _e('System Diagnosis', 'wp-admin-audit') ?></h1>
            <form id="<?php echo self::VIEW_IDENTIFIER; ?>" method="post">
                <?php wp_nonce_field(self::VIEW_IDENTIFIER); ?>
                <input type="hidden" name="page" value="<?php echo esc_attr($this->getCurrentPage()); ?>" />
                <table class="form-table wada-system-diagnosis">
                    <tbody>
                    <tr>
                        <th><?php echo WADA_Version::getProductName(); ?></th>
                        <td><?php echo WADA_Version::getProductVersion(true); ?></td>
                    </tr>
                    <tr>
                        <th><?php _e('Site', 'wp-admin-audit'); ?></th>
                        <td><?php echo get_site_url(); ?></td>
                    </tr>
                    <tr>
                        <th><?php _e('Database version', 'wp-admin-audit'); ?></th>
                        <td><?php echo WADA_Settings::getDatabaseVersion(); ?></td>
                    </tr>
                    <tr>
                        <th><?php _e('Operating system', 'wp-admin-audit'); ?></th>
                        <td><?php echo php_uname(); ?></td>
                    </tr>
                    <tr>
                        <th><?php _e('Database version', 'wp-admin-audit'); ?></th>
                        <td><?php echo esc_html($wpdb->db_version()); ?></td>
                    </tr>
                    <tr>
                        <th><?php _e('WordPress version', 'wp-admin-audit'); ?></th>
                        <td><?php echo esc_html($wp_version); ?></td>
                    </tr>
                    <tr>
                        <th><?php _e('PHP version', 'wp-admin-audit'); ?></th>
                        <td><?php echo phpversion(); ?></td>
                    </tr>
                    <tr>
                        <th><?php _e('PHP max. execution time', 'wp-admin-audit'); ?></th>
                        <td><?php echo ini_get('max_execution_time'); ?></td>
                    </tr>
                    <tr>
                        <th><?php _e('PHP memory limit', 'wp-admin-audit'); ?></th>
                        <td><?php echo ini_get('memory_limit'); ?></td>
                    </tr>
                    <tr>
                        <th><?php echo 'PHP parse_ini_file'; ?></th>
                        <td><?php echo function_exists('parse_ini_file') ? __('OK', 'wp-admin-audit') : '<strong style="color:red">'.__('Disabled', 'wp-admin-audit').'</strong>'; ?></td>
                    </tr>
                    <tr>
                        <th><?php _e('PHP disabled functions', 'wp-admin-audit'); ?></th>
                        <td><?php
                            $disabledFunctions = ini_get('disable_functions');
                            if ($disabledFunctions!=''){
                                $dfArr = explode(',', $disabledFunctions);
                                sort($dfArr);
                                echo implode(', ', $dfArr);
                            }else{
                                _e('None', 'wp-admin-audit');
                            } ?>
                        </td>
                    </tr>
                    <tr>
                        <th><?php _e('Timezone', 'wp-admin-audit'); ?></th>
                        <td><?php
                            try {
                                $nowTime = new DateTime('now');
                                $timezoneTime = new DateTime('now', wp_timezone());
                                echo esc_html($timezoneTime->format('Y-m-d H:i:s') . ' ('.wp_timezone()->getName().')<br/>'.$nowTime->format('Y-m-d H:i:s') . ' (UTC)');
                            } catch (Exception $e) {
                                _e('Error', 'wp-admin-audit').': '.esc_html($e->getMessage());
                            }?>
                        </td>
                    </tr>
                    <tr>
                        <th><?php _e('Log file', 'wp-admin-audit'); ?></th>
                        <td><?php echo WADA_Log::getLogFile() .'<br/>'.WADA_FileUtils::getFileSizeOfFile(WADA_Log::getLogFile()); ?><br/><?php
                            $dwlLogNonce = wp_create_nonce('wada_dwl_log'); ?>
                            <div><a href="<?php echo admin_url('admin.php?wada_download=wada.log&_wpnonce='.$dwlLogNonce); ?>" target="_blank"><?php _e( 'Download', 'wp-admin-audit' );?></a><br/></div>
                            <div style="margin-top:10px;"><a href="#" id="deleteLog"><?php _e( 'Delete log file', 'wp-admin-audit' );?></a></div>
                        </td>
                    </tr>
                    <tr>
                        <td><?php _e( 'Settings', 'wp-admin-audit' ); ?>: </td>
                        <td>
                            <table><?php foreach($allSettings AS $key => $obj){ ?>
                                    <tr><td><?php echo esc_html($key); ?></td><td><?php echo esc_html($obj->value); ?></td></tr><?php
                            }?>
                            </table>
                        </td>
                    </tr>
                    </tbody>
                </table>
            </form>
        </div>
    <?php
    }

}