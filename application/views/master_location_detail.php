<div class="container-fluid animatedParent animateOnce my-3">
    <div class="animated fadeInUpShort">
        <div class="card">
        	<div class="card-body p-0">
              <div class="card-box">
              		<form class="form-material" method="POST" action="<?php echo site_url($filez.'/'.$functionz.'_add');?>" enctype="multipart/form-data">
										<input type="hidden" name="id" value="<?php echo $id;?>">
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
					                              <input name="Prop_Type" class="form-control" value="<?php echo isset($val['Prop_Type']) ? $val['Prop_Type'] : "";?>">
					                              <label class="form-label">Property Type</label>
					                            </div>
					                        	</div>
					                        	<div class="form-group form-float">
					                            <div class="form-line">
					                              <input name="Loc_Code" class="form-control" value="<?php echo isset($val['Loc_Code']) ? $val['Loc_Code'] : "";?>">
					                              <label class="form-label">Locaction Code</label>
					                            </div>
					                        	</div>
					                        	<div class="form-group form-float">
					                            <div class="form-line">
					                              <input name="Loc_Name" class="form-control" value="<?php echo isset($val['Loc_Name']) ? $val['Loc_Name'] : "";?>">
					                              <label class="form-label">Locaction Name</label>
					                            </div>
					                        	</div>
		                            </div>
			                        </div>
				                    </div>
				                </div>
					            </div>
					            <div class="col-md-3 box-content box-content-kanan">
					            	<div class="form-group form-float float-left">
						            	<div class="float-left">
						            		Status
							            	<div class="material-switch float-right">
			                          <input id="someSwitchOptionSuccess" name="Sts_Record" type="checkbox" value="A" <?php echo isset($val['Sts_Record']) && $val['Sts_Record']=="A" ? "checked=checked" : "";?>>
			                          <label for="someSwitchOptionSuccess" class="bg-success"></label>
			                      </div>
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