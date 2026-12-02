<div class="container-fluid animatedParent animateOnce my-3">
    <div class="animated fadeInUpShort">
        <div class="card">
        	<div class="card-body p-0">
              <div class="card-box">
              		<form class="form-material" method="POST" action="<?php echo site_url($filez.'/'.$functionz.'_add');?>" enctype="multipart/form-data">
										<input type="hidden" name="uid" value="<?php echo $id;?>">
										<input type="hidden" name="PC_Data" value="<?php echo $val['PC_Data'];?>">
										<input type="hidden" name="HTC_Code" value="<?php echo $val['HTC_Code'];?>">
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
									              		$readonly = $val['EC_Data'] ? "disabled" : "";
									              		?>
					                        	<!--<div class="form-group form-float">
					                            <div class="form-line">
					                              <input name="HTC_Code" class="form-control" value="<?php echo isset($val['HTC_Code']) ? $val['HTC_Code'] : $HTC_Code;?>" readonly>
					                              <label class="form-label">HTC Code</label>
					                            </div>
					                        	</div>-->
									                	<div class="form-group form-float">
					                            <div class="form-line">
					                              <?php
						                            $param = GetEC();
					                              $opt=GetOptEntity($param);
						                            echo form_dropdown("EC_Data",$opt,isset($val['EC_Data']) ? $val['EC_Data'] : "", $readonly." required id='dec' class='select2 form-control'");
						                            ?>
					                              <label class="form-label" style="top:-20px !important;">Entity</label>
					                            </div>
					                        	</div>
					                        	<div class="form-group form-float">
					                            <div class="form-line">
					                              <?php
						                            //$param = GetPC();
					                              $opt=array(''=> '- Project Group -');//GetOptProject($param);
						                            echo form_dropdown("PG_Data",$opt,isset($val['PG_Data']) ? $val['PG_Data'] : "", $readonly." required id='dpg' class='select2 form-control'");
						                            ?>
					                              <label class="form-label" style="top:-20px !important;">Project Group</label>
					                            </div>
					                        	</div>
					                        	<div class="form-group form-float">
					                            <div class="form-line">
					                              <?php
					                              $opt=array(''=> '- Profit Center -');//GetOptProfitCenter($param);
						                            echo form_dropdown("PC_Data",$opt,isset($val['PC_Data']) ? $val['PC_Data'] : "", $readonly." required id='dpc' class='select2 form-control'");
						                            ?>
					                              <label class="form-label" style="top:-20px !important;">Profit Center</label>
					                            </div>
					                        	</div>
					                        	<div class="form-group form-float">
					                            <div class="form-line">
					                              <?php
						                            $opt=array(''=> '- Property -');//GetOptPropLocation();
						                            echo form_dropdown("Prop_Type",$opt,isset($val['Prop_Type']) ? $val['Prop_Type'] : "","required id='dpt' class='select2 form-control'");
						                            ?>
					                              <label class="form-label" style="top:-20px !important;">Property</label>
					                            </div>
					                        	</div>
					                        	<div class="form-group form-float">
					                            <div class="form-line">
					                              <?php
						                            $opt=array(''=> '- Unit -');//GetOptUnitPC();
						                            echo form_dropdown("Unit_Type_Code",$opt,isset($val['Unit_Type_Code']) ? $val['Unit_Type_Code'] : "","required id='dut' class='select2 form-control'");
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
					            	<!--<div class="form-group form-float">
                          <div class="form-line">
                            <?php
                            $opt=GetOptStatus();
                            echo form_dropdown("Sts_Record",$opt,isset($val['Sts_Record']) ? $val['Sts_Record'] : "","required class='form-control'");
                            ?>
                            <label class="form-label" style="top:-20px !important;">Status</label>
                          </div>
                      	</div>-->
	                      <div class="form-group float-right">
					            		<button name="Defect" type="submit" class="btn btn-warning btn-sm w100" value="1">Add Defect</button>
					            		<br><br><button name="Draft" type="submit" class="btn btn-primary btn-sm w100" value="1">Save to Draft</button>
					            		<?php
					            		//Cek Status Draft
					            		$cek = GetAll("Trx_HTC_Defect_Item",array("PC_Data"=> "where/".$val['PC_Data'], "HTC_Code"=> "where/".$val['HTC_Code']));
					            		if($cek->num_rows() > 0) {
					            			$flag_draft=0;
					            			foreach($cek->result_array() as $r) {
					            				if($r['Sts_Apv']=="D") {$flag_draft=1;break;}
					            			}
					            			if(!$flag_draft) {
					            			?>
					            			<br><br>
					            			<button name="Submit" type="submit" class="btn btn-success btn-sm w100" value="1">Submit</button>
						            		<?php }
						            	} ?>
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
	var pc_data = "<?php echo isset($val['PC_Data']) ? $val['PC_Data'] : '';?>";
	var pg_data = "<?php echo isset($val['PG_Data']) ? $val['PG_Data'] : '';?>";
	var pt_data = "<?php echo isset($val['Prop_Type']) ? $val['Prop_Type'] : '';?>";
	
	$('#dec').select2({
	
	}).on('change', function(e) {
	 $("#dpg").val("").change();
	 $("#dpc").val("").change();
	 $("#dpt").val("").change();
	 $("#dut").val("").change();
	 var d_ec = $("#dec option:selected").val();
	 $('#dpg').select2({
		ajax: {
	    url: "<?php echo site_url($filez.'/'.$functionz.'_opt/PG/"+d_ec+"');?>",
	  }
	 }).on('change', function(e) {
	 		$("#dpc").val("").change();
		  $("#dpt").val("").change();
		  $("#dut").val("").change();
			 var d_ec = $("#dec option:selected").val();
			 var d_pg = $("#dpg option:selected").val();
			 $('#dpc').select2({
				ajax: {
			    url: "<?php echo site_url($filez.'/'.$functionz.'_opt/PC/"+d_ec+"/"+d_pg+"');?>",
			  }
			 }).on('change', function(e) {
			 	$("#dpt").val("").change();
		    $("#dut").val("").change();
	 			 var d_ec = $("#dec option:selected").val();
			   var d_pg = $("#dpg option:selected").val();
				 var d_pc = $("#dpc option:selected").val();
				 $('#dpt').select2({
					ajax: {
				    url: "<?php echo site_url($filez.'/'.$functionz.'_opt/PT/"+d_ec+"/"+d_pg+"/"+d_pc+"');?>",
				  }
				 }).on('change', function(e) {
				 	 $("#dut").val("").change();
					 var d_ec = $("#dec option:selected").val();
				   var d_pg = $("#dpg option:selected").val();
					 var d_pc = $("#dpc option:selected").val();
					 var d_pt = $("#dpt option:selected").val();
					 $('#dut').select2({
						ajax: {
					    url: "<?php echo site_url($filez.'/'.$functionz.'_opt/UT/"+d_ec+"/"+d_pg+"/"+d_pc+"/"+d_pt+"');?>",
					  }
					 });
			});
			});
		});
	});
	
	/*
	$('#dpg').select2({
		ajax: {
	  	url: "<?php echo site_url($filez.'/'.$functionz.'_opt/ST_PG/"+pg_data+"');?>",
		}
	}).on('change', function(e) {
	 var data = $("#dpg option:selected").val();
	 $('#dpc').select2({
		ajax: {
	    url: "<?php echo site_url($filez.'/'.$functionz.'_opt/ST_PC_PG/"+data+"');?>",
	  }
	 }).on('change', function(e) {
		 var data1 = $("#dpg option:selected").val();
		 $('#dpt').select2({
			ajax: {
		    url: "<?php echo site_url($filez.'/'.$functionz.'_opt/ST_Unit_PC_Prop/"+data1+"');?>",
		  }
		 }).on('change', function(e) {
			 var data2 = $("#dpt option:selected").val();
			 $('#dut').select2({
				ajax: {
			    url: "<?php echo site_url($filez.'/'.$functionz.'_opt/ST_Unit_PC/"+data1+"/"+data2+"');?>",
			  }
			 });
			});
		});
	});
	$('#dpc').select2({
		ajax: {
	  	url: "<?php echo site_url($filez.'/'.$functionz.'_opt/ST_PC_PG/"+pc_data+"');?>",
		}
	}).on('change', function(e) {
		 var data1 = $("#dpg option:selected").val();
		 $('#dpt').select2({
			ajax: {
		    url: "<?php echo site_url($filez.'/'.$functionz.'_opt/ST_Unit_PC_Prop/"+data1+"');?>",
		  }
		 }).on('change', function(e) {
			 var data2 = $("#dpt option:selected").val();
			 $('#dut').select2({
				ajax: {
			    url: "<?php echo site_url($filez.'/'.$functionz.'_opt/ST_Unit_PC/"+data1+"/"+data2+"');?>",
			  }
			 });
		 });
		 
		 var data1 = $("#dpc option:selected").val();
		 var data2 = $("#dpt option:selected").val();
		 $('#dut').select2({
			ajax: {
		    url: "<?php echo site_url($filez.'/'.$functionz.'_opt/ST_Unit_PC/"+data1+"/"+data2+"');?>",
		  }
		 });
		});
	$('#dpt').select2({
		ajax: {
	  	url: "<?php echo site_url($filez.'/'.$functionz.'_opt/ST_Unit_PC_Prop/"+pg_data+"');?>",
		}
	}).on('change', function(e) {
			var data1 = $("#dpg option:selected").val();
			var data2 = $("#dpt option:selected").val();
			 $('#dut').select2({
				ajax: {
			    url: "<?php echo site_url($filez.'/'.$functionz.'_opt/ST_Unit_PC/"+data1+"/"+data2+"');?>",
			  }
			 });
			});
	$('#dut').select2({
		ajax: {
	  	url: "<?php echo site_url($filez.'/'.$functionz.'_opt/ST_Unit_PC/"+pg_data+"/"+pt_data+"');?>",
		}
	});*/
	$(".btn-success").click(function(){
		var con = confirm('Anda yakin submit Defect ini?');
		if(con) return true;
		else return false;
	});
});
</script>