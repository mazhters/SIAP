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
					                              <input name="HTC_Code" class="form-control" value="<?php echo isset($val['HTC_Code']) ? $val['HTC_Code'] : $HTC_Code;?>" readonly>
					                              <label class="form-label">HTC Code</label>
					                            </div>
					                        	</div>
									                	<div class="form-group form-float">
					                            <div class="form-line">
					                              <?php
						                            $opt=GetOptCompany();
						                            echo form_dropdown("Company_Code",$opt,isset($val['Company_Code']) ? $val['Company_Code'] : "","required class='select2 form-control'");
						                            ?>
					                              <label class="form-label" style="top:-20px !important;">Company</label>
					                            </div>
					                        	</div>
					                        	<div class="form-group form-float">
					                            <div class="form-line">
					                              <?php
						                            $opt=GetOptProfitCenter();
						                            echo form_dropdown("Profit_Center_Code",$opt,isset($val['Profit_Center_Code']) ? $val['Profit_Center_Code'] : "","required class='select2 form-control'");
						                            ?>
					                              <label class="form-label" style="top:-20px !important;">Profit Center</label>
					                            </div>
					                        	</div>
					                        	<div class="form-group form-float">
					                            <div class="form-line">
					                              <?php
						                            $opt=GetOptProject();
						                            echo form_dropdown("Project_Code",$opt,isset($val['Project_Code']) ? $val['Project_Code'] : "","required class='select2 form-control'");
						                            ?>
					                              <label class="form-label" style="top:-20px !important;">Project</label>
					                            </div>
					                        	</div>
					                        	<div class="form-group form-float">
					                            <div class="form-line">
					                              <?php
						                            $opt=GetOptCluster();
						                            echo form_dropdown("Cluster_Code",$opt,isset($val['Cluster_Code']) ? $val['Cluster_Code'] : "","required class='select2 form-control'");
						                            ?>
					                              <label class="form-label" style="top:-20px !important;">Cluster</label>
					                            </div>
					                        	</div>
					                        	<div class="form-group form-float">
					                            <div class="form-line">
					                              <?php
						                            $opt=GetOptUnit();
						                            echo form_dropdown("Unit_Code",$opt,isset($val['Unit_Code']) ? $val['Unit_Code'] : "","required class='select2 form-control'");
						                            ?>
					                              <label class="form-label" style="top:-20px !important;">Unit</label>
					                            </div>
					                        	</div>
		                            </div>
			                        </div>
				                    </div>
				                </div>
					            </div>
					            <div class="col-md-3 box-content box-content-kanan">
					            	<div class="form-group form-float">
                          <div class="form-line">
                            <?php
                            $opt=GetOptStatus();
                            echo form_dropdown("Sts_Record",$opt,isset($val['Sts_Record']) ? $val['Sts_Record'] : "","required class='form-control'");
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