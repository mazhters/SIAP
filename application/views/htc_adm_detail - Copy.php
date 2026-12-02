<div class="container-fluid animatedParent animateOnce my-3">
    <div class="animated fadeInUpShort">
        <div class="card">
        	<div class="card-body p-0">
              <div class="card-box">
              		<form class="form-material" method="POST" action="<?php echo site_url($filez.'/'.$functionz.'_add');?>" enctype="multipart/form-data">
										<input type="hidden" name="uid" value="<?php echo $id;?>">
										<input type="hidden" name="HTC_Code" value="<?php echo $val['HTC_Code'];?>">
										<input type="hidden" name="PC_Data" value="<?php echo $val['PC_Data'];?>">
										<input type="hidden" name="Doc_Type" value="<?php echo $val['Doc_Type'];?>">
										<input type="hidden" name="Flow_Type" value="ADM">
										<input type="hidden" name="Sts_Record" value="A">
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
									              		?>
					                        	<div class="form-group form-float">
					                            <div class="form-line">
					                              <input name="HTC_Code" class="form-control" value="<?php echo isset($val['HTC_Code']) ? $val['HTC_Code'] : $HTC_Code;?>" readonly>
					                              <label class="form-label">HTC Code</label>
					                            </div>
					                        	</div>
					                        	<!--<div class="form-group form-float">
					                            <div class="form-line">
					                              <input name="Company_Code" class="form-control" value="<?php echo $val['Company_Code'];?>" disabled>
					                              <label class="form-label">Company</label>
					                            </div>
					                        	</div>-->
					                        	<div class="form-group form-float">
					                            <div class="form-line">
					                              <input name="PC_Data" class="form-control" value="<?php echo $val['PC_Data'];?>" disabled>
					                              <label class="form-label">Profit Center</label>
					                            </div>
					                        	</div>
					                        	<div class="form-group form-float">
					                            <div class="form-line">
					                              <input name="PG_Data" class="form-control" value="<?php echo $val['PG_Data'];?>" disabled>
					                              <label class="form-label">Project</label>
					                            </div>
					                        	</div>
					                        	<div class="form-group form-float">
					                            <div class="form-line">
					                              <input name="Prop_Type" class="form-control" value="<?php echo $val['Prop_Type'];?>" disabled>
					                              <label class="form-label" style="top:-20px !important;">Property</label>
					                            </div>
					                        	</div>
					                        	<div class="form-group form-float">
					                            <div class="form-line">
					                              <input name="Unit_Type_Code" class="form-control" value="<?php echo $val['Unit_Type_Code'];?>" disabled>
					                              <label class="form-label" style="top:-20px !important;">Unit Type</label>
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
														<label class="form-label">Upload Signed Form</label>
														<?php
														if(isset($val['HTC_Code'])) {
															$q = GetAll("Trx_HTC_Defect_Sign_Form", array("UID"=> "where/".$id, "Flow_Type"=> "where/ADM", "Sign_Seqn"=> "order/desc", "limit"=> "0/1"));
															if($q->num_rows() > 0) {
																foreach($q->result_array() as $r) {
																	if($r['Filez']) {
																		echo '<input type="file" multiple name="filez" class="form-control" accept=".pdf,.doc,.docx">';
																		echo '<div><span class="badge badge-danger" style="margin-top: 10px;">*File harus berformat PDF, DOC atau DOCX</span><br></div>';
																		echo "<div id='".$r['HTC_Code']."_Filez' style='color:red;font-size:12px;padding:5px 5px 0px 5px;float:left;margin:0px 5px 5px 0px;'>
																		<a href='".base_url()."uploads/sign/".$r['Filez']."'><b>View Signed Form</b></a>
																		<div class='delx' rel='".$r['HTC_Code']."_Filez' alt='".$r['Filez']."'><i class='icon icon-times-circle-o'></i> Delete</div>
																		</div>";
																	}
																}
															}	else {
																echo '<input type="file" multiple name="filez" class="form-control" accept=".pdf,.doc,.docx" required>';
																echo '<div><span class="badge badge-danger" style="margin-top: 10px;">*File harus berformat PDF, DOC atau DOCX</span><br></div>';
															}
														}
														?>
														<div style="clear:both;"></div>
													</div>
												</div>
												<div class="form-group form-float">
													<div>
														<label class="form-label">BAST</label>
														<?php
														if(isset($val['HTC_Code'])) {
															if($q->num_rows() > 0) {
																foreach($q->result_array() as $r) {
																	if($r['Bast']) {
																		echo '<input type="file" multiple name="bast" class="form-control" accept=".pdf,.doc,.docx">';
																		echo '<div><span class="badge badge-danger" style="margin-top: 10px;">*File harus berformat PDF, DOC atau DOCX</span><br></div>';
																		echo "<div id='".$r['HTC_Code']."_Bast' style='color:red;font-size:12px;padding:5px 5px 0px 5px;float:left;margin:0px 5px 5px 0px;'>
																		<a href='".base_url()."uploads/sign/".$r['Bast']."'><b>View BAST</b></a>
																		<div class='delx' rel='".$r['HTC_Code']."_Bast' alt='".$r['Bast']."'><i class='icon icon-times-circle-o'></i> Delete</div>
																		</div>";
																	}
																}
															}	else {
																echo '<input type="file" multiple name="bast" class="form-control" accept=".pdf,.doc,.docx" required>';
																echo '<div><span class="badge badge-danger" style="margin-top: 10px;">*File harus berformat PDF, DOC atau DOCX</span><br></div>';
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
                            echo form_dropdown("Sts_Record",$opt,isset($val['Sts_Record']) ? $val['Sts_Record'] : "","class='form-control'");
                            ?>
                            <label class="form-label" style="top:-20px !important;">Status</label>
                          </div>
                      	</div>-->
	                      <div class="form-group float-right">
					            		<button name="Draft" type="submit" class="btn btn-primary btn-sm w100" value="1">Save to Draft</button>
					            		<br><br>
					            		<button name="Submit" type="submit" class="btn btn-success btn-sm w100" value="1">Submit</button>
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
$(".delx").click(function(){
	var rel = $(this).attr("rel");
	var alt = $(this).attr("alt");
	if(confirm('Anda yakin hapus file ini ?')) {
		$.post("<?php echo site_url($filez.'/'.$functionz.'_hapus_file');?>", {idz : rel, filex : alt},  function(response) {
			$("#"+rel).hide();
		});
	} else return false;
});
$(".btn-success").click(function(){
	var con = confirm('Anda yakin submit Defect ini?');
	if(con) return true;
	else return false;
});
</script>