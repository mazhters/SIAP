<style>
.delx{border-top:1px solid #ccc;text-align:center;cursor:pointer;}
.cat_his{width:100%;font-size:12px;}
.cat_his th, .cat_his td{padding:3px;}
.icon-angle-left{transform:rotate(-90deg);}
.collapsed .icon-angle-left{transform:rotate(0deg);}
.title-box{background:#006885;}
</style>
<div class="container-fluid animatedParent animateOnce my-3">
    <div class="animated fadeInUpShort">
        <div class="card">
        	<div class="card-body p-0">
              <div class="card-box">
              		<form id="con_detail" class="form-material" method="POST" action="<?php echo site_url($filez.'/'.$functionz.'_add');?>" enctype="multipart/form-data">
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
									              		echo "<a href='".site_url($functionz.'/updz_detail/'.$param)."'>< Back</a><br><br>";
									              		$opt_loc=GetOptLocationName();
									              		$opt_el=GetOptElement();
									              		$opt_df=GetOptDefect();
									              		?>
					                        	<div class="row">
					                        		<div class="form-group form-float col-md-12">
					                        			<table class="mztable">
					                        				<tr><td style="width:200px;">Item Code</td><td style="width:10px;">:</td><td><?php echo $val['Item_Code'];?></td></tr>
					                        				<tr><td>Unit</td><td>:</td><td><?php echo GetValue("Unit_Type_Code","Trx_HTC_Defect_List", array("HTC_Code"=> "where/".$val['HTC_Code'], "PC_Data"=> "where/".$val['PC_Data']));?></td></tr>
					                        				<tr><td>Location</td><td>:</td><td><?php echo $val['Loc_Name'];?></td></tr>
					                        				<tr><td>Element</td><td>:</td><td><?php echo $val['EL_Name'];?></td></tr>
					                        				<tr><td>Defect</td><td>:</td><td><?php echo $val['DF_Name'];?></td></tr>
					                        				<tr><td>Additional Description</td><td>:</td><td><?php echo $val['Description'];?></td></tr>
					                        			</table>
					                        		</div>
							                        <div class="form-group form-float col-md-12">
																				<div>
																					<label class="form-label">Defect Photos</label><br>
																					<?php
																					if(isset($val['Item_Code'])) {
																						$q = GetAll("Trx_HTC_Defect_Item_Photo", array("PC_Data"=> "where/".$val['PC_Data'], "Item_Code"=> "where/".$val['Item_Code'], "Sts_Record"=> "where/A"));
																						foreach($q->result_array() as $r) {
																							$r['File_Path'] = str_replace("\\","/",$r['File_Path']);
																							$urutan++;
																							$ext = pathinfo($r['Photo'], PATHINFO_EXTENSION);
																							if(!$ext) {
																								$img = "<img src='".PathOjan2().$r['File_Path']."' alt='".$r['Item_Photo_Code']."' seqn='".$urutan."' style='padding:0px 5px 5px 0px;height: 100px;width:100px;'>";
																								$all_img .= "<img src='".PathOjan2().$r['File_Path']."' alt='".$r['Item_Photo_Code']."' class='popup popup-".$urutan."' urutan='".$urutan."' style='max-width:500px;max-height:450px;display:none;'>";
																							} else {
																								$img = "<img src='".PathOjan().$r['Photo']."' alt='".$r['Item_Photo_Code']."' seqn='".$urutan."' style='padding:0px 5px 5px 0px;height: 100px;width:100px;'>";
																								$all_img .= "<img src='".PathOjan().$r['Photo']."' class='popup popup-".$urutan."' alt='".$r['Item_Photo_Code']."' urutan='".$urutan."' style='max-width:500px;max-height:450px;display:none;'>";
																							}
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
																			
																			<div class="title-box collapsed" data-target="#appRein" data-toggle="collapse" aria-expanded="false" style="width:96%;margin:15px 15px;cursor:pointer;">
																				Customer Re-Inspection
																				<i class="icon icon-angle-left s-18 pull-right"></i>
																			</div>
																			<div id="appRein" class="collapse form-group form-float col-md-12">
		                                    <div class="table-responsive">
		                                    	<?php echo GetReinHistory($val['Item_Code'],$val['PC_Data']);?>
		                                    </div>
							                        </div>
							                        <div class="title-box collapsed" data-target="#appHistory" data-toggle="collapse" aria-expanded="false" style="width:96%;margin:15px 15px;cursor:pointer;margin-top:0px;">
																				Approval History
																				<i class="icon icon-angle-left s-18 pull-right"></i>
																			</div>
																			<div id="appHistory" class="collapse form-group form-float col-md-12">
		                                    <div class="table-responsive">
		                                    	<?php echo GetApprovalHistory($val['Item_Code'],$val['PC_Data']);?>
		                                    </div>
							                        </div>
							                        <div class="title-box collapsed" data-target="#appStructure" data-toggle="collapse" aria-expanded="false" style="width:96%;margin:15px 15px 5px 15px;cursor:pointer;margin-top:0px;">
																				Approval Structure
																				<i class="icon icon-angle-left s-18 pull-right"></i>
																			</div>
																			<div id="appStructure" class="collapse form-group form-float col-md-12">
		                                    <div class="table-responsive">
		                                    	<?php echo GetApprovalStructure('HTC',$val['PC_Data'],$val['Item_Code']);?>
		                                    </div>
							                        </div>
																		</div>
		                            </div>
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
<script>
$(document).ready(function() {
   if($("#editor1").val()) {
   	$(".btn_next").attr("disabled", false);
   	$(".cls_rjk").show();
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
/*$(".btn-success").click(function(){
	if(confirm('Anda yakin Submit Defect ini ?')) {
		$("#con_detail").submit();
	} else return false;
});*/
$(".btn-danger").click(function(){
	if(confirm('Anda yakin Reject Defect ini ?')) {
		$("#rval").val(1);
		$("#con_detail").submit();
	} else return false;
});
</script>
<!--<script src="https://cdn.ckeditor.com/4.15.1/full/ckeditor.js"></script>
<script src="<?php echo base_url();?>assets/js/editor.js"></script>-->