<?php
namespace app\admins\controller;

use app\BaseController;
use think\facade\Session;
use think\facade\Db;
use think\facade\Request;

/**
 * 
 */
class CommonConteroller extends BaseController
{
	
	protected function initialize()
	{
		$user = Session::get('admin');
		if (!$user) {

			if (Request::isAjax()) {
				exit(json_encode(array('code'=>1,'msg'=>'你还未登录，请先登录')));
			}
			exit('<link rel="stylesheet" type="text/css" href="/static/layui/css/layui.css">
		<script src="/static/layui/layui.js"></script>
			<script >
				
			(()=>{
				
				 layer.msg("你还未登录，请先登录", {icon: 0});
				 setTimeout(function(){
				window.location.href="/admins/account/login";
			}, 2000);
				 
				})();

				
			</script>');
	
		}
	}
}