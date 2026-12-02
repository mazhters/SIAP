<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Htc_status extends CI_Controller {
	
	var $label = "Handover to Customer - Item";
	var $file = "htc_status";
	var $table = "ST_HTC_Defect_Item";
	var $primary = "id";
	var $label_field = "Item Code,HTC Code,Location,Element,Defect,Status";
	var $field_show = "code,codeHTC,location,element,description,submit_status";
	var $field_crud = "code,codeHTC,location,element,description,submit_status";
	var $folder_upload = "./uploads/defect/listz";
	
	function __construct()
	{
		parent::__construct();
	}
	
	function index()
  {
      $this->htc_status();
  }
	
	function htc_status($param=NULL)
	{
		permission();
    $data = GetHeaderFooter();
    $data['main'] = $this->file;
    $data['filez'] = $this->file;
    $data['functionz'] = $this->file;
    $data['labelz'] = $this->label;
    $data['label_field'] = $this->label_field;
    $data['param'] = $param;
    $this->load->view('template', $data);
	}
  
  function htc_status_list($param=NULL,$param2=NULL)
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
		if($param) {
			if($param=="open") $param=10;
			else if($param=="process") $param=20;
			else if($param=="finish") $param=30;
			$new_where = "submit_status='".$param."'";
		}
		$query_no_limit = "SELECT * FROM ".$this->table." WHERE ".$new_where." AND ".$where." ORDER BY ".$ord;
		$query = "SELECT * FROM ".$this->table." WHERE ".$new_where." AND ".$where." ORDER BY ".$ord." OFFSET ".$_POST['start']." ROWS FETCH NEXT ".$_POST['length']." ROWS ONLY";
		$list = $db_master->query($query);
		$data = array();
		$opt_status=GetOptStatus();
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
		  	if($e=="submit_status") $r[$e] = $opt_status[$r[$e]];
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
  
  function htc_status_detail($id=0)
	{
		permission();
		$db_master = $this->load->database('default', TRUE);
    $data = GetHeaderFooter();
    $data['main'] = $this->file.'_detail';
    $data['filez'] = $this->file;
    $data['functionz'] = $this->file;
    $data['labelz'] = $this->label;
    $data['folder_upload'] = $this->config->item('path_ojan');
    $data['id'] = $id;
    if($id) {
    	$q = $db_master->query("Select * from ".$this->table." where ".$this->primary."='".$id."'")->result_array()[0];
    	$data['val'] = $q;
    } else $data['val'] = array();
    $this->load->view('template', $data);
	}
	
	function htc_status_add()
  {
  	//ini_set('memory_limit', -1);
    $admin_id=permission();
  	$db_master = $this->load->database('default', TRUE);
  	$exp=explode(",",$this->field_crud);
  	$ins=array();
    $post = $param = $this->input->post();
    // upload file
		$config['upload_path'] 		= $this->config->item('path_ojan');
		$config['allowed_types']  = 'jpg|png|jpeg|pdf';
		$config['max_size']       = 50000;
		$config['encrypt_name'] 	= TRUE;
		$this->load->library('upload', $config);
		// end
    //if(!$post['Sts_Record']) $post['Sts_Record']="I";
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
				$ins['created_at'] = $ins['modify_at'] = date("Y-m-d H:i:s");
				$ins['created_by'] = $ins['modify_by'] = $admin_id;
				if (!$this->upload->do_upload('photos')){
					$ins['photos'] = "";
				} else {
					$image = $this->upload->data();
					$ins['photos'] = $image['file_name'];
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
				$upd['modify_at'] = date("Y-m-d H:i:s");
				$upd['modify_by'] = $admin_id;
				$record = GetAll($this->table,array($this->primary =>'where/'.$param['id']))->row_array();
				if (!$this->upload->do_upload('photos')){
					$upd['photos'] = $record['photos'];
				} else {
					$image = $this->upload->data();
					$upd['photos'] = $image['file_name'];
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
    redirect(site_url($this->file.'/'.$this->file.'/'.$post['codeHTC']));
  }
}
