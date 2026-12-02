<div class="container-fluid animatedParent animateOnce my-3">
    <div class="animated fadeInUpShort">
        <div class="card">
        	<div class="card-body p-0">
              <div class="card-box">
              		<form class="form-material" method="POST" action="<?php echo site_url($filez.'/'.$functionz.'_add');?>" enctype="multipart/form-data">
										<div class="row">
	                		<div class="col-md-8 box-content">
					                <div class="no-b">
				                    <div class="no-p card-body-tab">
			                        <div class="tab-content" id="v-pills-tabContent1">
		                            
			                        </div>
				                    </div>
				                </div>
					            </div>
					            <div class="col-md-3 box-content box-content-kanan">
					            	<div class="form-group form-float">
					            		<div>
														<label class="form-label">Photo</label>
														<input type="file" multiple name="photos[]" class="form-control" accept=".jpg,.jpeg,.png" <?php echo $regz;?>>
														<div><span class="badge badge-danger" style="margin-top: 10px;">*File harus berformat JPG, JPEG, atau PNG</span><br><br></div>
													</div>
												</div>
	                      <div class="form-group float-right">
					            		<button name="Draft" type="submit" class="btn btn-primary btn-sm w100" value="1">Save</button>
					            	</div>
					            </div>
	                  </div>
	                </form>
                </div>
          </div>
        </div>
    </div>
</div>