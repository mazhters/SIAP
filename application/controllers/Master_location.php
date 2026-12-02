<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Master_location extends CI_Controller {
	
	var $label = "Property Location - List";
	var $file = "master_location";
	var $table = "ST_Property_Location";
	var $primary = "Loc_Code";
	var $label_field = "Property Code,Location Code,Location Name,Status";
	var $field_show = "Prop_Type,Loc_Code,Loc_Name,Sts_Record";
	var $field_crud = "Prop_Type,Loc_Code,Loc_Name,Sts_Record";
	
	function __construct()
	{
		parent::__construct();
	}
	
	function index()
  {
      $this->master_location();
  }
	
	function master_location()
	{
		permission();
    $data = GetHeaderFooter();
    $data['main'] = $this->file;
    $data['filez'] = $this->file;
    $data['functionz'] = $this->file;
    $data['labelz'] = $this->label;
    $data['label_field'] = $this->label_field;
    $this->load->view('template', $data);
	}
  
  function master_location_list($param=NULL,$param2=NULL)
  {
  	$db_master = $this->load->database('default', TRUE);
  	ini_set('memory_limit', -1);
  	$where="1=1";
  	$kolom = array("",explode(",",$this->field_show),"");
  	if(isset($_POST['order'][0]['column'])) $ord = $kolom[$_POST['order'][0]['column']]." ".$_POST['order'][0]['dir'];
  	else $ord = " ".$this->primary." ";
		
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
		$query_no_limit = "SELECT * FROM ".$this->table." WHERE ".$new_where." AND ".$where." ORDER BY ".$ord;
		$query = "SELECT * FROM ".$this->table." WHERE ".$new_where." AND ".$where." ORDER BY ".$ord." OFFSET ".$_POST['start']." ROWS FETCH NEXT ".$_POST['length']." ROWS ONLY";
		$list = $db_master->query($query);
		$data = array();
	  $no = $_POST['start'];
	  $exp = explode(",",$this->field_show);
	  foreach ($list->result_array() as $key=> $r) {
	  	$no++;
	  	$uid = $r[$this->primary];
  		$check = "<a href='".site_url($this->file.'/'.$this->file.'_detail/'.$uid)."'><i class='icon icon-pencil'></i></a>";
		  //$check .= "&nbsp;&nbsp;<a href=''><i class='akt icon icon-trash' rel='".$uid."' zz='2'></i></a>";
		  //$aktif = $r['Sts_Record']=="A" ? "<span style='color:green;'>Active</span>" : "<span style='color:red;'>InActive</span>";
		  //$data[] = array($no, $r['PG_Code'], $r['PG_Name'], $aktif, $check);
		  $data[$key][] = $no;
		  foreach($exp as $e) {
		  	if($e=="Sts_Record") $r[$e] = $r['Sts_Record']=="A" ? "<span style='color:green;'>Active</span>" : "<span style='color:red;'>InActive</span>";
		  	$data[$key][] = $r[$e];
		  }
		  $data[$key][] = $check;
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
  
  function master_location_detail($id=0)
	{
		permission();
		$db_master = $this->load->database('default', TRUE);
    $data = GetHeaderFooter();
    $data['main'] = $this->file.'_detail';
    $data['filez'] = $this->file;
    $data['functionz'] = $this->file;
    $data['labelz'] = $this->label;
    $data['id'] = $id;
    if($id) {
    	$q = $db_master->query("Select * from ".$this->table." where ".$this->primary."='".$id."'")->result_array()[0];
    	$data['val'] = $q;
    } else $data['val'] = array();
    $this->load->view('template', $data);
	}
	
	function master_location_add()
  {
  	//ini_set('memory_limit', -1);
    $admin_id=permission();
  	$db_master = $this->load->database('default', TRUE);
  	$exp=explode(",",$this->field_crud);
  	$ins=array();
    $post = $param = $this->input->post();
    if(!$post['Sts_Record']) $post['Sts_Record']="I";
		$cek = $db_master->query("Select ".$this->primary." from ".$this->table." where ".$this->primary."='".html_escape($post[$this->primary])."'");
		if(!$param['id']) {
			$q_last_id=$db_master->query("Select ".$this->primary." from ".$this->table." ORDER BY id DESC OFFSET 0 ROWS FETCH NEXT 1 ROWS ONLY");
			if($q_last_id->num_rows() > 0) $last_id = $q_last_id->result_array()[0];
			else $last_id[$this->primary]=0;
			$ins['id'] = $last_id[$this->primary] ? $last_id[$this->primary]+1 : 1;
			if($cek->num_rows() <= 0) {
				foreach($exp as $e) {
					$ins[$e] = html_escape($post[$e]);
				}
				if($db_master->insert($this->table, $ins)){
					$this->session->set_flashdata("message", "success-Add Success");
				} else {
	    		$this->session->set_flashdata("message", "danger-Edit Failed");
	    		redirect(site_url($this->file.'/'.$this->file.'_detail/'.$param['id']));
	    	}
	    } else {
	    	$this->session->set_flashdata("message", "danger-Project Code not available");
	    	redirect(site_url($this->file.'/'.$this->file.'_detail/'.$param['id']));
	    }
    } else {
    	if($cek->num_rows() <= 0 || ($param['id']==$post[$this->primary])) {
	    	foreach($exp as $e) {
					$upd[$e] = html_escape($post[$e]);
				}
				$db_master->where($this->primary, $param['id']);
	    	if($db_master->update($this->table, $upd)) $this->session->set_flashdata("message", "success-Edit Success");
	    	else {
	    		$this->session->set_flashdata("message", "danger-Edit Failed");
	    		redirect(site_url($this->file.'/'.$this->file.'_detail/'.$param['id']));
	    	}
	    } else {
	    	$this->session->set_flashdata("message", "danger-Project Code not available");
	    	redirect(site_url($this->file.'/'.$this->file.'_detail/'.$param['id']));
	    }
    }
    //die($db_master->last_query());
    redirect(site_url($this->file));
  }
}
