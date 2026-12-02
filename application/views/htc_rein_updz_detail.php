<style>
.detail_defect{width:100%;}
.detail_defect_list{width:100%;margin-top:20px;}
.detail_defect_list th{border:1px solid #ccc;padding:4px 10px;font-size:12px;}
.detail_defect_list td{border:1px solid #ccc;padding:4px 10px;font-size:12px;}
select{padding:5px 10px;}
.detail_defect_list tbody {
    display: block;
    max-height: 400px;
    overflow: auto;
    width:98.8%;
}
.detail_defect_list thead, .detail_defect_list tbody tr {
    display: table;
    width: 100%;
    table-layout: fixed;/* even columns width , fix width of table too*/
}
.detail_defect_list thead {
    width: calc( 100% - 1em )/* scrollbar is average 1em/16px width, remove it from thead width */
}
</style>
<div class="container-fluid animatedParent animateOnce my-3">
    <div class="animated fadeInUpShort">
        <div class="card" style="background:white;">
        	<div class="col-md-12 p-b-20 text-red">
        		<div class="tbl-cell tbl-cell-title btn-info btn btn-label text-left">
							HANDOVER TO CUSTOMER - DETAIL ITEM
						</div>
        	</div>
        	<form id="rein_form" method="POST" action="<?php echo site_url('htc_rein/updz_set');?>" enctype="multipart/form-data" onSubmit="javascript:validateAndConfirm(event);">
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
        		$min_date = substr($val['DTE'],0,4)."/".substr($val['DTE'],5,2)."/".substr($val['DTE'],8,2);
        		?>
	        	<div class="card-body p-0">
	        		<table class="detail_defect">
	        			<tr><th width="100">Project</th><td>:</td><td><?php echo GetValue("PG_Name","MST_Project_Group",array("PG_Code"=> "where/".$val['PG_Data']));?></td><th width="100">HTC Code</th><td width="10">:</td><td><?php echo $val['HTC_Code'];?></td><th width="150">Re-Inspection Date</th><td width="10">:</td><td><input name="Rein_Date" type="text" required class="date-time-picker form-control" data-options='{"timepicker":false, "format":"d-M-Y", "minDate":"<?php echo $min_date;?>"}' placeholder="Input date (dd/mm/yyyy)" value="<?php echo isset($val['Rein_Date']) ? FormatTanggalIntiland($val['Rein_Date']) : '';?>"/></td></tr>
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
							  $temp_rej="";
	        			if($val_list->num_rows() > 0) {
	        				echo "<thead><tr><th rowspan='2' width='50'>No</th><th rowspan='2' width='150'>Item Code</th><th rowspan='2'>Location</th><th rowspan='2'>Element</th><th rowspan='2'>Defect</th><th rowspan='2'>Additional Description</th><th style='text-align:center;' colspan='3'>Status</th><th style='text-align:center;' rowspan='2' colspan='2'>Action</th></tr>";
	        				echo "<tr><th style='text-align:center;' width='50'>Approve</th><th style='text-align:center;' width='50'>Reject</th><th style='text-align:center;' width='50'>Pending</th></tr></thead>";
	        				//for($i=1;$i<=30;$i++) {
			        		foreach($val_list->result_array() as $vl) {
			        			//Cek Flow Type
			        			$ft = GetValue("Flow_Type","Trx_HTC_Apv",array("Item_Code"=> "where/".$vl['Item_Code'], "PC_Data"=> "where/".$vl['PC_Data']));
		        				$no++;
			        			$grup = "";$vaz=1;
			        			echo "<tr>";
			        			echo "<td class='detail_rein tengah' rel='".$param."/".$vl['UID']."' width='50'>".$no."</td>";
			        			echo "<td class='detail_rein' rel='".$param."/".$vl['UID']."' width='150'>".$vl['Item_Code']."</td>";
			        			echo "<td class='detail_rein' rel='".$param."/".$vl['UID']."'>".$vl['Loc_Name']."</td>";
			        			echo "<td class='detail_rein' rel='".$param."/".$vl['UID']."'>".$vl['EL_Name']."</td>";
			        			echo "<td class='detail_rein' rel='".$param."/".$vl['UID']."'>".$vl['DF_Name']."</td>";
			        			echo "<td class='detail_rein' rel='".$param."/".$vl['UID']."'>".$vl['Description']."</td>";
			        			$label_pho = "Add Photo";
			        			$label_com = "Add Comment";
			        			$des=$pho="";$rel_rej=$FU_Code=0;
			        			$ue = GetValue("UE","Trx_HTC_Defect_Item_Con_FU",array("Item_Code"=> "where/".$vl['Item_Code'], "PC_Data"=> "where/".$vl['PC_Data'], "Flow_Type"=> "where/RIS", "limit"=> "0/1", "DTE"=> "order/desc"));
			        			if($ue && $ue==$user) {
			        				$des = GetValue("Description","Trx_HTC_Defect_Item_Con_FU",array("Item_Code"=> "where/".$vl['Item_Code'], "PC_Data"=> "where/".$vl['PC_Data'], "Flow_Type"=> "where/RIS", "limit"=> "0/1", "DTE"=> "order/desc"));
			        				if($des && $des != "-") {$label_com="<b>Comment Saved</b>";$rel_rej=1;}
			        				else $des="";
			        			}
			        			$ue = GetValue("UE","Trx_HTC_Defect_Item_Con_FU_Photo",array("Item_Code"=> "where/".$vl['Item_Code'], "PC_Data"=> "where/".$vl['PC_Data'], "Flow_Type"=> "where/RIS", "limit"=> "0/1", "DTE"=> "order/desc"));
			        			if($ue && $ue==$user) {
			        				$FU_Code = GetValue("Item_FU_Code","Trx_HTC_Defect_Item_Con_FU",array("Item_Code"=> "where/".$vl['Item_Code'], "PC_Data"=> "where/".$vl['PC_Data'], "limit"=> "0/1", "DTE"=> "order/desc"));
			        				$pho = GetValue("Photo","Trx_HTC_Defect_Item_Con_FU_Photo",array("Item_FU_Code"=> "where/".$FU_Code, "PC_Data"=> "where/".$vl['PC_Data'], "Sts_Record"=> "where/A", "limit"=> "0/1", "DTE"=> "order/desc"));
			        				if($pho) $label_pho="<b>Photo Saved</b>";
			        			}
			        			$sts_apv = $vl['Sts_Apv']=="F" ? "checked" : "";
			        			if(!$sts_apv) $sts_apv = $this->session->userdata($vl['Item_Code'])==1 ? "checked" : "";
			        			$sts_rej = $vl['Sts_Apv']=="R" ? "checked" : "";
			        			if(!$sts_rej) $sts_rej = $this->session->userdata($vl['Item_Code'])==2 ? "checked" : "";
			        			$sts_pen = $vl['Sts_Apv']=="P" ? "checked" : "";
			        			if(!$sts_pen) $sts_pen = $this->session->userdata($vl['Item_Code'])==3 ? "checked" : "";
			        			//if($vl['Sts_Apv']=="F" || $vl['Sts_Apv']=="R" || $vl['Sts_Apv']=="P") $disab = "disabled";
			        			if($vl['Sts_Apv']=="F" || $vl['Sts_Apv']=="R") $disab = "disabled";
			        			else $disab="";
			        			
			        			if($sts_rej && !$rel_rej) {
			        				//if(!$temp_rej) $temp_rej = $vl['Item_Code'];
			        				//else 
			        				$temp_rej .= $vl['Item_Code'].",";
			        			}
			        			echo "<td style='text-align:center;'><input type='radio' value='1' name='chk_apv[".$vl['Item_Code']."]' ".$sts_apv." ".$disab." class='chkz' alt='".$vl['Item_Code']."' style='margin-right:0px !important;'></td>";
			        			echo "<td style='text-align:center;'><input type='radio' value='2' name='chk_apv[".$vl['Item_Code']."]' ".$sts_rej." ".$disab." class='chkz ".$vl['Item_Code']."' rel='".$rel_rej."' alt='".$vl['Item_Code']."' style='margin-right:0px !important;'></td>";
			        			echo "<td style='text-align:center;'><input type='radio' value='3' name='chk_apv[".$vl['Item_Code']."]' ".$sts_pen." ".$disab." class='chkz' alt='".$vl['Item_Code']."' style='margin-right:0px !important;'></td>";
			        			if($disab) {
			        				echo "<td style='text-align:center;'>".$label_pho."</td>";
				        			echo "<td style='text-align:center;'>".$label_com."</td>";
			        			} else {
				        			echo "<td style='text-align:center;' class='actx act_pho' rel='".$vl['Item_Code']."' alt='".$FU_Code."'><a href='#popPhoto' data-toggle='modal' data-target='#popPhoto'>".$label_pho."</a></td>";
				        			echo "<td style='text-align:center;' class='actx act_com' rel='".$vl['Item_Code']."' alt='".$des."'><a href='#popComment' data-toggle='modal' data-target='#popComment'>".$label_com."</a></td>";
				        		}
			        			echo "</tr>";
			        		}
			        	//}
			        		//echo "<tr><th colspan='6'>&nbsp;</th><th style='text-align:center;'><button type='submit' name='set' value='1' class='btn btn-primary btn-sm w100'>Set</button>";
			        		//echo "<br><br><button type='submit' name='assign' value='1' class='btn btn-success btn-sm w100' disabled>Submit</button></th></tr>";
			        	}
		        		?>
		        		<tr>
		        			<td colspan="8" style="border:0px;">&nbsp;</td>
		        			<td colspan="3" style="border:0px;"><br>
		        				<label class="form-label">Upload Form</label>
										<?php
										$val['Flag_Bast']=0;$wajib="required";
										if(isset($val['HTC_Code'])) {
											$q = GetAll("Trx_HTC_Defect_Sign_Form", array("UID"=> "where/".$param, "Bast"=> "where/2", "Sign_Seqn"=> "order/desc", "limit"=> "0/1"));
											if($q->num_rows() > 0) {
												foreach($q->result_array() as $r) {
													if($r['Filez']) {
														$exp = explode("-",$r['Filez']);
														//if(strlen($exp[0])==3 && substr($exp[0],0,1)=="R") $wajib="";
														echo '<input type="file" multiple name="filez" class="form-control" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" '.$wajib.'>';
														echo '<div><span class="badge badge-danger" style="margin-top: 10px;">*File harus berformat PDF, JPG, JPEG, PNG</span><br></div>';
														echo "<div id='".$r['HTC_Code']."_Filez' style='color:red;font-size:12px;padding:5px 5px 0px 5px;float:left;margin:0px 5px 5px 0px;'>";
														if(file_exists('./uploads/dokumen/'.$r['Filez'])) echo "<a href='".PathDocOjan().$r['Filez']."' target='_blank'><b>".$r['Filez']."</b></a>";
														else echo "<a href='".str_replace("dokumen","sign",PathDocOjan()).$r['Filez']."' target='_blank'><b>".$r['Filez']."</b></a>";
														echo "<br><span style='color:#000;'>Upload Date : ".FormatTanggalIntiland($r['DTE'])."</span>
														</div>";
													}
													$val['Flag_Bast']=$r['Flag_Bast'];
												}
											}	else {
												echo '<input type="file" multiple name="filez" class="form-control" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" required>';
												echo '<div><span class="badge badge-danger" style="margin-top: 10px;">*File harus berformat PDF, JPG, JPEG, PNG</span><br></div>';
											}
										}
										?>
									</td>
								</tr>
		        	</table>
		        	<div class="temp_rej" rel="<?php echo $temp_rej;?>"></div>
		        	<div style="text-align:center;margin:50px 0px;">
								<button type='button' name='back' class='btn btn-orange btn-sm' style='width:200px;margin-right:100px;'>Back</button>
								<button name="Submit" type="submit" class="btn btn_submit btn-success btn-sm" value="1" style='width:200px;'>Save Re-Inspection</button>
							</div>
	          </div>
	        </form>
        </div>
    </div>
</div>
<div id="popupz" style="display:none;">
	<div class="modal" id="modalCreateMessage" tabindex="-1" role="dialog" aria-labelledby="modalCreateMessage" style="top:20%;">
	    <div class="modal-dialog modal-lg" role="document">
	        <div class="modal-content b-0">
	            <div class="modal-header r-0 bg-primary">
	                <h6 class="modal-title text-white text-center" id="exampleModalLabel">Data tidak lengkap</h6>
	                <a href="#" data-dismiss="modal" aria-label="Close" class="paper-nav-toggle paper-nav-white active text-white"><b>X</b></a>                   	
	            </div>
	            <div class="modal-body no-b">
	                <?php echo $ga_lengkap;?>
	            </div>
	        </div>
	    </div>
	</div>
	<div class="modal-backdrop fade show"></div>
</div>
<div class="modal" id="popPhoto" tabindex="-1" role="dialog" aria-labelledby="modalCreateMessage" style="top:20%;">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content b-0">
        	<form class="form-material" method="POST" action="<?php echo site_url($filez.'/updz_add_photo');?>" enctype="multipart/form-data">
        		<input type="hidden" name="param" value="<?php echo $param;?>">
						<input type="hidden" name="PC_Data" value="<?php echo $val['PC_Data'];?>">
						<input type="hidden" name="HTC_Code" value="<?php echo $val['HTC_Code'];?>">
						<input type="hidden" class="ItemCodePhoto" name="Item_Code" value="">
            <div class="modal-header r-0 bg-primary">
                <h6 class="modal-title text-white text-center" id="exampleModalLabel">HANDOVER TO CUSTOMER - DETAIL ITEM - ADD PHOTO</h6>
                <a href="#" data-dismiss="modal" aria-label="Close" class="paper-nav-toggle paper-nav-white active text-white"><b>X</b></a>                   	
            </div>
            <div class="modal-body no-b">
                <label class="form-label ItemCodePhotoInfo"></label><br>
                <label class="form-label">Customer Re-Inspection Photos</label>
								<input type="file" multiple name="photos[]" class="form-control" accept=".jpg,.jpeg,.png">
								<div><span class="badge badge-danger" style="margin-top: 10px;">*File harus berformat JPG, JPEG, atau PNG</span><br><br></div>
								<div class="ListPhoto"></div>
								<div style="clear:both;"></div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-primary l-s-1 s-12 text-uppercase"><b>Save</b></button>
            </div>
          </form>
        </div>
    </div>
</div>
<div class="modal" id="popComment" tabindex="-1" role="dialog" aria-labelledby="modalCreateMessage" style="top:20%;">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content b-0">
        	<form class="form-material" method="POST" action="<?php echo site_url($filez.'/updz_add_comment');?>" enctype="multipart/form-data">
        		<input type="hidden" name="param" value="<?php echo $param;?>">
						<input type="hidden" name="PC_Data" value="<?php echo $val['PC_Data'];?>">
						<input type="hidden" name="HTC_Code" value="<?php echo $val['HTC_Code'];?>">
						<input type="hidden" class="ItemCodeComment" name="Item_Code" value="">
            <div class="modal-header r-0 bg-primary">
                <h6 class="modal-title text-white text-center" id="exampleModalLabel">HANDOVER TO CUSTOMER - DETAIL ITEM - ADD COMMENT</h6>
                <a href="#" data-dismiss="modal" aria-label="Close" class="paper-nav-toggle paper-nav-white active text-white"><b>X</b></a>                   	
            </div>
            <div class="modal-body no-b">
                <label class="form-label ItemCodeCommentInfo"></label><br>
                <label class="form-label">Comment</label>
                <textarea rows="3" name="Description" class="Comment form-control"></textarea>
            </div>
            <div class="modal-footer">
                <button class="btn btn-primary l-s-1 s-12 text-uppercase"><b>Save</b></button>
            </div>
          </form>
        </div>
    </div>
</div>
<div id="temp_chk" rel="0"></div>
<script>
var ga_lengkapz = "<?php echo $ga_lengkap;?>";
var lengkap = "<?php echo $lengkap;?>";
var pc_data = "<?php echo $val['PC_Data'];?>";
var tampung_rej = Array();
$(document).ready(function() {
	/*if(ga_lengkapz) {
		$("#popupz").show();
		$("#modalCreateMessage").fadeIn();
	}*/
	/*if(ga_lengkap) alert(ga_lengkap);*/
   
   $(".chkz").click(function(){
   	var rel_x = $(this).attr("alt");
   	var val_x = $(this).val();
   	$.post("<?php echo site_url($filez.'/'.$functionz.'_set_status');?>", {idz : rel_x, akt : val_x},  function(response) {
			//alert(response);
		});
		
   	if(val_x == 2 && $(this).attr("rel") != 1) {
   		//if($(this).attr("rel") != 2) {
   			if($(".temp_rej").attr("rel").match($(this).attr("alt"))) {
   				//alert("Udah ada");
   			} else {
	   			var new_rel = $(this).attr("alt")+","+$(".temp_rej").attr("rel");
	   			$(".temp_rej").attr("rel",new_rel);
	   		}
	   	//}
   		//$(this).attr("rel", 2);
   		//alert("Please Input Reject Comment "+$(this).attr("alt"));
   		//return false;
   	} else {
   		var alt = $(this).attr("alt");
   		//Cek jika sebelumnya ud ada comment
   		if($("."+alt).attr("rel") != 1) {
   		//$("."+alt).attr("rel",0);
	   		var new_rel = $(".temp_rej").attr("rel").replace(alt+",","");
	   		$(".temp_rej").attr("rel", new_rel);
	   	}
   	}
   });
	 
	 /*if(lengkap==1) {
		 $(".btn_submit").click(function(){
		 	if(confirm('Are you sure to Save Re-Inspection?')) {
		 		$("#rein_form").submit();
		 	} else return false;
		 });
		}*/
	 $(".btn_submit").click(function(){
	 	var rel_temp_rej = $(".temp_rej").attr("rel");
	 	if(rel_temp_rej) {
	 		alert("Item Code "+rel_temp_rej+" belum ada comment");
	 		return false;
	 	}
	 });
	 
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
	 	window.location="<?php echo site_url('htc_rein/updz_detail_view/"+$(this).attr("rel")+"');?>";
	 });
	 
	 $(".btn-orange").click(function(){
		window.location="<?php echo site_url($filez.'/updz');?>";
	});
});
function validateAndConfirm(event) {
    // Check if the form is valid according to built-in HTML5 validation
    const form = event.target;
    if (!form.checkValidity()) {
        // If invalid, the browser will display its native validation messages
        // and we can stop further JS execution, letting the browser handle the UI
        return true; // Allow default submission action, so browser shows validation UI
    } else {
        // If valid, prevent the default submission first to run custom logic
        event.preventDefault(); 
        
        // Show the JavaScript confirmation dialog
        const userConfirmed = confirm("Apakah anda yakin untuk menyimpan Re-Inspection?");
        
        if (userConfirmed) {
            // If user clicks "OK" (true), manually submit the form
            form.submit();
            return true;
        } else {
            // If user clicks "Cancel" (false), the submission is halted
            return false;
        }
    }
}
</script>