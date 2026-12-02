<div class="container-fluid animatedParent animateOnce my-3">
    <div class="animated fadeInUpShort">
        <div class="card">
        	<div class="card-body p-0">
              <div class="card-box">
                	<form class="form-material" method="POST" action="<?php echo site_url($filez.'/'.$functionz.'_add');?>" enctype="multipart/form-data">
										<input type="hidden" name="id" value="<?php echo $id;?>">
										<input type="hidden" name="type_reg" value="<?php echo $val['type_reg'];?>">
										<div class="row">
	                		<div class="col-md-8 box-content">
					                <div class="no-b">
				                    <div class="no-p card-body-tab">
			                        <div class="tab-content" id="v-pills-tabContent1">
		                            <div class="tab-pane fade active show" id="w2-tab1" role="tabpanel" aria-labelledby="w2-tab1">
		                                <!--<div class="form-group form-float">
					                            <div class="">
					                              <label class="form-label">Dept ID</label>
					                              <select name="Dept_ID" class="form-control">
													            		<option value="">- Dept ID-</option>
													            		<option value="I" <?php echo isset($val['Dept_ID']) && $val['Dept_ID']=="I" ? "selected" : "";?>>&nbsp;Internal</option>
													            		<option value="E" <?php echo isset($val['Dept_ID']) && $val['Dept_ID']=="E" ? "selected" : "";?>>&nbsp;External</option>
													            	</select>
					                            </div>
					                        	</div>-->
					                        	<div class="form-group form-float">
					                            <div class="form-line">
					                              <input name="User_No" class="form-control" value="<?php echo isset($val['User_No']) ? $val['User_No'] : "";?>">
					                              <label class="form-label">User No</label>
					                            </div>
					                        	</div>
					                        	<div class="form-group form-float">
					                            <div class="form-line">
					                              <input name="UserName" class="form-control" value="<?php echo isset($val['UserName']) ? $val['UserName'] : "";?>">
					                              <label class="form-label">Username</label>
					                            </div>
					                        	</div>
					                        	<div class="form-group form-float">
					                            <div class="form-line">
					                              <input name="Login_ID" class="email form-control" value="<?php echo isset($val['Login_ID']) ? $val['Login_ID'] : "";?>">
					                              <label class="form-label">Login ID</label>
					                            </div>
					                        	</div>
					                        	<div class="form-group form-float">
					                            <div class="form-line">
					                              <input name="User_Email" class="form-control" value="<?php echo isset($val['User_Email']) ? $val['User_Email'] : "";?>">
					                              <label class="form-label">User Email</label>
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
						            		User Status
							            	<div class="material-switch float-right">
			                          <input id="someSwitchOptionSuccess" name="User_Status" type="checkbox" value="Active" <?php echo isset($val['User_Status']) && $val['User_Status']=="A" ? "checked=checked" : "";?>>
			                          <label for="someSwitchOptionSuccess" class="bg-success"></label>
			                      </div>
			                    </div>
		                    </div>
	                      <div class="form-group form-float float-left">
						            	<div class="form-group form-float float-left">
						            		User Type
							            	<select name="User_Type" class="form-control">
							            		<option value="">- User Type-</option>
							            		<option value="I" <?php echo isset($val['User_Type']) && $val['User_Type']=="I" ? "selected" : "";?>>&nbsp;Internal</option>
							            		<option value="E" <?php echo isset($val['User_Type']) && $val['User_Type']=="E" ? "selected" : "";?>>&nbsp;External</option>
							            	</select>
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