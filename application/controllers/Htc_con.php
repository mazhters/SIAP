<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Htc_con extends CI_Controller {
	
	var $label = "Contractor Task List - SIAP";
	var $file = "htc_con";
	var $table = "Trx_HTC_Defect_Item_Con";
	var $primary = "Item_Code";
	//var $label_field = "Item Code,Description,Due Date,WBS,Work Scope,Status";
	var $label_field = "Item Code,Profit Center,Unit, Location, Element, Defect, Work Scope, Due Date";
	var $field_show = "a-Item_Code,n-Profit_Center_Name,q-Unit_Type_Code,p-Loc_Name,p-EL_Name,p-DF_Name,Work_Scope,Due_Date";
	var $field_crud = "Item_Code,HTC_Code,Loc_Code,EL_Code,DF_Code,Description,Sts_Record";
	var $folder_upload = "./uploads/defect/listz";
	
	function __construct()
	{
		parent::__construct();
	}
	
	function index()
  {
      $this->htc_con();
  }
	
	function htc_con($param=NULL,$ic=NULL)
	{
		permission();
    $data = GetHeaderFooter();
    $data['main'] = $this->file;
    $data['filez'] = $this->file;
    $data['functionz'] = $this->file;
    $data['labelz'] = $this->label;
    $data['label_field'] = $this->label_field;
    $data['param'] = $param;
    $data['ic'] = $ic;
    $this->load->view('template', $data);
	}
  
  function htc_con_list($param=NULL,$param2=NULL)
  {
  	$db_master = $this->load->database('default', TRUE);
  	ini_set('memory_limit', -1);
  	$where="1=1";
  	$kolom = explode(",",$this->field_show);
  	if(isset($_POST['order'][0]['column'])) $ord = $kolom[$_POST['order'][0]['column']]." ".$_POST['order'][0]['dir'];
  	else $ord = " a.Due_Date asc";
		
		if(isset($_POST['search']['value'])) {
			$src = $_POST['search']['value'];
			if($src) {
				$src=$db_master->escape_like_str($src);
				$w_like=array();
				foreach($kolom as $val) {
					$val = str_replace("-",".",$val);
					if($val) $w_like[] = $val." LIKE '%".$src."%'";
				}
				$where = "(".join(" OR ", $w_like).")";
			}
		}
		
		if($param) {
			$exp = explode("mz",urldecode($param));
			if($exp[0]) {
				$exp[0] = date("Y-m-d", strtotime($exp[0]));
				//$where .= " AND a.DTE like '%".$exp[0]."%'";
				$where .= " AND CONVERT(VARCHAR(10),a.Due_Date,120) = '".$exp[0]."'";
			}
			if($exp[1]) $where .= " AND a.PC_Data='".$exp[1]."'";
			if($exp[2]) $where .= " AND a.PG_Data='".$exp[2]."'";
			if($exp[3]) $where .= " AND q.Unit_Type_Code='".$exp[3]."'";
		}
		$pc = GetPC();
		$ven_code = GetValue("Ven_Code","ST_Vendor_PIC",array("PIC_Email"=> "where/".GetEmail()));
		//$new_where = " a.PC_Data in ('".join("','",$param)."') AND Ven_PIC_Email='".GetEmail()."'";
		$new_where = " Ven_Code='".$ven_code."'";//$new_where = " Ven_PIC_Email='".GetEmail()."'";
		$query_no_limit = "SELECT DISTINCT a.Item_Code,a.PC_Data,a.Due_Date,a.Work_Scope,t.DF_Name,s.EL_Name,r.Loc_Name,q.Unit_Type_Code,p.EL_Name,p.DF_Name,p.Loc_Name,m.PG_Name,n.Profit_Center_Name FROM ".$this->table." a inner join Trx_HTC_Apv b on b.Doc_Code=a.HTC_Code AND b.PC_Data=a.PC_Data AND b.Item_Code=a.Item_Code AND b.Flow_Type='CON' ";
		$query_no_limit .= " INNER JOIN MST_Project_Group m on m.PG_Code=a.PG_Data ";
		$query_no_limit .= " INNER JOIN DILD_MASTER.dbo.ST_Profit_Center n on n.Profit_Center=a.PC_Data ";
		$query_no_limit .= " INNER JOIN Trx_HTC_Defect_Item p on p.Item_Code=a.Item_Code AND p.PC_Data=a.PC_Data AND p.HTC_Code=a.HTC_Code ";
		$query_no_limit .= " INNER JOIN Trx_HTC_Defect_List q on q.HTC_Code=a.HTC_Code AND q.PC_Data=a.PC_Data ";
		$query_no_limit .= " INNER JOIN MST_Location r on r.Loc_Code=p.Loc_Code ";		
		$query_no_limit .= " INNER JOIN MST_Element s on s.EL_Code=p.EL_Code ";		
		$query_no_limit .= " INNER JOIN MST_Defect t on t.DF_Code=p.DF_Code ";		
		$query_no_limit .= " WHERE ".$new_where." AND ".$where." ORDER BY ".$ord;
		$query = $query_no_limit." OFFSET ".$_POST['start']." ROWS FETCH NEXT ".$_POST['length']." ROWS ONLY";
		//die($query);
		//$query_no_limit = "SELECT DISTINCT a.* FROM ".$this->table." a inner join Trx_HTC_Apv b on b.Item_Code=a.Item_Code AND b.Doc_Code=a.HTC_Code AND b.PC_Data=a.PC_Data AND b.Flow_Type='CON' inner join Trx_HTC_Defect_Item c on c.Item_Code=a.Item_Code AND c.PC_Data=a.PC_Data WHERE ".$new_where." AND ".$where." ORDER BY ".$ord;
		//$query = "SELECT DISTINCT a.*,c.Unit_Type_Code,c.Prop_Type,c.Loc_Code,c.EL_Code,c.DF_Code,c.Description FROM ".$this->table." a inner join Trx_HTC_Apv b on b.Item_Code=a.Item_Code AND b.Doc_Code=a.HTC_Code AND b.PC_Data=a.PC_Data AND b.Flow_Type='CON' inner join Trx_HTC_Defect_Item c on c.Item_Code=a.Item_Code AND c.PC_Data=a.PC_Data WHERE ".$new_where." AND ".$where." ORDER BY ".$ord." OFFSET ".$_POST['start']." ROWS FETCH NEXT ".$_POST['length']." ROWS ONLY";
		//die($query);//$new_where = " a.Flow_Type='CON' AND Ven_PIC_Email='".GetEmail()."' ";
		//$query_no_limit = "SELECT * FROM ".$this->table." a inner join Trx_HTC_Defect_Item b on b.Item_Code=a.Item_Code AND b.PC_Data=a.PC_Data WHERE ".$new_where." AND ".$where." ORDER BY ".$ord;
		//$query = "SELECT a.*,b.Unit_Type_Code,b.Prop_Type,b.Loc_Code,b.EL_Code,b.DF_Code,b.Description FROM ".$this->table." a inner join Trx_HTC_Defect_Item b on b.Item_Code=a.Item_Code AND b.PC_Data=a.PC_Data WHERE ".$new_where." AND ".$where." ORDER BY ".$ord." OFFSET ".$_POST['start']." ROWS FETCH NEXT ".$_POST['length']." ROWS ONLY";
		//die($query);
		$list = $db_master->query($query);
		$data = array();
	  $no = $_POST['start'];
	  $exp = explode(",",$this->field_show);
	  $opt_ws = GetOptWorkScope();
	  foreach ($list->result_array() as $key=> $r) {
	  	$no++;
	  	$uid = $r[$this->primary];
  		//$check = "<a href='".site_url($this->file.'/'.$this->file.'_detail/'.$r['HTC_Code'].'/'.$uid)."'><i class='icon icon-pencil'></i></a>";
		  $check = "<div class='actx'><a href='".site_url($this->file.'/'.$this->file.'_detail/'.$r['PC_Data'].'/'.$uid)."'><i class='icon icon-book'></i> Detail</a></div>";
		  //$check = "<a href='".site_url('htc_con_fu/htc_con_fu/'.$r['Item_Code'])."'><i class='icon icon-history'></i></a>";
		  //$aktif = $r['Sts_Record']=="A" ? "<span style='color:green;'>Active</span>" : "<span style='color:red;'>InActive</span>";
		  //$data[] = array($no, $r['PG_Code'], $r['PG_Name'], $aktif, $check);
		  $data[$key][] = $no;
		  foreach($exp as $e) {
		  	$exp_x = explode("-",$e);
		  	if(isset($exp_x[1])) {
		  		$e = $exp_x[1];
		  		if($e=="Due_Date") $r[$e] = FormatTanggalIntiland($r[$e]);
		  	}
		  	if($e=="Work_Scope") $r[$e] = $opt_ws[$r[$e]];
		  	else if($e=="Due_Date") $r[$e] = FormatTanggalIntiland($r[$e]);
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
  
  function htc_con_detail($param="",$id=0)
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
    	$q = $db_master->query("Select * from Trx_HTC_Defect_Item where PC_Data='".$param."' AND ".$this->primary."='".$id."'")->result_array()[0];
    	$data['val'] = $q;
    	$q = $db_master->query("Select * from Trx_HTC_Defect_Item_Con where PC_Data='".$param."' AND ".$this->primary."='".$id."'")->result_array()[0];
    	$data['val3'] = $q;
    	$data['val3']['Ven_PIC_Email'] = GetValue("Ven_PIC_Email","Trx_HTC_Defect_Item_Con_PIC",array("Ven_Code"=> "where/".$q['Ven_Code']));
    	$q = $db_master->query("Select * from Trx_HTC_Defect_Item_Con_FU where PC_Data='".$param."' AND ".$this->primary."='".$id."' AND Ven_PIC_Email='".GetEmail()."' order by Item_FU_Code desc")->result_array()[0];
    	$data['val2'] = $q;
    } else {
    	$data['val'] = array();
    	$last_item_code = GetValue("Item_Code",$this->table,array("HTC_Code"=> "where/".$param, "limit"=> "0/1", "Item_Code"=> "order/desc"));
    	$new_item_code = $param."-".(str_replace($param."-","",$last_item_code)+1);
    	$data['Item_Code'] = $new_item_code;//$last_item_code ? $last_item_code : $param."-1";
    }
    $this->load->view('template', $data);
	}
	
	function htc_con_add()
  {
  	//ini_set('memory_limit', -1);
    $admin_id=permission();
  	$db_master = $this->load->database('default', TRUE);
  	$exp=explode(",",$this->field_crud);
  	$ins=array();
    $post = $param = $this->input->post();
    //print_mz($post);
    $cek_status = GetValue("Item_Code","Trx_HTC_Apv",array("Item_Code"=> "where/".$post['Item_Code'], "PC_Data"=> "where/".$post['PC_Data'], "Apv_Title"=> "where/COR"));
    if($cek_status) {
	    // upload file
			$config['upload_path'] 		= $this->config->item('path_ojan');
			$config['allowed_types']  = 'jpg|png|jpeg';
			$config['max_size']       = 50000;
			$config['encrypt_name'] 	= FALSE;
			$config['file_name'] = $post['PC_Data'].$post['Item_Code'];
			$this->load->library('upload', $config);
			// end
	    //if(!$post['Sts_Record']) $post['Sts_Record']="I";
	    $last_item_code = GetValue("Item_FU_Code","Trx_HTC_Defect_Item_Con_FU",array("Item_Code"=> "where/".$post['Item_Code'], "PC_Data"=> "where/".$post['PC_Data'], "limit"=> "0/1", "DTU"=> "order/desc"));
	    if($last_item_code) $last_item_code = substr($last_item_code,-3);
	    //$new_item_code = $post['Item_Code']."-".(str_replace($post['Item_Code']."-","",$last_item_code)+1);	
	    $new_item_code = $post['Item_Code']."-FU-".str_pad(intval($last_item_code)+1, 3, "0", STR_PAD_LEFT);
	    //die($new_item_code."S".$last_item_code);
	    //if(isset($post['Draft'])) $ins['Sts_Apv'] = $upd['Sts_Apv'] = "D";
			if(isset($post['Submit'])) $ins['Sts_Apv'] = $upd['Sts_Apv'] = "A";
			else if(isset($post['Reject'])) $ins['Sts_Apv'] = $upd['Sts_Apv'] = "R";
			//if(!$last_item_code) {
				$ins['Doc_Type'] = "HTC";
				$ins['Flow_Type'] = "COR";
				$ins['HTC_Code'] = $post['HTC_Code'];
				$ins['EC_Data'] = GetECFromPC($post['PC_Data']);
	      $ins['PG_Data'] = GetPGFromPC($post['PC_Data']);
	      $ins['PC_Data'] = $post['PC_Data'];
	      $ins['Item_Code'] = $post['Item_Code'];
	      $ins['Item_FU_Code'] = $new_item_code;
	      $ins['Ven_Code'] = $post['Ven_Code'];
	      $ins['Ven_PIC_Email'] = $post['Ven_PIC_Email'];
	      $ins['Description'] = $post['Description'];
	      $ins['Sts_Record'] = "A";
	      $ins['UU'] = $ins['UE'] = $admin_id;
				$ins['DTE'] = $ins['DTU'] = date("Y-m-d H:i:s");
				//print_mz($ins);
				if($db_master->insert("Trx_HTC_Defect_Item_Con_FU", $ins)){
					$last_item_code = $new_item_code;
					$this->session->set_flashdata("message", "success-Add Success");
				} else {
					//die($db_master->last_query());
	    		$this->session->set_flashdata("message", "danger-Edit Failed");
	    		redirect(site_url($this->file.'/'.$this->file.'_detail/'.$param['id']));
	    	}
	    /*} else {
	    	$upd['Description'] = $post['Description'];
	      $upd['UU'] = $admin_id;
				$upd['DTU'] = date("Y-m-d H:i:s");
				$db_master->where("Item_FU_Code",$last_item_code);
				if($db_master->update("Trx_HTC_Defect_Item_Con_FU", $upd)){
					$this->session->set_flashdata("message", "success-Add Success");
				} else {
					die($db_master->last_query());
	    		$this->session->set_flashdata("message", "danger-Edit Failed");
	    		redirect(site_url($this->file.'/'.$this->file.'_detail/'.$param['id']));
	    	}
	    }*/
	    //die("OK".$last_item_code);
	    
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
	        	$con_seqn = GetValue("Attach_Con_Seqn","Trx_HTC_Defect_Item_Con_FU_Photo",array("Item_FU_Code"=> "where/".$new_item_code, "PC_Data"=> "where/".$post['PC_Data'], "limit"=> "0/1", "Attach_Con_Seqn"=> "order/desc"));
	        	$image = $this->upload->data();
	        	$milliseconds = floor(microtime(true) * 1000);
	        	$ins_photo = array("Item_FU_Photo_Code"=> $post['Item_FU_Code'].$milliseconds, "Item_FU_Code"=> $last_item_code, "UE"=> $admin_id, "UU"=> $admin_id);
	        	$ins_photo['Doc_Type'] = "HTC";
	        	$ins_photo['Flow_Type'] = "CSI";
	        	$ins_photo['HTC_Code'] = $post['HTC_Code'];
	        	$ins_photo['EC_Data'] = GetECFromPC($post['PC_Data']);
			      $ins_photo['PG_Data'] = GetPGFromPC($post['PC_Data']);
			      $ins_photo['PC_Data'] = $post['PC_Data'];
	        	$ins_photo['Item_Code'] = $post['Item_Code'];
	        	$ins_photo['Attach_Con_Seqn'] = ++$con_seqn;
	        	$ins_photo['Attach_Desc'] = "CON";
	        	$ins_photo['Photo'] = $image['file_name'];
	        	$ins_photo['File_Path'] = $this->config->item('file_path_ojan').$image['raw_name'];
	        	$ins_photo['Attach_File_Name'] = $image['raw_name'];
	        	$ins_photo['File_Ext'] = $image['file_ext'];
	       		$db_master->insert("Trx_HTC_Defect_Item_Con_FU_Photo", $ins_photo);
	       		//die($db_master->last_query());
	        }
	    }
	    
	    if(isset($post['Submit'])) {
		    $logs = GetNFApv($post['PC_Data'],5);
		    $this->db->where("Doc_Code", $post['HTC_Code']);
		    $this->db->where("PC_Data", $post['PC_Data']);
		  	$this->db->where("Item_Code", $post['Item_Code']);
		  	$this->db->delete("Trx_HTC_Apv");
		  	foreach($logs as $lg) {
		  		$lg['Doc_Code'] = $post['HTC_Code'];
		  		$lg['Item_Code'] = $post['Item_Code'];
		  		$this->db->insert("Trx_HTC_Apv", $lg);
		  	}
		  	//lastq();
		    $nf_log = GetNFLogApv($post['PC_Data'],5);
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
		    $this->db->where("PC_Data", $post['PC_Data']);
		    $this->db->where("Item_Code", $post['Item_Code']);
		    $this->db->update("Trx_NF_Log_Apv", array("Apv_Action"=> "A"));
		    //lastq();
		    $nf_log['Item_Code'] = $post['Item_Code'];
		    $log_sec = GetValue("Log_Seqn","Trx_NF_Log_Apv",array("Log_Seqn"=> "order/desc", "PC_Data"=> "where/".$post['PC_Data'], "Item_Code"=> "where/".$post['Item_Code']));
		    $nf_log['Log_Seqn'] = $log_sec+1;
		    $this->db->insert("Trx_NF_Log_Apv", $nf_log);
	    } else if(isset($post['Reject'])) {
	    	$seqn_to = $post['rjk_seqn'];
		  	$logs = GetNFApv($post['PC_Data'], $seqn_to);
		  	$this->db->where("Doc_Code", $post['HTC_Code']);
		    $this->db->where("PC_Data", $post['PC_Data']);
		  	$this->db->where("Item_Code", $post['Item_Code']);
		  	$this->db->delete("Trx_HTC_Apv");
		  	foreach($logs as $lg) {
		  		$lg['Doc_Code'] = $post['HTC_Code'];
		  		$lg['Item_Code'] = $post['Item_Code'];
		  		$this->db->insert("Trx_HTC_Apv", $lg);
		  	}
		    
		    //lastq();
		    $nf_log = GetNFLogApv($post['PC_Data'], $seqn_to);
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
		    //lastq();
		    $nf_log['Item_Code'] = $post['Item_Code'];
		    $log_sec = GetValue("Log_Seqn","Trx_NF_Log_Apv",array("Log_Seqn"=> "order/desc", "PC_Data"=> "where/".$post['PC_Data'], "Item_Code"=> "where/".$post['Item_Code']));
		    $nf_log['Log_Seqn'] = $log_sec+1;
		    $this->db->where("PC_Data", $post['PC_Data']);
		    $this->db->where("Item_Code", $post['Item_Code']);
		    $this->db->where("Log_Seqn", $log_sec);
		    $this->db->update("Trx_NF_Log_Apv", array("Apv_Action"=> "R"));
		    $this->db->insert("Trx_NF_Log_Apv", $nf_log);
		    //lastq();
		  }
		  //lastq();
	    //die($db_master->last_query());
	    //redirect(site_url($this->file.'/'.$this->file.'/'.$post['HTC_Code']));
	    redirect(site_url($this->file));
	  } else redirect(site_url($this->file."/htc_con/err/".$post['Item_Code']));
  }
  
  function htc_con_hapus_foto()
  {
  	$code = $this->input->post("idz");
  	$foto = GetValue("Photo","Trx_HTC_Defect_Item_Con_Photo",array("Item_Photo_Code"=> "where/".$code));
  	$this->db->where("Item_Photo_Code", $code);
  	if($this->db->delete("Trx_HTC_Defect_Item_Con_Photo")) {
  		unlink($this->config->item('path_ojan')."/".$foto);
  		return true;
  	} else return false;  	
  }
  
  function htc_con_opt($tbl,$ins) {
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
