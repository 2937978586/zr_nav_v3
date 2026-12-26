<?php
/* *
 * 配置文件
 */
 
//↓↓↓↓↓↓↓↓↓↓请在这里配置您的基本信息↓↓↓↓↓↓↓↓↓↓↓↓↓↓↓
//商户ID
$alipay_config['partner'] = $conf['epay_pid'];

//商户KEY
$alipay_config['key'] = $conf['epay_key'];


//↑↑↑↑↑↑↑↑↑↑请在这里配置您的基本信息↑↑↑↑↑↑↑↑↑↑↑↑↑↑↑


//签名方式 不需修改
$alipay_config['sign_type'] = strtoupper('MD5');

//字符编码格式 目前支持 gbk 或 utf-8
$alipay_config['input_charset'] = strtolower('utf-8');

//访问模式,根据自己的服务器是否支持ssl访问，若支持请选择https；若不支持请选择http
$alipay_config['transport'] = 'http';

//支付API地址
$alipay_config['apiurl'] = $conf['epay_url'];

//↓↓↓↓↓↓↓↓↓↓多个支付单独对接配置↓↓↓↓↓↓↓↓↓↓↓↓↓↓↓

if ($conf['epays_open']==1 && !empty($type)) {
	if ($type=='qqpay' || $type=='alipay' || $type=='wxpay') {
		if (!empty($conf[$type.'_pid']) && !empty($conf[$type.'_key']) && strstr($conf[$type.'_url'], 'http')!==false) {
			//商户ID
			$alipay_config['partner'] = $conf[$type.'_pid'];

			//商户KEY
			$alipay_config['key'] = $conf[$type.'_key'];

			//支付API地址
			$alipay_config['apiurl'] = $conf[$type.'_url'];
		}
	}
}

//↑↑↑↑↑↑↑↑↑↑多个支付单独对接配置↑↑↑↑↑↑↑↑↑↑↑↑↑↑↑
?>