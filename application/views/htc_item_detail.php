<style>
.delx{border-top:1px solid #ccc;text-align:center;cursor:pointer;}
</style>
<div class="container-fluid animatedParent animateOnce my-3">
    <div class="animated fadeInUpShort">
        <div class="card">
        	<div class="card-body p-0">
              <div class="card-box">
              	<?php
              	$pg = GetPGFromPC($pc);
              	$opt_pc=GetOptProfitCenter();
						  	$opt_pt=GetOptProperty();
						  	$uc = $ut;
              	$ut = GetValue("Unit_Type_Code","ST_Unit_PC",array("Unit_Code"=> "where/".$uc));
						  	?>
              		<form class="form-material" method="POST" action="<?php echo site_url($filez.'/'.$functionz.'_add');?>" enctype="multipart/form-data" onSubmit="javascript:validateAndConfirm(event);">
										<input type="hidden" name="UID" value="<?php echo $id;?>">
										<input type="hidden" name="UID_List" value="<?php echo $param;?>">
										<input type="hidden" name="HTC_Code" value="<?php echo $htc;?>">
										<input type="hidden" name="PC_Data" value="<?php echo $pc;?>">
										<input type="hidden" name="PG_Data" value="<?php echo $pg;?>">
										<input type="hidden" name="Prop_Type" value="<?php echo $pt;?>">
										<input type="hidden" name="Unit_Type_Code" value="<?php echo $ut;?>">
										<input type="hidden" name="Unit_Code" value="<?php echo $uc;?>">
										<input type="hidden" name="Doc_Type" value="<?php echo $dt;?>">
										<input type="hidden" name="Flow_Type" value="CSI">
										<input type="hidden" name="Item_Code" value="<?php echo $val['Item_Code'];?>">
										<input type="hidden" name="Sts_Record" value="A">
										<input type="hidden" name="finish" value="<?php echo $finish;?>">
										<input type="hidden" name="TempPhoto" class="PhotoTemp" value="">
										<div class="row">
	                		<div class="col-md-8 box-content">
					                <div class="no-b">
				                    <div class="no-p card-body-tab">
			                        <div class="tab-content" id="v-pills-tabContent1">
		                            <div class="tab-pane fade active show" id="w2-tab1" role="tabpanel" aria-labelledby="w2-tab1">
		                                <?php
									              		$pesan = $this->session->flashdata("message");
									              		if($pesan) {
									              			$exp = explode("-", $pesan);
									              			echo "<div class='pesan_form form-group form-float btn-".$exp[0]."'>".$exp[1]."</div>";
									              		}
									              		$pg_name = GetValue("PG_Name","MST_Project_Group",array("PG_Code"=> "where/".$pg));
									              		?>
									              		<div style="padding:15px 0px;margin-bottom:20px;">
																			<table width="100%">
																				<tr><td>Project</td><td> : <b><?php echo $pg_name;?></b></td><td width="100">HTC Code</td><td> : <b><?php echo $htc;?></b></td></tr>
																				<tr><td width="100">Profit Center</td><td> : <b><?php echo $opt_pc[$pc];?></b></td><td>Unit</td><td> : <b><?php echo $uc;?></b></td></tr>
																			</table>
																		</div>
					                        	<!--<div class="form-group form-float">
					                            <div class="form-line">
					                              <input name="Item_Code" class="form-control" value="<?php echo isset($val['Item_Code']) ? $val['Item_Code'] : $Item_Code;?>" readonly>
					                              <label class="form-label">Item Code</label>
					                            </div>
					                        	</div>-->
					                        	<div class="form-group form-float">
					                            <div class="form-line">
					                              <?php
					                              $ec = GetECFromPC($pc);
					                              $opt=GetOptLocationLabel($ec,$pg,$pc,$pt,$uc);
					                              $paramx = $ec."mz".$pg."mz".$pc."mz".$pt."mz".$uc;
					                              if($val['Loc_Code']=="L0999") {
						                            	//$val['EL_Code'] = $val['EL_Code']." - ".$val['EL_Name'];
						                            	$opt['L0999 - '.$val['Loc_Name']] = $val['Loc_Name'];
						                            	//print_mz($opt);
						                            	unset($opt['L0999']);
						                            }
						                            echo form_dropdown("Loc_Code",$opt,isset($val['Loc_Code']) ? $val['Loc_Code']." - ".$val['Loc_Name'] : "","id='loc' class='form-control' required");
						                            ?>
					                              <label class="form-label" style="top:-20px !important;">Location</label>
					                            </div>
					                        	</div>
					                        	<div class="form-group form-float">
					                            <div class="form-line">
					                              <?php
						                            $opt=GetOptElementLabel();
						                            if($val['EL_Code']=="E9999") {
						                            	//$val['EL_Code'] = $val['EL_Code']." - ".$val['EL_Name'];
						                            	$opt['E9999 - '.$val['EL_Name']] = $val['EL_Name'];
						                            	unset($opt['E9999']);
						                            }
						                            echo form_dropdown("EL_Code",$opt,isset($val['EL_Code']) ? $val['EL_Code']." - ".$val['EL_Name'] : "","id='elm' class='form-control select2' required");
						                            ?>
					                              <label class="form-label" style="top:-20px !important;">Element</label>
					                            </div>
					                        	</div>
					                        	<div class="form-group form-float">
					                            <div class="form-line">
					                              <?php
						                            $opt=GetOptDefectLabel();
						                            if($val['DF_Code']=="D9999") {
						                            	//$val['DF_Code'] = $val['DF_Code']." - ".$val['DF_Name'];
						                            	$opt['D9999 - '.$val['DF_Name']] = $val['DF_Name'];
						                            	unset($opt['D9999']);
						                            }
						                            echo form_dropdown("DF_Code",$opt,isset($val['DF_Code']) ? $val['DF_Code']." - ".$val['DF_Name'] : "","id='def' class='form-control select2' required");
						                            ?>
					                              <label class="form-label" style="top:-20px !important;">Defect</label>
					                            </div>
					                        	</div>
					                        	<div class="form-group form-float">
						                          <div>
						                            <label class="form-label">Description</label>
						                            <textarea rows="5" id="editor1" maxlength="200" name="Description" class="form-control" requiredz><?php echo isset($val['Description']) ? $val['Description'] : "";?></textarea>
						                          </div>
						                        </div>
		                            </div>
			                        </div>
				                    </div>
				                </div>
					            </div>
					            <div class="col-md-3 box-content box-content-kanan">
					            	<div class="form-group form-float">
					            		<?php
					            		$q = GetAll("Trx_HTC_Defect_Item_Photo", array("Item_Code"=> "where/".$val['Item_Code'], "PC_Data"=> "where/".$val['PC_Data'], "Sts_Record"=> "where/A"));
					            		$regz = $q->num_rows()==0 ? "required" : "";
													?>
													<div>
														<label class="form-label">Photo</label>
														<input type="file" multiple name="photos[]" class="form-control addimage" accept=".jpg,.jpeg,.png" <?php echo $regz;?>>
														<div><span class="badge badge-danger" style="margin-top: 10px;">*File harus berformat JPG, JPEG, atau PNG</span><br><br></div>
														<?php
														if(isset($val['Item_Code'])) {
															$jum_photo = $id ? 0 : 1;
															foreach($q->result_array() as $r) {
																$jum_photo++;
																//$ext = pathinfo($r['Photo'], PATHINFO_EXTENSION);
																//if(!$ext) $r['Photo'] .= $r['File_Ext'];
																$img = GetImage($r['Photo'],$r['File_Path']);
																echo "<div id='".$r['Item_Photo_Code']."' style='color:red;font-size:12px;padding:5px 5px 0px 5px;float:left;border:2px solid #ccc;margin:0px 5px 5px 0px;'>
																".$img."
																<div class='delx' rel='".$r['Item_Photo_Code']."'><i class='icon icon-times-circle-o'></i> Delete</div>
																</div>";
															}
														}
														?>
														<div style="clear:both;"></div>
													</div>
												</div>
												<!--<div class="form-group form-float">
                          <div class="form-line">
                            <?php
                            $opt=GetOptStatus();
                            echo form_dropdown("Sts_Record",$opt,isset($val['Sts_Record']) ? $val['Sts_Record'] : "","required class='form-control'");
                            ?>
                            <label class="form-label" style="top:-20px !important;">Status</label>
                          </div>
                      	</div>-->
	                      <input type="hidden" class="JumPhoto" value="<?php echo $jum_photo;?>">
												<div class="form-group float-right">
					            		<button name="Draft" type="submit" class="btn btn-primary btn-sm w100" value="1">Save</button>
					            		<br><br>
					            		<button name="Cancel" type="button" class="btn btn-danger btn-sm w100" value="1">Cancel</button>
					            		<br><br>
					            		<button name="Back" type="button" class="btn btn-orange btn-sm w100" value="1">Back</button>
					            		<!--<br><br>
					            		<button name="Submit" type="submit" class="btn btn-success btn-sm w100" value="1">Submit</button>-->
					            	</div>
					            </div>
	                  </div>
	                </form>
                </div>
          </div>
        </div>
    </div>
</div>
<script>
$(document).ready(function() {
   $('#loc').select2({
 		ajax: {
	    url: "<?php echo site_url($filez.'/'.$functionz.'_opt/MST_Location/Loc/'.$paramx);?>",
	  }
   });
   
   $('#elm').select2({
 		ajax: {
	    url: "<?php echo site_url($filez.'/'.$functionz.'_opt/MST_Element/EL');?>",
	  }
   }).on('change', function(e) {
    var data = ($("#elm option:selected").val());
    $('#def').select2({
	 		ajax: {
		    url: "<?php echo site_url($filez.'/'.$functionz.'_opt/ST_Defect/DF/?xxx="+encodeURIComponent(data)+"');?>",
		  }
	   });
   });
   
   var data = ($("#elm option:selected").val());
   $('#def').select2({
 		ajax: {
	    url: "<?php echo site_url($filez.'/'.$functionz.'_opt/ST_Defect/DF/?xxx="+encodeURIComponent(data)+"');?>"
	  }
   });
});
$(".delx").click(function(){
	var rel = $(this).attr("rel");
	var new_val = $(".PhotoTemp").val();
	var val_jum = $(".JumPhoto").val() - 1;
	$(".PhotoTemp").val(new_val+"xxx"+rel);
	$("#"+rel).hide();
	$(".JumPhoto").val(val_jum);
	if(val_jum==0) $(".addimage").attr("required", true);
	/*if(confirm('Anda yakin hapus foto ini ?')) {
		$.post("<?php echo site_url($filez.'/'.$functionz.'_hapus_foto');?>", {idz : rel},  function(response) {
			$("#"+rel).hide();
		});
	} else return false;*/
});
$(".btn-primary").click(function(){
	var new_val = $(".PhotoTemp").val();
	if(new_val) {
		if(confirm('Anda yakin delete foto ini?')) {
			return true;
		} else return false;
	}
});
$(".btn-danger").click(function(){
	if(confirm('Anda yakin untuk membatalkan perubahan di <?php echo $htc;?> ?')) {
		var param = "<?php echo $param;?>";
		window.location.reload();
	}
});
$(".btn-orange").click(function(){
	if(confirm('Anda yakin untuk tidak menyimpan perubahan di <?php echo $htc;?> ?')) {
		var param = "<?php echo $param;?>";
		var finish = "<?php echo $finish;?>";
		/*window.location="<?php echo site_url($filez.'/htc_item/"+param+"');?>";*/
		if(finish) window.location="<?php echo site_url($filez.'/htc_item/"+param+"/sign');?>";
		else window.location="<?php echo site_url($filez.'/htc_item/"+param+"');?>";
	}
});
function validateAndConfirm(event) {
    const form = event.target;
    if (!form.checkValidity()) {
        return true;
    } else {
        event.preventDefault(); 
        const userConfirmed = confirm('Anda yakin untuk menyimpan perubahan di <?php echo $htc;?> ?');
        if (userConfirmed) {
            form.submit();
            return true;
        } else {
            return false;
        }
    }
}
</script>