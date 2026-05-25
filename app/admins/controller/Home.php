<?php
namespace app\admins\controller;
use app\BaseController;
use think\facade\Db;

use think\facade\Session;
use think\facade\Cache;

class Home extends CommonConteroller{
	
	 public function index()
	{
		 
        
		$data['admin']=Session::get('admin');

		$data['group'] = Db::table('admin_group')->where('gid',$data['admin']['gid'])->find();

		$data['menulist'] = Db::table('admin_menu')->where('pid',0)->where('status',0)->where('ishidden',0)->select()->toArray();

		
		 foreach($data['menulist'] as $key => $menu){

			$data['menulist'][$key]['children']=Db::table('admin_menu')->where('pid', $menu['mid'])->where('status',0)->where('ishidden',0)->select()->toArray();
		}
		

	
		return view('/home/index',$data);

	}
	
	public function welcome()
	{
		return view('/home/welcome');
	}
	
}
