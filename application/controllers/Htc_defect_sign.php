<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Htc_defect_sign extends CI_Controller {
	
	var $label = "Sign Defect List Form - SIAP";
	var $file = "htc_defect_sign";
	var $table = "Trx_HTC_Defect_List";
	var $primary = "UID";
	var $label_field = "HTC Code,Project,Profit Center,Unit,Create Date";
	var $field_show = "HTC_Code,m-PG_Name,n-Profit_Center_Name,Unit_Type_Code,a-DTE";
	var $field_crud = "HTC_Code,EC_Data,PC_Data,PG_Data,Prop_Type,Unit_Type_Code,Doc_Type,Flow_Type,Sts_Record,Flag_Bast";
	var $folder_upload = "./uploads/sign";
	
	function __construct()
	{
		parent::__construct();
	}
	
	function index()
  {
      $this->htc_defect_sign();
  }
	
	function htc_defect_sign()
	{
		permission();
    $data = GetHeaderFooter();
    $data['main'] = $this->file;
    $data['filez'] = $this->file;
    $data['functionz'] = $this->file;
    $data['labelz'] = $this->label;
    $data['label_field'] = $this->label_field;
    $param = GetPC();
    $this->load->view('template', $data);
	}
  
  function htc_defect_sign_list($param=NULL,$param2=NULL)
  {
  	$db_master = $this->load->database('default', TRUE);
  	ini_set('memory_limit', -1);
  	$where="1=1";
  	$kolom = explode(",",$this->field_show);
  	if(isset($_POST['order'][0]['column'])) $ord = $kolom[$_POST['order'][0]['column']]." ".$_POST['order'][0]['dir'];
  	else $ord = " a.DTE asc";
		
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
				$where .= " AND CONVERT(VARCHAR(10),a.DTE,120) = '".$exp[0]."'";
			}
			if($exp[1]) $where .= " AND a.PC_Data='".$exp[1]."'";
			if($exp[2]) $where .= " AND a.PG_Data='".$exp[2]."'";
			if($exp[3]) $where .= " AND a.Unit_Type_Code='".$exp[3]."'";
		}
		$pc = GetPC();
  	$new_where = " a.PC_Data in ('".join("','",$pc)."') ";
		$query_no_limit = "SELECT DISTINCT a.*,m.PG_Name,n.Profit_Center_Name FROM ".$this->table." a inner join Trx_HTC_Apv b on b.Doc_Code=a.HTC_Code AND b.PC_Data=a.PC_Data AND b.Flow_Type='DFL' ";
		$query_no_limit .= " INNER JOIN MST_Project_Group m on m.PG_Code=a.PG_Data ";
		//$query_no_limit .= " INNER JOIN MST_Property n on n.Prop_Type=a.Prop_Type ";
		$query_no_limit .= " INNER JOIN DILD_MASTER.dbo.ST_Profit_Center n on n.Profit_Center=a.PC_Data ";
		$query_no_limit .= " WHERE ".$new_where." AND ".$where." ORDER BY ".$ord;
		$query = $query_no_limit." OFFSET ".$_POST['start']." ROWS FETCH NEXT ".$_POST['length']." ROWS ONLY";
		//$query = "SELECT DISTINCT a.* FROM ".$this->table." a inner join Trx_HTC_Apv b on b.Doc_Code=a.HTC_Code AND b.PC_Data=a.PC_Data AND b.Flow_Type='DFL' WHERE ".$new_where." AND ".$where." ORDER BY ".$ord." OFFSET ".$_POST['start']." ROWS FETCH NEXT ".$_POST['length']." ROWS ONLY";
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
	  	$uid = $r[$this->primary];
	  	$filez = GetValue("Filez","Trx_HTC_Defect_Sign_Form",array("UID"=> "where/".$uid));
	  	$check = "<div class='actx' rel='".$uid."'><a class='pr' rel='".$uid."' href='".site_url($this->file.'/'.$this->file.'_pdf/'.$uid)."' target='_blank'><i class='icon icon-eye'></i> Print Form</a>";
	  	//$check .= "<br><a href='".site_url('htc_item/htc_item/'.$uid.'/sign')."'><i class='icon icon-search'></i> Defect Item</a>";
	  	if($r['Flag_Form_Preview']==1) {
		  	if($filez) $check .= "<br><a href='".site_url($this->file.'/'.$this->file.'_detail/'.$uid)."'><i class='icon icon-edit'></i> Edit</a>";
		  	else $check .= "<br><a href='".site_url($this->file.'/'.$this->file.'_detail/'.$uid)."'><i class='icon icon-folder-upload2'></i> Upload</a>";
		  } else $check .= "<br><a href='".site_url($this->file.'/'.$this->file.'_detail/'.$uid)."' class='up".$uid."' style='display:none;'><i class='icon icon-folder-upload2'></i> Upload</a>";
	  	$check .= "</div>";
		  $data[$key][] = $no;
		  foreach($exp as $e) {
		  	/*if($e=="PG_Data") $r[$e] = $opt_pro[$r[$e]];
		  	else if($e=="Prop_Type") $r[$e] = $opt_cl[$r[$e]];
		  	else if($e=="Unit_Type_Code") $r[$e] = $opt_un[$r[$e]];
		  	else if($e=="EC_Data") $r[$e] = $opt_ec[$r[$e]];
		  	else if($e=="PC_Data") $r[$e] = $opt_pc[$r[$e]];*/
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
  
  function htc_defect_sign_detail($id=0)
	{
		permission();
		$db_master = $this->load->database('default', TRUE);
    $data = GetHeaderFooter();
    $data['main'] = $this->file.'_detail';
    $data['filez'] = $this->file;
    $data['functionz'] = $this->file;
    $data['labelz'] = $this->label;
    $data['id'] = $id;
    //$data['pc'] = $pc;
    if($id) {
    	//$q = $db_master->query("Select * from ".$this->table." where ".$this->primary."='".$id."' AND PC_Data='".$pc."'")->result_array()[0];
    	$q = $db_master->query("Select * from ".$this->table." where UID='".$id."' ")->result_array()[0];
    	$data['val'] = $q;
    } else {
    	$data['val'] = array();
    	/*$last_item_code = GetValue("HTC_Code",$this->table,array("limit"=> "0/1", "HTC_Code"=> "order/desc"));
    	$new_item_code = "HTC".str_pad((str_replace("HTC","",$last_item_code)+1), 4, "0", STR_PAD_LEFT);
    	$data['HTC_Code'] = $new_item_code;//$last_item_code ? $last_item_code : $param."-1";*/
    }
    $this->load->view('template', $data);
	}
	
	function htc_defect_sign_add()
  {
  	//ini_set('memory_limit', -1);
    $admin_id=permission();
  	$db_master = $this->load->database('default', TRUE);
  	$exp=explode(",",$this->field_crud);
  	$ins=array();
    $post = $param = $this->input->post();
    $post['EC_Data'] = GetECFromPC($post['PC_Data']);
    $post['PG_Data'] = GetPGFromPC($post['PC_Data']);
    //print_mz($post);
    //Insert Dokumen
		$config['upload_path'] 		= $this->config->item('path_doc_ojan');
		$config['allowed_types']  = 'jpg|jpeg|png|pdf|doc|docx';
		$config['max_size']       = 50000;//dalam KB, berarti 50Mb
		$config['encrypt_name'] 	= FALSE;
		$config['file_name'] = $post['PC_Data']."_".$post['HTC_Code'];
		$this->load->library('upload', $config);
		$files = $_FILES;
		$cpt = count($_FILES['filez']['name']);
		$cek = GetValue("Sign_Seqn","Trx_HTC_Defect_Sign_Form",array("UID"=> "where/".$post['uid'], "Flow_Type"=> "where/DFL", "Sign_Seqn"=> "order/desc", "limit"=> "0/1"));
		//die($cek."/".$cpt);
    for ($i = 0; $i < $cpt; $i ++) {
  		$_FILES ['filez'] ['name'] = $files['filez']['name'][$i];
      $_FILES ['filez'] ['type'] = $files ['filez'] ['type'] [$i];
      $_FILES ['filez'] ['tmp_name'] = $files ['filez'] ['tmp_name'] [$i];
      $_FILES ['filez'] ['error'] = $files ['filez'] ['error'] [$i];
      $_FILES ['filez'] ['size'] = $files ['filez'] ['size'] [$i];
      if($this->upload->do_upload('filez')){
      	$sign_seqn = $cek+1;
      	$image = $this->upload->data();
      	$original_file_path = $image['full_path'];
		    if($i==0) $new_file_name = $image['raw_name'].'-Signed-'.$sign_seqn.$image['file_ext']; // Tentukan nama file baru
		    else $new_file_name = $image['raw_name'].'-Signed-'.$sign_seqn.'-'.$i.$image['file_ext']; // Tentukan nama file baru
		    $new_file_path = $image['file_path'] . $new_file_name;
		    if($i==0) {
		    	rename($original_file_path, $new_file_path);
		    	$filez = $new_file_name;
		    } else {
		    	rename($original_file_path, $new_file_path);
		    	$ins_sign = array("Doc_Type"=> $post['Doc_Type'], "Flow_Type"=> $post['Flow_Type'], "HTC_Code"=> $post['HTC_Code'], "EC_Data"=> $post['EC_Data'], "PC_Data"=> $post['PC_Data'], "PG_Data"=> $post['PG_Data'], "Sign_Parent"=> ($cek+1), "UID"=> $post['uid'], "Filez"=> $new_file_name, "UE"=> $admin_id, "UU"=> $admin_id);
		    	$ins_sign['Sts_Record'] = "A";
	    		$db_master->insert("Trx_HTC_Defect_Sign_Form_Child", $ins_sign);
	    		//die($db_master->last_query());
		    }
      }
    }
    //die($filez."S");
    $bast="";
    /*if($_FILES ['bast'] ['name']) {
      if($this->upload->do_upload('bast')){
      	$image = $this->upload->data();
      	$original_file_path = $image['full_path'];
		    $new_file_name = $image['raw_name'].'-BAST'.$image['file_ext']; // Tentukan nama file baru
		    $new_file_path = $image['file_path'] . $new_file_name;
		    rename($original_file_path, $new_file_path);
      	$bast = $new_file_name;//$image['file_name'];    	
      }
    }*/
    
    //cek htc code
    if(!$post['Flag_Bast']) $post['Flag_Bast']=0;
    if($cek) {
    	if($filez) {
	    	//$upd_sign = array("UE"=> $admin_id, "UU"=> $admin_id);
	    	$upd_sign = array("Doc_Type"=> $post['Doc_Type'], "Flow_Type"=> $post['Flow_Type'], "HTC_Code"=> $post['HTC_Code'], "EC_Data"=> $post['EC_Data'], "PC_Data"=> $post['PC_Data'], "PG_Data"=> $post['PG_Data'], "Sign_Seqn"=> ($cek+1), "Flag_Bast"=> $post['Flag_Bast'], "UID"=> $post['uid'], "UE"=> $admin_id, "UU"=> $admin_id);
		    if(isset($post['Draft'])) $param['Sts_Record']=$upd_sign['Sts_Record'] = "D";
	    	else {$upd_sign['Sts_Record'] = "A";}
	    	if($filez) $upd_sign['Filez'] = $filez;
	    	if(!$bast) $bast="-";
	    	if($bast) $upd_sign['Bast'] = $bast;
	    	$upd_sign['Flag_Bast'] = $post['Flag_Bast'];
	    	$upd_sign['Sign_Seqn'] = $cek+1;
	    	//$db_master->where("UID", $post['uid']);
		    //$db_master->update("Trx_HTC_Defect_Sign_Form", $upd_sign);
		    $db_master->insert("Trx_HTC_Defect_Sign_Form", $upd_sign);
		    //die($db_master->last_query());
		  } else {
		  	if(isset($post['Submit'])) {
		  		$upd_sign = array("DTU"=> date("Y-m-d H:i:s"), "UU"=> $admin_id);
		  		$upd_sign['Sts_Record'] = "A";
		  		if(!$bast) $bast="-";
	    		if($bast) $upd_sign['Bast'] = $bast;
			  	$db_master->where("UID", $post['uid']);
			  	$db_master->where("Sign_Seqn", $cek);
			    $db_master->update("Trx_HTC_Defect_Sign_Form", $upd_sign);
			  }
		  }
		  //die($db_master->last_query());
    } else {
    	if(!$bast) $bast="-";
	    $ins_sign = array("Doc_Type"=> $post['Doc_Type'], "Flow_Type"=> $post['Flow_Type'], "HTC_Code"=> $post['HTC_Code'], "EC_Data"=> $post['EC_Data'], "PC_Data"=> $post['PC_Data'], "PG_Data"=> $post['PG_Data'], "Sign_Seqn"=> ($cek+1), "Flag_Bast"=> $post['Flag_Bast'], "UID"=> $post['uid'], "Filez"=> $filez, "Bast"=> $bast, "UE"=> $admin_id, "UU"=> $admin_id);
	    //print_mz($ins_sign);
			if(isset($post['Draft'])) $param['Sts_Record']=$ins_sign['Sts_Record'] = "D";
			else {$ins_sign['Sts_Record'] = "A";}
	    $db_master->insert("Trx_HTC_Defect_Sign_Form", $ins_sign);
	  }
	  //die($db_master->last_query());
	  //Update Tabel HTC Defect List
	  if(isset($post['Draft'])) {
		  /*$db_master->where("UID", $param['uid']);
		  $db_master->update("Trx_HTC_Defect_List", array("Sts_Apv"=> $param['Sts_Record']));
		  //die($db_master->last_query());
		  $db_master->where("HTC_Code", $post['HTC_Code']);
		  //$db_master->where("EC_Data", $post['EC_Data']);
		  $db_master->where("PC_Data", $post['PC_Data']);
		  $db_master->update("Trx_HTC_Defect_Item", array("Sts_Apv"=> $param['Sts_Record']));
		  $db_master->update("Trx_HTC_Defect_Item_Photo", array("Sts_Record"=> $param['Sts_Record']));*/
		} else {
			$flag_8=$no_def=0;
			//Cek No Defect
			$q = GetAll("Trx_HTC_Defect_Item", array("PC_Data"=> "where/".$post['PC_Data'], "HTC_Code"=> "where/".$post['HTC_Code']));
			foreach($q->result_array() as $r) {
  			if($r['Loc_Code']=="L0999" || $r['EL_Code']=="E9999" || $r['DF_Code']=="D9999") {
  				if(strtolower($r['Loc_Name'])=="no defect" || strtolower($r['EL_Name'])=="no defect" || strtolower($r['DF_Name'])=="no defect") {
  					$no_def=1;
  					break;
  				}
  			}
  		}
  		
  		if(!$no_def) {
				$logs = GetNFApv($post['PC_Data'],3);
				foreach($logs as $key=> $lg) {
					$flag_8=1;
					if($key==0) {
				  	$this->db->where("Doc_Code", $post['HTC_Code']);
				    $this->db->where("PC_Data", $post['PC_Data']);
				  	$this->db->delete("Trx_HTC_Apv");
				  }
		  		$lg['Doc_Code'] = $post['HTC_Code'];
		  		$q = GetAll("Trx_HTC_Defect_Item", array("PC_Data"=> "where/".$post['PC_Data'], "HTC_Code"=> "where/".$post['HTC_Code']));
		  		foreach($q->result_array() as $r) {
		  			$lg['Item_Code'] = $r['Item_Code'];
		  			$this->db->insert("Trx_HTC_Apv", $lg);
		  		}
		  	}
		  }
	  	
	  	if($flag_8==1) {
		  	$nf_log = GetNFLogApv($post['PC_Data'],3);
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
			    //lastq();
			    $nf_log['Item_Code'] = $r['Item_Code'];
			    $log_sec = GetValue("Log_Seqn","Trx_NF_Log_Apv",array("Log_Seqn"=> "order/desc", "PC_Data"=> "where/".$post['PC_Data'], "Item_Code"=> "where/".$r['Item_Code']));
			    $nf_log['Log_Seqn'] = $log_sec+1;
			    $this->db->insert("Trx_NF_Log_Apv", $nf_log);
			  }
			  $db_master->where("UID", $param['uid']);
			  $db_master->update("Trx_HTC_Defect_List", array("Sts_Apv"=> "A", "UU"=> GetUserID(), "DTU"=> date("Y-m-d H:i:s")));
			} else {
		  	$this->db->where("PC_Data", $post['PC_Data']);
  			$this->db->where("Item_Code", $post['Item_Code']);
  			$this->db->update("Trx_HTC_Defect_Item",array("Sts_Apv"=> "F"));
  			//lastq();
				$this->db->where("Doc_Code", $post['HTC_Code']);
		    $this->db->where("PC_Data", $post['PC_Data']);
		  	$this->db->where("Item_Code", $post['Item_Code']);
		  	$this->db->update("Trx_HTC_Apv", array("Apv_Status"=> "F", "UU"=> GetUserID(), "DTU"=> date("Y-m-d H:i:s")));
		  }
		  //lastq();
			/*$db_master->insert("Trx_NF_Collection_Doc", array("Doc_Type"=> "HTC", "Flow_Type"=> "RSA", "EC_Data"=> $post['EC_Data'], "PC_Data"=> $post['PC_Data'], "PG_Data"=> $post['PG_Data'], "Doc_Code"=> $post['HTC_Code'], "Sts_Record"=> "A"));
			$db_master->where("UID", $param['uid']);
		  $db_master->update("Trx_HTC_Defect_List", array("Flow_Type"=> "RSA", "Sts_Apv"=> "D", "UU"=> GetUserID(), "DTU"=> date("Y-m-d H:i:s")));
		  //die($db_master->last_query());
		  $db_master->where("HTC_Code", $post['HTC_Code']);
		  //$db_master->where("EC_Data", $post['EC_Data']);
		  $db_master->where("PC_Data", $post['PC_Data']);
		  $db_master->update("Trx_HTC_Defect_Item", array("Flow_Type"=> "RSA", "Sts_Apv"=> "D", "UU"=> GetUserID(), "DTU"=> date("Y-m-d H:i:s")));
		  $db_master->update("Trx_HTC_Defect_Item_Photo", array("Flow_Type"=> "RSA", "Sts_Record"=> "D", "UU"=> GetUserID(), "DTU"=> date("Y-m-d H:i:s")));*/
		}
	  
    redirect(site_url($this->file));
  }
  
  function htc_defect_sign_hapus_file()
  {
  	$exp = explode("_",$this->input->post("idz"));
  	$code = $exp[0];
  	$foto = $this->input->post("filex");//GetValue($exp[1],"Trx_HTC_Defect_Sign_Form",array("HTC_Code"=> "where/".$code));
  	$this->db->where("HTC_Code", $code);
  	if($this->db->update("Trx_HTC_Defect_Sign_Form", array($exp[1]=> ""))) {
  		unlink($this->config->item('path_doc_ojan')."/".$foto);
  		return true;
  	} else return false;  	
  }
  
  function htc_defect_sign_pdf($param="")
	{
		permission();
		if(!$param) redirect(site_url($this->file));
		
		$data = GetHeaderFooter();
		$data['main'] = $this->file.'_pdf';
		$db_master = $this->load->database('default', TRUE);
		$data['UID'] = $param;
		$this->db->where("UID", $param);
		$this->db->update($this->table, array("Flag_Form_Preview"=> 1));
  	$q = $db_master->query("Select * from ".$this->table." where ".$this->primary."='".$param."' AND Sts_Record='A'")->result_array()[0];
  	$data['val'] = $q;
    
		$html = $this->load->view($data['main'], $data, true); // render the view into HTML
    //die($html);
    $this->load->library('pdf');
    $pdf = $this->pdf->load();
    $footer = '<table width="100%" style="border-top: 1px solid #000000; font-size: 10px;">
            <tr>
                <td width="33%">'.$q['HTC_Code'].'</td>
                <td width="33%" align="center">Page {PAGENO} of {nb}</td>
                <td width="33%" style="text-align: right;">' . date('d-m-Y') . '</td>
            </tr>
           </table>';

		$pdf->SetHTMLFooter($footer);
    $pdf->WriteHTML($html); // write the HTML into the PDF
    $pdfFilePath = "./uploads/sign/".$data['val']['PC_Data']."-".$data['val']['HTC_Code']."-Defect.pdf";
    //$pdfFilePath = $param."-Defect.pdf";
    $pdf->Output($pdfFilePath, 'F');
    redirect($pdfFilePath);
	}
}
