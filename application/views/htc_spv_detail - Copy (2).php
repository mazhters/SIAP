<style>
.delx{border-top:1px solid #ccc;text-align:center;cursor:pointer;}
</style>
<div class="container-fluid animatedParent animateOnce my-3">
    <div class="animated fadeInUpShort">
        <div class="card">
        	<div class="card-body p-0">
              <div class="card-box">
              		<form id="con_detail" class="form-material" method="POST" action="<?php echo site_url($filez.'/'.$functionz.'_add');?>" enctype="multipart/form-data">
										<input type="hidden" name="id" value="<?php echo $id;?>">
										<input type="hidden" name="PC_Data" value="<?php echo $val['PC_Data'];?>">
										<input type="hidden" name="HTC_Code" value="<?php echo $val['HTC_Code'];?>">
										<input type="hidden" name="Item_Code" value="<?php echo $val['Item_Code'];?>">
										<input type="hidden" name="Ven_Code" value="<?php echo $val3['Ven_Code'];?>">
										<input type="hidden" name="Ven_PIC_Email" value="<?php echo $val3['Ven_PIC_Email'];?>">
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
									              		echo "<a href='#' onClick='javascript:history.go(-1)'>< Back</a><br><br>";
									              		?>
									              		<div class="row">
					                        	<div class="form-group form-float col-md-6">
					                            <div class="form-line">
					                              <?php
						                            $opt=GetOptProfitCenter();
						                            ?>
						                            <input class="form-control" value="<?php echo $opt[$val['PC_Data']] ? $opt[$val['PC_Data']] : $val['PC_Data'];?>" readonly>
					                              <label class="form-label">Profit Center</label>
					                            </div>
					                        	</div>
					                        	<div class="form-group form-float col-md-6">
					                            <div class="form-line">
					                              <?php
						                            $opt=GetOptProperty();
						                            ?>
						                            <input class="form-control" value="<?php echo $opt[$val['Prop_Type']] ? $opt[$val['Prop_Type']] : $val['Prop_Type'];?>" readonly>
					                              <label class="form-label">Property</label>
					                            </div>
					                        	</div>
					                        	<div class="form-group form-float col-md-6">
					                            <div class="form-line">
					                              <?php
						                            $opt=GetOptUnit();
						                            ?>
						                            <input class="form-control" value="<?php echo $opt[$val['Unit_Type_Code']] ? $opt[$val['Unit_Type_Code']] : $val['Unit_Type_Code'];?>" readonly>
					                              <label class="form-label">Unit</label>
					                            </div>
					                        	</div>
					                        	<div class="form-group form-float col-md-6">
					                            <div class="form-line">
					                              <?php
						                            $opt=GetOptLocationName();
						                            ?>
						                            <input class="form-control" value="<?php echo $opt[$val['Loc_Code']] ? $opt[$val['Loc_Code']] : $val['Loc_Code'];?>" readonly>
					                              <label class="form-label">Location</label>
					                            </div>
					                        	</div>
					                        	<div class="form-group form-float col-md-6">
					                            <div class="form-line">
					                              <?php
						                            $opt=GetOptElement();
						                            ?>
					                              <input class="form-control" value="<?php echo $opt[$val['EL_Code']] ? $opt[$val['EL_Code']] : $val['EL_Code'];?>" readonly>
					                              <label class="form-label">Element</label>
					                            </div>
					                        	</div>
					                        	<div class="form-group form-float col-md-6">
					                            <div class="form-line">
					                              <?php
						                            $opt=GetOptDefect();
						                            ?>
					                              <input class="form-control" value="<?php echo $opt[$val['DF_Code']] ? $opt[$val['DF_Code']] : $val['DF_Code'];?>" readonly>
					                              <label class="form-label">Defect</label>
					                            </div>
					                        	</div>
					                        	<div class="form-group form-float col-md-12">
																			<div>
																				<label class="form-label">Photo Before</label><br>
																				<?php
																				if(isset($val['Item_Code'])) {
																					$q = GetAll("Trx_HTC_Defect_Item_Photo", array("PC_Data"=> "where/".$val['PC_Data'], "Item_Code"=> "where/".$val['Item_Code']));
																					foreach($q->result_array() as $r) {
																						$img = file_exists($folder_upload.'/'.$r['Photo']) ? "<img src='".base_url($folder_upload.'/'.$r['Photo'])."' style='padding:0px 5px 5px 0px;height: 100px;'>" : "<img src='https://fauzanrabbani.com:8444/api/v1/defect-items/".$id."/photos/".$r['Photo']."' style='padding:0px 5px 5px 0px;height: 100px;'>";
																						echo "<div id='".$r['Item_Photo_Code']."' style='color:red;font-size:12px;padding:5px 5px 0px 5px;float:left;border:2px solid #ccc;margin:0px 5px 5px 0px;'>
																						".$img."
																						<!--<div class='delx' rel='".$r['Item_Photo_Code']."'><i class='icon icon-times-circle-o'></i> Delete</div>-->
																						</div>";
																					}
																				}
																				?>
																				<div style="clear:both;"></div>
																			</div>
																		</div>
																		<div class="form-group form-float col-md-12">
						                          <div class="form-line">
					                              <input class="form-control" value="<?php echo isset($val['Description']) ? $val['Description'] : "";?>" readonly>
					                              <label class="form-label">Keterangan</label>
					                            </div>
					                          </div>
					                          <div class="form-group form-float col-md-12">
																			<div>
																				<label class="form-label">Photo After</label><br>
																				<?php
																				if(isset($val2['Item_FU_Code'])) {
																					$q = GetAll("Trx_HTC_Defect_Item_Con_FU_Photo", array("Item_FU_Code"=> "where/".$val2['Item_FU_Code']));
																					foreach($q->result_array() as $r) {
																						$img = file_exists($folder_upload.'/'.$r['Photo']) ? "<img src='".base_url($folder_upload.'/'.$r['Photo'])."' style='padding:0px 5px 5px 0px;height: 100px;'>" : "<img src='https://fauzanrabbani.com:8444/api/v1/defect-items/".$id."/photos/".$r['Photo']."' style='padding:0px 5px 5px 0px;height: 100px;'>";
																						echo "<div id='".$r['Item_FU_Photo_Code']."' style='color:red;font-size:12px;padding:5px 5px 0px 5px;float:left;border:2px solid #ccc;margin:0px 5px 5px 0px;'>
																						".$img."
																						<!--<div class='delx' rel='".$r['Item_FU_Photo_Code']."'><i class='icon icon-times-circle-o'></i> Delete</div>-->
																						</div>";
																					}
																				}
																				?>
																				<div style="clear:both;"></div>
																			</div>
																		</div>
																		<div class="form-group form-float col-md-12">
						                          <div class="form-line">
					                              <input class="form-control" value="<?php echo isset($val2['Description']) ? $val2['Description'] : "";?>" readonly>
					                              <label class="form-label">Keterangan</label>
					                            </div>
					                          </div>
						                      	</div>
		                            </div>
			                        </div>
				                    </div>
				                </div>
					            </div>
					            <div class="col-md-3 box-content box-content-kanan">
					            	<div class="form-group form-float">
													<div>
														<label class="form-label">Photo</label>
														<input type="file" multiple name="photos[]" class="form-control" accept=".jpg,.jpeg,.png">
														<div><span class="badge badge-danger" style="margin-top: 10px;">*File harus berformat JPG, JPEG, atau PNG</span><br><br></div>
														<div style="clear:both;"></div>
													</div>
												</div>
                        <div class="form-group form-float">
                          <div>
                            <label class="form-label">Komentar</label>
                            <textarea rows="3" id="editor1" name="Description" class="form-control"></textarea>
                          </div>
                        </div>
                      	<div class="form-group float-left">
					            		<!--<button name="Draft" type="submit" class="btn btn-primary btn-sm w100" value="1">Save to Draft</button>
					            		<br><br>-->
				            			<button name="Submit" type="submit" class="btn btn-success btn-sm w100" value="1">Submit</button>
				            			<br><br>
				            			<div class="cls_rjk" style="display:none;">
				            			<?php
				            			$rjk = GetAll("ST_Reject_Default", array("Doc_Type"=> "where/HTC", "Flow_Type"=> "where/APV"));
				            			if($rjk->num_rows() > 0) {
				            				if($rjk->num_rows()==1) {
				            					echo "<input type='hidden' name='rjk_seqn' value='".$rjk->result_array()[0]['Apv_Seqn_To']."'>";
				            				} else {
				            					echo "Reject to : <select name='rjk_seqn' class='form-control' style='margin-bottom:10px;'>";
				            					foreach($rjk->result_array() as $r) {
				            						echo "<option value='".$r['Apv_Seqn_To']."'>".$r['Flow_Type_To']." (".$r['Apv_Seqn_To'].")</option>";
				            					}
				            					echo "</select>";
				            				}
				            			}
				            			?>
				            			</div>
				            			<button name="Reject" type="submit" class="btn btn_next btn-danger btn-sm w100" value="1" disabled>Reject</button>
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
   if($("#editor1").val()) {
   	$(".btn_next").attr("disabled", false);
   } else $(".btn_next").attr("disabled", true);
   
   $("#editor1").change(function(){
   	if($("#editor1").val()) {
	   	$(".btn_next").attr("disabled", false);
	   	$(".cls_rjk").show();
	   } else {
	   	$(".btn_next").attr("disabled", true);
	   	$(".cls_rjk").hide();
	  }
   });
});
$(".delx").click(function(){
	var rel = $(this).attr("rel");
	if(confirm('Anda yakin hapus foto ini ?')) {
		$.post("<?php echo site_url($filez.'/'.$functionz.'_hapus_foto');?>", {idz : rel},  function(response) {
			$("#"+rel).hide();
		});
	} else return false;
});
$(".btn-success").click(function(){
	if(confirm('Anda yakin Approve Defect ini ?')) {
		$("#con_detail").submit();
	} else return false;
});
$(".btn-danger").click(function(){
	if(confirm('Anda yakin Reject Defect ini ?')) {
		$("#con_detail").submit();
	} else return false;
});
</script>
<!--<script src="https://cdn.ckeditor.com/4.15.1/full/ckeditor.js"></script>
<script src="<?php echo base_url();?>assets/js/editor.js"></script>-->