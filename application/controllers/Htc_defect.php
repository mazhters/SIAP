<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Htc_defect extends CI_Controller {
	
	var $label = "Defect - List - SIAP";
	var $file = "htc_defect";
	var $table = "Trx_HTC_Defect_List";
	var $primary = "UID";
	var $label_field = "HTC Code,Project,Profit Center,Unit,Create Date";
	var $field_show = "HTC_Code,m-PG_Name,n-Profit_Center_Name,Unit_Type_Code,a-DTE";
	var $field_crud = "HTC_Code,EC_Data,PC_Data,PG_Data,Prop_Type,Unit_Type_Code,Doc_Type,Flow_Type,Sts_Apv,Sts_Record";
	
	function __construct()
	{
		parent::__construct();
	}
	
	function index()
  {
  	//$xx = GetPC();
  	//if(in_array("PP02025",$xx)) die("ok");
  	//else die("no");
    $this->htc_defect();
  }
	
	function htc_defect()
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
  
  function htc_defect_list($param=NULL,$param2=NULL)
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
  	//$new_where = " a.PC_Data in ('".join("','",$pc)."') AND b.Item_Code is NULL ";
  	$new_where = " a.PC_Data in ('".join("','",$pc)."') AND a.Sts_Apv='D' ";
		$query_no_limit = "SELECT DISTINCT a.*,m.PG_Name,n.Profit_Center_Name FROM ".$this->table." a ";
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
	  foreach ($list->result_array() as $key=> $r) {
	  	$no++;
	  	$uid = $r['UID'];
  		$check = "<div class='actx'>";//<a href='".site_url($this->file.'/'.$this->file.'_detail/'.$uid)."'><i class='icon icon-pencil'></i> Edit</a><br>";
		  $check .= "<a href='".site_url('htc_item/htc_item/'.$uid)."'><i class='icon icon-edit'></i> Defect Item</a><br><a style='cursor:pointer' class='akt' zz='2' rel='".$uid."'><i class='icon icon-trash'></i> Delete</a></div>";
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
  
  function htc_defect_detail($id=0)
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
	
	function htc_defect_add()
  {
  	//ini_set('memory_limit', -1);
    $admin_id=permission();
  	$db_master = $this->load->database('default', TRUE);
  	$exp=explode(",",$this->field_crud);
  	$ins=array();
    $post = $param = $this->input->post();
    $post['Doc_Type'] = "HTC";
    $post['Flow_Type'] = "CSI";
    //if(!$post['Sts_Record']) $post['Sts_Record']="I";
		$cek = $db_master->query("Select ".$this->primary." from ".$this->table." where ".$this->primary."='".html_escape($post[$this->primary])."'");
		if(!$param['uid']) {
			if($cek->num_rows() <= 0) {
				$post['EC_Data'] = GetECFromPC($post['PC_Data']);
				$expz = explode("/",$post['PG_Data']);
				$post['PG_Data'] = $expz[1];
				$post['Prop_Type'] = GetValue("Unit_Prop_Type","ST_Unit_PC",array("Unit_Code"=> "where/".$post['Unit_Type_Code']));
				//$last_item_code = GetValue("Doc_Code","Trx_NF_Collection_Doc",array("limit"=> "0/1", "EC_Data"=> "where/".$post['EC_Data'], "PC_Data"=> "where/".$post['PC_Data'], "Doc_Code"=> "order/desc"));
				//$post['HTC_Code'] = "HTC".str_pad((str_replace("HTC","",$last_item_code)+1), 4, "0", STR_PAD_LEFT);
				$code_day = "HTC".date("Ymd");
				$last_item_code = GetAll("Trx_NF_Collection_Doc",array("Doc_Code"=> "like/".$code_day))->num_rows() + 1;
				if($last_item_code < 10) $post['HTC_Code'] = $code_day."0".$last_item_code;
				else $post['HTC_Code'] = $code_day.$last_item_code;
				foreach($exp as $e) {
					if($e=="Sts_Apv") {
						if(!isset($post['Submit'])) $ins['Sts_Apv'] = "D";
						else $ins['Sts_Apv'] = "A";
					} else $ins[$e] = html_escape($post[$e]);
				}
				$ins['UE'] = $ins['UU'] = $admin_id;
				$ins['uid'] = MD5($post['HTC_Code'].$post['EC_Data'].$post['PC_Data'].date("YmdHis"));
				//print_mz($ins);
				//Insert FK ke tabel Trx_NF_Collection_Doc
				$db_master->insert("Trx_NF_Collection_Doc", array("Doc_Type"=> $post['Doc_Type'], "Flow_Type"=> $post['Flow_Type'], "EC_Data"=> $post['EC_Data'], "PC_Data"=> $post['PC_Data'], "PG_Data"=> $post['PG_Data'], "Doc_Code"=> $post['HTC_Code'], "Sts_Record"=> "A"));
				//die($db_master->last_query());
				//Insert table Utama
				if($db_master->insert($this->table, $ins)){
					$this->session->set_flashdata("message", "success-Add Success");
				} else {
	    		//die($db_master->last_query());
	    		$this->session->set_flashdata("message", "danger-Edit Failed");
	    		redirect(site_url($this->file.'/'.$this->file.'_detail/'.$param['uid']));
	    	}
	    } else {
	    	$this->session->set_flashdata("message", "danger-Project Code not available");
	    	redirect(site_url($this->file.'/'.$this->file.'_detail/'.$param['uid']));
	    }
    } else {
    	if($cek->num_rows() <= 0 || ($param['uid']==$post[$this->primary])) {
	    	foreach($exp as $e) {
	    		if($e=="Sts_Apv") {
						if(!isset($post['Submit'])) $upd['Sts_Apv'] = "D";
						else {
							$upd['Sts_Apv'] = "A";
							$logs = GetNFApv($post['PC_Data'],2);
					    //print_mz($nf);
					    $db_master->where("Doc_Code", $post['HTC_Code']);
					    $db_master->where("PC_Data", $post['PC_Data']);
					    $db_master->update("Trx_HTC_Apv", $logs);
							//die($db_master->last_query());
							/*$db_master->insert("Trx_NF_Collection_Doc", array("Doc_Type"=> $post['Doc_Type'], "Flow_Type"=> "DFL", "EC_Data"=> $post['EC_Data'], "PC_Data"=> $post['PC_Data'], "PG_Data"=> $post['PG_Data'], "Doc_Code"=> $post['HTC_Code'], "Sts_Record"=> "A"));
							
							$upd['Flow_Type'] = "DFL";
							
							$db_master->where("HTC_Code", $post['HTC_Code']);
						  $db_master->where("EC_Data", $post['EC_Data']);
						  $db_master->where("PC_Data", $post['PC_Data']);
						  $db_master->update("Trx_HTC_Defect_Item", array("Flow_Type"=> "DFL", "Sts_Apv"=> $upd['Sts_Apv']));
						  
						  $db_master->where("HTC_Code", $post['HTC_Code']);
						  $db_master->where("EC_Data", $post['EC_Data']);
						  $db_master->where("PC_Data", $post['PC_Data']);
						  $db_master->update("Trx_HTC_Defect_Item_Photo", array("Flow_Type"=> "DFL", "Sts_Record"=> $upd['Sts_Apv']));*/
						}
					} else $upd[$e] = html_escape($post[$e]);
				}
				unset($upd['HTC_Code']);unset($upd['EC_Data']);unset($upd['PC_Data']);
				$upd['DTU'] = date("Y-m-d H:i:s");
				$upd['UU'] = $admin_id;
				//Update table Utama
				$db_master->where("UID", $param['uid']);
	    	if($db_master->update($this->table, $upd)) $this->session->set_flashdata("message", "success-Edit Success");
	    	else {
	    		//die($db_master->last_query());
	    		$this->session->set_flashdata("message", "danger-Edit Failed");
	    		redirect(site_url($this->file.'/'.$this->file.'_detail/'.$param['uid']));
	    	}
	    } else {
	    	$this->session->set_flashdata("message", "danger-Project Code not available");
	    	redirect(site_url($this->file.'/'.$this->file.'_detail/'.$param['uid']));
	    }
    }
    //die($db_master->last_query());
    if(isset($post['Defect'])) {
    	if(!$param['uid']) $param['uid'] = $ins['uid'];
    	$this->session->set_flashdata("message", "");
    	redirect(site_url('htc_item/htc_item_detail/'.$param['uid']));
    }
    redirect(site_url($this->file));
  }
  
  function htc_defect_pdf($param="")
	{
		permission();
		if(!$param) redirect(site_url($this->file));
		
		$data = GetHeaderFooter();
		$data['main'] = $this->file.'_pdf';
		$db_master = $this->load->database('default', TRUE);
		$data['UID'] = $param;
  	$q = $db_master->query("Select * from ".$this->table." where ".$this->primary."='".$param."'")->result_array()[0];
  	$data['val'] = $q;
    
		$html = $this->load->view($data['main'], $data, true); // render the view into HTML
    //die($html);
    $this->load->library('pdf');
    $pdf = $this->pdf->load();
    $pdf->WriteHTML($html); // write the HTML into the PDF
    $pdfFilePath = $param."-Defect.pdf";
    $pdf->Output($pdfFilePath, 'D');
	}
	
	function htc_defect_opt($tbl,$ec=NULL,$pg=NULL,$pc=NULL,$pt=NULL) {
  	$get = $this->input->get();
  	$val = $get['q'];
  	if($tbl=="PG") $q = $this->db->query("Select PG from NF_Fn_DropDown_PG('".$ec."') WHERE PG like '%".$val."%'");
  	//else if($tbl=="PC") $q = $this->db->query("Select PC from NF_Fn_DropDown_PC('".$ec."','".$pg."') WHERE PC like '%".$val."%'");
  	else if($tbl=="PC") $q = $this->db->query("Select Profit_Center from ST_PC_PG WHERE PG_Code='".$pg."' AND Profit_Center like '%".$val."%'");
  	else if($tbl=="PT") $q = $this->db->query("Select Prop_Type from NF_Fn_DropDown_Prop_Type('".$ec."','".$pg."','".$pc."') WHERE Prop_Type like '%".$val."%'");
  	//else if($tbl=="UT") $q = $this->db->query("Select Unit_Code from NF_Fn_DropDown_Unit('".$ec."','".$pg."','".$pc."','".$pt."') WHERE Unit_Code like '%".$val."%'");
  	else if($tbl=="UT") $q = $this->db->query("Select Unit_Code from ST_Unit_PC WHERE Sts_Record='A' AND Project_Group='".$pg."' AND Profit_Center='".$pc."' AND Unit_Code like '%".$val."%'");
  	//lastq();
  	$opt_pg=GetOptProject();
  	$opt_pc=GetOptProfitCenter();
  	$opt_pt=GetOptProperty();
  	$opt_ut=GetOptUnitLocation();
  	if($q->num_rows() > 0) {
			foreach($q->result_array() as $r) {
				if($tbl=="PG") $items[] = array("id"=> $r['PG'], "text"=> $opt_pg[$r['PG']]);
				else if($tbl=="PC") $items[] = array("id"=> $r['Profit_Center'], "text"=> $opt_pc[$r['Profit_Center']]);
				else if($tbl=="PT") $items[] = array("id"=> $r['Prop_Type'], "text"=> $opt_pt[$r['Prop_Type']]);
				else if($tbl=="UT") $items[] = array("id"=> $r['Unit_Code'], "text"=> $r['Unit_Code']);
			}
		}
  	foreach($items as $val) {
			$opt[$val['id']] = $val['text'];
		}
		asort($opt);
		foreach($opt as $id=> $val) {
			$itemx[] = array("id"=> $id, "text"=> $val);
		}
  	$data = array("results"=> $itemx);
  	$json = json_encode($data);
  	header('Content-Type: application/json');
  	echo $json;
  }
  
  function htc_defect_get_ec() {
  	$pg = $this->input->post("pgx");
  	$ec = GetValue("EC_Code","NF_VW_List_ECPG",array("PG_Code"=> "where/".$pg));
  	echo $ec;
  }
  
  function htc_defect_cek_pemilik() {
  	$ut = $this->input->post("idz");
  	$pcd = $this->input->post("pcd");
  	$db_master = $this->load->database('master', TRUE);
		$cus = $db_master->query("Select * from SAP_Data_Unit_Cust where PC_Data='".$pcd."' AND Unit_Code='".$ut."'")->result_array()[0];
		$cus['Cust_Name'] = str_replace(" ","",$cus['Cust_Name']);
		if($cus['Cust_Name']) echo "Yes";
		else echo "Unit ".$ut." masih kosong";
  }
  
  function htc_defect_delete()
  {
  	$post = $this->input->post();
  	$uid = $post['idz'];
  	if($uid) {
  		$this->db->where("uid", $uid);
  		$this->db->update("Trx_HTC_Defect_List", array("Sts_Apv"=> "E", "Sts_Record"=> "X"));
  	}
  }
}
