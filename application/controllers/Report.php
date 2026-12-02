<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Report extends CI_Controller {
	
	var $table = "Trx_HTC_Defect_Item";
	var $label_field = "HTC Code,Item Code,Project,Profit Center,Unit,Location,Element,Defect,Status,Create Date,Last Approval Date,Last Action Approval,Current Approval,Contractor Name";
	var $field_show = "a-HTC_Code,a-Item_Code,m-PG_Name,n-Profit_Center_Name,c-Unit_Type_Code,Loc_Name,EL_Name,DF_Name,b-Apv_Status,a-DTE,b-Apv_Date,a-Flow_Type,b-Apv_Title,b-Apv_Ven_Code";
	var $label_field_nf_apv = "EC,PG,PC,Doc Type,Flow Type, Apv Seqn, Apv Order, Apv Version, Apv Title, Apv User";
	var $field_show_nf_apv = "EC,PG,PC,Doc_Type,Flow_Type,Apv_Seqn,Apv_Order,Apv_Version,Apv_Title,Apv_User";
	var $label_field_nf_apv_report = "EC,PG,PC,Doc Type,Flow Type, Apv Seqn, Apv Order, Apv Version, Apv Title, Apv User,Apv Cancel Doc,Apv Close Doc,Apv Open Doc,Apv Doc Review,Apv ByPass,Apv Valid Until,Apv Ven Code,H Sts Apv,H Sts Record,D Sts Record,Sts Record,UE,DTE,UU,DTU";
	var $field_show_nf_apv_report = "EC,PG,PC,Doc_Type,Flow_Type,Apv_Seqn,Apv_Order,Apv_Version,Apv_Title,Apv_User,Apv_Cancel_Doc,Apv_Close_Doc,Apv_Open_Doc,Apv_Doc_Review,Apv_ByPass,Apv_Valid_Until,Apv_Ven_Code,H_Sts_Apv,H_Sts_Record,D_Sts_Record,Sts_Record,UE,DTE,UU,DTU";
	
	function index()
  {
      $this->main();
  }
  
	function defect_progress()
	{
		permission();
    $data = GetHeaderFooter();
    $data['main'] = "report_item_progress";
    $data['filez'] = "report";
    $data['functionz'] = "defect_progress";
    $data['labelz'] = "Defect Item Progress Report";
    $data['label_field'] = $this->label_field;
    $this->load->view('template', $data);
	}
	
	function defect_progress_list($param=NULL,$param2=NULL)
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
			if($exp[0]) $where .= " AND a.PG_Data='".$exp[0]."'";
			if($exp[0]) {
				if($exp[1]) $where .= " AND a.PC_Data='".$exp[1]."'";
				if($exp[2]) $where .= " AND c.Unit_Type_Code='".$exp[2]."'";
				if($exp[3]) {
					if($exp[3]=="D") $where .= " AND b.Apv_Status='A' AND (b.Apv_Title='TOR' OR b.Apv_Title='ADM-1' OR b.Apv_Title='ADM-2')";
					else $where .= " AND b.Apv_Status='".$exp[3]."'";
				}
				if($exp[4] && $exp[5]) {
					$exp[4] = date("Y-m-d", strtotime($exp[4]));
					$exp[5] = date("Y-m-d", strtotime($exp[5]));
					$where .= " AND CONVERT(VARCHAR(10),a.DTE,120) >= '".$exp[4]."' AND CONVERT(VARCHAR(10),a.DTE,120) <= '".$exp[5]."'";
				} else if($exp[4]) {
					$exp[4] = date("Y-m-d", strtotime($exp[4]));
					$where .= " AND CONVERT(VARCHAR(10),a.DTE,120) = '".$exp[4]."'";
				} else if($exp[5]) {
					$exp[5] = date("Y-m-d", strtotime($exp[5]));
					$where .= " AND CONVERT(VARCHAR(10),a.DTE,120) = '".$exp[5]."'";
				}
			} else $where .= " AND a.PG_Data=''";
		}
		//$pc = GetPC();
  	//$new_where = " a.PC_Data in ('".join("','",$pc)."') AND b.Item_Code is NULL ";
  	$new_where = "";//" a.PC_Data in ('".join("','",$pc)."') AND a.Sts_Apv='D' ";
		$query_no_limit = "SELECT DISTINCT a.*,c.Unit_Type_Code,b.Apv_Status,b.Apv_Date,b.Apv_Title,b.Apv_Ven_Code,m.PG_Name,n.Profit_Center_Name FROM ".$this->table." a inner join Trx_NF_Log_Apv b on b.Doc_Code=a.HTC_Code AND b.PC_Data=a.PC_Data AND b.Item_Code=a.Item_Code ";
		$query_no_limit .= " INNER JOIN MST_Project_Group m on m.PG_Code=a.PG_Data ";
		$query_no_limit .= " INNER JOIN Trx_HTC_Defect_List c on c.HTC_Code=a.HTC_Code AND c.PC_Data=a.PC_Data ";
		$query_no_limit .= " INNER JOIN DILD_MASTER.dbo.ST_Profit_Center n on n.Profit_Center=a.PC_Data ";
		$query_no_limit .= " WHERE ".$where." ORDER BY ".$ord;
		$query = $query_no_limit." OFFSET ".$_POST['start']." ROWS FETCH NEXT ".$_POST['length']." ROWS ONLY";
		//$query = "SELECT DISTINCT a.* FROM ".$this->table." a inner join Trx_HTC_Apv b on b.Doc_Code=a.HTC_Code AND b.PC_Data=a.PC_Data AND b.Flow_Type='DFL' WHERE ".$new_where." AND ".$where." ORDER BY ".$ord." OFFSET ".$_POST['start']." ROWS FETCH NEXT ".$_POST['length']." ROWS ONLY";
		die($query);
		$list = $db_master->query($query);
		$data = array();
	  $no = $_POST['start'];
	  $exp = explode(",",$this->field_show);
	  $opt_loc = GetOptLocationName();
	  $opt_el = GetOptElement();
	  $opt_df = GetOptDefect();
	  $opt_stat = GetOptStatusReport();
	  $opt_ven = GetOptVendor();
	  foreach ($list->result_array() as $key=> $r) {
	  	$no++;
	  	$uid = $r['UID'];
  		$data[$key][] = $no;
		  foreach($exp as $e) {
		  	$exp_x = explode("-",$e);
		  	if(isset($exp_x[1])) {
		  		$e = $exp_x[1];
		  		if($e=="DTE" || $e=="Apv_Date") $r[$e] = FormatTanggalIntiland($r[$e]);
		  	}
		  	
		  	if($e=="Loc_Code") {
	  			if($r[$e]=="L9999") $r[$e] = $r['Loc_Name'];
	  			else $r[$e] = $opt_loc[$r[$e]];
	  		} else if($e=="EL_Code") {
	  			if($r[$e]=="E9999") $r[$e] = $r['EL_Name'];
	  			else $r[$e] = $opt_el[$r[$e]];
	  		} else if($e=="DF_Code") {
	  			if($r[$e]=="D9999") $r[$e] = $r['DF_Name'];
	  			else $r[$e] = $opt_df[$r[$e]];
	  		} else if($e=="Apv_Status") {
	  			if($r['Apv_Title']=="TOR" || $r['Apv_Title']=="ADM-1" || $r['Apv_Title']=="ADM-2") $r[$e] = "Draft";
	  			else $r[$e] = $opt_stat[$r[$e]];
	  		} else if($e=="Apv_Ven_Code") {
	  			if($r[$e]=="-") $r[$e] = GetValue("Ven_Code","Trx_HTC_Defect_Item_Con",array("Item_Code"=> "where/".$r['Item_Code'], "PC_Data"=> "where/".$r['PC_Data'], "DTE"=> "order/desc", "limit"=> "0/1"));
	  			$r[$e] = $opt_ven[$r[$e]];
	  		} else if($e=="Flow_Type") {
	  			$r[$e] = GetValue("Apv_Title","Trx_NF_Log_Apv",array("Apv_Title !="=> "where/".$r['Apv_Title'], "Item_Code"=> "where/".$r['Item_Code'], "PC_Data"=> "where/".$r['PC_Data'], "DTE"=> "order/desc", "limit"=> "0/1"));
	  			if(!$r[$e]) $r[$e]="-";
	  		}
	  		
		  	$data[$key][] = $r[$e];
		  }
		  $check = "<div class='actx'><a href='".site_url('report/detail_item/'.$uid)."' target='_blank'><i class='icon icon-pencil'></i> Detail</a></div>";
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
  
  function detail_item($id=0)
	{
		permission();
		$db_master = $this->load->database('default', TRUE);
    $data = GetHeaderFooter();
    $data['main'] = 'report_detail_item';
    $data['id'] = $id;
    if($id) {
    	$q = $db_master->query("Select * from Trx_HTC_Defect_Item where UID='".$id."'")->result_array()[0];
    	$data['val'] = $q;
    }
    $this->load->view('template', $data);
	}
  
	function struktur_approval()
	{
		permission();
    $data = GetHeaderFooter();
    $data['main'] = "report_struktur_approval";
    $data['filez'] = "report";
    $data['functionz'] = "struktur_approval";
    $data['labelz'] = "Struktur Approval Report";
    $data['label_field'] = $this->label_field_nf_apv;
    $this->load->view('template', $data);
	}
	
	function struktur_approval_list($param=NULL,$param2=NULL)
  {
  	$db_live = $this->load->database('live', TRUE);
  	ini_set('memory_limit', -1);
  	$where="1=1";
  	$kolom = explode(",",$this->field_show_nf_apv);
  	if(isset($_POST['order'][0]['column'])) $ord = $kolom[$_POST['order'][0]['column']]." ".$_POST['order'][0]['dir'];
  	else $ord = " DTE asc";
		
		if(isset($_POST['search']['value'])) {
			$src = $_POST['search']['value'];
			if($src) {
				$src=$db_live->escape_like_str($src);
				$w_like=array();
				foreach($kolom as $val) {
					$val = str_replace("-",".",$val);
					if($val) $w_like[] = $val." LIKE '%".$src."%'";
				}
				$where = "(".join(" OR ", $w_like).")";
			}
		}
		
		/*if($param) {
			$exp = explode("mz",urldecode($param));
			if($exp[0]) $where .= " AND a.PG_Data='".$exp[0]."'";
			if($exp[1]) $where .= " AND a.PC_Data='".$exp[1]."'";
			if($exp[2]) $where .= " AND c.Unit_Type_Code='".$exp[2]."'";
			if($exp[3]) $where .= " AND a.Sts_Apv='".$exp[3]."'";
			if($exp[4] && $exp[5]) {
				$exp[4] = date("Y-m-d", strtotime($exp[4]));
				$exp[5] = date("Y-m-d", strtotime($exp[5]));
				$where .= " AND CONVERT(VARCHAR(10),a.DTE,120) >= '".$exp[4]."' AND CONVERT(VARCHAR(10),a.DTE,120) <= '".$exp[5]."'";
			} else if($exp[4]) {
				$exp[4] = date("Y-m-d", strtotime($exp[4]));
				$where .= " AND CONVERT(VARCHAR(10),a.DTE,120) = '".$exp[4]."'";
			} else if($exp[5]) {
				$exp[5] = date("Y-m-d", strtotime($exp[5]));
				$where .= " AND CONVERT(VARCHAR(10),a.DTE,120) = '".$exp[5]."'";
			}			
		}*/
		//$pc = GetPC();
  	//$new_where = " a.PC_Data in ('".join("','",$pc)."') AND b.Item_Code is NULL ";
  	$new_where = "";//" a.PC_Data in ('".join("','",$pc)."') AND a.Sts_Apv='D' ";
		$query_no_limit = "SELECT * FROM ST_NF_Apv ";
		$query_no_limit .= " WHERE ".$where." ORDER BY ".$ord;
		$query = $query_no_limit." OFFSET ".$_POST['start']." ROWS FETCH NEXT ".$_POST['length']." ROWS ONLY";
		//$query = "SELECT DISTINCT a.* FROM ".$this->table." a inner join Trx_HTC_Apv b on b.Doc_Code=a.HTC_Code AND b.PC_Data=a.PC_Data AND b.Flow_Type='DFL' WHERE ".$new_where." AND ".$where." ORDER BY ".$ord." OFFSET ".$_POST['start']." ROWS FETCH NEXT ".$_POST['length']." ROWS ONLY";
		//die($query);
		$list = $db_live->query($query);
		$data = array();
	  $no = $_POST['start'];
	  $exp = explode(",",$this->field_show_nf_apv);
	  $opt_loc = GetOptLocationName();
	  $opt_el = GetOptElement();
	  $opt_df = GetOptDefect();
	  $opt_stat = GetOptStatusReport();
	  $opt_ven = GetOptVendor();
	  foreach ($list->result_array() as $key=> $r) {
	  	$no++;
	  	$uid = $r['UID'];
  		$data[$key][] = $no;
		  foreach($exp as $e) {
		  	$exp_x = explode("-",$e);
		  	if(isset($exp_x[1])) {
		  		$e = $exp_x[1];
		  		if($e=="DTE" || $e=="Apv_Date") $r[$e] = FormatTanggalIntiland($r[$e]);
		  	}
		  	
		  	if($e=="Loc_Code") {
	  			if($r[$e]=="L9999") $r[$e] = $r['Loc_Name'];
	  			else $r[$e] = $opt_loc[$r[$e]];
	  		} else if($e=="EL_Code") {
	  			if($r[$e]=="E9999") $r[$e] = $r['EL_Name'];
	  			else $r[$e] = $opt_el[$r[$e]];
	  		} else if($e=="DF_Code") {
	  			if($r[$e]=="D9999") $r[$e] = $r['DF_Name'];
	  			else $r[$e] = $opt_df[$r[$e]];
	  		} else if($e=="Sts_Apv") {
	  			$r[$e] = $opt_stat[$r[$e]];
	  		} else if($e=="Apv_Ven_Code") {
	  			$r[$e] = $opt_ven[$r[$e]];
	  		}
		  	$data[$key][] = $r[$e];
		  }
	  }
	  
	  $output = array(
	                  "draw" => html_escape($_POST['draw']),
	                  "recordsTotal" => $db_live->query($query_no_limit)->num_rows(),
	                  "recordsFiltered" => $db_live->query($query_no_limit)->num_rows(),
	                  "data" => $data
	                 );
	  //output to json format
	  echo json_encode($output);
  }
  
  function export_xls()
	{
		$db_live = $this->load->database('live', TRUE);
  	$userid=permission();
		$exp = explode(",",$this->label_field_nf_apv_report);
		$html = "<table border='1'>";
		$html .= "<tr>";
		$html .= "<th>No</th>";
		foreach($exp as $e) {
			$html .= "<th>".$e."</th>";
		}
		$html .= "</tr>";
		$q = $db_live->query("Select * from ST_NF_Apv");
		$exp = explode(",",$this->field_show_nf_apv_report);
		foreach($q->result_array() as $r) {
			$no++;
			$html .= "<tr>";
			$html .= "<td style='vertical-align:middle;'>".$no."</td>";
			foreach($exp as $e) {
				$html .= "<td style='vertical-align:middle;'>".$r[$e]."</td>";
			}
			$html .= "</tr>";
		}
		$html .= "</table>";
		//die($html);
		to_excel($html,'Report_Struktur_Approval_'.date("YmdHis"));
	}
}
