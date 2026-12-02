<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller {
	
	function index()
  {
    $this->main();
  }
  
	public function main()
	{
		permission();
		/*$q = GetAll("Trx_HTC_Defect_Item_Photo", array("File_Path"=> "like/var"));
		foreach($q->result_array() as $r) {
			$path = "uploads/defect-photos/".$r['Attach_File_Name'];
			echo $r['Item_Photo_Code']." / ".$r['File_Path']."<br>";
			$this->db->where("Item_Photo_Code", $r['Item_Photo_Code']);
			$this->db->update("Trx_HTC_Defect_Item_Photo", array("File_Path"=> $path, "File_Ext"=> ".".$r['File_Ext']));
			//lastq();
		}
		die("OK");*/
    $data = GetHeaderFooter();
    $data['main'] = 'home';
    $data['labelz'] = 'Dashboard';
		$this->load->view('template', $data);
	}
	
	function ldap()
	{
		error_reporting(-1);
		ini_set('display_errors', 1);
		$ldaphost = "192.168.0.40";
		$ldapport = 389;
		$ldapconn = ldap_connect($ldaphost, $ldapport);
		if(!$ldapconn) die("Could not connect to $ldaphost");
		$ldap_password = "Intiland@123";//$_POST["password"];
		$ldap_user = "ctx.user01";//$username;
		if(strpos($ldap_user, '@')==false) $ldap_user = $ldap_user ."@intiland.com";
		$ldapbind = ldap_bind($ldapconn, $ldap_user, $ldap_password);
		if($ldapbind) die("OK");
		else die("NO");
		$xx = ldap_set_option($ldapconn, LDAP_OPT_PROTOCOL_VERSION, 3);
		//print_mz($xx);		
	}
}
