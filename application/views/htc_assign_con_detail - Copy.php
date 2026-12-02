<style>
.delx{border-top:1px solid #ccc;text-align:center;cursor:pointer;}
</style>
<div class="container-fluid animatedParent animateOnce my-3">
    <div class="animated fadeInUpShort">
        <div class="card">
        	<div class="card-body p-0">
              <div class="card-box">
              		<form class="form-material" method="POST" action="<?php echo site_url($filez.'/'.$functionz.'_add');?>" enctype="multipart/form-data">
										<input type="hidden" name="id" value="<?php echo $id;?>">
										<input type="hidden" name="Item_Code" value="<?php echo $val['Item_Code'];?>">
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
					                              <input class="form-control" value="<?php echo $val['Item_Code'];?>" readonly>
					                              <label class="form-label">Item Code</label>
					                            </div>
					                        	</div>
					                        	<div class="form-group form-float">
					                            <div class="form-line">
					                              <?php
						                            $opt=GetOptLocation();
						                            ?>
						                            <input class="form-control" value="<?php echo $opt[$val['Loc_Code']] ? $opt[$val['Loc_Code']] : $val['Loc_Code'];?>" readonly>
					                              <label class="form-label">Location</label>
					                            </div>
					                        	</div>
					                        	<div class="form-group form-float">
					                            <div class="form-line">
					                              <?php
						                            $opt=GetOptElement();
						                            ?>
					                              <input class="form-control" value="<?php echo $opt[$val['EL_Code']] ? $opt[$val['EL_Code']] : $val['EL_Code'];?>" readonly>
					                              <label class="form-label">Element</label>
					                            </div>
					                        	</div>
					                        	<div class="form-group form-float">
					                            <div class="form-line">
					                              <?php
						                            $opt=GetOptDefect();
						                            ?>
					                              <input class="form-control" value="<?php echo $opt[$val['DF_Code']] ? $opt[$val['DF_Code']] : $val['DF_Code'];?>" readonly>
					                              <label class="form-label">Defect</label>
					                            </div>
					                        	</div>
					                        	<div class="form-group form-float">
						                          <div>
						                            <label class="form-label">Description</label>
						                            <textarea rows="3" id="editor1" class="form-control" readonly><?php echo isset($val['Description']) ? $val['Description'] : "";?></textarea>
						                          </div>
						                        </div>
						                        <div class="form-group form-float">
																			<div>
																				<label class="form-label">Photo</label><br>
																				<?php
																				if(isset($val['Item_Code'])) {
																					$q = GetAll("Trx_HTC_Defect_Item_Photo", array("Item_Code"=> "where/".$val['Item_Code']));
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
																		
		                            </div>
			                        </div>
				                    </div>
				                </div>
					            </div>
					            <div class="col-md-3 box-content box-content-kanan">
					            	<!--<div class="form-group form-float">
                          <div class="form-line">
                            <?php
                            $opt=GetOptStatus();
                            echo form_dropdown("Sts_Record",$opt,isset($val['Sts_Record']) ? $val['Sts_Record'] : "","class='form-control'");
                            ?>
                            <label class="form-label">Status</label>
                          </div>
                      	</div>-->
                      	<!--<div class="form-group form-float">
                          <div class="form-line"><br>
                            <?php
                            $opt_type=GetOptContractor();
                            echo form_dropdown("Ven_Code",$opt_type,"","required class='form-control select2 ' style=''");		
                            ?>
                            <label class="form-label" style="top:-5px !important;">Contractor</label>
                          </div>
                      	</div>-->
                      	<div class="form-group form-float">
					            		<div class="form-line">
                            <input name="Due_Date" type="date" min="<?php echo date("Y-m-d");?>" class="form-control" value="<?php echo isset($val2['Due_Date']) ? $val2['Due_Date'] : date("Y-m-d");?>">
                            <label class="form-label">Due Date</label>
                          </div>
                        </div>
                        <div class="form-group form-float">
                          <div class="form-line"><br>
                            <?php
                            $opt_type=GetOptWBS();
                            echo form_dropdown("WBS_Code",$opt_type,$val2['WBS_Code'],"required class='form-control select2 ' style=''");		
                            ?>
                            <label class="form-label" style="top:-5px !important;">WBS</label>
                          </div>
                      	</div>
                      	<div class="form-group form-float">
                          <div class="form-line"><br>
                            <?php
                            $opt_type=GetOptWorkScope();
                            echo form_dropdown("Work_Scope",$opt_type,$val2['Work_Scope'],"required class='form-control select2 ' style=''");		
                            ?>
                            <label class="form-label" style="top:-5px !important;">Work Scope</label>
                          </div>
                      	</div>
	                      <div class="form-group form-float">
                          <div class="form-line"><br>
                            <?php
                            $opt_type=GetOptContractor();
                            echo form_dropdown("PIC",$opt_type,$val2['PIC'],"required class='form-control select2 ' style=''");		
                            ?>
                            <label class="form-label" style="top:-5px !important;">PIC</label>
                          </div>
                      	</div>
                      	<div class="form-group form-float">
                          <div class="form-line"><br>
                            <?php
                            $opt_type=GetOptContractor();
                            echo form_dropdown("Member",$opt_type,$val2['Member'],"required class='form-control select2 ' style=''");		
                            ?>
                            <label class="form-label" style="top:-5px !important;">Member</label>
                          </div>
                      	</div>
                      	<div class="form-group float-left">
					            		<button type="submit" class="btn btn-success btn-sm w100">Simpan</button>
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
   
});
$(".delx").click(function(){
	var rel = $(this).attr("rel");
	if(confirm('Anda yakin hapus foto ini ?')) {
		$.post("<?php echo site_url($filez.'/'.$functionz.'_hapus_foto');?>", {idz : rel},  function(response) {
			$("#"+rel).hide();
		});
	} else return false;
});
</script>
<!--<script src="https://cdn.ckeditor.com/4.15.1/full/ckeditor.js"></script>
<script src="<?php echo base_url();?>assets/js/editor.js"></script>-->