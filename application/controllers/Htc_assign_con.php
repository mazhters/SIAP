<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Htc_assign_con extends CI_Controller {
	
	var $label = "Responsibility Assignment - SIAP";
	var $file = "htc_assign_con";
	var $table = "Trx_HTC_Defect_List";
	var $primary = "UID";
	var $label_field = "HTC Code,Project,Profit Center,Unit,Upload Date";
	var $field_show = "a-HTC_Code,m-PG_Name,n-Profit_Center_Name,Unit_Type_Code,b-DTE";
	//var $field_show = "HTC_Code,PC_Data,PG_Data,Prop_Type,Unit_Type_Code";
	var $folder_upload = "./uploads/defect/listz";
	
	function __construct()
	{
		parent::__construct();
	}
	
	function index()
  {
      $this->htc_assign_con();
  }
	
	function htc_assign_con($param=NULL)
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
  
  function htc_assign_con_list($param=NULL,$param2=NULL)
  {
  	$db_master = $this->load->database('default', TRUE);
  	ini_set('memory_limit', -1);
  	$where="1=1";
  	$kolom = explode(",",$this->field_show);
  	if(isset($_POST['order'][0]['column'])) $ord = $kolom[$_POST['order'][0]['column']]." ".$_POST['order'][0]['dir'];
  	else $ord = " b.DTE asc";
		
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
				$where .= " AND CONVERT(VARCHAR(10),b.DTE,120) = '".$exp[0]."'";
			}
			if($exp[1]) $where .= " AND a.PC_Data='".$exp[1]."'";
			if($exp[2]) $where .= " AND a.PG_Data='".$exp[2]."'";
			if($exp[3]) $where .= " AND a.Unit_Type_Code='".$exp[3]."'";
		}
		$pc = GetPC();
  	$new_where = " a.PC_Data in ('".join("','",$pc)."') ";
		$query_no_limit = "SELECT DISTINCT a.*,m.PG_Name,n.Profit_Center_Name,b.DTE FROM ".$this->table." a inner join Trx_HTC_Apv b on b.Doc_Code=a.HTC_Code AND b.PC_Data=a.PC_Data AND b.Flow_Type='RSA' AND b.Apv_User='".GetUserID()."' ";
		$query_no_limit .= " INNER JOIN MST_Project_Group m on m.PG_Code=a.PG_Data ";
		$query_no_limit .= " INNER JOIN DILD_MASTER.dbo.ST_Profit_Center n on n.Profit_Center=a.PC_Data ";
		$query_no_limit .= " INNER JOIN Trx_HTC_Defect_Sign_Form c on c.HTC_Code=a.HTC_Code AND c.PC_Data=a.PC_Data AND c.Sts_Record='A' AND c.Flow_Type='DFL' ";
		$query_no_limit .= " WHERE ".$new_where." AND ".$where." ORDER BY ".$ord;
		$query = $query_no_limit." OFFSET ".$_POST['start']." ROWS FETCH NEXT ".$_POST['length']." ROWS ONLY";
		//die($query);
		$list = $db_master->query($query);
		$data = array();
	  $no = $_POST['start'];
	  $exp = explode(",",$this->field_show);
	  $opt_pro=GetOptProject();
	  $opt_cl=GetOptProperty();
	  $opt_un=GetOptUnitPC();
	  $opt_ec=GetOptEntity();
	  $opt_pc=GetOptProfitCenter();
	  foreach ($list->result_array() as $key=> $r) {
	  	$no++;
	  	$uid = $r['UID'];
  		//$check = "<a href='".site_url($this->file.'/'.$this->file.'_detail/'.$uid)."'><i class='icon icon-pencil'></i></a>";
		  $check = "<a href='".site_url('htc_assign_con/htc_assign_con_detail/'.$uid)."'><i class='icon icon-pencil'></i></a>";
		  //$check .= "&nbsp;&nbsp;<a href='".site_url($this->file.'/'.$this->file.'_pdf/'.$uid)."'><i class='icon icon-print'></i></a>";
		  $data[$key][] = $no;
		  foreach($exp as $e) {
		  	$exp_x = explode("-",$e);
		  	if(isset($exp_x[1])) {
		  		$e = $exp_x[1];
		  		if($e=="DTE") $r[$e] = FormatTanggalIntiland($r[$e]);
		  	}
		  	$data[$key][] = $r[$e];
		  }
		  $data[$key][] = $check;
		  $data[$key][] = $uid;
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
  
  function htc_assign_con_detail($param=0)
	{
		ini_set('memory_limit','256M'); // This also needs to be increased in some cases. Can be changed to a higher value as per need)
		ini_set('sqlsrv.ClientBufferMaxKBSize','524288'); // Setting to 512M
		ini_set('pdo_sqlsrv.client_buffer_max_kb_size','524288');
		permission();
		$db_master = $this->load->database('default', TRUE);
    $data = GetHeaderFooter();
    $data['main'] = $this->file.'_detail';
    $data['filez'] = $this->file;
    $data['functionz'] = $this->file;
    $data['labelz'] = "Handover to Customer - Assignment Details";
    $data['folder_upload'] = $this->config->item('path_ojan');
    if($param) {
    	$q = GetAll("Trx_HTC_Defect_List",array("UID"=> "where/".$param));
	    $data['param'] = $param;
	    foreach($q->result_array() as $r) {
		    $data['htc'] = $r['HTC_Code'];
		    $data['pc'] = $r['PC_Data'];
		    $data['pt'] = $r['Prop_Type'];
		    $data['ut'] = $r['Unit_Type_Code'];
		  }
    	//$q = $db_master->query("Select * from ".$this->table." where ".$this->primary."='".$param."'")->result_array()[0];
    	//$data['val'] = $q;
    	$q = $db_master->query("Select b.*,a.* from Trx_HTC_Defect_Item a left join Trx_HTC_Defect_Item_Con b on b.Item_Code=a.Item_Code AND b.PC_Data=a.PC_Data where a.HTC_Code='".$data['htc']."' AND a.PC_Data='".$data['pc']."' AND a.Sts_Record='A'");
    	$data['val'] = $q->result_array()[0];
    	$data['val_list'] = $q;
    	//print_mz($data['val']);
    }
    $this->load->view('template', $data);
	}
	
	function htc_assign_con_detail_bu($id=0)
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
    	$q = $db_master->query("Select * from Trx_HTC_Defect_Item_Con where ".$this->primary."='".$id."'")->result_array()[0];
    	$data['val2'] = $q;
    }
    $this->load->view('template', $data);
	}
	
	function htc_assign_con_add()
  {
  	//ini_set('memory_limit', -1);
    $admin_id=permission();
  	$db_master = $this->load->database('default', TRUE);
  	$ins=array();
    $post = $param = $this->input->post();
    //print_mz($post);
    $cek = GetValue("Item_Code","Trx_HTC_Defect_Item_Con",array("Item_Code"=> "where/".$post['Item_Code']));
    if($cek) {
    	$upd_sign = array("Due_Date"=> $post['Due_Date'], "WBS_Code"=> $post['WBS_Code'], "Work_Scope"=> $post['Work_Scope'], "PIC"=> $post['PIC'], "Member"=> $post['Member'], "UE"=> $admin_id, "UU"=> $admin_id);
	    $db_master->where("Item_Code", $post['Item_Code']);
	    $db_master->update("Trx_HTC_Defect_Item_Con", $upd_sign);
    } else {
	    $ins_sign = array("Item_Code"=> $post['Item_Code'], "Due_Date"=> $post['Due_Date'], "WBS_Code"=> $post['WBS_Code'], "Work_Scope"=> $post['Work_Scope'], "PIC"=> $post['PIC'], "Member"=> $post['Member'], "UE"=> $admin_id, "UU"=> $admin_id);
	    $db_master->insert("Trx_HTC_Defect_Item_Con", $ins_sign);
	  }
	  //die($db_master->last_query());
    redirect(site_url($this->file));
  }
  
  function htc_assign_con_hapus_foto()
  {
  	$code = $this->input->post("idz");
  	$foto = GetValue("Photo","Trx_HTC_Defect_Item_Photo",array("Item_Photo_Code"=> "where/".$code));
  	$this->db->where("Item_Photo_Code", $code);
  	if($this->db->delete("Trx_HTC_Defect_Item_Photo")) {
  		unlink($this->config->item('path_ojan')."/".$foto);
  		return true;
  	} else return false;  	
  }
  
  function htc_assign_con_opt($tbl,$val) {
  	if($tbl=="ST_Vendor_PIC") {
  		//$q = $this->db->query("Select * from ST_Vendor_PIC where Sts_Record='A' AND Ven_Code like '%".intval($val)."%'");
  		$q = $this->db->query("Select * from ST_Vendor_PIC where Sts_Record='A' AND Ven_Code = '".$val."'");
  	}
  	//lastq();
  	if($q->num_rows() > 0) {
			foreach($q->result_array() as $r) {
				if($tbl=="ST_Vendor_PIC") $items[] = array("id"=> $r['PIC_Email'], "text"=> $r['PIC_Name']." (".$r['PIC_Email'].")");
			}
		}
  	$data = array("results"=> $items);
  	$json = json_encode($data);
  	header('Content-Type: application/json');
  	echo $json;
  }
  
  function htc_assign_set()
  {
  	$post = $this->input->post();
  	if($post['Con_WBS_D']) $post['Con_WBS_H'] = GetValue("WBS_Code_H","ST_WBS",array("WBS_Code_D"=> "where/".$post['Con_WBS_D']));
  	//else $post['Con_WBS_D'] = $post['Con_WBS_H'] = "-";
  	//Cek Item Con
  	$flag_submit=1;$ga_lengkap="";
  	foreach($post['chk'] as $key=> $v) {
  		if($v==2) $flag_submit=2;
  		if(isset($post['set']) && $post['set']==1) {
		  	$cek = GetValue("Item_Code","Trx_HTC_Defect_Item_Con",array("Item_Code"=> "where/".$key, "PC_Data"=> "where/".$post['PC_Data']));
		  	if($cek) {
		  		$flag_upd=0;
		  		$upd=array();
		  		if($post['Ven_Code']) {
		  			$flag_upd=1;
		  			$upd['Ven_Code'] = $post['Ven_Code'];
		  			$this->db->where("Item_Code", $cek);
		  			$this->db->where("PC_Data", $post['PC_Data']);
		  			$this->db->delete("Trx_HTC_Defect_Item_Con_PIC");
		  		}
		  		/*if($post['Main_PIC']) {
		  			$flag_upd=1;
		  			$upd['Ven_PIC_Email'] = $post['Main_PIC'];
		  			$upd['Ven_PIC_Name'] = GetValue("PIC_Name","ST_Vendor_PIC",array("PIC_Email"=> "where/".$post['Main_PIC']));
		  		}*/
		  		if($post['Con_WBS_D']) {
			  		$flag_upd=1;
		  			$upd['Con_WBS_H'] = $post['Con_WBS_H'];
			  		$upd['Con_WBS_D'] = $post['Con_WBS_D'];
			  	}
		  		if($post['Work_Scope']) {
		  			$flag_upd=1;
		  			$upd['Work_Scope'] = $post['Work_Scope'];
		  			$upd['Due_Date'] = $post['Work_Scope']=="MI" ? date('Y-m-d H:i:s', strtotime("+14 day")) : date('Y-m-d H:i:s', strtotime("+30 day"));
		  		}
		  		//print_mz($upd);
		  		if($flag_upd) {
			  		$this->db->where("Item_Code", $cek);
			  		$this->db->where("PC_Data", $post['PC_Data']);
			  		$this->db->update("Trx_HTC_Defect_Item_Con", $upd);
			  		if($post['Main_PIC']) {
			  			$q = GetAll("Trx_HTC_Defect_Item", array("Item_Code"=> "where/".$key, "PC_Data"=> "where/".$post['PC_Data']))->result_array()[0];
				  		$ins=array();
				  		$ins['Doc_Type'] = $q['Doc_Type'];
				  		$ins['Flow_Type'] = $q['Flow_Type'];
				  		$ins['HTC_Code'] = $q['HTC_Code'];
				  		$ins['EC_Data'] = $q['EC_Data'];
				  		$ins['PC_Data'] = $q['PC_Data'];
				  		$ins['PG_Data'] = $q['PG_Data'];
				  		$ins['Item_Code'] = $q['Item_Code'];
				  		$ins['Ven_Code'] = $post['Ven_Code'];
				  		$ins['Ven_PIC_Email'] = $post['Main_PIC'];
		  				$ins['Ven_PIC_Name'] = GetValue("PIC_Name","ST_Vendor_PIC",array("PIC_Email"=> "where/".$post['Main_PIC']));
				  		$this->db->insert("Trx_HTC_Defect_Item_Con_PIC", $ins);
				  		/*
			  			//Cek CON_PIC
			  			$cek_pic = GetValue("Item_Code","Trx_HTC_Defect_Item_Con_PIC",array("Item_Code"=> "where/".$cek, "PC_Data"=> "where/".$post['PC_Data']));
			  			if(!$cek_pic) {
			  				$q = GetAll("Trx_HTC_Defect_Item", array("Item_Code"=> "where/".$key, "PC_Data"=> "where/".$post['PC_Data']))->result_array()[0];
					  		$ins=array();
					  		$ins['Doc_Type'] = $q['Doc_Type'];
					  		$ins['Flow_Type'] = $q['Flow_Type'];
					  		$ins['HTC_Code'] = $q['HTC_Code'];
					  		$ins['EC_Data'] = $q['EC_Data'];
					  		$ins['PC_Data'] = $q['PC_Data'];
					  		$ins['PG_Data'] = $q['PG_Data'];
					  		$ins['Item_Code'] = $q['Item_Code'];
					  		$ins['Ven_Code'] = $post['Ven_Code'];
					  		$ins['Ven_PIC_Email'] = $post['Main_PIC'];
			  				$ins['Ven_PIC_Name'] = GetValue("PIC_Name","ST_Vendor_PIC",array("PIC_Email"=> "where/".$post['Main_PIC']));
					  		$this->db->insert("Trx_HTC_Defect_Item_Con_PIC", $ins);
					  		//lastq();
					  	} else {
				  			$upd_pic=array();
				  			$upd_pic['Ven_Code'] = $post['Ven_Code'];
				  			$upd_pic['Ven_PIC_Email'] = $post['Main_PIC'];
				  			$upd_pic['Ven_PIC_Name'] = GetValue("PIC_Name","ST_Vendor_PIC",array("PIC_Email"=> "where/".$post['Main_PIC']));
				  			$this->db->where("Item_Code", $cek);
				  			$this->db->where("PC_Data", $post['PC_Data']);
				  			$this->db->update("Trx_HTC_Defect_Item_Con_PIC", $upd_pic);
				  		}*/
			  		}
			  	} else if(isset($post['assign']) && $post['assign']==1) {
			  		if($v==1) {
				  		$q = GetAll("Trx_HTC_Defect_Item_Con", array("Item_Code"=> "where/".$cek, "PC_Data"=> "where/".$post['PC_Data'], "HTC_Code"=> "where/".$post['HTC_Code']));
					  	foreach($q->result_array() as $r) {
					  		//if($r['Ven_Code'] != "-" && $r['Work_Scope'] != "-" && $r['Con_WBS_H'] != "-"&& $r['Con_WBS_D'] != "-") {
					  			$logs = GetNFApv($post['PC_Data'],4);
							    $this->db->where("Doc_Code", $post['HTC_Code']);
							    $this->db->where("Item_Code", $cek);
							    $this->db->where("PC_Data", $post['PC_Data']);
							  	$this->db->delete("Trx_HTC_Apv");
							  	foreach($logs as $lg) {
							  		$lg['Doc_Code'] = $post['HTC_Code'];
						  			$lg['Item_Code'] = $r['Item_Code'];
						  			$lg['Apv_Ven_Code'] = $r['Ven_Code'];
						  			$pic = GetValue("Ven_PIC_Email","Trx_HTC_Defect_Item_Con_PIC",array("Ven_Code"=> "where/".$r['Ven_Code'], "Item_Code"=> "where/".$cek, "PC_Data"=> "where/".$post['PC_Data']));
						  			//$exp = explode("@",$r['Ven_PIC_Email']);
						  			$exp = explode("@",$pic);
						  			$lg['Apv_User'] = $exp[0];
						  			$this->db->insert("Trx_HTC_Apv", $lg);
							  	}
							  	
							  	$nf_log = GetNFLogApv($post['PC_Data'],4);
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
							    $this->db->where("Item_Code", $r['Item_Code']);
							    $this->db->update("Trx_NF_Log_Apv", array("Apv_Action"=> "A"));
							    $nf_log['Item_Code'] = $r['Item_Code'];
							    $log_sec = GetValue("Log_Seqn","Trx_NF_Log_Apv",array("Log_Seqn"=> "order/desc", "PC_Data"=> "where/".$post['PC_Data'], "Item_Code"=> "where/".$r['Item_Code']));
							    $nf_log['Log_Seqn'] = $log_sec+1;
							    $this->db->insert("Trx_NF_Log_Apv", $nf_log);
							  //} else die("OK");
						  }
						}
			  	}
		  		//lastq();
		  	} else {
		  		$q = GetAll("Trx_HTC_Defect_Item", array("Item_Code"=> "where/".$key, "PC_Data"=> "where/".$post['PC_Data']))->result_array()[0];
		  		$ins=array();
		  		$ins['Doc_Type'] = $q['Doc_Type'];
		  		$ins['Flow_Type'] = $q['Flow_Type'];
		  		$ins['HTC_Code'] = $q['HTC_Code'];
		  		$ins['EC_Data'] = $q['EC_Data'];
		  		$ins['PC_Data'] = $q['PC_Data'];
		  		$ins['PG_Data'] = $q['PG_Data'];
		  		$ins['Item_Code'] = $q['Item_Code'];
		  		$ins['Ven_Code'] = $post['Ven_Code'] ? $post['Ven_Code'] : "-";
		  		$ins_pic = $ins;
		  		//$ins['Ven_PIC_Email'] = $post['Main_PIC'] ? $post['Main_PIC'] : "-";
		  		/*if($post['Main_PIC']) $ins['Ven_PIC_Name'] = GetValue("PIC_Name","ST_Vendor_PIC",array("PIC_Email"=> "where/".$post['Main_PIC']));
		  		else $ins['Ven_PIC_Name'] = "-";*/
		  		$ins['Con_WBS_H'] = $post['Con_WBS_H'] ? $post['Con_WBS_H'] : "-";
		  		$ins['Con_WBS_D'] = $post['Con_WBS_D'] ? $post['Con_WBS_D'] : "-";
		  		$ins['Work_Scope'] = $post['Work_Scope'] ? $post['Work_Scope'] : "-";
		  		//Due Date ambil dari Capture Date
		  		if($post['Work_Scope']) $ins['Due_Date'] = $post['Work_Scope']=="MI" ? date('Y-m-d H:i:s', strtotime("+14 day")) : date('Y-m-d H:i:s', strtotime("+30 day"));
		  		else $ins['Due_Date'] = date('Y-m-d H:i:s');
		  		$this->db->insert("Trx_HTC_Defect_Item_Con", $ins);
		  		if($post['Main_PIC']) {
		  			$ins_pic['Ven_PIC_Email'] = $post['Main_PIC'];
		  			$ins_pic['Ven_PIC_Name'] = GetValue("PIC_Name","ST_Vendor_PIC",array("PIC_Email"=> "where/".$post['Main_PIC']));
		  			$this->db->insert("Trx_HTC_Defect_Item_Con_PIC", $ins_pic);
		  		}
		  		//lastq();
		  	}
		  }
		  //lastq();
		  if(isset($post['assign']) && $post['assign']==1 && $v==2) {
		  	$ga_lengkap .= "<b>".$key."</b> ";
		  	$msg_ga=array();
		  	$q = GetAll("Trx_HTC_Defect_Item_Con",array("Item_Code"=> "where/".$key, "PC_Data"=> "where/".$post['PC_Data']));
		  	if($q->num_rows() > 0) {
			  	foreach($q->result_array() as $r) {
			  		if(!$r['Con_WBS_H'] || $r['Con_WBS_H']=="-") $msg_ga[] = "WBS";
			  		if(!$r['Work_Scope'] || $r['Work_Scope']=="-") $msg_ga[] = "Work Scope";
			  		if(!$r['Ven_Code'] || $r['Ven_Code']=="-") $msg_ga[] = "Contractor";
			  		$pic = GetValue("Ven_PIC_Email","Trx_HTC_Defect_Item_Con_PIC",array("Ven_Code"=> "where/".$r['Ven_Code'], "Item_Code"=> "where/".$r['Item_Code'], "PC_Data"=> "where/".$r['PC_Data']));
			  		if(!$pic || $pic=="-") $msg_ga[] = "PIC";
			  		$ga_lengkap .= join(", ",$msg_ga)." belum diisi";
			  	}
			  } else {
			  	$msg_ga[] = "WBS";$msg_ga[] = "Work Scope";$msg_ga[] = "Contractor";$msg_ga[] = "PIC";
			  	$ga_lengkap .= join(", ",$msg_ga)." belum diisi";
			  }
		  	$ga_lengkap .= "<br>";
		  }
	  }
	  
	  if(isset($post['assign']) && $post['assign']==1) {
	  	if($flag_submit==1) {
	  		foreach($post['chk'] as $key=> $v) {
			  	$q = GetAll("Trx_HTC_Defect_Item_Con", array("Item_Code"=> "where/".$key, "PC_Data"=> "where/".$post['PC_Data'], "HTC_Code"=> "where/".$post['HTC_Code']));
			  	foreach($q->result_array() as $r) {
			  		//if($r['Ven_Code'] != "-" && $r['Work_Scope'] != "-" && $r['Con_WBS_H'] != "-"&& $r['Con_WBS_D'] != "-") {
			  			$logs = GetNFApv($post['PC_Data'],4);
					    $this->db->where("Doc_Code", $post['HTC_Code']);
					    $this->db->where("Item_Code", $key);
					    $this->db->where("PC_Data", $post['PC_Data']);
					  	$this->db->delete("Trx_HTC_Apv");
					  	foreach($logs as $lg) {
					  		$lg['Doc_Code'] = $post['HTC_Code'];
				  			$lg['Item_Code'] = $r['Item_Code'];
				  			$lg['Apv_Ven_Code'] = $r['Ven_Code'];
				  			$exp = explode("@",$r['Ven_PIC_Email']);
				  			$lg['Apv_User'] = $exp[0];
				  			$this->db->insert("Trx_HTC_Apv", $lg);
					  	}
					  	
					  	$nf_log = GetNFLogApv($post['PC_Data'],4);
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
					    $this->db->where("Item_Code", $r['Item_Code']);
					    $this->db->update("Trx_NF_Log_Apv", array("Apv_Action"=> "A"));
					    $nf_log['Item_Code'] = $r['Item_Code'];
					    $log_sec = GetValue("Log_Seqn","Trx_NF_Log_Apv",array("Log_Seqn"=> "order/desc", "PC_Data"=> "where/".$post['PC_Data'], "Item_Code"=> "where/".$r['Item_Code']));
					    $nf_log['Log_Seqn'] = $log_sec+1;
					    $this->db->insert("Trx_NF_Log_Apv", $nf_log);
					  //} else die("OK");
				  }
				}
		  	/*$logs = GetNFApv($post['PC_Data'],4);
		    $this->db->where("Doc_Code", $post['HTC_Code']);
		    $this->db->where("PC_Data", $post['PC_Data']);
		  	$this->db->delete("Trx_HTC_Apv");
		  	foreach($logs as $lg) {
		  		$lg['Doc_Code'] = $post['HTC_Code'];
		  		$q = GetAll("Trx_HTC_Defect_Item_Con", array("PC_Data"=> "where/".$post['PC_Data'], "HTC_Code"=> "where/".$post['HTC_Code']));
		  		foreach($q->result_array() as $r) {
		  			$lg['Item_Code'] = $r['Item_Code'];
		  			$lg['Apv_Ven_Code'] = $r['Ven_Code'];
		  			$exp = explode("@",$r['Ven_PIC_Email']);
		  			$lg['Apv_User'] = $exp[0];
		  			$this->db->insert("Trx_HTC_Apv", $lg);
		  		}
		  	}*/
		  	//lastq();
		  	/*
		    $q = $this->db->query("Select b.*,a.* from Trx_HTC_Defect_Item a left join Trx_HTC_Defect_Item_Con b on b.Item_Code=a.Item_Code AND b.PC_Data=a.PC_Data where a.HTC_Code='".$post['HTC_Code']."' AND a.PC_Data='".$post['PC_Data']."' ");
		    foreach($q->result_array() as $r) {
		    	$this->db->where("Doc_Code", $post['HTC_Code']);
			    $this->db->where("PC_Data", $post['PC_Data']);
			    $this->db->where("Item_Code", $r['Item_Code']);
			    $this->db->update("Trx_HTC_Apv", array("Apv_Ven_Code"=> $r['Ven_Code']));
		    }*/
		    /*
		    $nf_log = GetNFLogApv($post['PC_Data'],4);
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
			    $log_sec = GetValue("Log_Seqn","Trx_NF_Log_Apv",array("Log_Seqn"=> "order/desc", "PC_Data"=> "where/".$post['PC_Data'], "Item_Code"=> "where/".$r['Item_Code']));
			    $nf_log['Log_Seqn'] = $log_sec+1;
			    $this->db->insert("Trx_NF_Log_Apv", $nf_log);
			  }*/
			} else {
				$this->session->set_flashdata("ga_lengkap", $ga_lengkap);
				redirect(site_url('htc_assign_con/htc_assign_con_detail/'.$post['uid']));
			}
		  //lastq();
  		//redirect(site_url('htc_assign_con'));
	  }
	  
	  $belum_semua = 0;
	  $cek = GetAll("Trx_HTC_Apv", array("Flow_Type"=> "where/RSA", "Doc_Code"=> "where/".$post['HTC_Code'], "PC_Data"=> "where/".$post['PC_Data']));
	  if($cek->num_rows() > 0) $belum_semua=1;
	  if((isset($post['set']) && $post['set']==1) || $ga_lengkap || $belum_semua) redirect(site_url('htc_assign_con/htc_assign_con_detail/'.$post['uid']));
	  else redirect(site_url('htc_assign_con'));
  	//print_mz($post);
  }
}
