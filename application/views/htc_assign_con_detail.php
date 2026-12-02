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
        	<div class="col-md-12 p-b-20 text-red text-center">
        		<div class="tbl-cell tbl-cell-title btn-info btn btn-label text-left">
							<?php echo strtoupper($labelz);?>
						</div>
        	</div>
        	<form id="form_rsa" method="POST" action="<?php echo site_url('htc_assign_con/htc_assign_set');?>">
        		<input type="hidden" name="PC_Data" value="<?php echo $val['PC_Data'];?>">
        		<input type="hidden" name="HTC_Code" value="<?php echo $val['HTC_Code'];?>">
        		<input type="hidden" name="uid" value="<?php echo $param;?>">
        		<?php
        		$opt_pc=GetOptProfitCenter();
        		?>
	        	<div class="card-body p-0">
	        		<table class="detail_defect">
	        			<tr><th colspan="9"><h5>Defect Details</h5></th></tr>
	        			<tr><th width="100" style="padding-top:10px;">Project</th><td>:</td><td><?php echo GetValue("PG_Name","MST_Project_Group",array("PG_Code"=> "where/".$val['PG_Data']));?></td><th width="100">HTC Code</th><td width="10">:</td><td><?php echo $val['HTC_Code'];?></td><th width="100">Defect Status</th><td width="10">:</td><td>Pending Assignment</td></tr>
	        			<tr><th style="padding-top:10px;">Profit Center</th><td>:</td><td><?php echo $opt_pc[$val['PC_Data']];?></td><th>Unit</th><td>:</td><td><?php echo GetValue("Unit_Type_Code","TRX_HTC_Defect_List",array("HTC_Code"=> "where/".$val['HTC_Code'], "PC_Data"=> "where/".$val['PC_Data']));?></td></tr>
	        			<tr></tr>
	        		</table>
	          	
	          	<div class="col-md-12" style="padding:0px;margin-top:40px;">
	          		<div style="margin-bottom:5px;"><h5>Group Assignment</h5></div>
	          		<div class="row" style="padding:0px;margin-top:10px;">
	          			<div class="col-md-6">WBS<br>
	          				<?php
	          				$ga_lengkap = $this->session->flashdata("ga_lengkap");
	                  $opt_wbs_d=GetOptWBS();
	                  echo form_dropdown("Con_WBS_D",$opt_wbs_d,'',"class='select2' style='width:50%;'");
	                  ?>
	                </div>
	          			<div class="col-md-6">Contractor<br>
	          				<?php
	          				$opt_ven=GetOptContractor($val['PG_Data']);
	                  echo form_dropdown("Ven_Code",$opt_ven,'',"id='conz' class='select2' style='width:50%;'");
	                  ?>
	                </div>
	          		</div>
	          	</div>
	          	<div class="col-md-12" style="padding:0px;margin-top:10px;">
	          		<div class="row">
	          			<div class="col-md-6">Work Scope<br>
	          				<?php
	                  $opt_ws=GetOptWorkScope();
	                  echo form_dropdown("Work_Scope",$opt_ws,'',"class='select2' style='width:50%;'");
	                  ?>
	                </div>
	          			<div class="col-md-6">Main PIC<br>
	          				<?php
	                  $opt_pic=GetOptMainPIC();
	                  //unset($opt_pic['']);//multiple
	                  echo form_dropdown("Main_PIC",$opt_pic,''," id='mainpic' class='select2' style='width:50%;'");
	                  ?>
	                </div>
	          		</div>
	          	</div>
	        		
	        		<!-- List Item -->
	        		<table class="detail_defect_list">
	        			<?php
	        			$no=0;$dis="";
	        			$opt_loc=GetOptLocationName();
							  $opt_el=GetOptElement();
							  $opt_df=GetOptDefect();
							  $opt_wbs_d['-']=$opt_ws['-']=$opt_ven['-']=$opt_pic['-'] = "-";
	        			if($val_list->num_rows() > 0) {
	        				//echo "<thead><tr><th style='width:40px;'>No</th><th>Item Code</th><th>Location</th><th>Element</th><th>Defect</th><th>Group Assignment</th><th style='text-align:center;'>Action <input type='checkbox' class='chk_all'></th></tr></thead>";
	        				echo "<tr><th style='width:40px;'>No</th><th>Item Code</th><th>Location</th><th>Element</th><th>Defect</th><th>Group Assignment</th><th style='text-align:center;'>Action <input type='checkbox' class='chk_all'></th></tr>";
	        				//for($i=1;$i<=10;$i++) {
			        		foreach($val_list->result_array() as $vl) {
			        			//Cek Flow Type
			        			$ft = GetValue("Flow_Type","Trx_HTC_Apv",array("Item_Code"=> "where/".$vl['Item_Code'], "PC_Data"=> "where/".$vl['PC_Data']));
			        			if($ft=="RSA") {
				        			$no++;
				        			$grup = "";$vaz=1;
				        			if(!$vl['Con_WBS_D'] || !$vl['Work_Scope'] || !$vl['Ven_Code'] || $vl['Con_WBS_D']=="-" || $vl['Work_Scope']=="-" || $vl['Ven_Code']=="-") $vaz=2;
				        			if($vl['Con_WBS_D']) {$exp=explode(" - ",$opt_wbs_d[$vl['Con_WBS_D']]);$grup .= "<b>WBS</b> : ".$exp[0];}
				        			if($vl['Work_Scope']) $grup .= "<br><b>Work Scope</b> : ".$opt_ws[$vl['Work_Scope']];
				        			if($vl['Ven_Code']) {
				        				$grup .= "<br><b>Contractor</b> : ".$opt_ven[$vl['Ven_Code']];
				        				$qq = GetAll("Trx_HTC_Defect_Item_Con_PIC",array("Ven_Code"=> "where/".$vl['Ven_Code'], "Item_Code"=> "where/".$vl['Item_Code'], "PC_Data"=> "where/".$vl['PC_Data']));
				        				if($qq->num_rows() > 0) {
					        				foreach($qq->result_array() as $rr) {
					        					$grup .= "<br><b>Main PIC</b> : ".$opt_pic[$rr['Ven_PIC_Email']];
					        				}
					        			} else {
					        				$grup .= "<br><b>Main PIC</b> : -";
					        				$vaz=2;
					        			}
				        			}
				        			//if($vl['Ven_PIC_Email']) $grup .= "<br><b>Main PIC</b> : ".$opt_pic[$vl['Ven_PIC_Email']];
				        			//if(!$grup) $dis="disabled";
				        			echo "<tr>";
				        			echo "<td class='tengah' style='width:40px;'>".$no."</td>";
				        			echo "<td class='tengah'>".$vl['Item_Code']."</td>";
				        			//echo "<td>".$opt_loc[$vl['Loc_Code']]."</td>";
				        			echo "<td>".$vl['Loc_Name']."</td>";
				        			if($vl['EL_Code']=="E9999") {
				        				//echo "<td>".$opt_el[$vl['EL_Code']]." (".$vl['EL_Name'].")</td>";
				        				echo "<td>".$vl['EL_Name']."</td>";
				        			} else echo "<td>".$vl['EL_Name']."</td>";
				        			//echo "<td>".$opt_el[$vl['EL_Code']]."</td>";
				        			if($vl['DF_Code']=="D9999") {
				        				//echo "<td>".$opt_df[$vl['DF_Code']]." (".$vl['DF_Name'].")</td>";
				        				echo "<td>".$vl['DF_Name']."</td>";
				        			} else echo "<td>".$vl['DF_Name']."</td>";
				        			//echo "<td>".$opt_df[$vl['DF_Code']]."</td>";
				        			//Cek Reject
				        			$rj = GetValue("Sts_Apv","Trx_HTC_Defect_Item_Con_FU",array("Item_Code"=> "where/".$vl['Item_Code'], "PC_Data"=> "where/".$vl['PC_Data'], "Item_FU_Code"=> "order/desc", "limit"=> "0/1"));
				        			if($rj=="R" && $rj) {
				        				$rj_desc = GetValue("Description","Trx_HTC_Defect_Item_Con_FU",array("Item_Code"=> "where/".$vl['Item_Code'], "PC_Data"=> "where/".$vl['PC_Data'], "Item_FU_Code"=> "order/desc", "limit"=> "0/1"));
				        				$grup .= "<br>Reject : <span style='color:#ed91a8;'>".$rj_desc."</span>";
				        			}
				        			echo "<td>".$grup."</td>";
				        			if($vaz==2) echo "<td style='text-align:center;background:#ed91a8;'><input type='checkbox' value='".$vaz."' class='chkz' name='chk[".$vl['Item_Code']."]' style='margin-right:0px !important;'></td>";
				        			else echo "<td style='text-align:center;'><input type='checkbox' value='".$vaz."' class='chkz' name='chk[".$vl['Item_Code']."]' style='margin-right:0px !important;'></td>";
				        			echo "</tr>";
				        		}
			        		}
			        		//}			        		
			        	}
		        		?>
		        	</table>
		        	<div style="text-align:center;margin:50px 0px;">
		        		<button type='button' name='back' class='btn btn-orange btn-sm' style='width:100px;margin-right:100px;'>Back</button>
			        	<button type='submit' name='set' value='1' class='btn btn-primary btn-sm' style='width:100px;margin-right:100px;'>Set</button>
			        	<button type='submit' name='assign' value='1' class='btn btn-success btn-sm' style='width:100px;' disabled>Submit</button>
			        </div>
	          </div>
	        </form>
        </div>
    </div>
