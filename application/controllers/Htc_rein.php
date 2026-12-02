<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Htc_rein extends CI_Controller {
	
	var $label = "Print Form Re-Inspection - SIAP";
	var $label_upd = "Update Re-Inspection - SIAP";
	var $file = "htc_rein";
	var $table = "Trx_HTC_Defect_List";
	var $primary = "UID";
	var $label_field = "HTC Code,Project,Profit Center,Unit,Create Date";
	var $field_show = "HTC_Code,m-PG_Name,n-Profit_Center_Name,Unit_Type_Code,a-DTE";
	var $label_field_detail = "Item Code,Location,Element,Defect,Work Scope,Create Date";
	var $field_show_detail = "Item_Code,Loc_Name,EL_Name,DF_Name,Work_Scope,DTE";
	var $field_crud = "HTC_Code,EC_Data,PC_Data,PG_Data,Prop_Type,Unit_Type_Code,Doc_Type,Flow_Type,Sts_Record,Flag_Bast";
	var $folder_upload = "./uploads/defect/listz";
	var $folder_upload_doc = "./uploads/sign";
	
	function __construct()
	{
		parent::__construct();
	}
	
	function index()
  {
      $this->formz();
  }
	
	function formz()
	{
		permission();
    $data = GetHeaderFooter();
    $data['main'] = $this->file."_formz";
    $data['filez'] = $this->file;
    $data['functionz'] = "formz";
    $data['labelz'] = $this->label;
    $data['label_field'] = $this->label_field;
    $param = GetPC();
    $this->load->view('template', $data);
	}
  
  function formz_list($param=NULL,$param2=NULL)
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
		$query_no_limit = "SELECT DISTINCT a.*,m.PG_Name,n.Profit_Center_Name FROM ".$this->table." a inner join Trx_HTC_Apv b on b.Doc_Code=a.HTC_Code AND b.PC_Data=a.PC_Data AND b.Flow_Type='RIS' AND b.Apv_Status != 'F' ";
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
	  	$check = "<div class='actx' rel='".$uid."'>";
	  	/*<a class='pr' rel='".$uid."' href='".site_url($this->file.'/'.$this->file.'_pdf/'.$uid)."' target='_blank'><i class='icon icon-eye'></i> Print Form</a>";
	  	//$check .= "<br><a href='".site_url('htc_item/htc_item/'.$uid.'/sign')."'><i class='icon icon-search'></i> Defect Item</a>";
	  	if($r['Flag_Form_Preview']==1) {
		  	if($filez) $check .= "<br><a href='".site_url($this->file.'/'.$this->file.'_detail/'.$uid)."'><i class='icon icon-edit'></i> Edit</a>";
		  	else $check .= "<br><a href='".site_url($this->file.'/'.$this->file.'_detail/'.$uid)."'><i class='icon icon-folder-upload2'></i> Upload</a>";
		  } else $check .= "<br><a href='".site_url($this->file.'/'.$this->file.'_detail/'.$uid)."' class='up".$uid."' style='display:none;'><i class='icon icon-folder-upload2'></i> Upload</a>";*/
		  $check .= "<a href='".site_url($this->file.'/formz_detail/'.$uid)."'><i class='icon icon-edit'></i> Detail</a>";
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
  
  function formz_detail($param=0)
	{
		permission();
    $data = GetHeaderFooter();
    $data['main'] = $this->file."_formz_detail";
    $data['filez'] = $this->file;
    $data['functionz'] = "formz_detail";
    $data['labelz'] = $this->label;
    $data['label_field'] = $this->label_field_detail;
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
	  }
    $this->load->view('template', $data);
	}
	
	function formz_detail_list($param=NULL,$pc=NULL,$UID_list=NULL,$finish=NULL)
  {
  	$admin_id=permission();
  	$db_master = $this->load->database('default', TRUE);
  	ini_set('memory_limit', -1);
  	$where="a.Sts_Record='A'";
  	$kolom = explode(",",$this->field_show_detail);
  	if(isset($_POST['order'][0]['column'])) $ord = $kolom[$_POST['order'][0]['column']]." ".$_POST['order'][0]['dir'];
  	else $ord = " a.PC_Data asc, a.Item_Code asc ";
		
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
		
		$new_where = "a.Sts_Record='A' AND b.Apv_User='".$admin_id."' ";
		$ec = GetECFromPC($pc);
		if($param) $new_where = "a.Sts_Record='A' AND a.HTC_Code='".$param."' AND a.EC_Data='".$ec."' AND a.PC_Data='".$pc."' AND b.Apv_User='".$admin_id."' ";
		$query_no_limit = "SELECT a.*,c.Work_Scope FROM Trx_HTC_Defect_Item a INNER JOIN Trx_HTC_Apv b on b.Item_Code=a.Item_Code AND b.PC_Data=a.PC_Data INNER JOIN Trx_HTC_Defect_Item_Con c on c.Item_Code=a.Item_Code AND c.PC_Data=a.PC_Data WHERE ".$new_where." AND ".$where." AND b.Flow_Type='RIS' AND b.Apv_Status != 'F' ORDER BY ".$ord;
		$query = "SELECT a.*,c.Work_Scope FROM Trx_HTC_Defect_Item a INNER JOIN Trx_HTC_Apv b on b.Item_Code=a.Item_Code AND b.PC_Data=a.PC_Data INNER JOIN Trx_HTC_Defect_Item_Con c on c.Item_Code=a.Item_Code AND c.PC_Data=a.PC_Data WHERE ".$new_where." AND ".$where." AND b.Flow_Type='RIS' ORDER BY ".$ord." OFFSET ".$_POST['start']." ROWS FETCH NEXT ".$_POST['length']." ROWS ONLY";
		//die($query);
		$list = $db_master->query($query);
		$data = array();
	  $no = $_POST['start'];
	  $exp = explode(",",$this->field_show_detail);
	  $opt_loc=GetOptLocationName();
	  $opt_el=GetOptElement();
	  $opt_df=GetOptDefect();
	  $opt_ws=GetOptWorkScope();
	  foreach ($list->result_array() as $key=> $r) {
	  	$no++;
	  	$UID = $r[$this->primary];
	  	$check = "<div class='actx'><a href='".site_url($this->file.'/formz_detail_view/'.$UID_list.'/'.$UID.'/'.$finish)."'><i class='icon icon-pencil'></i> Detail</a></div>";
	  	$data[$key][] = $no;
		  foreach($exp as $e) {
		  	if($e=="Loc_Code") $r[$e] = $opt_loc[$r[$e]] ? $opt_loc[$r[$e]] : $r[$e];
		  	else if($e=="EL_Code") $r[$e] = $opt_el[$r[$e]]=="Other" ? $r['EL_Name'] : $opt_el[$r[$e]];
		  	else if($e=="DF_Code") $r[$e] = $opt_df[$r[$e]]=="Other" ? $r['DF_Name'] : $opt_df[$r[$e]];
		  	else if($e=="DTE") $r[$e] = FormatTanggalIntiland($r[$e]);
		  	else if($e=="Work_Scope") $r[$e] = $opt_ws[$r[$e]];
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
  
  function formz_detail_view($param="",$id=0)
	{
		permission();
		$db_master = $this->load->database('default', TRUE);
    $data = GetHeaderFooter();
    $data['main'] = $this->file.'_formz_detail_view';
    $data['filez'] = "formz";
    $data['functionz'] = $this->file;
    $data['labelz'] = $this->label;
    $data['folder_upload'] = $this->config->item('path_ojan');
    $data['id'] = $id;
    $data['param'] = $param;
    if($id) {
    	$q = $db_master->query("Select * from Trx_HTC_Defect_Item where ".$this->primary."='".$id."'")->result_array()[0];
    	$data['val'] = $q;
    }
    $this->load->view('template', $data);
	}
  
  function formz_pdf($param="")
	{
		$admin_id = permission();
		if(!$param) redirect(site_url($this->file));
		
		$data = GetHeaderFooter();
		$data['main'] = $this->file.'_formz_detail_pdf';
		$db_master = $this->load->database('default', TRUE);
		$data['UID'] = $param;
		$this->db->where("UID", $param);
		$this->db->update($this->table, array("Flag_Reins_Print"=> 1));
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
    //$cek = GetValue("Sign_Seqn","Trx_HTC_Defect_Sign_Form",array("UID"=> "where/".$data['UID'], "Sign_Seqn"=> "order/desc", "limit"=> "0/1"));
    $cek = GetAll("Trx_HTC_Defect_Sign_Form",array("UID"=> "where/".$data['UID'], "Flow_Type"=> "where/RIS"))->num_rows();
    if($cek < 9) $new_urut = "0".($cek+1);
	  else $new_urut = ($cek+1);
    //$pdfFilePath = "./uploads/sign/".$data['val']['PC_Data']."-".$data['val']['HTC_Code']."-Defect.pdf";
    $new_file_name = "R".$new_urut;
    $pdfFilePath = "./uploads/sign/".$new_file_name."-".$data['val']['HTC_Code']."-Defect.pdf";
    $filez = $new_file_name."-".$data['val']['HTC_Code']."-Defect.pdf";
    $cek = GetValue("Sign_Seqn","Trx_HTC_Defect_Sign_Form",array("UID"=> "where/".$data['UID'], "Sign_Seqn"=> "order/desc", "limit"=> "0/1"));
    $ins_sign = array("Doc_Type"=> "HTC", "Flow_Type"=> "RIS", "HTC_Code"=> $q['HTC_Code'], "EC_Data"=> $q['EC_Data'], "PC_Data"=> $q['PC_Data'], "PG_Data"=> $q['PG_Data'], "Sign_Seqn"=> ($cek+1), "Flag_Bast"=> 1, "UID"=> $q['UID'], "Filez"=> $filez, "Bast"=> "-", "Sts_Record"=> "A", "UE"=> $admin_id, "UU"=> $admin_id);
    //print_mz($ins_sign);
	  $db_master->insert("Trx_HTC_Defect_Sign_Form", $ins_sign);
		//die($db_master->last_query());
    //$pdfFilePath = $param."-Defect.pdf";
    $pdf->Output($pdfFilePath, 'F');
    redirect($pdfFilePath);
	}
	
	function updz()
	{
		permission();
    $data = GetHeaderFooter();
    $data['main'] = $this->file."_updz";
    $data['filez'] = $this->file;
    $data['functionz'] = "updz";
    $data['labelz'] = $this->label_upd;
    $data['label_field'] = $this->label_field;
    $param = GetPC();
    $this->load->view('template', $data);
	}
  
  function updz_list($param=NULL,$param2=NULL)
  {
  	$admin_id=permission();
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
  	$new_where = " a.PC_Data in ('".join("','",$pc)."') AND b.Apv_User='".$admin_id."' ";
		$query_no_limit = "SELECT DISTINCT a.*,m.PG_Name,n.Profit_Center_Name FROM ".$this->table." a inner join Trx_HTC_Apv b on b.Doc_Code=a.HTC_Code AND b.PC_Data=a.PC_Data AND b.Flow_Type='RIS' AND b.Apv_Status != 'F' AND a.Flag_Reins_Print=1 ";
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
	  	$check = "<div class='actx' rel='".$uid."'>";
	  	/*<a class='pr' rel='".$uid."' href='".site_url($this->file.'/'.$this->file.'_pdf/'.$uid)."' target='_blank'><i class='icon icon-eye'></i> Print Form</a>";
	  	//$check .= "<br><a href='".site_url('htc_item/htc_item/'.$uid.'/sign')."'><i class='icon icon-search'></i> Defect Item</a>";
	  	if($r['Flag_Form_Preview']==1) {
		  	if($filez) $check .= "<br><a href='".site_url($this->file.'/'.$this->file.'_detail/'.$uid)."'><i class='icon icon-edit'></i> Edit</a>";
		  	else $check .= "<br><a href='".site_url($this->file.'/'.$this->file.'_detail/'.$uid)."'><i class='icon icon-folder-upload2'></i> Upload</a>";
		  } else $check .= "<br><a href='".site_url($this->file.'/'.$this->file.'_detail/'.$uid)."' class='up".$uid."' style='display:none;'><i class='icon icon-folder-upload2'></i> Upload</a>";*/
		  $check .= "<a href='".site_url($this->file.'/updz_detail/'.$uid)."'><i class='icon icon-edit'></i> Detail</a>";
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
  
  function updz_detail($param=0)
	{
		$admin_id = permission();
		$db_master = $this->load->database('default', TRUE);
    $data = GetHeaderFooter();
    $data['main'] = $this->file."_updz_detail";
    $data['filez'] = $this->file;
    $data['functionz'] = "updz_detail";
    $data['labelz'] = $this->label_upd;
    $data['label_field'] = $this->label_field_detail;
    if($param) {
    	$q = GetAll("Trx_HTC_Defect_List",array("UID"=> "where/".$param));
	    $data['param'] = $param;
	    foreach($q->result_array() as $r) {
		    $data['htc'] = $r['HTC_Code'];
		    $data['pc'] = $r['PC_Data'];
		    $data['pt'] = $r['Prop_Type'];
		    $data['ut'] = $r['Unit_Type_Code'];
		  }
		  $q = $db_master->query("SELECT a.* FROM Trx_HTC_Defect_Item a INNER JOIN Trx_HTC_Apv b on b.Item_Code=a.Item_Code AND b.PC_Data=a.PC_Data WHERE a.HTC_Code='".$data['htc']."' AND a.PC_Data='".$data['pc']."' AND a.Sts_Record='A' AND b.Flow_Type='RIS' AND b.Apv_Status != 'F' AND b.Apv_User='".$admin_id."' ");
		  //die($db_master->last_query());
		  if($q->num_rows() > 0) {
	    	$data['val'] = $q->result_array()[0];
	    	$data['val_list'] = $q;
	    	$data['val']['Rein_Date'] = GetValue("Rein_Date","Trx_HTC_Defect_Item_Con",array("HTC_Code"=> "where/".$data['htc'], "Rein_Date"=> "order/desc", "limit"=> "0/1"));
	    	
	    	$q = $db_master->query("Select * from Trx_HTC_Defect_Item_Con where PC_Data='".$data['pc']."' AND Item_Code='".$data['val']['Item_Code']."'")->result_array()[0];
	    	$data['val3'] = $q;
	    } else redirect(site_url('htc_rein/updz'));
    	
    	//print_mz($data['val']);
    }
    $this->load->view('template', $data);
	}
	
	function updz_detail_view($param="",$id=0)
	{
		permission();
		$db_master = $this->load->database('default', TRUE);
    $data = GetHeaderFooter();
    $data['main'] = $this->file.'_updz_detail_view';
    $data['filez'] = "formz";
    $data['functionz'] = $this->file;
    $data['labelz'] = $this->label_upd;
    $data['folder_upload'] = $this->config->item('path_ojan');
    $data['id'] = $id;
    $data['param'] = $param;
    if($id) {
    	$q = $db_master->query("Select * from Trx_HTC_Defect_Item where ".$this->primary."='".$id."'")->result_array()[0];
    	$data['val'] = $q;
    }
    $this->load->view('template', $data);
	}
  
  function updz_add_photo()
  {
  	//ini_set('memory_limit', -1);
    $admin_id=permission();
  	$db_master = $this->load->database('default', TRUE);
  	$post = $param = $this->input->post();
    //print_mz($post);
    // upload file
		$config['upload_path'] 		= $this->config->item('path_ojan');
		$config['allowed_types']  = 'jpg|png|jpeg';
		$config['max_size']       = 50000;
		$config['encrypt_name'] 	= FALSE;
		$config['file_name'] = $post['PC_Data'].$post['HTC_Code'];
		$this->load->library('upload', $config);
		//end
    //Cek User apakah dia atau bukan
  	$last_item_code = GetValue("Item_FU_Code","Trx_HTC_Defect_Item_Con_FU",array("Item_Code"=> "where/".$post['Item_Code'], "PC_Data"=> "where/".$post['PC_Data'], "limit"=> "0/1", "DTE"=> "order/desc"));
    $UE = GetValue("UE","Trx_HTC_Defect_Item_Con_FU",array("Flow_Type"=> "where/RIS", "Item_Code"=> "where/".$post['Item_Code'], "PC_Data"=> "where/".$post['PC_Data'], "limit"=> "0/1", "DTE"=> "order/desc"));
    if($UE && $UE==$admin_id) {
  		$flag_photo=1;
  		$new_item_code=$last_item_code;
  		//$this->session->set_flashdata("message", "success-Update Photo Success");
  	} else {
	    if($last_item_code) $last_item_code = substr($last_item_code,-3);
	    $new_item_code = $post['Item_Code']."-FU-".str_pad(intval($last_item_code)+1, 3, "0", STR_PAD_LEFT);
	    $ins['Doc_Type'] = "HTC";
			$ins['Flow_Type'] = "RIS";
			$ins['HTC_Code'] = $post['HTC_Code'];
			$ins['EC_Data'] = GetECFromPC($post['PC_Data']);
      $ins['PG_Data'] = GetPGFromPC($post['PC_Data']);
      $ins['PC_Data'] = $post['PC_Data'];
      $ins['Item_Code'] = $post['Item_Code'];
      $ins['Item_FU_Code'] = $new_item_code;
      $post['Ven_Code'] = GetValue("Ven_Code","Trx_HTC_Defect_Item_Con",array("Item_Code"=> "where/".$post['Item_Code'], "PC_Data"=> "where/".$post['PC_Data'], "limit"=> "0/1", "DTE"=> "order/desc"));
      $ins['Ven_Code'] = $post['Ven_Code'];
      $ins['Ven_PIC_Email'] = GetValue("Ven_PIC_Email","Trx_HTC_Defect_Item_Con_PIC",array("Ven_Code"=> "where/".$post['Ven_Code']));//$post['Ven_PIC_Email'];
      $ins['Description'] = "-";
      $ins['Sts_Record'] = "A";
      $ins['Sts_Apv'] = "A";
      $ins['UU'] = $ins['UE'] = $admin_id;
			$ins['DTE'] = $ins['DTU'] = date("Y-m-d H:i:s");
			//print_mz($ins);
			if($db_master->insert("Trx_HTC_Defect_Item_Con_FU", $ins)){
				$flag_photo=1;
				//$this->session->set_flashdata("message", "success-Add Photo Success");
			} else {
				$flag_photo=0;
				//$this->session->set_flashdata("message", "danger-Add Photo Failed");
			}
	  }
	  //die($flag_photo."S");
	  if($flag_photo) {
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
        	$ins_photo = array("Item_FU_Photo_Code"=> $new_item_code.$milliseconds, "Item_FU_Code"=> $new_item_code, "UE"=> $admin_id, "UU"=> $admin_id);
        	$ins_photo['Doc_Type'] = "HTC";
        	$ins_photo['Flow_Type'] = "RIS";
        	$ins_photo['HTC_Code'] = $post['HTC_Code'];
        	$ins_photo['EC_Data'] = GetECFromPC($post['PC_Data']);
		      $ins_photo['PG_Data'] = GetPGFromPC($post['PC_Data']);
		      $ins_photo['PC_Data'] = $post['PC_Data'];
        	$ins_photo['Item_Code'] = $post['Item_Code'];
        	$ins_photo['Attach_Con_Seqn'] = ++$con_seqn;
        	$ins_photo['Attach_Desc'] = "RIS";
        	$ins_photo['Photo'] = $image['file_name'];
        	$ins_photo['File_Path'] = $this->config->item('file_path_ojan').$image['raw_name'];
        	$ins_photo['Attach_File_Name'] = $image['raw_name'];
        	$ins_photo['File_Ext'] = $image['file_ext'];
        	//print_mz($ins_photo);
       		if($db_master->insert("Trx_HTC_Defect_Item_Con_FU_Photo", $ins_photo)) {
       			//die($db_master->last_query());
       			$this->session->set_flashdata("message", "success-Add Photo Success");
       		} else {
       			//die($db_master->last_query());
       			$this->session->set_flashdata("message", "danger-Add Photo Failed");
       			break;
       		}
        }// else print_mz($this->upload->display_errors());
	    }
	  } else $this->session->set_flashdata("message", "danger-Add Photo Failed");
	  
	  redirect(site_url($this->file.'/updz_detail/'.$post['param']));
  }
  
  function updz_add_comment()
  {
  	$admin_id=permission();
  	$db_master = $this->load->database('default', TRUE);
  	$post = $param = $this->input->post();
  	//Cek User apakah dia atau bukan
  	$last_item_code = GetValue("Item_FU_Code","Trx_HTC_Defect_Item_Con_FU",array("Item_Code"=> "where/".$post['Item_Code'], "PC_Data"=> "where/".$post['PC_Data'], "limit"=> "0/1", "DTE"=> "order/desc"));
    $UE = GetValue("UE","Trx_HTC_Defect_Item_Con_FU",array("Flow_Type"=> "where/RIS", "Item_Code"=> "where/".$post['Item_Code'], "PC_Data"=> "where/".$post['PC_Data'], "limit"=> "0/1", "DTE"=> "order/desc"));
    if($UE && $UE==$admin_id) {
  		$db_master->where("Item_FU_Code", $last_item_code);
  		$db_master->update("Trx_HTC_Defect_Item_Con_FU", array("Description"=> $post['Description'], "DTU"=> date("Y-m-d H:i:s"), "UU"=> $admin_id));
  		$this->session->set_flashdata("message", "success-Update Comment Success");
  	} else {
	    if($last_item_code) $last_item_code = substr($last_item_code,-3);
	    $new_item_code = $post['Item_Code']."-FU-".str_pad(intval($last_item_code)+1, 3, "0", STR_PAD_LEFT);
	    $ins['Doc_Type'] = "HTC";
			$ins['Flow_Type'] = "RIS";
			$ins['HTC_Code'] = $post['HTC_Code'];
			$ins['EC_Data'] = GetECFromPC($post['PC_Data']);
      $ins['PG_Data'] = GetPGFromPC($post['PC_Data']);
      $ins['PC_Data'] = $post['PC_Data'];
      $ins['Item_Code'] = $post['Item_Code'];
      $ins['Item_FU_Code'] = $new_item_code;
      $post['Ven_Code'] = GetValue("Ven_Code","Trx_HTC_Defect_Item_Con",array("Item_Code"=> "where/".$post['Item_Code'], "PC_Data"=> "where/".$post['PC_Data'], "limit"=> "0/1", "DTE"=> "order/desc"));
      $ins['Ven_Code'] = $post['Ven_Code'];
      $ins['Ven_PIC_Email'] = GetValue("Ven_PIC_Email","Trx_HTC_Defect_Item_Con_PIC",array("Ven_Code"=> "where/".$post['Ven_Code']));//$post['Ven_PIC_Email'];
      $ins['Description'] = $post['Description'];
      $ins['Sts_Record'] = "A";
      $ins['Sts_Apv'] = "A";
      $ins['UU'] = $ins['UE'] = $admin_id;
			$ins['DTE'] = $ins['DTU'] = date("Y-m-d H:i:s");
			//print_mz($ins);
			if($db_master->insert("Trx_HTC_Defect_Item_Con_FU", $ins)){
				$this->session->set_flashdata("message", "success-Add Comment Success");
			} else {
				//die($db_master->last_query());
				$this->session->set_flashdata("message", "danger-Add Comment Failed");
			}
	  }
	  //echo $new_item_code."<br>";
    //print_mz($post);	  
	  redirect(site_url($this->file.'/updz_detail/'.$post['param']));
  }
  
  function updz_set()
  {
  	$admin_id=permission();
  	$db_master = $this->load->database('default', TRUE);
  	$post = $param = $this->input->post();
  	
  	foreach($post['chk_apv'] as $item_code=> $apv) {
  		//Cek Comment Reject
  		if($apv==2) {
  			//$ue = GetValue("UE","Trx_HTC_Defect_Item_Con_FU",array("Item_Code"=> "where/".$vl['Item_Code'], "PC_Data"=> "where/".$vl['PC_Data'], "limit"=> "0/1", "DTE"=> "order/desc"));
				//if($ue==$user) {
				$des = GetValue("Description","Trx_HTC_Defect_Item_Con_FU",array("Item_Code"=> "where/".$item_code, "PC_Data"=> "where/".$post['PC_Data'], "limit"=> "0/1", "DTE"=> "order/desc"));
				if($des && $des != "-") $com_reject=1;
				else $com_reject="";
				//}
  		}
  		//die($com_reject."/".$apv);
  		if($com_reject || $apv != 2) {
  			//Klo Ga Add Comment / Add Photo, maka submit history saja
			  $last_item_code = GetValue("Item_FU_Code","Trx_HTC_Defect_Item_Con_FU",array("Item_Code"=> "where/".$item_code, "PC_Data"=> "where/".$post['PC_Data'], "limit"=> "0/1", "DTE"=> "order/desc"));
		    $UE = GetValue("UE","Trx_HTC_Defect_Item_Con_FU",array("Item_Code"=> "where/".$item_code, "PC_Data"=> "where/".$post['PC_Data'], "limit"=> "0/1", "DTE"=> "order/desc"));
		  	if($UE != $admin_id) {
		  		if($last_item_code) $last_item_code = substr($last_item_code,-3);
			    $new_item_code = $item_code."-FU-".str_pad(intval($last_item_code)+1, 3, "0", STR_PAD_LEFT);
			    $ins['Doc_Type'] = "HTC";
					$ins['Flow_Type'] = "RIS";
					$ins['HTC_Code'] = $post['HTC_Code'];
					$ins['EC_Data'] = GetECFromPC($post['PC_Data']);
		      $ins['PG_Data'] = GetPGFromPC($post['PC_Data']);
		      $ins['PC_Data'] = $post['PC_Data'];
		      $ins['Item_Code'] = $item_code;
		      $ins['Item_FU_Code'] = $new_item_code;
		      $post['Ven_Code'] = GetValue("Ven_Code","Trx_HTC_Defect_Item_Con",array("Item_Code"=> "where/".$item_code, "PC_Data"=> "where/".$post['PC_Data'], "limit"=> "0/1", "DTE"=> "order/desc"));
		      $ins['Ven_Code'] = $post['Ven_Code'];
		      $ins['Ven_PIC_Email'] = GetValue("Ven_PIC_Email","Trx_HTC_Defect_Item_Con_PIC",array("Ven_Code"=> "where/".$post['Ven_Code']));//$post['Ven_PIC_Email'];
		      $ins['Description'] = "-";
		      $ins['Sts_Record'] = "A";
		      $ins['Sts_Apv'] = "A";
		      $ins['UU'] = $ins['UE'] = $admin_id;
					$ins['DTE'] = $ins['DTU'] = date("Y-m-d H:i:s");
					//print_mz($ins);
					$db_master->insert("Trx_HTC_Defect_Item_Con_FU", $ins);
			  }
			  //die("OK");
	  		if($apv != 2) {
	  			$sts_apv = $apv==1 ? "F" : "P";
	  			$this->db->where("PC_Data", $post['PC_Data']);
	  			$this->db->where("Item_Code", $item_code);
	  			$this->db->update("Trx_HTC_Defect_Item",array("Sts_Apv"=> $sts_apv));
	  			
	  			$rein_date = date("Y-m-d", strtotime($post['Rein_Date']));
	  			$this->db->where("PC_Data", $post['PC_Data']);
	  			$this->db->where("Item_Code", $item_code);
	  			$this->db->update("Trx_HTC_Defect_Item_Con",array("Rein_Date"=> $rein_date));
	  			
	  			if($apv==1) {
	  				$this->db->where("Doc_Code", $post['HTC_Code']);
				    $this->db->where("PC_Data", $post['PC_Data']);
				  	$this->db->where("Item_Code", $item_code);
				  	$this->db->update("Trx_HTC_Apv", array("Apv_Status"=> "F", "UU"=> GetUserID(), "DTU"=> date("Y-m-d H:i:s")));
	  			} else if($apv==3) {
	  				$this->db->where("Doc_Code", $post['HTC_Code']);
				    $this->db->where("PC_Data", $post['PC_Data']);
				  	$this->db->where("Item_Code", $item_code);
				  	$this->db->update("Trx_HTC_Apv", array("Apv_Status"=> "P"));
	  			}
	  			
	  			/*if($apv==3) {
		  			$post['Item_Code'] = $item_code;
				  	$logs = GetNFApv($post['PC_Data'], 9);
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
				  	
				  	$nf_log = GetNFLogApv($post['PC_Data'],9);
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
	  			}*/
	  		} else {
	  			$this->db->where("PC_Data", $post['PC_Data']);
	  			$this->db->where("Item_Code", $item_code);
	  			$this->db->update("Trx_HTC_Defect_Item",array("Sts_Apv"=> "A"));
	  			
	  			$this->db->where("PC_Data", $post['PC_Data']);
	  			$this->db->where("Item_Code", $item_code);
	  			$this->db->update("Trx_HTC_Defect_Item_Con",array("Rein_Date"=> "NULL"));
	  			
	  			$this->db->where("PC_Data", $post['PC_Data']);
	  			$this->db->where("Item_Code", $item_code);
	  			$this->db->where("Flow_Type", "RIS");
	  			$this->db->update("Trx_HTC_Defect_Item_Con_FU",array("Sts_Apv"=> "R"));
	  			//lastq();
	  			//Reject balik ke Seqn 4
	  			$seqn_to = 4;
	  			$post['Item_Code'] = $item_code;
			  	$logs = GetNFApv($post['PC_Data'], $seqn_to);
			    $this->db->where("Doc_Code", $post['HTC_Code']);
			    $this->db->where("PC_Data", $post['PC_Data']);
			  	$this->db->where("Item_Code", $post['Item_Code']);
			  	$this->db->delete("Trx_HTC_Apv");
			  	foreach($logs as $lg) {
			  		$lg['Doc_Code'] = $post['HTC_Code'];
			  		$lg['Item_Code'] = $post['Item_Code'];
			  		if($seqn_to==4) {
			  			$q = GetAll("Trx_HTC_Defect_Item_Con", array("PC_Data"=> "where/".$post['PC_Data'], "Item_Code"=> "where/".$post['Item_Code']));
			  			foreach($q->result_array() as $r) {
				  			$lg['Apv_Ven_Code'] = $r['Ven_Code'];
				  			$PIC_Email = GetValue("Ven_PIC_Email","Trx_HTC_Defect_Item_Con_PIC",array("Ven_Code"=> "where/".$r['Ven_Code']));//$post['Ven_PIC_Email'];
				  			$exp = explode("@",$PIC_Email);
				  			$lg['Apv_User'] = $exp[0];
				  		}
			  		}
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
			    //lastq();
			    $nf_log['Item_Code'] = $post['Item_Code'];
			    $log_sec = GetValue("Log_Seqn","Trx_NF_Log_Apv",array("Log_Seqn"=> "order/desc", "PC_Data"=> "where/".$post['PC_Data'], "Item_Code"=> "where/".$post['Item_Code']));
			    $nf_log['Log_Seqn'] = $log_sec+1;
			    $this->db->where("PC_Data", $post['PC_Data']);
			    $this->db->where("Item_Code", $post['Item_Code']);
			    $this->db->where("Log_Seqn", $log_sec);
			    $this->db->update("Trx_NF_Log_Apv", array("Apv_Action"=> "R"));
			    $this->db->insert("Trx_NF_Log_Apv", $nf_log);
	  		}
	  	}
  	}
  	
  	//Dokumen
	  $config['upload_path'] 		= $this->config->item('path_doc_ojan');
		$config['allowed_types']  = 'pdf|doc|docx';
		$config['max_size']       = 50000;
		$config['encrypt_name'] 	= FALSE;
		$config['file_name'] = $post['PC_Data']."_".$post['HTC_Code'];
		$this->load->library('upload', $config);
    if($_FILES ['filez'] ['name']) {
      if($this->upload->do_upload('filez')){
      	$image = $this->upload->data();
      	//$cek = GetValue("Sign_Seqn","Trx_HTC_Defect_Sign_Form",array("UID"=> "where/".$post['uid'], "Sign_Seqn"=> "order/desc", "limit"=> "0/1"));
      	$cek = GetAll("Trx_HTC_Defect_Sign_Form",array("UID"=> "where/".$post['UID'], "Flow_Type"=> "where/RIS"))->num_rows();
			  $original_file_path = $image['full_path'];
			  if($cek < 9) $new_urut = "0".($cek+1);
			  else $new_urut = ($cek+1);
		    $new_file_name = "R".$new_urut."-".$post['HTC_Code'].$image['file_ext']; // Tentukan nama file baru
		    $new_file_path = $image['file_path'] . $new_file_name;
		    rename($original_file_path, $new_file_path);
      	$filez = $new_file_name;//$image['file_name'];
      	
      	$post['EC_Data'] = GetECFromPC($post['PC_Data']);
		    $post['PG_Data'] = GetPGFromPC($post['PC_Data']);
		    $ins_sign = array("Doc_Type"=> "HTC", "Flow_Type"=> "RIS", "Bast"=> 2, "HTC_Code"=> $post['HTC_Code'], "EC_Data"=> $post['EC_Data'], "PC_Data"=> $post['PC_Data'], "PG_Data"=> $post['PG_Data'], "Sign_Seqn"=> ($cek+1), "Flag_Bast"=> 1, "UID"=> $post['uid'], "Filez"=> $filez, "Sts_Record"=> "A", "UE"=> $admin_id, "UU"=> $admin_id);
			  //print_mz($ins_sign);
				$db_master->insert("Trx_HTC_Defect_Sign_Form", $ins_sign);
      }
    }
    //die("SIP");
    $this->session->set_flashdata("message", "success-Save ReInspection Success");
	  
	  //redirect(site_url($this->file.'/updz_detail/'.$post['uid']));
	  redirect(site_url($this->file."/updz"));
  }
  
  function updz_hapus_photo()
  {
  	$code = $this->input->post("idz");
  	$foto = GetValue("Photo","Trx_HTC_Defect_Item_Con_FU_Photo",array("Item_FU_Photo_Code"=> "where/".$code));
  	$this->db->where("Item_FU_Photo_Code", $code);
  	if($this->db->delete("Trx_HTC_Defect_Item_Con_FU_Photo")) {
  		unlink($this->config->item('path_ojan')."/".$foto);
  		return true;
  	} else return false;  	
  }
  
  function updz_list_photo($pc_data,$item_fu_code) {
  	$folder_upload = PathOjan;//$this->config->item('path_ojan');
  	$q = GetAll("Trx_HTC_Defect_Item_Con_FU_Photo", array("Item_FU_Code"=> "where/".$item_fu_code, "PC_Data"=> "where/".$pc_data));
		foreach($q->result_array() as $r) {
			$img = "<img src='".PathOjan().$r['Photo']."' style='padding:0px 5px 5px 0px;height: 100px;'>";
			// : "<img src='https://fauzanrabbani.com:8444/".$r['File_Path'].$r['Photo']."' style='padding:0px 5px 5px 0px;height: 100px;'>";
			echo "<div id='".$r['Item_FU_Photo_Code']."' style='color:red;font-size:12px;padding:5px 5px 0px 5px;float:left;text-align:center;border:2px solid #ccc;margin:0px 5px 5px 0px;'>
			".$img."
			<div class='delx' rel='".$r['Item_FU_Photo_Code']."'><i class='icon icon-times-circle-o'></i> Delete</div>
			</div>";
		}
		echo "<script>$('.delx').click(function(){
		var rel = $(this).attr('rel');
		if(confirm('Anda yakin hapus foto ini?')) {
			var rel=$(this).attr('rel');
			var idx =$(this).attr('alt');
			$('.liter_del'+idx).html('<img src=".base_url()."uploads/loading_batang.gif>');
			$('.jum_del'+idx).html('<img src=".base_url()."uploads/loading_batang.gif>');
			var id_raw_file=$('.file_raw_id').val();
			var tgl_s=$('.s_tgl').val();
			var tgl_e=$('.e_tgl').val();
			$.post('".site_url('htc_rein/updz_hapus_photo/')."', {idz : rel},  function(response) {
				$('#'+rel).hide();
			});
		}
		});
		</script>";
  }
  
  function updz_detail_set_status() {
  	$item_code = $this->input->post("idz");
  	$value = $this->input->post("akt");
  	$this->session->set_userdata($item_code, $value);
  }
}
