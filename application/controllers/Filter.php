<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Filter extends CI_Controller {
	
	var $file = "filter";
	
	function __construct()
	{
		parent::__construct();
	}
	
	function filter_opt($tbl,$ec=NULL,$pg=NULL,$pc=NULL,$pt=NULL) {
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
				//else if($tbl=="PC") $items[] = array("id"=> $r['PC'], "text"=> $opt_pc[$r['PC']]);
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
}
