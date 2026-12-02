<style>
.detail_defect{width:100%;}
.detail_defect_list{width:100%;margin-top:20px;}
.detail_defect_list th{border:1px solid #ccc;padding:4px 10px;}
.detail_defect_list td{border:1px solid #ccc;padding:4px 10px;}
select{padding:5px 10px;}
</style>
<div class="container-fluid animatedParent animateOnce my-3">
    <div class="animated fadeInUpShort">
        <div class="card" style="background:white;">
        	<div class="col-md-12 p-b-20 text-red text-center">
        		<div class="tbl-cell tbl-cell-title btn-info btn btn-label text-left">
							HANDOVER TO CUSTOMER - DETAIL ITEM
						</div>
        	</div>
        	<form id="adm_form" method="POST" action="<?php echo site_url('htc_adm/htc_adm_set');?>" enctype="multipart/form-data">
        		<input type="hidden" name="PC_Data" value="<?php echo $val['PC_Data'];?>">
        		<input type="hidden" name="HTC_Code" value="<?php echo $val['HTC_Code'];?>">
        		<input type="hidden" name="uid" value="<?php echo $param;?>">
        		<?php
        		$opt_pc=GetOptProfitCenter();
        		$pesan = $this->session->flashdata("message");
        		if($pesan) {
        			$exp = explode("-", $pesan);
        			echo "<div class='pesan_form form-group form-float btn-".$exp[0]."'>".$exp[1]."</div>";
        		}
        		?>
	        	<div class="card-body p-0">
	        		<table class="detail_defect">
	        			<tr><th width="100">Project</th><td>:</td><td><?php echo GetValue("PG_Name","MST_Project_Group",array("PG_Code"=> "where/".$val['PG_Data']));?></td><th width="100">HTC Code</th><td width="10">:</td><td><?php echo $val['HTC_Code'];?></td></tr>
	        			<tr><th>Profit Center</th><td>:</td><td><?php echo $opt_pc[$val['PC_Data']];?></td><th>Unit</th><td>:</td><td><?php echo GetValue("Unit_Type_Code","TRX_HTC_Defect_List",array("HTC_Code"=> "where/".$val['HTC_Code'], "PC_Data"=> "where/".$val['PC_Data']));?></td></tr>
	        			<tr></tr>
	        		</table>
	          	
	          	<!-- List Item -->
	        		<table class="detail_defect_list">
	        			<?php
	        			$no=0;$dis="";
	        			$user = GetUserID();
	        			$opt_loc=GetOptLocationName();
							  $opt_el=GetOptElement();
							  $opt_df=GetOptDefect();
							  $opt_wbs_d['-']=$opt_ws['-']=$opt_ven['-']=$opt_pic['-'] = "-";
	        			if($val_list->num_rows() > 0) {
	        				echo "<tr><th>No</th><th>Item Code</th><th>Location</th><th>Element</th><th>Defect</th><th>Additional Description</th><th style='text-align:center;' colspan='2'>Status <input type='checkbox' class='chk_all'></th><th style='text-align:center;'>Action</th></tr>";
	        				foreach($val_list->result_array() as $vl) {
			        			//Cek Flow Type
			        			$ft = GetValue("Flow_Type","Trx_HTC_Apv",array("Item_Code"=> "where/".$vl['Item_Code'], "PC_Data"=> "where/".$vl['PC_Data']));
		        				$no++;
			        			$grup = "";$vaz=1;
			        			echo "<tr>";
			        			echo "<td class='detail_rein' rel='".$param."/".$vl['UID']."'>".$no."</td>";
			        			echo "<td class='detail_rein' rel='".$param."/".$vl['UID']."'>".$vl['Item_Code']."</td>";
			        			echo "<td class='detail_rein' rel='".$param."/".$vl['UID']."'>".$opt_loc[$vl['Loc_Code']]."</td>";
			        			if($vl['EL_Code']=="E9999") {
			        				echo "<td class='detail_rein' rel='".$param."/".$vl['UID']."'>".$opt_el[$vl['EL_Code']]." (".$vl['EL_Name'].")</td>";
			        			} else echo "<td class='detail_rein' rel='".$param."/".$vl['UID']."'>".$opt_el[$vl['EL_Code']]."</td>";
			        			if($vl['DF_Code']=="D9999") {
			        				echo "<td class='detail_rein' rel='".$param."/".$vl['UID']."'>".$opt_df[$vl['DF_Code']]." (".$vl['DF_Name'].")</td>";
			        			} else echo "<td class='detail_rein' rel='".$param."/".$vl['UID']."'>".$opt_df[$vl['DF_Code']]."</td>";
			        			echo "<td class='detail_rein' rel='".$param."/".$vl['UID']."'>".$vl['Description']."</td>";
			        			$sts_apv=$vl['Sts_Apv']=="F" ? "Close" : "Open";
			        			echo "<td style='text-align:center;'>".$sts_apv."</td>";
			        			if($sts_apv=="Close") {
			        				echo "<td style='text-align:center;'><input type='checkbox' checked style='margin-right:0px !important;' disabled></td>";
			        				echo "<td style='text-align:center;'>-</td>";
			        			} else {
			        				echo "<td style='text-align:center;'><input type='checkbox' value='1' class='chkz' name='chk_apv[".$vl['Item_Code']."]' ".$sts_apv." style='margin-right:0px !important;'></td>";
			        				echo "<td style='text-align:center;' class='actx'><a href='".site_url('htc_adm/htc_adm_detail_view/'.$vl['PC_Data'].'/'.$vl['Item_Code'])."'><i class='icon icon-edit'></i> Edit</a></td>";
			        			}
			        			echo "</tr>";
			        		}
			        		//echo "<tr><th colspan='6'>&nbsp;</th><th style='text-align:center;'><button type='submit' name='set' value='1' class='btn btn-primary btn-sm w100'>Set</button>";
			        		//echo "<br><br><button type='submit' name='assign' value='1' class='btn btn-success btn-sm w100' disabled>Submit</button></th></tr>";
			        	}
		        		?>
								<tr>
									<td colspan="6" style="border:0px;">&nbsp;</td>
									<td colspan="3" style="border:0px;"><br><button name="Submit" type="submit" class="btn btn_submit btn-success btn-sm w100" value="1" disabled>Close Defect</button></td>
								</tr>
		        	</table>
	          </div>
	        </form>
	        <form id="adm_form_sign" method="POST" action="<?php echo site_url('htc_adm/htc_adm_upload');?>" enctype="multipart/form-data">
        		<input type="hidden" name="PC_Data" value="<?php echo $val['PC_Data'];?>">
        		<input type="hidden" name="HTC_Code" value="<?php echo $val['HTC_Code'];?>">
        		<input type="hidden" name="uid" value="<?php echo $param;?>">
	        	<table>
	        		<tr>
		        			<td colspan="6" style="border:0px;">&nbsp;</td>
		        			<td colspan="2" style="border:0px;"><br>
		        				<label class="form-label">Upload Defect Form</label>
										<?php
										$val['Flag_Bast']=0;
										if(isset($val['HTC_Code'])) {
											$q = GetAll("Trx_HTC_Defect_Sign_Form", array("UID"=> "where/".$param, "Flow_Type !="=> "where/ADM", "Sign_Seqn"=> "order/desc", "limit"=> "0/1"));
											if($q->num_rows() > 0) {
												foreach($q->result_array() as $r) {
													if($r['Filez']) {
														echo '<input type="file" multiple name="filez" class="form-control" accept=".pdf,.doc,.docx" required>';
														echo '<div><span class="badge badge-danger" style="margin-top: 10px;">*File harus berformat PDF, DOC atau DOCX</span><br></div>';
														echo "<div id='".$r['HTC_Code']."_Filez' style='color:red;font-size:12px;padding:5px 5px 0px 5px;float:left;margin:0px 5px 5px 0px;'>
														<a href='".base_url()."uploads/sign/".$r['Filez']."' target='_blank'><b>".$r['Filez']."</b></a>
														<br><span style='color:#000;'>Upload Date : ".FormatTanggalIntiland($r['DTE'])."</span>
														</div>";
														$qq = GetAll("Trx_HTC_Defect_Sign_Form", array("UID"=> "where/".$param, "Flow_Type"=> "where/ADM", "Sign_Seqn"=> "order/desc", "limit"=> "0/1"));
														if($qq->num_rows() > 0) {
															foreach($qq->result_array() as $rr) {
																if($rr['Filez']) {
																	echo "<div id='".$rr['HTC_Code']."_Filez' style='color:red;font-size:12px;padding:5px 5px 0px 5px;float:left;margin:0px 5px 5px 0px;'>
																	<a href='".base_url()."uploads/sign/".$rr['Filez']."' target='_blank'><b>".$rr['Filez']."</b></a>
																	<br><span style='color:#000;'>Upload Date : ".FormatTanggalIntiland($rr['DTE'])."</span>
																	</div>";
																}
															}
														}
													}
												}
											}	else {
												echo '<input type="file" multiple name="filez" class="form-control" accept=".pdf,.doc,.docx" required>';
												echo '<div><span class="badge badge-danger" style="margin-top: 10px;">*File harus berformat PDF, JPG, JPEG, PNG</span><br></div>';
											}
										}
										?>
									</td>
								</tr>
								<tr>
									<td colspan="6" style="border:0px;">&nbsp;</td>
									<td colspan="3" style="border:0px;"><br><button name="Submit" type="submit" class="btn btn-primary btn-sm w100" value="1">Upload</button></td>
								</tr>
							</table>
						</form>
        </div>
    </div>
</div>
<div id="temp_chk" rel="0"></div>
<script>
var ga_lengkapz = "<?php echo $ga_lengkap;?>";
var pc_data = "<?php echo $val['PC_Data'];?>";
$(document).ready(function() {
	if(ga_lengkapz) {
		$("#popupz").show();
		$("#modalCreateMessage").fadeIn();
	}
	/*if(ga_lengkap) alert(ga_lengkap);*/
   
   $(".paper-nav-white").click(function(){
	 	$("#popupz").hide();
	 });
	 
	 $(".act_pho").click(function(){
	 	$(".ItemCodePhoto").val($(this).attr("rel"));
	 	$(".ItemCodePhotoInfo").html("Item Code : <b>"+$(this).attr("rel")+"</b>");
	 	$(".ListPhoto").load("<?php echo site_url('htc_rein/updz_list_photo/"+pc_data+"/"+$(this).attr("alt")+"');?>");
	 });
	 
	 $(".act_com").click(function(){
	 	$(".ItemCodeComment").val($(this).attr("rel"));
	 	$(".ItemCodeCommentInfo").html("Item Code : <b>"+$(this).attr("rel")+"</b>");
	 	$(".Comment").val($(this).attr("alt"));
	 });
	 
	 $(".detail_rein").click(function(){
	 	/*window.location="<?php echo site_url('htc_rein/updz_detail_view/"+$(this).attr("rel")+"');?>";*/
	 });
	 
	 $('.chk_all').click(function () {
		if($(this).prop("checked")) {
			$(".chkz").prop("checked", true);
			$(".btn-success").attr("disabled", false);
		} else {
			$(".chkz").prop("checked", false);
			$(".btn-success").attr("disabled", true);
		}
	 });
	 
	 $(".chkz").click(function(){
   	if($(this).prop("checked")) {
   		var val_chk = $("#temp_chk").attr("rel");
   		$("#temp_chk").attr("rel", parseInt(val_chk)+1);
   	} else {
   		var val_chk = $("#temp_chk").attr("rel");
   		$("#temp_chk").attr("rel", parseInt(val_chk)-1);
   	}
   	var val_chk = $("#temp_chk").attr("rel");
   	//alert(val_chk);
   	if(val_chk <= 0) $(".btn-success").attr("disabled", true);
   	else $(".btn-success").attr("disabled", false);
   });
});
</script>