<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Htc_spv_item extends CI_Controller {
	
	var $label = "Handover to Customer - Project Approval Item";
	var $file = "htc_spv_item";
	var $table = "Trx_HTC_Defect_Item_Con";
	var $primary = "Item_Code";
	var $label_field = "Item Code,Description,Due Date,WBS,Work Scope,Status";
	var $field_show = "Item_Code,Loc_Code,Due_Date,WBS_Code,Work_Scope,Sts_Record";
	var $field_crud = "Item_Code,HTC_Code,Loc_Code,EL_Code,DF_Code,Description,Sts_Record";
	var $folder_upload = "./uploads/defect/listz";
	
	function __construct()
	{
		parent::__construct();
	}
	
	function index()
  {
      $this->htc_spv_item();
  }
	
	function htc_spv_item($param=NULL)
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
  
  function htc_spv_item_list($param=NULL,$param2=NULL)
  {
  	$db_master = $this->load->database('default', TRUE);
  	ini_set('memory_limit', -1);
  	$where="1=1";
  	$kolom = explode(",",$this->field_show);
  	if(isset($_POST['order'][0]['column'])) $ord = $kolom[$_POST['order'][0]['column']]." ".$_POST['order'][0]['dir'];
  	else $ord = " a.".$this->primary." desc";
		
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
		$query_no_limit = "SELECT * FROM ".$this->table." a inner join Trx_HTC_Defect_Item b on b.Item_Code=a.Item_Code WHERE ".$new_where." AND ".$where." ORDER BY ".$ord;
		$query = "SELECT a.*,b.Loc_Code,b.EL_Code,b.DF_Code,b.Description FROM ".$this->table." a inner join Trx_HTC_Defect_Item b on b.Item_Code=a.Item_Code WHERE ".$new_where." AND ".$where." ORDER BY ".$ord." OFFSET ".$_POST['start']." ROWS FETCH NEXT ".$_POST['length']." ROWS ONLY";
		$list = $db_master->query($query);
		$data = array();
	  $no = $_POST['start'];
	  $exp = explode(",",$this->field_show);
	  $opt_loc=GetOptLocation();
	  $opt_el=GetOptElement();
	  $opt_df=GetOptDefect();
	  foreach ($list->result_array() as $key=> $r) {
	  	$no++;
	  	$uid = $r[$this->primary];
  		//$check = "<a href='".site_url($this->file.'/'.$this->file.'_detail/'.$r['HTC_Code'].'/'.$uid)."'><i class='icon icon-pencil'></i></a>";
		  $check = "<a href='".site_url('htc_spv_item_fu/htc_spv_item_fu/'.$r['Item_Code'])."'><i class='icon icon-history'></i></a>";
		  //$aktif = $r['Sts_Record']=="A" ? "<span style='color:green;'>Active</span>" : "<span style='color:red;'>InActive</span>";
		  //$data[] = array($no, $r['PG_Code'], $r['PG_Name'], $aktif, $check);
		  $data[$key][] = $no;
		  foreach($exp as $e) {
		  	if($e=="Loc_Code") {
		  		$r[$e] = $opt_loc[$r[$e]] ? $opt_loc[$r[$e]] : $r[$e];
		  		$r['EL_Code'] = $opt_el[$r['EL_Code']] ? $opt_el[$r['EL_Code']] : $r['EL_Code'];
		  		$r['DF_Code'] = $opt_df[$r['DF_Code']] ? $opt_df[$r['DF_Code']] : $r['DF_Code'];
		  		$r[$e] .= "<br>".$r['EL_Code']."<br>".$r['DF_Code']."<br>".$r['Description'];
		  	}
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
  
  function htc_spv_item_detail($param="",$id=0)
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
    	$last_item_code = GetValue("Item_Code",$this->table,array("HTC_Code"=> "where/".$param, "limit"=> "0/1", "Item_Code"=> "order/desc"));
    	$new_item_code = $param."-".(str_replace($param."-","",$last_item_code)+1);
    	$data['Item_Code'] = $new_item_code;//$last_item_code ? $last_item_code : $param."-1";
    }
    $this->load->view('template', $data);
	}
	
	function htc_spv_item_add()
  {
  	//ini_set('memory_limit', -1);
    $admin_id=permission();
  	$db_master = $this->load->database('default', TRUE);
  	$exp=explode(",",$this->field_crud);
  	$ins=array();
    $post = $param = $this->input->post();
    //If Data Other
    /*if(preg_match_all("/99899/",$post['EL_Code'])) {
    	$last_ot = intval(str_replace("OT","",GetValue("EL_Code","MST_Element", array("EL_Code"=> "like/OT"))));
    	$last_ot++;
    	$last_ot = str_pad($last_ot, 3, "0", STR_PAD_LEFT);
    	$db_master->insert("MST_Element",array("Sts_Record"=> "A", "EL_Code"=> "OT".$last_ot, "EL_Name"=> str_replace("99899 - ","",$post['EL_Code'])));
    	$post['EL_Code'] = "OT".$last_ot;
    }
    if(preg_match_all("/99899/",$post['DF_Code'])) {
    	$last_ot = intval(str_replace("OT","",GetValue("DF_Code","MST_Defect", array("DF_Code"=> "like/OT"))));
    	$last_ot++;
    	$last_ot = str_pad($last_ot, 3, "0", STR_PAD_LEFT);
    	$db_master->insert("MST_Defect",array("Sts_Record"=> "A", "DF_Code"=> "OT".$last_ot, "DF_Name"=> str_replace("99899 - ","",$post['DF_Code'])));
    	$post['DF_Code'] = "OT".$last_ot;
    }*/
    //print_mz($post);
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
				/*if (!$this->upload->do_upload('photos')){
					$ins['photos'] = "";
				} else {
					$image = $this->upload->data();
					$ins['photos'] = $image['file_name'];
				}*/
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
        	$ins_photo = array("Item_Photo_Code"=> $post['Item_Code'].$milliseconds, "Item_Code"=> $post['Item_Code'], "Photo"=> $image['file_name'], "UE"=> $admin_id, "UU"=> $admin_id);
       		$db_master->insert("Trx_HTC_Defect_Item_Con_Photo", $ins_photo);
        }
    }
    //die($db_master->last_query());
    redirect(site_url($this->file.'/'.$this->file.'/'.$post['HTC_Code']));
  }
  
  function htc_spv_item_hapus_foto()
  {
  	$code = $this->input->post("idz");
  	$foto = GetValue("Photo","Trx_HTC_Defect_Item_Con_Photo",array("Item_Photo_Code"=> "where/".$code));
  	$this->db->where("Item_Photo_Code", $code);
  	if($this->db->delete("Trx_HTC_Defect_Item_Con_Photo")) {
  		unlink($this->config->item('path_ojan')."/".$foto);
  		return true;
  	} else return false;  	
  }
  
  function htc_spv_item_opt($tbl,$ins) {
  	$get = $this->input->get();
  	$val = $get['q'];
  	$q = $this->db->query("Select * from ".$tbl." where Sts_Record='A' AND ".$ins."_Name like '%".$val."%'");
  	if($q->num_rows() > 0) {
			foreach($q->result_array() as $r) {
				$items[] = array("id"=> $r[$ins.'_Code'], "text"=> $r[$ins.'_Code']." - ".$r[$ins.'_Name']);
			}
		} else {
			if($tbl=="ST_Property_Location") $items[] = array("id"=> "L9999 - ".$val, "text"=> "L9999 - ".$val);
			else if($tbl=="MST_Element") $items[] = array("id"=> "E9999 - ".$val, "text"=> "E9999 - ".$val);
			else if($tbl=="MST_Defect") $items[] = array("id"=> "D9999 - ".$val, "text"=> "D9999 - ".$val);
			else $items[] = array("id"=> "D9999 - ".$val, "text"=> "D9999 - ".$val);
		}
  	$data = array("results"=> $items);
  	$json = json_encode($data);
  	header('Content-Type: application/json');
  	echo $json;
  }
}
