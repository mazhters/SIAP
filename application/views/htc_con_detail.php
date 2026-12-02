<style>
.delx{border-top:1px solid #ccc;text-align:center;cursor:pointer;}
.cat_his{width:100%;font-size:12px;}
.cat_his th, .cat_his td{padding:3px;}
.icon-angle-left{transform:rotate(-90deg);}
.collapsed .icon-angle-left{transform:rotate(0deg);}
.title-box{background:#006885;}
.table-responsive{scrollbar-width: none;}
img{cursor:pointer;}
</style>
<div class="container-fluid animatedParent animateOnce my-3">
    <div class="animated fadeInUpShort">
        <div class="card">
        	<div class="card-body p-0">
              <div class="card-box">
              		<form id="con_detail" class="form-material" method="POST" action="<?php echo site_url($filez.'/'.$functionz.'_add');?>" enctype="multipart/form-data">
										<input type="hidden" name="id" value="<?php echo $id;?>">
										<input type="hidden" name="PC_Data" value="<?php echo $val['PC_Data'];?>">
										<input type="hidden" name="HTC_Code" value="<?php echo $val['HTC_Code'];?>">
										<input type="hidden" name="Item_Code" value="<?php echo $val['Item_Code'];?>">
										<input type="hidden" name="Ven_Code" value="<?php echo $val3['Ven_Code'];?>">
										<input type="hidden" name="Ven_PIC_Email" value="<?php echo $val3['Ven_PIC_Email'];?>">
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
									              		//echo "<a href='#' onClick='javascript:history.go(-1)'>< Back</a><br><br>";
									              		//$opt_loc=GetOptLocationName();
									              		//$opt_el=GetOptElement();
									              		//$opt_df=GetOptDefect();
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
																				<label class="form-label temp_pos" rel="0">Defect Photos</label><br>
						                        		<i class="icon icon-angle-left panah_kiri s-24" style="transform:unset;top:70px;position:absolute;left:20px;"></i>
																				<div class="borderx" style="margin:0px 20px;height:140px;overflow:hidden;width:95%;">
																					<div class="img-container" style="width:100000px;position:relative;">
																					<?php
																						if(isset($val['Item_Code'])) {
																							$all_img = "";$urutan=0;
																							$q = GetAll("Trx_HTC_Defect_Item_Photo", array("PC_Data"=> "where/".$val['PC_Data'], "Item_Code"=> "where/".$val['Item_Code'], "Sts_Record"=> "where/A"));
																							foreach($q->result_array() as $r) {
																								$r['File_Path'] = str_replace("\\","/",$r['File_Path']);
																								$urutan++;
																								$ext = pathinfo($r['Photo'], PATHINFO_EXTENSION);
																								if(!$ext) {
																									$img = "<img src='".PathOjan2().$r['File_Path']."' alt='".$r['Item_Photo_Code']."' seqn='".$urutan."' style='padding:0px 5px 5px 0px;height: 100px;width:100px;'>";
																									$all_img .= "<img src='".PathOjan2().$r['File_Path']."' class='popup popup-".$urutan."' alt='".$r['Item_Photo_Code']."' urutan='".$urutan."' style='max-width:500px;max-height:450px;display:none;'>";
																								} else {
																									$img = "<img src='".PathOjan().$r['Photo']."' alt='".$r['Item_Photo_Code']."' seqn='".$urutan."' style='padding:0px 5px 5px 0px;height: 100px;width:100px;'>";
																									$all_img .= "<img src='".PathOjan().$r['Photo']."' class='popup popup-".$urutan."' alt='".$r['Item_Photo_Code']."' urutan='".$urutan."' style='max-width:500px;max-height:450px;display:none;'>";
																								}
																								echo "<div id='".$r['Item_Photo_Code']."' style='color:red;font-size:12px;padding:5px 5px 0px 5px;float:left;border:2px solid #ccc;margin:0px 5px 5px 0px;'>
																								".$img."
																								<!--<div class='delx' rel='".$r['Item_Photo_Code']."'><i class='icon icon-times-circle-o'></i> Delete</div>-->
																								</div>";
																							}
																							$max_urutan = $urutan;
																						}
																						//die($all_img);
																						?>
																					<div style="clear:both;"></div>
																					</div>
																				</div>
																				<i class="icon icon-angle-right panah_kanan s-24 pull-right" style="top:70px;position:absolute;right:20px;"></i>
																			</div>
																			
																			<div class="title-box collapsed" data-target="#appHistory" data-toggle="collapse" aria-expanded="false" style="width:96%;margin:15px 15px;cursor:pointer;">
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
					            <div class="col-md-3 box-content box-content-kanan">
					            	<div class="form-group form-float">
													<div>
														<?php
														$wajib="required";
														if(isset($val2['Item_FU_Code'])) {
															$q = GetAll("Trx_HTC_Defect_Item_Con_FU_Photo", array("Item_FU_Code"=> "where/".$val2['Item_FU_Code'], "Sts_Record"=> "where/A"));
															//if($q->num_rows() > 0) $wajib="";
														}
														?>
														<label class="form-label">Defect Repair Photos</label>
														<input type="file" multiple name="photos[]" class="fotoz form-control" accept=".jpg,.jpeg,.png" <?php echo $wajib;?>>
														<div><span class="badge badge-danger" style="margin-top: 10px;">*File harus berformat JPG, JPEG, atau PNG</span><br><br></div>
														<?php
														/*if(isset($val2['Item_FU_Code'])) {
															//$q = GetAll("Trx_HTC_Defect_Item_Con_FU_Photo", array("Item_FU_Code"=> "where/".$val2['Item_FU_Code']));
															foreach($q->result_array() as $r) {
																echo "<div id='".$r['Item_FU_Photo_Code']."' style='color:red;font-size:12px;padding:5px 5px 0px 5px;float:left;border:2px solid #ccc;margin:0px 5px 5px 0px;'>
																<img src='".base_url($folder_upload.'/'.$r['Photo'])."' style='padding:0px 5px 5px 0px;height: 100px;'>
																<div class='delx' rel='".$r['Item_FU_Photo_Code']."'><i class='icon icon-times-circle-o'></i> Delete</div>
																</div>";
															}
														}*/
														?>
														<div style="clear:both;"></div>
													</div>
												</div>
												<div class="form-group form-float">
                          <div>
                          	<?php 
                          	/*$q = $this->db->query("Select a.Description,a.DTE,b.Item_FU_Photo_Code from Trx_HTC_Defect_Item_Con_FU a left join Trx_HTC_Defect_Item_Con_FU_Photo b on b.Item_FU_Code=a.Item_FU_Code where a.PC_Data='".$val['PC_Data']."' AND a.Item_Code='".$val['Item_Code']."' order by a.Item_FU_Code");
                          	if($q->num_rows() > 0) {
                          		echo "<table class='cat_his' style='margin-bottom:5px;' width='100%' border='1'><tr><th>Catatan</th><th style='text-align:center;'>Tanggal</th><th style='text-align:center;'>Foto</th></tr>";
	                          	foreach($q->result_array() as $r) {
	                          		$foto = $r['Item_FU_Photo_Code'] ? "<i class='icon icon-photo' rel='".$r['Item_FU_Code']."' style='color:blue;cursor:pointer;'></i>" : "";
	                          		echo "<tr><td>".$r['Description']."</td><td style='text-align:center;'>".FormatTanggal(substr($r['DTE'],0,22))."</td><td style='text-align:center;'>".$foto."</td></tr>";
	                          	}
	                          	echo "</table>";
	                          }*/
                          	?>
                            <label class="form-label">Comment</label>
                            <textarea rows="3" id="editor1" name="Description" class="form-control"></textarea>
                            <span class="err_des" style="color:red;font-size:12px;display:none;">(Description is required for rejection)</span>
                          </div>
                        </div>
                      	<div class="form-group float-left">
					            		<!--<button name="Draft" type="submit" class="btn btn-primary btn-sm w100" value="1">Save to Draft</button>
					            		<br><br>-->
				            			<button name="Submit" type="submit" class="btn btn-success btn-sm w100" value="1">Submit</button>
				            			<br><br>
				            			<div class="cls_rjk" style="display:none;">
				            			<?php
				            			echo "<input type='hidden' name='rjk_seqn' value='3'>";
				            			/*$rjk = GetAll("ST_Reject_Default", array("Doc_Type"=> "where/HTC", "Flow_Type"=> "where/CON"));
				            			if($rjk->num_rows() > 0) {
				            				if($rjk->num_rows()==1) {
				            					echo "<input type='hidden' name='rjk_seqn' value='".$rjk->result_array()[0]['Apv_Seqn_To']."'>";
				            				} else {
				            					echo "Reject to : <select name='rjk_seqn' class='form-control' style='margin-bottom:10px;'>";
				            					foreach($rjk->result_array() as $r) {
				            						echo "<option value='".$r['Apv_Seqn_To']."'>".$r['Flow_Type_To']." (".$r['Apv_Seqn_To'].")</option>";
				            					}
				            					echo "</select>";
				            				}
				            			}*/
				            			?>
				            			</div>
				            			<button type="submit" class="btn btn_next btn-danger btn-sm w100" value="1">Reject</button>
				            			<br><br>
					            		<button name="Back" type="button" class="btn btn-orange btn-sm w100" value="1">Back</button>
				            			<input type="hidden" id="rval" name="Reject" value="">
					            	</div>
					            </div>
	                  </div>
	                </form>
                </div>
          </div>
        </div>
    </div>
</div>
<div id="popupz" style="display:none;">
	<div class="modal" id="modalCreateMessage" tabindex="-1" role="dialog" aria-labelledby="modalCreateMessage" style="top:10%;">
	    <div class="modal-dialog modal-lg" role="document">
    		<div class="modal-content b-0">
          <div class="modal-header r-0 bg-primary">
              <h6 class="modal-title text-white text-center" id="exampleModalLabel">Photo</h6>
              <a data-dismiss="modal" aria-label="Close" class="paper-nav-toggle paper-nav-white active text-white s-18"><b>X</b></a>                   	
          </div>
          <div class="modal-body no-b" style="text-align:center;">
          	<div class="row">
          		<div class="col-md-1">
          			<i class="icon icon-angle-left arrow_popup_kiri" style="cursor:pointer;font-size:56px;top:37%;position:relative;"></i>
          		</div>
          		<div class="col-md-10">
		          	<div class="body-image"></div>
		          </div>
		          <div class="col-md-1">
          			<i class="icon icon-angle-right arrow_popup_kanan" style="cursor:pointer;font-size:56px;top:37%;position:relative;right:0px;"></i>
          		</div>
          	</div>
          </div>
        </div>
	    </div>
	</div>
	<div class="modal-backdrop fade show"></div>
</div>
<script>
$(document).ready(function() {
	 var all_img = "<?php echo $all_img;?>";
	 var w_img = 118;
	 var itemWidth = $(".borderx").width();
	 var jum_img = $(".img-container").find("img").length;
	 var total_panjang = jum_img * w_img;
	 var minimal_baris = Math.floor(itemWidth / w_img);
	 if(total_panjang > itemWidth) {
		 $(".panah_kanan").click(function(){
		 	var pos = $(".temp_pos").attr("rel");
		 	var new_pos = parseInt(pos) + parseInt(minimal_baris*w_img);
		 	if(new_pos <= total_panjang) {
			 	$(".img-container").animate({ left: "-="+(minimal_baris*w_img)+"px" }, "slow");
			 	$(".temp_pos").attr("rel", new_pos);
			}
		 });
		 $(".panah_kiri").click(function(){
		 	if($(".temp_pos").attr("rel") != 0) {
		 		$(".img-container").animate({ left: "+="+(minimal_baris*w_img)+"px" }, "slow");
		 		var pos = $(".temp_pos").attr("rel");
			 	var new_pos = parseInt(pos) - parseInt(minimal_baris*w_img);
			 	$(".temp_pos").attr("rel", new_pos);
		 	}
		 });
		} else {
			$(".panah_kanan").hide();
			$(".panah_kiri").hide();
		}
	 $(".img-container img").click(function(){
	 	$("#popupz").show();
	 	$("#popupz").attr("rel", "<?php echo $max_urutan;?>");
	 	$("#modalCreateMessage").fadeIn();
	 	$(".modal-title").html($(this).attr("alt"));
	 	$(".body-image").html(all_img);
	 	$(".popup-"+$(this).attr("seqn")).show();
	 	$(".arrow_popup_kiri").attr("seqn",$(this).attr("seqn"));
	 	$(".arrow_popup_kanan").attr("seqn",$(this).attr("seqn"));
	 });
	 $(".paper-nav-white").click(function(){
	 	$("#popupz").hide();
	 });
   $(".arrow_popup_kanan").click(function(){
   	var max_urut = $("#popupz").attr("rel");
   	$(".popup").hide();
   	var seqn = $(this).attr("seqn");
   	if(parseInt(seqn) < parseInt(max_urut)) {
   		var new_seqn = parseInt(seqn) + 1;
   	} else {
   		var new_seqn = 1;
   	}
   	$(this).attr("seqn", new_seqn);
   	$(".arrow_popup_kiri").attr("seqn", new_seqn);
   	$(".popup-"+new_seqn).fadeIn(300);
   	$(".modal-title").html($(".popup-"+new_seqn).attr("alt"));
   });
   $(".arrow_popup_kiri").click(function(){
   	var max_urut = $("#popupz").attr("rel");
   	$(".popup").hide();
   	var seqn = $(this).attr("seqn");
   	if(seqn > 1) {
   		var new_seqn = parseInt(seqn) - 1;
   	} else {
   		var new_seqn = max_urut;
   	}
   	$(this).attr("seqn", new_seqn);
   	$(".arrow_popup_kanan").attr("seqn", new_seqn);
   	$(".popup-"+new_seqn).fadeIn(300);
   	$(".modal-title").html($(".popup-"+new_seqn).attr("alt"));
   });
   if($("#editor1").val()) {
   	$(".btn_next").attr("disabled", false);
   	$(".cls_rjk").show();
   }// else $(".btn_next").attr("disabled", true);
   
   $("#editor1").change(function(){
   	//if($("#editor1").val().length >= 5) {
   	if($("#editor1").val()) {
	   	$(".btn_next").attr("disabled", false);
	   	$(".cls_rjk").show();
	   } else {
	   	//$(".btn_next").attr("disabled", true);
	   	$(".cls_rjk").hide();
	  }
   });
   
   $(".btn_next").click(function(){
   	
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
	$(".fotoz").attr("required", true);
	if(confirm('Apakah anda yakin untuk submit Defect Item?')) {
		$("#con_detail").submit();
	} else return false;
});*/
$('#con_detail').on('submit', function(e) {
    // 1. Get the raw HTML form element
    var form = this; 
    // 2. Check if HTML5 validation passes (all 'required' fields are filled)
    if (form.checkValidity() === false) {
        // Let the browser show its built-in "Please fill out this field" tooltips
        return; 
    }
    // 3. If validation passes, prompt the user
    if (!confirm("Apakah anda yakin untuk submit Defect Item?")) {
        // If they click 'Cancel', stop the form submission
        e.preventDefault(); 
    }
});
$(".btn-danger").click(function(){
	var des = $("#editor1").val();
 	if(!des) {
 		$(".err_des").show();
 		$("#editor1").attr('style', 'border-color: red !important');
 		return false;
 	} else {
		if(confirm('Anda yakin Reject Defect ini ?')) {
			$("#rval").val(1);
			$("#con_detail").submit();
		} else return false;
	}
});
$(".btn-orange").click(function(){
	window.location="<?php echo site_url($filez);?>";
});
</script>
<!--<script src="https://cdn.ckeditor.com/4.15.1/full/ckeditor.js"></script>
<script src="<?php echo base_url();?>assets/js/editor.js"></script>-->