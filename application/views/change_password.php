<style>
.fa-fw{position:absolute;right:10px;font-size:16px;margin-top:-24px;color:#888;}
.pesan_form{color:#ff0000;padding-left:0px;}
</style>
<div class="container-fluid animatedParent animateOnce my-3">
    <div class="animated fadeInUpShort">
        <div class="card">
        	<div class="card-body p-0">
              <div class="card-box">
              		<form class="form-material" method="POST" action="<?php echo site_url('login/cek_password');?>" enctype="multipart/form-data">
										<input type="hidden" name="uid" value="<?php echo $id;?>">
										<input type="hidden" name="PC_Data" value="<?php echo $val['PC_Data'];?>">
										<input type="hidden" name="HTC_Code" value="<?php echo $val['HTC_Code'];?>">
										<input type="hidden" name="Sts_Record" value="A">
										<div class="row">
	                		<div class="col-md-12 box-content">
					                <div style="padding:20px 0px 30px;">
														<h6>Change Password</h6>
													</div>
                          <div class="no-b col-md-4" style="padding-left:0px;">
				                    <div class="no-p card-body-tab" style="padding:0px !important;">
			                        <div class="tab-content" id="v-pills-tabContent1">
			                        	<div class="tab-pane fade active show" id="w2-tab1" role="tabpanel" aria-labelledby="w2-tab1">
		                                <?php
									              		$pesan = $this->session->flashdata("message");
									              		if($pesan) {
									              			echo "<div class='pesan_form form-group form-float btn-error'>".$pesan."</div>";
									              		}
									              		?>
					                        	<div class="form-group form-float">
					                            <div class="form-line">
					                            	<input type="password" id="password" name="old_password" class="form-control" placeholder="" minlength="6" required>
	                 											<span toggle="#password" class="fa fa-fw fa-eye field-icon toggle-password"></span>
	                 											<label class="form-label" style="top:-20px !important;">Old Password</label>
					                            </div>
					                        	</div>
					                        	<div class="form-group form-float">
					                            <div class="form-line">
					                            	<input type="password" id="password-field" name="new_password" class="form-control" placeholder="" minlength="6" required>
	                 											<span toggle="#password-field" class="fa fa-fw fa-eye field-icon toggle-password"></span>
	                 											<label class="form-label" style="top:-20px !important;">New Password</label>
					                            </div>
					                        	</div>
					                        	<div class="form-group form-float">
					                            <div class="form-line">
					                            	<input type="password" id="password-field-2" name="new_password_confirm" class="form-control" placeholder="" minlength="6" required>
	                 											<span toggle="#password-field-2" class="fa fa-fw fa-eye field-icon toggle-password-2"></span>
	                 											<label class="form-label" style="top:-20px !important;">New Password Confirmation</label>
					                            </div>
					                        	</div>
		                            </div>
		                            <button name="Submit" type="submit" class="btn btn-success btn-sm w100" value="1">Submit</button>
		                            <br><br>
			                        </div>
				                    </div>
				                </div>
					            </div>
	                  </div>
	                </form>
                </div>
          </div>
        </div>
    </div>
</div>
<script type="application/javascript">
(function ($) {
  $(".toggle-password").click(function() {
	  $(this).toggleClass("fa-eye fa-eye-slash");
	  var input = $($(this).attr("toggle"));
	  if (input.attr("type") == "password") {
	    input.attr("type", "text");
	  } else {
	    input.attr("type", "password");
	  }
	});
	
	$(".toggle-password-2").click(function() {
	  $(this).toggleClass("fa-eye fa-eye-slash");
	  var input = $($(this).attr("toggle"));
	  if (input.attr("type") == "password") {
	    input.attr("type", "text");
	  } else {
	    input.attr("type", "password");
	  }
	});
})(jQuery);
</script>