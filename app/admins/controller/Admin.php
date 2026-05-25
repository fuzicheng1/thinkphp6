<?php
namespace app\admins\controller;
use think\facade\Db;


class Admin extends CommonConteroller{
	
	public function index()
	{
		$data['adminList']=Db::table('admin')->select()->toArray();
		return view('/admin/index',$data);
	}
}