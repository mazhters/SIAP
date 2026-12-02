<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Master extends CI_Controller {
	
	function __construct()
	{
		parent::__construct();
	}
	
	function index()
  {
      $this->main();
  }
  
  function akun($param=NULL)
	{
		permission();
    $data = GetHeaderFooter();
    $data['main'] = 'master_akun';
    $data['filez'] = 'master';
    $data['functionz'] = 'akun';
    $data['labelz'] = 'User Access';
    $data['param'] = $param;
    $this->load->view('template', $data);
	}
  
  function akun_list($param=NULL,$param2=NULL)
  {
  	$db_master = $this->load->database('master', TRUE);
  	ini_set('memory_limit', -1);
  	$where="1=1";
  	$kolom = array("","Dept_ID","User_No","UserName","Login_ID","User_Email","User_Status","");
  	if(isset($_POST['order'][0]['column'])) $ord = $kolom[$_POST['order'][0]['column']]." ".$_POST['order'][0]['dir'];
  	else $ord = " User_No ";
		
		if(isset($_POST['search']['value'])) {
			$src = $_POST['search']['value'];
			if($src) {
				$src=$db_master->escape_like_str($src);
				$w_like=array();
				foreach($kolom as $val) {
					if($val) $w_like[] = $val." LIKE '%".$src."%'";
				}
				$where = "(".join(" OR ", $w_like).")";
			}
		}
		
		$new_where = "1=1";
		$query_no_limit = "SELECT * FROM ST_User_Access WHERE ".$new_where." AND ".$where." ORDER BY ".$ord;
		$query = "SELECT * FROM ST_User_Access WHERE ".$new_where." AND ".$where." ORDER BY ".$ord." OFFSET ".$_POST['start']." ROWS FETCH NEXT ".$_POST['length']." ROWS ONLY";
		$list = $db_master->query($query);
		$data = array();
	  $no = $_POST['start'];
	  foreach ($list->result_array() as $r) {
	  	$no++;
	  	$uid = $r['Login_ID'];
  		$check = "<a href='".site_url('master/akun_detail/'.$uid)."'><i class='icon icon-pencil'></i></a>";
		  //$check .= "&nbsp;&nbsp;<a href=''><i class='akt icon icon-trash' rel='".$uid."' zz='2'></i></a>";
		  $aktif = $r['User_Status']=="A" ? "<span style='color:green;'>Active</span>" : "<span style='color:red;'>InActive</span>";
		  $data[] = array($no, $r['Dept_ID'], $r['User_No'], $r['UserName'], $r['Login_ID'], $r['User_Email'], $aktif, $check);
	  }
	  
	  $output = array(
	                  "draw" => html_escape($_POST['draw']),
	                  "recordsTotal" => $db_master->query($query_no_limit)->num_rows(),
	                  "recordsFiltered" => $db_master->query($query_no_limit)->num_rows(),
	                  "data" => $data
	                 );
	  //output to json format
	  echo json_encode($output);
  }
  
  function akun_detail($id=0)
	{
		permission();
		$db_master = $this->load->database('master', TRUE);
    $data = GetHeaderFooter();
    $data['main'] = 'master_akun_detail';
    $data['filez'] = 'master';
    $data['functionz'] = 'akun';
    $data['labelz'] = 'Create Account';
    $data['id'] = $id;
    if($id) {
    	//$q = GetAll("member", array("id"=> "where/".$id))->result_array()[0];
    	$q = $db_master->query("Select * from ST_User_Access where Login_ID='".$id."'")->result_array()[0];
    	$data['val'] = $q;
    } else $data['val'] = array();
    $this->load->view('template', $data);
	}
	
	function akun_add()
  {
  	//ini_set('memory_limit', -1);
    $admin_id=permission();
    //if(GetUserGrup() <= 3) {
    	$db_master = $this->load->database('master', TRUE);
    	$ins=array();
	    $post = $param = $this->input->post();
			if(!$param['id']) {
				$ins['User_No'] = html_escape($post['User_No']);
				$ins['UserName'] = html_escape($post['UserName']);
				$ins['Login_ID'] = html_escape($post['Login_ID']);
				$ins['User_Email'] = html_escape($post['User_Email']);
				$ins['User_Status'] = html_escape($post['User_Status']);
				$ins['User_Type'] = html_escape($post['User_Type']);
				if($db_master->insert("ST_User_Access", $ins)){
					$this->session->set_flashdata("message", "success-Add Success");
				} else $this->session->set_flashdata("message", "danger-Add Failed");
	    } else {
	    	$upd['User_No'] = html_escape($post['User_No']);
				$upd['UserName'] = html_escape($post['UserName']);
				$upd['Login_ID'] = html_escape($post['Login_ID']);
				$upd['User_Email'] = html_escape($post['User_Email']);
				$upd['User_Status'] = html_escape($post['User_Status']);
				$upd['User_Type'] = html_escape($post['User_Type']);
				$db_master->where("Login_ID", $param['id']);
	    	if($db_master->update("ST_User_Access", $upd)) $this->session->set_flashdata("message", "success-Edit Success");
	    	else $this->session->set_flashdata("message", "danger-Edit Failed");
	    }
	  //}
    redirect(site_url('master/akun'));
  }
  
  function akun_aktif()
	{
		$idz = $this->input->post("idz");
		if($idz) {
			if($this->input->post("akt")==2) {
				$db_master->where("uid", $idz);
				$db_master->update("member", array("is_delete"=> 1));
			}
		}
	}
	
	function project($param=NULL)
	{
		permission();
    $data = GetHeaderFooter();
    $data['main'] = 'master_project';
    $data['filez'] = 'master';
    $data['functionz'] = 'project';
    $data['labelz'] = 'Project List';
    $data['param'] = $param;
    $this->load->view('template', $data);
	}
  
  function project_list($param=NULL,$param2=NULL)
  {
  	$db_master = $this->load->database('default', TRUE);
  	ini_set('memory_limit', -1);
  	$where="1=1";
  	$kolom = array("","PG_Code","PG_Name","Sts_Record","");
  	if(isset($_POST['order'][0]['column'])) $ord = $kolom[$_POST['order'][0]['column']]." ".$_POST['order'][0]['dir'];
  	else $ord = " PG_Code ";
		
		if(isset($_POST['search']['value'])) {
			$src = $_POST['search']['value'];
			if($src) {
				$src=$db_master->escape_like_str($src);
				$w_like=array();
				foreach($kolom as $val) {
					if($val) $w_like[] = $val." LIKE '%".$src."%'";
				}
				$where = "(".join(" OR ", $w_like).")";
			}
		}
		
		$new_where = "1=1";
		$query_no_limit = "SELECT * FROM ST_Project_Group WHERE ".$new_where." AND ".$where." ORDER BY ".$ord;
		$query = "SELECT * FROM ST_Project_Group WHERE ".$new_where." AND ".$where." ORDER BY ".$ord." OFFSET ".$_POST['start']." ROWS FETCH NEXT ".$_POST['length']." ROWS ONLY";
		$list = $db_master->query($query);
		$data = array();
	  $no = $_POST['start'];
	  foreach ($list->result_array() as $r) {
	  	$no++;
	  	$uid = $r['PG_Code'];
  		$check = "<a href='".site_url('master/project_detail/'.$uid)."'><i class='icon icon-pencil'></i></a>";
		  //$check .= "&nbsp;&nbsp;<a href=''><i class='akt icon icon-trash' rel='".$uid."' zz='2'></i></a>";
		  $aktif = $r['Sts_Record']=="A" ? "<span style='color:green;'>Active</span>" : "<span style='color:red;'>InActive</span>";
		  $data[] = array($no, $r['PG_Code'], $r['PG_Name'], $aktif, $check);
	  }
	  
	  $output = array(
	                  "draw" => html_escape($_POST['draw']),
	                  "recordsTotal" => $db_master->query($query_no_limit)->num_rows(),
	                  "recordsFiltered" => $db_master->query($query_no_limit)->num_rows(),
	                  "data" => $data
	                 );
	  //output to json format
	  echo json_encode($output);
  }
  
  function project_detail($id=0)
	{
		permission();
		$db_master = $this->load->database('default', TRUE);
    $data = GetHeaderFooter();
    $data['main'] = 'master_project_detail';
    $data['filez'] = 'master';
    $data['functionz'] = 'project';
    $data['labelz'] = 'Create Account';
    $data['id'] = $id;
    if($id) {
    	$q = $db_master->query("Select * from ST_Project_Group where PG_Code='".$id."'")->result_array()[0];
    	$data['val'] = $q;
    } else $data['val'] = array();
    $this->load->view('template', $data);
	}
	
	function project_add()
  {
  	//ini_set('memory_limit', -1);
    $admin_id=permission();
    //if(GetUserGrup() <= 3) {
    	$db_master = $this->load->database('default', TRUE);
    	$ins=array();
	    $post = $param = $this->input->post();
	    if(!$post['Sts_Record']) $post['Sts_Record']="I";
			$cek = $db_master->query("Select PG_Code from ST_Project_Group where PG_Code='".html_escape($post['PG_Code'])."'");
			if(!$param['id']) {
				if($cek->num_rows() <= 0) {
					$ins['PG_Code'] = html_escape($post['PG_Code']);
					$ins['PG_Name'] = html_escape($post['PG_Name']);
					$ins['Sts_Record'] = html_escape($post['Sts_Record']);
					if($db_master->insert("ST_Project_Group", $ins)){
						$this->session->set_flashdata("message", "success-Add Success");
					} else {
		    		$this->session->set_flashdata("message", "danger-Edit Failed");
		    		redirect(site_url('master/project_detail/'.$param['id']));
		    	}
		    } else {
		    	$this->session->set_flashdata("message", "danger-Project Code not available");
		    	redirect(site_url('master/project_detail/'.$param['id']));
		    }
	    } else {
	    	if($cek->num_rows() <= 0 || ($param['id']==$post['PG_Code'])) {
		    	$upd['PG_Code'] = html_escape($post['PG_Code']);
					$upd['PG_Name'] = html_escape($post['PG_Name']);
					$upd['Sts_Record'] = html_escape($post['Sts_Record']);
					$db_master->where("PG_Code", $param['id']);
		    	if($db_master->update("ST_Project_Group", $upd)) $this->session->set_flashdata("message", "success-Edit Success");
		    	else {
		    		$this->session->set_flashdata("message", "danger-Edit Failed");
		    		redirect(site_url('master/project_detail/'.$param['id']));
		    	}
		    } else {
		    	$this->session->set_flashdata("message", "danger-Project Code not available");
		    	redirect(site_url('master/project_detail/'.$param['id']));
		    }
	    }
	    //die($db_master->last_query());
	  //}
    redirect(site_url('master/project'));
  }
  
  function project_aktif()
	{
		$idz = $this->input->post("idz");
		if($idz) {
			if($this->input->post("akt")==2) {
				$db_master->where("uid", $idz);
				$db_master->update("member", array("is_delete"=> 1));
			}
		}
	}
	
	function property($param=NULL)
	{
		permission();
    $data = GetHeaderFooter();
    $data['main'] = 'master_property';
    $data['filez'] = 'master';
    $data['functionz'] = 'property';
    $data['labelz'] = 'Property List';
    $data['param'] = $param;
    $this->load->view('template', $data);
	}
  
  function property_list($param=NULL,$param2=NULL)
  {
  	$db_master = $this->load->database('default', TRUE);
  	ini_set('memory_limit', -1);
  	$where="1=1";
  	$kolom = array("","Prop_Type","Prop_Name","Sts_Record","");
  	if(isset($_POST['order'][0]['column'])) $ord = $kolom[$_POST['order'][0]['column']]." ".$_POST['order'][0]['dir'];
  	else $ord = " Prop_Type ";
		
		if(isset($_POST['search']['value'])) {
			$src = $_POST['search']['value'];
			if($src) {
				$src=$db_master->escape_like_str($src);
				$w_like=array();
				foreach($kolom as $val) {
					if($val) $w_like[] = $val." LIKE '%".$src."%'";
				}
				$where = "(".join(" OR ", $w_like).")";
			}
		}
		
		$new_where = "1=1";
		$query_no_limit = "SELECT * FROM ST_Property WHERE ".$new_where." AND ".$where." ORDER BY ".$ord;
		$query = "SELECT * FROM ST_Property WHERE ".$new_where." AND ".$where." ORDER BY ".$ord." OFFSET ".$_POST['start']." ROWS FETCH NEXT ".$_POST['length']." ROWS ONLY";
		$list = $db_master->query($query);
		$data = array();
	  $no = $_POST['start'];
	  foreach ($list->result_array() as $r) {
	  	$no++;
	  	$uid = $r['Prop_Type'];
  		$check = "<a href='".site_url('master/property_detail/'.$uid)."'><i class='icon icon-pencil'></i></a>";
		  //$check .= "&nbsp;&nbsp;<a href=''><i class='akt icon icon-trash' rel='".$uid."' zz='2'></i></a>";
		  $aktif = $r['Sts_Record']=="A" ? "<span style='color:green;'>Active</span>" : "<span style='color:red;'>InActive</span>";
		  $data[] = array($no, $r['Prop_Type'], $r['Prop_Name'], $aktif, $check);
	  }
	  
	  $output = array(
	                  "draw" => html_escape($_POST['draw']),
	                  "recordsTotal" => $db_master->query($query_no_limit)->num_rows(),
	                  "recordsFiltered" => $db_master->query($query_no_limit)->num_rows(),
	                  "data" => $data
	                 );
	  //output to json format
	  echo json_encode($output);
  }
  
  function property_detail($id=0)
	{
		permission();
		$db_master = $this->load->database('default', TRUE);
    $data = GetHeaderFooter();
    $data['main'] = 'master_property_detail';
    $data['filez'] = 'master';
    $data['functionz'] = 'property';
    $data['id'] = $id;
    if($id) {
    	$q = $db_master->query("Select * from ST_Property where Prop_Type='".$id."'")->result_array()[0];
    	$data['val'] = $q;
    } else $data['val'] = array();
    $this->load->view('template', $data);
	}
	
	function property_add()
  {
  	//ini_set('memory_limit', -1);
    $admin_id=permission();
    //if(GetUserGrup() <= 3) {
    	$db_master = $this->load->database('default', TRUE);
    	$ins=array();
	    $post = $param = $this->input->post();
	    if(!$post['Sts_Record']) $post['Sts_Record']="I";
			$cek = $db_master->query("Select Prop_Type from ST_Property where Prop_Type='".html_escape($post['Prop_Type'])."'");
			if(!$param['id']) {
				if($cek->num_rows() <= 0) {
					$ins['Prop_Type'] = html_escape($post['Prop_Type']);
					$ins['Prop_Name'] = html_escape($post['Prop_Name']);
					$ins['Sts_Record'] = html_escape($post['Sts_Record']);
					if($db_master->insert("ST_Property", $ins)){
						$this->session->set_flashdata("message", "success-Add Success");
					} else {
		    		$this->session->set_flashdata("message", "danger-Edit Failed");
		    		redirect(site_url('master/property_detail/'.$param['id']));
		    	}
		    } else {
		    	$this->session->set_flashdata("message", "danger-property Code not available");
		    	redirect(site_url('master/property_detail/'.$param['id']));
		    }
	    } else {
	    	if($cek->num_rows() <= 0 || ($param['id']==$post['Prop_Type'])) {
		    	$upd['Prop_Type'] = html_escape($post['Prop_Type']);
					$upd['Prop_Name'] = html_escape($post['Prop_Name']);
					$upd['Sts_Record'] = html_escape($post['Sts_Record']);
					$db_master->where("Prop_Type", $param['id']);
		    	if($db_master->update("ST_Property", $upd)) $this->session->set_flashdata("message", "success-Edit Success");
		    	else {
		    		$this->session->set_flashdata("message", "danger-Edit Failed");
		    		redirect(site_url('master/property_detail/'.$param['id']));
		    	}
		    } else {
		    	$this->session->set_flashdata("message", "danger-property Code not available");
		    	redirect(site_url('master/property_detail/'.$param['id']));
		    }
	    }
	    //die($db_master->last_query());
	  //}
    redirect(site_url('master/property'));
  }
  
  function property_aktif()
	{
		$idz = $this->input->post("idz");
		if($idz) {
			if($this->input->post("akt")==2) {
				$db_master->where("uid", $idz);
				$db_master->update("member", array("is_delete"=> 1));
			}
		}
	}
	
	function location($param=NULL)
	{
		permission();
    $data = GetHeaderFooter();
    $data['main'] = 'master_location';
    $data['filez'] = 'master';
    $data['functionz'] = 'location';
    $data['labelz'] = 'Location List';
    $data['param'] = $param;
    $this->load->view('template', $data);
	}
  
  function location_list($param=NULL,$param2=NULL)
  {
  	$db_master = $this->load->database('default', TRUE);
  	ini_set('memory_limit', -1);
  	$where="1=1";
  	$kolom = array("","Prop_Type","Loc_Code","Loc_Name","Sts_Record","");
  	if(isset($_POST['order'][0]['column'])) $ord = $kolom[$_POST['order'][0]['column']]." ".$_POST['order'][0]['dir'];
  	else $ord = " Loc_Code ";
		
		if(isset($_POST['search']['value'])) {
			$src = $_POST['search']['value'];
			if($src) {
				$src=$db_master->escape_like_str($src);
				$w_like=array();
				foreach($kolom as $val) {
					if($val) $w_like[] = $val." LIKE '%".$src."%'";
				}
				$where = "(".join(" OR ", $w_like).")";
			}
		}
		
		$new_where = "1=1";
		$query_no_limit = "SELECT * FROM ST_Property_Location WHERE ".$new_where." AND ".$where." ORDER BY ".$ord;
		$query = "SELECT * FROM ST_Property_Location WHERE ".$new_where." AND ".$where." ORDER BY ".$ord." OFFSET ".$_POST['start']." ROWS FETCH NEXT ".$_POST['length']." ROWS ONLY";
		$list = $db_master->query($query);
		$data = array();
	  $no = $_POST['start'];
	  foreach ($list->result_array() as $r) {
	  	$no++;
	  	$uid = $r['Loc_Code'];
  		$check = "<a href='".site_url('master/location_detail/'.$uid)."'><i class='icon icon-pencil'></i></a>";
		  //$check .= "&nbsp;&nbsp;<a href=''><i class='akt icon icon-trash' rel='".$uid."' zz='2'></i></a>";
		  $aktif = $r['Sts_Record']=="A" ? "<span style='color:green;'>Active</span>" : "<span style='color:red;'>InActive</span>";
		  $data[] = array($no, $r['Prop_Type'], $r['Loc_Code'], $r['Loc_Name'], $aktif, $check);
	  }
	  
	  $output = array(
	                  "draw" => html_escape($_POST['draw']),
	                  "recordsTotal" => $db_master->query($query_no_limit)->num_rows(),
	                  "recordsFiltered" => $db_master->query($query_no_limit)->num_rows(),
	                  "data" => $data
	                 );
	  //output to json format
	  echo json_encode($output);
  }
  
  function location_detail($id=0)
	{
		permission();
		$db_master = $this->load->database('default', TRUE);
    $data = GetHeaderFooter();
    $data['main'] = 'master_location_detail';
    $data['filez'] = 'master';
    $data['functionz'] = 'location';
    $data['id'] = $id;
    if($id) {
    	$q = $db_master->query("Select * from ST_Property_Location where Loc_Code='".$id."'")->result_array()[0];
    	$data['val'] = $q;
    } else $data['val'] = array();
    $this->load->view('template', $data);
	}
	
	function location_add()
  {
  	//ini_set('memory_limit', -1);
    $admin_id=permission();
    //if(GetUserGrup() <= 3) {
    	$db_master = $this->load->database('default', TRUE);
    	$ins=array();
	    $post = $param = $this->input->post();
	    if(!$post['Sts_Record']) $post['Sts_Record']="I";
			$cek = $db_master->query("Select Loc_Code from ST_Property_Location where Loc_Code='".html_escape($post['Loc_Code'])."'");
			if(!$param['id']) {
				if($cek->num_rows() <= 0) {
					$ins['Prop_Type'] = html_escape($post['Prop_Type']);
					$ins['Loc_Code'] = html_escape($post['Loc_Code']);
					$ins['Loc_Name'] = html_escape($post['Loc_Name']);
					$ins['Sts_Record'] = html_escape($post['Sts_Record']);
					if($db_master->insert("ST_Property_Location", $ins)){
						$this->session->set_flashdata("message", "success-Add Success");
					} else {
		    		$this->session->set_flashdata("message", "danger-Edit Failed");
		    		redirect(site_url('master/location_detail/'.$param['id']));
		    	}
		    } else {
		    	$this->session->set_flashdata("message", "danger-location Code not available");
		    	redirect(site_url('master/location_detail/'.$param['id']));
		    }
	    } else {
	    	if($cek->num_rows() <= 0 || ($param['id']==$post['Loc_Code'])) {
		    	$upd['Prop_Type'] = html_escape($post['Prop_Type']);
					$upd['Loc_Code'] = html_escape($post['Loc_Code']);
					$upd['Loc_Name'] = html_escape($post['Loc_Name']);
					$upd['Sts_Record'] = html_escape($post['Sts_Record']);
					$db_master->where("Loc_Code", $param['id']);
		    	if($db_master->update("ST_Property_Location", $upd)) $this->session->set_flashdata("message", "success-Edit Success");
		    	else {
		    		$this->session->set_flashdata("message", "danger-Edit Failed");
		    		redirect(site_url('master/location_detail/'.$param['id']));
		    	}
		    } else {
		    	$this->session->set_flashdata("message", "danger-location Code not available");
		    	redirect(site_url('master/location_detail/'.$param['id']));
		    }
	    }
	    //die($db_master->last_query());
	  //}
    redirect(site_url('master/location'));
  }
  
  function location_aktif()
	{
		$idz = $this->input->post("idz");
		if($idz) {
			if($this->input->post("akt")==2) {
				$db_master->where("uid", $idz);
				$db_master->update("member", array("is_delete"=> 1));
			}
		}
	}
}