</div>
<div id="popupz" style="display:none;">
	<div class="modal" id="modalCreateMessage" tabindex="-1" role="dialog" aria-labelledby="modalCreateMessage" style="top:30%;">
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
<div id="temp_chk" rel="0"></div>
<script>
var ga_lengkapz = "<?php echo $ga_lengkap;?>";
$(document).ready(function() {
	if(ga_lengkapz) {
		$("#popupz").show();
		$("#modalCreateMessage").fadeIn();
	}
	/*if(ga_lengkap) alert(ga_lengkap);*/
   $('#conz').select2({
 		
   }).on('change', function(e) {
   	$("#mainpic").val("");
    var data = $("#conz option:selected").val();
    $('#mainpic').select2({
	 		ajax: {
		    url: "<?php echo site_url($filez.'/'.$functionz.'_opt/ST_Vendor_PIC/"+data+"');?>",
		  }
	   });
   });
   $('#mainpic').select2({
   	ajax:{}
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
   
   $('.chk_all').click(function () {
		if($(this).prop("checked")) {
			$(".chkz").prop("checked", true);
			$(".btn-success").attr("disabled", false);
		} else {
			$(".chkz").prop("checked", false);
			$(".btn-success").attr("disabled", true);
		}
	 });
	 
	 $(".paper-nav-white").click(function(){
	 	$("#popupz").hide();
	 });
	 
	 $(".btn-success").click(function(){
	 	if(confirm('Anda yakin untuk sumbit Assignment?')) {
	 		$("#form_rsa").submit();
	 	} else return false;
	 });
		$(".btn-orange").click(function(){
			window.location="<?php echo site_url($filez);?>";
		});
});
</script>