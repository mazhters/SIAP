<div class="container-fluid animatedParent animateOnce my-3">
    <div class="animated fadeInUpShort">
        <div class="card" style="background:white;">
        	<div class="col-md-12 p-b-20 text-red">
        		<div class="tbl-cell tbl-cell-title btn-info btn btn-label text-left">
							<?php echo strtoupper($labelz);?>
						</div>
        	</div>
        	<div class="row">
	        	<div class="col-md-8 p-b-20">
	        		<?php
	        		$opt_type=GetOptContractor();
		          echo form_dropdown("Ven_Code",$opt_type,"","class='form-control select2 pilih_con' style='width:20%;float:left;'");								                            
							?>
	        	</div>
	        	<div class="col-md-4 p-b-20">
	        		<input id="htcitemcode" placeholder="Search Item Code" class="form-control">
	        	</div>
	        </div>
        	<div class="card-body p-0">
          	<form id="form_dt" method="POST" action="#">
          		<input id="con_id" type="hidden" name="id_con" value="0">
              <table id="table-edit" class="table table-bordered table-hover">
								<thead>
									<tr>
										<!--<th width="20">No</th>-->
										<th>HTC - Item Code</th>
										<th>Lokasi | Element | Defect | Deskripsi</th>
										<th>Assign</th>
									</tr>
								</thead>
								<tbody>
									<?php
									$opt_loc=GetOptLocation();
								  $opt_el=GetOptElement();
								  $opt_df=GetOptDefect();
								  $opt_con=GetOptContractor();
									$no=0;
									$q = GetAll("Trx_HTC_Defect_Item",array("Sts_Record"=> "where/A", "Contractor"=> "order/asc"));
									foreach($q->result_array() as $r) {
										$no++;
										$lokasi = $opt_loc[$r['Loc_Code']] ? $opt_loc[$r['Loc_Code']] : $r['Loc_Code'];
										$element = $opt_el[$r['EL_Code']] ? $opt_el[$r['EL_Code']] : $r['EL_Code'];
										$defect = $opt_df[$r['DF_Code']] ? $opt_df[$r['DF_Code']] : $r['DF_Code'];
										$chk = "";//$r['Contractor'] > 0 ? "checked" : "";
										echo "<tr class='ic' rel='".$r['Item_Code']."'>";
										echo "<td>".$r['Item_Code']."</td>";
										echo "<td>".$lokasi." | ".$element." | ".$defect."<br>".$r['Description']."</td>";
										if($r['Contractor'] != "-") {
											echo "<td class='center'>Assign to ".$opt_con[$r['Contractor']]."<br><input class='chk_ch ck_it".$r['Item_Code']."' type='checkbox' value='1' rel='".$r['Item_Code']."' name='item_code[".$r['Item_Code']."]' ".$chk." style='margin-right:0px !important;' disabled><span class='sp".$r['Item_Code']."'></span></td>";
										} else echo "<td class='center'><input class='chk_ch ck_it".$r['Item_Code']."' type='checkbox' value='1' rel='".$r['Item_Code']."' name='item_code[".$r['Item_Code']."]' ".$chk." style='margin-right:0px !important;' disabled><span class='sp".$r['Item_Code']."'></span></td>";
										echo "</tr>";
									}
									?>
								</tbody>
							</table>
						</form>
          </div>
        </div>
    </div>
</div>
<script>
$(document).ready(function() {
	$(".pilih_con").change(function(){
		$("#con_id").val($(this).val());
		if($(this).val()=="0") {
			$(".chk_ch").prop("checked",false);
			$(".chk_ch").attr("disabled",true);
		} else {
			$(".chk_ch").attr("disabled",false);
		}
	});
	
	$(".chk_ch").click(function(){
		var rel = $(this).attr("rel");
		var con = $("#con_id").val();
		var vlz;
		if($(this).prop("checked")) vlz=1;
		else vlz=0;
		$.post("<?php echo site_url($filez.'/htc_assign_con_set');?>", {idz : rel, valz : vlz, conz:con},  function(response) {
			$(".sp"+rel).append("<br>Assign Success");
		});
	});
	
	$("#htcitemcode").keyup(function(){
		var val = $(this).val().toLowerCase();
		if(val.length >= 2) {
			$('#table-edit').find("tr.ic").attr("style", "display:none;");
			$('#table-edit').find("tr[rel*='"+val+"']").attr("style", "display:'';");
		} else $('#table-edit').find("tr.ic").attr("style", "display:'';");
	});
});
</script>