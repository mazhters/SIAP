<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Htc_item extends CI_Controller {
	
	var $label = "Defect Item - SIAP";
	var $file = "htc_item";
	var $table = "Trx_HTC_Defect_Item";
	var $primary = "UID";
	var $label_field = "Item Code,Location,Element,Defect,Description";
	var $field_show = "Item_Code,Loc_Name,EL_Name,DF_Name,Description";
	var $field_crud = "Item_Code,HTC_Code,EC_Data,PC_Data,PG_Data,Prop_Type,Unit_Type_Code,Loc_Code,EL_Code,DF_Code,Description,Doc_Type,Flow_Type,Sts_Apv,Sts_Record";
	//var $folder_upload = "./uploads/defect/listz";
	var $folder_upload = "/home/jhanojan/newforma/uploads/defect-photos";
	//var $path_upload = PathOjan();
	
	function __construct()
	{
		parent::__construct();
	}
	
	function index()
  {
      $this->htc_item();
  }
	
	function htc_item($param=NULL,$finish=NULL)
	{
		permission();
    $data = GetHeaderFooter();
    $data['main'] = $this->file;
    $data['filez'] = $this->file;
    $data['functionz'] = $this->file;
    $data['labelz'] = $this->label;
    $data['label_field'] = $this->label_field;
    $q = GetAll("Trx_HTC_Defect_List",array("UID"=> "where/".$param));
    $data['param'] = $param;
    $data['finish'] = $finish;
    foreach($q->result_array() as $r) {
	    $data['htc'] = $r['HTC_Code'];
	    $data['pc_name'] = GetValue("Profit_Center_Name","DILD_MASTER.dbo.ST_Profit_Center",array("Profit_Center"=> "where/".$r['PC_Data']));
	    $data['pg_name'] = GetValue("PG_Name","MST_Project_Group",array("PG_Code"=> "where/".$r['PG_Data']));
	    $data['pc'] = $r['PC_Data'];
	    $data['pt'] = $r['Prop_Type'];
	    $data['ut'] = $r['Unit_Type_Code'];
	    $data['cek_defect'] = GetAll("Trx_HTC_Defect_Item", array("HTC_Code"=> "where/".$r['HTC_Code'], "PC_Data"=> "where/".$r['PC_Data'], "Sts_Record"=> "where/A"))->num_rows();
	  }
    $this->load->view('template', $data);
	}
  
  function htc_item_list($param=NULL,$pc=NULL,$UID_list=NULL,$finish=NULL)
  {
  	$db_master = $this->load->database('default', TRUE);
  	ini_set('memory_limit', -1);
  	$where="Sts_Record='A'";
  	$kolom = explode(",",$this->field_show);
  	if(isset($_POST['order'][0]['column'])) $ord = $kolom[$_POST['order'][0]['column']]." ".$_POST['order'][0]['dir'];
  	else $ord = " PC_Data asc, Item_Code asc ";
		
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
		
		$new_where = "Sts_Record='A'";
		$ec = GetECFromPC($pc);
		if($param) $new_where = "HTC_Code='".$param."' AND EC_Data='".$ec."' AND PC_Data='".$pc."'";
		$query_no_limit = "SELECT * FROM ".$this->table." WHERE ".$new_where." AND ".$where." ORDER BY ".$ord;
		$query = "SELECT * FROM ".$this->table." WHERE ".$new_where." AND ".$where." ORDER BY ".$ord." OFFSET ".$_POST['start']." ROWS FETCH NEXT ".$_POST['length']." ROWS ONLY";
		$list = $db_master->query($query);
		$data = array();
	  $no = $_POST['start'];
	  $exp = explode(",",$this->field_show);
	  $opt_loc=GetOptLocationName();
	  $opt_el=GetOptElement();
	  $opt_df=GetOptDefect();
	  foreach ($list->result_array() as $key=> $r) {
	  	$no++;
	  	$UID = $r[$this->primary];
	  	if(!$finish || $finish=="sign") {
	  		$check = "<div class='actx'><a href='".site_url($this->file.'/'.$this->file.'_detail/'.$UID_list.'/'.$UID.'/'.$finish)."'><i class='icon icon-pencil'></i></a>";
	  		$check .= "&nbsp;&nbsp;&nbsp;<a class='akt' rel='".$UID."' alt='".$UID_list."'><i class='icon icon-trash'></i></a></div>";
	  	} else $check = "Complete";
		  //$check .= "&nbsp;&nbsp;<a href='".site_url('htc_item_fu/htc_item_fu/'.$r['HTC_Code'].'/'.$r['Item_Code'])."'><i class='icon icon-history'></i></a>";
		  //$aktif = $r['Sts_Record']=="A" ? "<span style='color:green;'>Active</span>" : "<span style='color:red;'>InActive</span>";
		  //$data[] = array($no, $r['PG_Code'], $r['PG_Name'], $aktif, $check);
		  $data[$key][] = $no;
		  foreach($exp as $e) {
		  	if($e=="Loc_Code") $r[$e] = $opt_loc[$r[$e]] ? $opt_loc[$r[$e]] : $r[$e];
		  	else if($e=="EL_Code") $r[$e] = $opt_el[$r[$e]]=="Other" ? $r['EL_Name'] : $opt_el[$r[$e]];
		  	else if($e=="DF_Code") $r[$e] = $opt_df[$r[$e]]=="Other" ? $r['DF_Name'] : $opt_df[$r[$e]];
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
  
  function htc_item_detail($param="",$id=0,$finish="")
	{
		/*$loc = GetOptLocationName();
		$el = GetOptElement();
		$df = GetOptDefect();
		$q = GetAll("Trx_HTC_Defect_Item");
		foreach($q->result_array() as $r) {
			$upd = array("Loc_Name"=> $loc[$r['Loc_Code']], "EL_Name"=> $el[$r['EL_Code']], "DF_Name"=> $df[$r['DF_Code']]);
			$this->db->where("UID", $r['UID']);
			$this->db->update("Trx_HTC_Defect_Item", $upd);
			//lastq();
		}
		die("OK");*/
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
    $data['finish'] = $finish;
    $q = GetAll("Trx_HTC_Defect_List",array("UID"=> "where/".$param));
  	foreach($q->result_array() as $r) {
	    $data['htc'] = $r['HTC_Code'];
	    $data['pc'] = $r['PC_Data'];
	    $data['pg'] = $r['PG_Data'];
	    $data['pt'] = $r['Prop_Type'];
	    $data['ut'] = $r['Unit_Type_Code'];
	    $data['dt'] = $r['Doc_Type'];
	    $data['ft'] = $r['Flow_Type'];
	  }
    if($id) {
    	$q = $db_master->query("Select * from ".$this->table." where ".$this->primary."='".$id."'")->result_array()[0];
    	$data['val'] = $q;
    } else {
    	$data['val'] = array();
    	//$last_item_code = GetValue("Item_Code",$this->table,array("HTC_Code"=> "where/".$data['htc'], "PC_Data"=> "where/".$data['pc'], "Prop_Type"=> "where/".$data['pt'], "Unit_Type_Code"=> "where/".$data['ut'], "limit"=> "0/1", "Item_Code"=> "order/desc"));
    	$last_item_code = GetValue("Item_Code",$this->table,array("HTC_Code"=> "where/".$data['htc'], "PC_Data"=> "where/".$data['pc'], "Prop_Type"=> "where/".$data['pt'], "limit"=> "0/1", "Item_Code"=> "order/desc"));
    	if($last_item_code) $last_item_code = substr($last_item_code,-2);
    	//$new_item_code = $data['htc']."-".(str_replace($data['htc']."-","",$last_item_code)+1);
    	$new_item_code = $data['htc']."-".str_pad(intval($last_item_code)+1, 2, "0", STR_PAD_LEFT);
    	$data['val']['Item_Code'] = $new_item_code;//$last_item_code ? $last_item_code : $param."-1";
    	//print_mz($data);
    }
    $this->load->view('template', $data);
	}
	
	function htc_item_add()
  {
  	//ini_set('memory_limit', -1);
    $admin_id=permission();
  	$db_master = $this->load->database('default', TRUE);
  	$exp=explode(",",$this->field_crud);
  	$ins=array();
    $post = $param = $this->input->post();
    //print_mz($post);
    if($post['TempPhoto']) {
    	$exp_tp = explode("xxx",$post['TempPhoto']);
    	foreach($exp_tp as $ep) {
    		if($ep) {
		    	$this->db->where("Item_Photo_Code", $ep);
		  		$this->db->update("Trx_HTC_Defect_Item_Photo", array("Sts_Record"=> "E", "UU" => $admin_id, "DTU"=> date("Y-m-d H:i:s")));
		  	}
	  	}
    }
    
    // upload file
		$config['upload_path'] 		= $this->config->item('path_ojan');
		$config['allowed_types']  = 'jpg|png|jpeg';
		$config['max_size']       = 50000;
		$config['encrypt_name'] 	= FALSE;
		$config['file_name'] = $post['PC_Data'].$post['HTC_Code'];
		
		$this->load->library('upload', $config);
		// end
    //if(!$post['Sts_Record']) $post['Sts_Record']="I";
		$cek = $db_master->query("Select ".$this->primary." from ".$this->table." where ".$this->primary."='".html_escape($post[$this->primary])."'");
		//die($db_master->last_query());
		if(!$param['UID']) {
			if($cek->num_rows() <= 0) {
				foreach($exp as $e) {
					if($e=="Sts_Apv") {
						if(isset($post['Draft'])) $ins['Sts_Apv'] = "D";
						else $ins['Sts_Apv'] = "A";
						$post['Sts_Apv'] = $ins['Sts_Apv'];
					} else $ins[$e] = html_escape($post[$e]);
				}
				$ins['EC_Data'] = $post['EC_Data'] = GetECFromPC($post['PC_Data']);
				//if(preg_match_all("/L0999/",$post['Loc_Code'])) {
					$exp = explode(" - ",$post['Loc_Code']);
					$ins['Loc_Code'] = $exp[0];
					$ins['Loc_Name'] = substr($exp[1],0,200);
				//}
				//if(preg_match_all("/E9999/",$post['EL_Code'])) {
					$exp = explode(" - ",$post['EL_Code']);
					$ins['EL_Code'] = $exp[0];
					$ins['EL_Name'] = substr($exp[1],0,200);
				//}
				//if(preg_match_all("/D9999/",$post['DF_Code'])) {
					$exp = explode(" - ",$post['DF_Code']);
					$ins['DF_Code'] = $exp[0];
					$ins['DF_Name'] = substr($exp[1],0,200);
				//}
				$ins['UU'] = $ins['UE'] = $admin_id;
				$ins['UID'] = MD5($post['Item_Code'].$post['PC_Data'].date("YmdHis"));
				if($post['finish']) $ins['Sts_Apv'] = "A";
				//print_mz($ins);
				if($db_master->insert($this->table, $ins)){
					$this->session->set_flashdata("message", "success-Add Success");
				} else {
					//die($db_master->last_query());
	    		$this->session->set_flashdata("message", "danger-Edit Failed");
	    		redirect(site_url($this->file.'/'.$this->file.'_detail/'.$param['UID_List']));
	    	}
	    } else {
	    	$this->session->set_flashdata("message", "danger-Project Code not available");
	    	redirect(site_url($this->file.'/'.$this->file.'_detail/'.$param['UID_List']));
	    }
    } else {
    	if($cek->num_rows() <= 0 || ($param['UID']==$post[$this->primary])) {
	    	foreach($exp as $e) {
	    		if($e=="Sts_Apv") {
						if(isset($post['Draft'])) $upd['Sts_Apv'] = "D";
						else $upd['Sts_Apv'] = "A";
						$post['Sts_Apv'] = $upd['Sts_Apv'];
					} else $upd[$e] = html_escape($post[$e]);
				}
				$upd['EC_Data'] = $post['EC_Data'] = GetECFromPC($post['PC_Data']);
					$exp = explode(" - ",$post['Loc_Code']);
					$upd['Loc_Code'] = $exp[0];
					$upd['Loc_Name'] = substr($exp[1],0,200);
				//if(preg_match_all("/E9999/",$post['EL_Code'])) {
					$exp = explode(" - ",$post['EL_Code']);
					$upd['EL_Code'] = $exp[0];
					$upd['EL_Name'] = substr($exp[1],0,200);
				//}
				//if(preg_match_all("/D9999/",$post['DF_Code'])) {
					$exp = explode(" - ",$post['DF_Code']);
					$upd['DF_Code'] = $exp[0];
					$upd['DF_Name'] = substr($exp[1],0,200);
				//}
				$upd['DTU'] = date("Y-m-d H:i:s");
				$upd['UU'] = $admin_id;
				if($post['finish']) $upd['Sts_Apv'] = "A";
				$db_master->where($this->primary, $param['UID']);
	    	if($db_master->update($this->table, $upd)) $this->session->set_flashdata("message", "success-Edit Success");
	    	else {
	    		//die($db_master->last_query());
	    		$this->session->set_flashdata("message", "danger-Edit Failed");
	    		redirect(site_url($this->file.'/'.$this->file.'_detail/'.$param['UID_List'].'/'.$param['UID'].'/'.$post['finish']));
	    	}
	    } else {
	    	$this->session->set_flashdata("message", "danger-Project Code not available");
	    	redirect(site_url($this->file.'/'.$this->file.'_detail/'.$param['UID_List']));
	    }
    }
    //Update Defect List where Sts_Apv=D
    if($post['Sts_Apv']=="D") {
    	$db_master->where("HTC_Code", $post['HTC_Code']);
    	$db_master->where("PC_Data", $post['PC_Data']);
    	$db_master->update("Trx_HTC_Defect_List",array("Sts_Apv"=> "D"));
    }
    //Insert Photo
    $files = $_FILES;
		$cpt = count($_FILES['photos']['name']);
		if($cpt) $last_seqn = GetValue("Attach_Seqn","Trx_HTC_Defect_Item_Photo",array("Attach_Seqn"=> "order/desc", "limit"=> "0/1", "Item_Code"=> "where/".$post['Item_Code']));
    for ($i = 0; $i < $cpt; $i ++) {
    		$_FILES ['photos'] ['name'] = $files['photos']['name'][$i];
        $_FILES ['photos'] ['type'] = $files ['photos'] ['type'] [$i];
        $_FILES ['photos'] ['tmp_name'] = $files ['photos'] ['tmp_name'] [$i];
        $_FILES ['photos'] ['error'] = $files ['photos'] ['error'] [$i];
        $_FILES ['photos'] ['size'] = $files ['photos'] ['size'] [$i];
        if($this->upload->do_upload('photos')){
        	$image = $this->upload->data();
        	$milliseconds = floor(microtime(true) * 1000);
        	$ins_photo = array();
        	$ins_photo['Doc_Type'] = $post['Doc_Type'];
        	$ins_photo['Flow_Type'] = $post['Flow_Type'];
        	$ins_photo['HTC_Code'] = $post['HTC_Code'];
        	$ins_photo['EC_Data'] = $post['EC_Data'];
        	$ins_photo['PC_Data'] = $post['PC_Data'];
        	$ins_photo['PG_Data'] = $post['PG_Data'];
        	$ins_photo['Item_Code'] = $post['Item_Code'];
        	$ins_photo['Attach_Seqn'] = $last_seqn+$i+1;
        	$ins_photo['Item_Photo_Code'] = $post['Item_Code']."-".($last_seqn+$i+1);
        	$ins_photo['Photo'] = $image['file_name'];
        	$ins_photo['File_Path'] = $this->config->item('file_path_ojan').$image['raw_name'];
        	$ins_photo['Attach_File_Name'] = $image['raw_name'];
        	$ins_photo['File_Ext'] = $image['file_ext'];
        	$ins_photo['UE'] = $admin_id;
        	$ins_photo['UU'] = $admin_id;
        	$db_master->insert("Trx_HTC_Defect_Item_Photo", $ins_photo);
       		//die($db_master->last_query());
        }// else print_mz($this->upload->display_errors());
    }
    
    //Cek Log
    $cek = GetValue("Item_Code","Trx_HTC_Apv",array("Doc_Code"=> "where/".$post['HTC_Code'], "PC_Data"=> "where/".$post['PC_Data'], "Item_Code"=> "where/".$post['Item_Code']));
    if($cek) {
    	/*$db_master->where("Doc_Code", $post['HTC_Code']);
    	$db_master->where("PC_Data", $post['PC_Data']);
    	$db_master->where("Item_Code", $post['Item_Code']);
    	$db_master->update("Trx_HTC_Apv", array('Apv_Status' => $post['Sts_Apv']));*/
    } else {
    	//Log Trx_HTC_Apv
	    $logs = GetNFApv($post['PC_Data'],1);
	    //print_mz($logs);
	    $logs['Doc_Type'] = "HTC";
	    $logs['Flow_Type'] = $post['Flow_Type'];
	    $logs['EC_Data'] = $post['EC_Data'];
	    $logs['PC_Data'] = $post['PC_Data'];
	    $logs['Doc_Code'] = $post['HTC_Code'];
	    $logs['PG_Code'] = $post['PG_Data'];
	    $logs['Item_Code'] = $post['Item_Code'];
	    $logs['Apv_Flag'] = "-";
	    $logs['Apv_Status'] = "A";
	    $logs['Apv_Action'] = "A";
	    $logs['Apv_Desc'] = "-";
	    $logs['Apv_Date'] = date("Y-m-d H:i:s");
	    $logs['Apv_Ven_Code'] = "-";
	    $logs['Sts_Record'] = $post['Sts_Record'];
	    $logs['DTE'] = $logs['DTU'] = date("Y-m-d H:i:s");
			$logs['UE'] = $logs['UU'] = $admin_id;
	    //print_mz($nf);
	    $db_master->insert("Trx_HTC_Apv", $logs);
	    //die($db_master->last_query());
	    
	    $nf_log = GetNFLogApv($post['PC_Data'],1);
	    $nf_log['Doc_Code'] = $post['HTC_Code'];
	    $nf_log['PG_Data'] = $post['PG_Data'];
	    $nf_log['Apv_Flag'] = "-";
	    $nf_log['Apv_Date'] = date("Y-m-d H:i:s");
	    $nf_log['Apv_Action'] = "N";
	    $nf_log['Apv_Desc'] = "-";
	    $nf_log['Apv_Status'] = "A";
		  $nf_log['Apv_Ven_Code'] = "-";
		  $nf_log['Log_Date_Time'] = date("Y-m-d H:i:s");
	    $nf_log['Log_Desc'] = "-";
	    $nf_log['Log_Action'] = "A";
	    $nf_log['Sts_Record'] = "A";
	    $log_sec = GetValue("Log_Seqn","Trx_NF_Log_Apv",array("PC_Data"=> "where/".$post['PC_Data'], "Item_Code"=> "where/".$post['Item_Code']));
	    $nf_log['Log_Seqn'] = $log_sec+1;
	    $nf_log['Item_Code'] = $post['Item_Code'];
	    $nf_log['DTE'] = $nf_log['DTU'] = date("Y-m-d H:i:s");
			$nf_log['UE'] = $nf_log['UU'] = GetUserID();
			$this->db->insert("Trx_NF_Log_Apv", $nf_log);
			//lastq();
	  }
	  
	  //Log Trx_NF_Audit_Trail
	  /*$log_sec = GetValue("Log_Seqn","Trx_NF_Audit_Trail",array("Doc_Code"=> "where/".$post['HTC_Code'], "PC_Data"=> "where/".$post['PC_Data'], "Item_Code"=> "where/".$post['Item_Code']));
	  $aud = array();
	  $aud['Doc_Type'] = $post['Doc_Type'];
    $aud['Flow_Type'] = $post['Flow_Type'];
    $aud['EC_Data'] = $post['EC_Data'];
    $aud['PC_Data'] = $post['PC_Data'];
    $aud['Doc_Code'] = $post['HTC_Code'];
    $aud['PG_Data'] = $post['PG_Data'];
    $aud['Item_Code'] = $post['Item_Code'];
    $aud['Log_Seqn'] = $log_sec+1;
    $aud['Log_Date_Time'] = date("Y-m-d H:i:s");
    $aud['Log_User'] = $this->session->userdata("int_id");
    $aud['Log_DB_Name'] = "INT_Newforma";
    $aud['Log_Table_Name'] = "Trx_HTC_Defect_Item";
    $aud['Log_Host'] = $aud['Log_Desc'] = "-";
    $aud['Log_Action'] = $post['Sts_Apv'];
    $aud['Sts_Record'] = $post['Sts_Record'];
	  $db_master->insert("Trx_NF_Audit_Trail", $aud);*/
    //die($db_master->last_query());
    if($post['finish']=="sign") redirect(site_url('htc_defect_sign/'));
    else redirect(site_url('htc_defect/'));
    //redirect(site_url($this->file.'/'.$this->file.'/'.$post['UID_List'].'/'.$post['finish']));
  }
  
  function htc_item_submit()
  {
  	$post = $this->input->post();
  	$logs = GetNFApv($post['PC_Data'],2);
  	$this->db->where("Doc_Code", $post['HTC_Code']);
    $this->db->where("PC_Data", $post['PC_Data']);
  	$this->db->delete("Trx_HTC_Apv");
  	foreach($logs as $lg) {
  		$lg['Doc_Code'] = $post['HTC_Code'];
  		$q = GetAll("Trx_HTC_Defect_Item", array("PC_Data"=> "where/".$post['PC_Data'], "HTC_Code"=> "where/".$post['HTC_Code']));
  		foreach($q->result_array() as $r) {
  			$lg['Item_Code'] = $r['Item_Code'];
  			$this->db->insert("Trx_HTC_Apv", $lg);
  		}
  	}
  	
    $this->db->where("PC_Data", $post['PC_Data']);
  	$this->db->where("HTC_Code", $post['HTC_Code']);
  	$this->db->update("Trx_HTC_Defect_List", array("Sts_Apv"=> "A", "UU"=> GetUserID(), "DTU"=> date("Y-m-d H:i:s")));
  	$this->db->update("Trx_HTC_Defect_Item", array("Sts_Apv"=> "A", "UU"=> GetUserID(), "DTU"=> date("Y-m-d H:i:s")));
    
    //Insert Trx_NF_Log_Apv
    $nf_log = GetNFLogApv($post['PC_Data'],2);
	  $nf_log['Doc_Code'] = $post['HTC_Code'];
    $nf_log['PG_Data'] = GetPGFromPC($post['PC_Data']);
    $nf_log['Apv_Flag'] = "-";
    $nf_log['Apv_Date'] = date("Y-m-d H:i:s");
    $nf_log['Apv_Action'] = "N";
    $nf_log['Apv_Desc'] = "-";
    $nf_log['Apv_Status'] = "A";
	  $nf_log['Apv_Ven_Code'] = "-";
	  $nf_log['Log_Date_Time'] = date("Y-m-d H:i:s");
    $nf_log['Log_Desc'] = "-";
    $nf_log['Log_Action'] = "A";
    $nf_log['Sts_Record'] = "A";
    $nf_log['DTE'] = $nf_log['DTU'] = date("Y-m-d H:i:s");
		$nf_log['UE'] = $nf_log['UU'] = GetUserID();
    $q = GetAll("Trx_HTC_Defect_Item", array("HTC_Code"=> "where/".$post['HTC_Code'], "PC_Data"=> "where/".$post['PC_Data'], "Sts_Record"=> "where/A"));
    foreach($q->result_array() as $r) {
	    $this->db->where("PC_Data", $post['PC_Data']);
	    $this->db->where("Item_Code", $r['Item_Code']);
	    $this->db->update("Trx_NF_Log_Apv", array("Apv_Action"=> "A"));
	    
	    $nf_log['Item_Code'] = $r['Item_Code'];
	    $log_sec = GetValue("Log_Seqn","Trx_NF_Log_Apv",array("PC_Data"=> "where/".$post['PC_Data'], "Item_Code"=> "where/".$r['Item_Code']));
	    $nf_log['Log_Seqn'] = $log_sec+1;
	    $this->db->insert("Trx_NF_Log_Apv", $nf_log);
	  }
    echo "ok";
  }
  
  function htc_item_hapus_foto()
  {
  	$code = $this->input->post("idz");
  	$foto = GetValue("Photo","Trx_HTC_Defect_Item_Photo",array("Item_Photo_Code"=> "where/".$code));
  	$this->db->where("Item_Photo_Code", $code);
  	if($this->db->delete("Trx_HTC_Defect_Item_Photo")) {
  		unlink($this->config->item('path_ojan')."/".$foto);
  		return true;
  	} else return false;  	
  }
  
  function htc_item_opt($tbl,$ins,$param=NULL) {
  	$opt_df = GetOptDefect();
  	$get = $this->input->get();
  	$val = substr($get['q'],0,200);
  	if(!$param) $param=$_GET['xxx'];
  	$exp = explode(" - ",urldecode($param));
  	$param = $exp[0];
  	if($tbl=="MST_Location") {
  		$exp = explode("mz",$param);
			$q = $this->db->query("Select * from NF_Fn_DropDown_Location('".$exp[0]."','".$exp[1]."','".$exp[2]."','".$exp[3]."','".$exp[4]."') where ".$ins."_Name like '%".$val."%' order by ".$ins."_Name asc ");
  	} else {
	  	if($param) $q = $this->db->query("Select * from ".$tbl." where EL_Code='".$param."' AND Sts_Record='A' AND ".$ins."_Name like '%".$val."%' ORDER BY ".$ins."_Name asc");
	  	else $q = $this->db->query("Select * from ".$tbl." where Sts_Record='A' AND ".$ins."_Name like '%".$val."%' ORDER BY ".$ins."_Name asc");
	  }
  	//lastq();
  	if($q->num_rows() > 0) {
			foreach($q->result_array() as $r) {
				if($tbl=="ST_Defect") $items[] = array("id"=> $r[$ins.'_Code']." - ".$opt_df[$r[$ins.'_Code']], "text"=> $opt_df[$r[$ins.'_Code']]);
				else $items[] = array("id"=> $r[$ins.'_Code']." - ".$r[$ins.'_Name'], "text"=> $r[$ins.'_Name']);
			}
		} else {
			if($tbl=="MST_Location") $items[] = array("id"=> "L0999 - ".$val, "text"=> $val);
			else if($tbl=="MST_Element") $items[] = array("id"=> "E9999 - ".$val, "text"=> $val);
			else if($tbl=="ST_Defect") $items[] = array("id"=> "D9999 - ".$val, "text"=> $val);
			else $items[] = array("id"=> "D9999 - ".$val, "text"=> "D9999 - ".$val);
		}
  	$data = array("results"=> $items);
  	$json = json_encode($data);
  	header('Content-Type: application/json');
  	echo $json;
  }
  
  function htc_item_delete()
  {
  	$uid = $this->input->post("idz");
  	$this->db->where("UID", $uid);
  	$this->db->update($this->table, array("Sts_Apv"=> "E", "Sts_Record"=> "X"));
  	return true;	
  }
}
