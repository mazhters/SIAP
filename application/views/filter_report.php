<?php
//echo $param;
$s_param=$s_pr."mz".$s_pc."mz".$s_ut."mz".$s_stat."mz".$s_cre_f."mz".$s_cre_t;
if(!$label) $label = "Create Date";
$exp = explode("mz",$param);
$s_pr = $exp[0];
$s_pc = $exp[1];
$s_ut = $exp[2];
$s_stat = $exp[3];
$s_cre_f = $exp[4];
$s_cre_t = $exp[5];
?>
<form method="POST" action="<?php echo site_url($filez.'/'.$functionz);?>" style="margin-bottom:10px;">
	<div class="card-body p-0">
		<div class="col-md-12" style="">
  		<div class="row">
  			<div class="col-md-2"><b>Project</b><br>
  				<?php
          $paramx = GetPC();
					$opt=GetOptProjectCustom($paramx);
          echo form_dropdown("s_pr",$opt,$s_pr, "id='dpg' class='select2 form-control'");
          ?>
        </div>
        <div class="col-md-2"><b>Profit Center</b><br>
  				<?php
          if($s_pr) $opt=GetOptProfitCenter($paramx);
          else $opt=array(''=> '- Profit Center -');
          echo form_dropdown("s_pc",$opt,$s_pc, "id='dpc' class='select2 form-control'");
          ?>
        </div>
        <div class="col-md-2"><b>Unit</b><br>
  				<?php
  				if($s_pc) $opt=GetOptUnitPC($s_pc);
  				else $opt=array(''=> '- Unit -');
          echo form_dropdown("s_ut",$opt,$s_ut, "id='dut' class='select2 form-control'");
          ?>
        </div>
        <div class="col-md-2"><b>Status</b><br>
  				<?php
          $opt=GetOptStatusReport();
          echo form_dropdown("s_stat",$opt,$s_stat, "class='select2 form-control'");
          ?>
        </div>
        <div class="col-md-2"><b>Create Date (From)</b><br>
        	<input name="s_cre_f" type="text" class="date-time-picker form-control" data-options='{"timepicker":false, "format":"d-M-Y"}' value="<?php echo isset($s_cre_f) ? $s_cre_f : '';?>"/>
        </div>
        <div class="col-md-2"><b>Create Date (To)</b><br>
        	<input name="s_cre_t" type="text" class="date-time-picker form-control" data-options='{"timepicker":false, "format":"d-M-Y"}' value="<?php echo isset($s_cre_t) ? $s_cre_t : '';?>"/>
        </div>
  		</div>
  	</div>
  	<div class="col-md-12 text-right" style="margin-top:10px;">
  		<input type="submit" class="btn btn-primary" value="Filter">
  	</div>
  </div>
</form>
<script>
$(document).ready(function() {	
 $('#dpg').select2({
 }).on('change', function(e) {
 		$("#dpc").val("").change();
	  $("#dpt").val("").change();
	  $("#dut").val("").change();
		 var d_pg = $("#dpg option:selected").val();
		 $('#dpc').select2({
			ajax: {
		    url: "<?php echo site_url('filter/filter_opt/PC/"+d_pg+"');?>",
		  }
		 }).on('change', function(e) {
		 	 $("#dut").val("").change();
 			 var d_pg = $("#dpg option:selected").val();
			 var d_pc = $("#dpc option:selected").val();
			 $('#dut').select2({
				ajax: {
			    url: "<?php echo site_url('filter/filter_opt/UT/"+d_pg+"/"+d_pc+"');?>",
			  }			 	
			});
		});
 });
 
 var d_pg = $("#dpg option:selected").val();
 $('#dpc').select2({
			ajax: {
		    url: "<?php echo site_url('filter/filter_opt/PC/"+d_pg+"');?>",
		  }
		 }).on('change', function(e) {
		 	 $("#dut").val("").change();
 			 var d_pg = $("#dpg option:selected").val();
			 var d_pc = $("#dpc option:selected").val();
			 $('#dut').select2({
				ajax: {
			    url: "<?php echo site_url('filter/filter_opt/UT/"+d_pg+"/"+d_pc+"');?>",
			  }			 	
			});
		});
});
</script>