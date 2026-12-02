<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Htc_con_fu extends CI_Controller {
	
	var $label = "Handover to Customer - Contractor Progress";
	var $file = "htc_con_fu";
	var $table = "Trx_HTC_Defect_Item_Con_FU";
	var $primary = "Item_FU_Code";
	var $label_field = "Item FU Code,Description,Status";
	var $field_show = "Item_FU_Code,Description,Sts_Record";
	var $field_crud = "Item_FU_Code,Item_Code,Description,Sts_Record";
	var $folder_upload = "./uploads/defect/listz";
	
	function __construct()
	{
		parent::__construct();
	}
	
	function index()
  {
      $this->htc_con_fu();
  }
	
	function htc_con_fu($param=NULL)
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
  
  function htc_con_fu_list($param=NULL,$param2=NULL)
  {
  	$db_master = $this->load->database('default', TRUE);
  	ini_set('memory_limit', -1);
  	$where="1=1";
  	$kolom = explode(",",$this->field_show);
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
		if($param) $new_where = "Item_Code='".$param."'";
		$query_no_limit = "SELECT * FROM ".$this->table." WHERE ".$new_where." AND ".$where." ORDER BY ".$ord;
		$query = "SELECT * FROM ".$this->table." WHERE ".$new_where." AND ".$where." ORDER BY ".$ord." OFFSET ".$_POST['start']." ROWS FETCH NEXT ".$_POST['length']." ROWS ONLY";
		$list = $db_master->query($query);
		$data = array();
	  $no = $_POST['start'];
	  $exp = explode(",",$this->field_show);
	  foreach ($list->result_array() as $key=> $r) {
	  	$no++;
	  	$uid = $r[$this->primary];
  		$check = "<a href='".site_url($this->file.'/'.$this->file.'_detail/'.$r['Item_Code'].'/'.$uid)."'><i class='icon icon-pencil'></i></a>";
		  //$check .= "&nbsp;&nbsp;<a href='".site_url('htc_con_fu_fu/htc_con_fu_fu/'.$r['Item_FU_Code'])."'><i class='icon icon-history'></i></a>";
		  //$aktif = $r['Sts_Record']=="A" ? "<span style='color:green;'>Active</span>" : "<span style='color:red;'>InActive</span>";
		  //$data[] = array($no, $r['PG_Code'], $r['PG_Name'], $aktif, $check);
		  $data[$key][] = $no;
		  foreach($exp as $e) {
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
  
  function htc_con_fu_detail($param="",$id=0)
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
    $data['param'] = $param;
    if($id) {
    	$q = $db_master->query("Select * from ".$this->table." where ".$this->primary."='".$id."'")->result_array()[0];
    	$data['val'] = $q;
    } else {
    	$data['val'] = array();
    	$last_item_code = GetValue("Item_FU_Code",$this->table,array("Item_Code"=> "where/".$param, "limit"=> "0/1", "Item_FU_Code"=> "order/desc"));
    	$new_item_code = $param."-".(str_replace($param."-","",$last_item_code)+1);
    	$data['Item_FU_Code'] = $new_item_code;//$last_item_code ? $last_item_code : $param."-1";
    }
    $this->load->view('template', $data);
	}
	
	function htc_con_fu_add()
  {
  	//ini_set('memory_limit', -1);
    $admin_id=permission();
  	$db_master = $this->load->database('default', TRUE);
  	$exp=explode(",",$this->field_crud);
  	$ins=array();
    $post = $param = $this->input->post();
    // upload file
		$config['upload_path'] 		= $this->config->item('path_ojan');
		$config['allowed_types']  = 'jpg|png|jpeg';
		$config['max_size']       = 50000;
		$config['encrypt_name'] 	= TRUE;
		$this->load->library('upload', $config);
		// end
    //if(!$post['Sts_Record']) $post['Sts_Record']="I";
		$cek = $db_master->query("Select ".$this->primary." from ".$this->table." where ".$this->primary."='".html_escape($post[$this->primary])."'");
		if(!$param['id']) {
			if($cek->num_rows() <= 0) {
				foreach($exp as $e) {
					$ins[$e] = html_escape($post[$e]);
				}
				$ins['UU'] = $ins['UE'] = $admin_id;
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
				$upd['DTU'] = date("Y-m-d H:i:s");
				$upd['UU'] = $admin_id;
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
    //Insert Photo
    $files = $_FILES;
		$cpt = count($_FILES['photos']['name']);
    for ($i = 0; $i < $cpt; $i ++) {
        $_FILES ['photos'] ['name'] = $files['photos']['name'][$i];
        $_FILES ['photos'] ['type'] = $files ['photos'] ['type'] [$i];
        $_FILES ['photos'] ['tmp_name'] = $files ['photos'] ['tmp_name'] [$i];
        $_FILES ['photos'] ['error'] = $files ['photos'] ['error'] [$i];
        $_FILES ['photos'] ['size'] = $files ['photos'] ['size'] [$i];
        if($this->upload->do_upload('photos')){
        	$image = $this->upload->data();
        	$milliseconds = floor(microtime(true) * 1000);
        	$ins_photo = array("Item_FU_Photo_Code"=> $post['Item_FU_Code'].$milliseconds, "Item_FU_Code"=> $post['Item_FU_Code'], "Photo"=> $image['file_name'], "UE"=> $admin_id, "UU"=> $admin_id);
       		$db_master->insert("Trx_HTC_Defect_Item_Con_FU_Photo", $ins_photo);
        }
    }
    
    //Cek status terakhir
    $sts_last = GetValue("Sts_Record",$this->table,array("Item_Code"=> "where/".$post['Item_Code'], $this->primary=> "order/desc", "limit"=> "0/1"));
    $upd_sts = $sts_last=="F" ? "F" : "A";
  	$db_master->where("Item_Code", $post['Item_Code']);
  	$db_master->update("Trx_HTC_Defect_Item_Con", array("Sts_Record"=> $upd_sts, "DTU"=> date("Y-m-d H:i:s"), "UU"=> $admin_id));
  	
  	$db_master->where("Item_Code", $post['Item_Code']);
  	$db_master->update("Trx_HTC_Defect_Item", array("Sts_Record"=> $upd_sts, "DTU"=> date("Y-m-d H:i:s"), "UU"=> $admin_id));
    //die($db_master->last_query());
    redirect(site_url($this->file.'/'.$this->file.'/'.$post['HTC_Code'].'/'.$post['Item_Code']));
  }
  
  function htc_con_fu_hapus_foto()
  {
  	$code = $this->input->post("idz");
  	$foto = GetValue("Photo","Trx_HTC_Defect_Item_Con_FU_Photo",array("Item_Photo_Code"=> "where/".$code));
  	$this->db->where("Item_FU_Photo_Code", $code);
  	if($this->db->delete("Trx_HTC_Defect_Item_Con_FU_Photo")) {
  		unlink($this->config->item('path_ojan')."/".$foto);
  		return true;
  	} else return false;  	
  }
}
