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
										<input type="hidden" name="Item_Code" value="<?php echo $param;?>">
										<input type="hidden" name="HTC_Code" value="<?php echo $param2;?>">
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
					                              <input name="Item_FU_Code" class="form-control" value="<?php echo isset($val['Item_FU_Code']) ? $val['Item_FU_Code'] : $Item_FU_Code;?>" readonly>
					                              <label class="form-label">Item FU Code</label>
					                            </div>
					                        	</div>
					                        	<div class="form-group form-float">
						                          <div>
						                            <label class="form-label">Description</label>
						                            <textarea rows="5" id="editor1" name="Description" class="form-control"><?php echo isset($val['Description']) ? $val['Description'] : "";?></textarea>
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
														<?php
														if(isset($val['Item_FU_Code'])) {
															$q = GetAll("Trx_HTC_Defect_Item_Con_FU_Photo", array("Item_FU_Code"=> "where/".$val['Item_FU_Code']));
															foreach($q->result_array() as $r) {
																echo "<div id='".$r['Item_FU_Photo_Code']."' style='color:red;font-size:12px;padding:5px 5px 0px 5px;float:left;border:2px solid #ccc;margin:0px 5px 5px 0px;'>
																<img src='".base_url($folder_upload.'/'.$r['Photo'])."' style='padding:0px 5px 5px 0px;height: 100px;'>
																<div class='delx' rel='".$r['Item_FU_Photo_Code']."'><i class='icon icon-times-circle-o'></i> Delete</div>
																</div>";
															}
														}
														?>
														<div style="clear:both;"></div>
													</div>
												</div>
												<div class="form-group form-float">
                          <div class="form-line">
                            <?php
                            $opt=GetOptStatus();
                            echo form_dropdown("Sts_Record",$opt,isset($val['Sts_Record']) ? $val['Sts_Record'] : "","class='form-control'");
                            ?>
                            <label class="form-label" style="top:-20px !important;">Status</label>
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