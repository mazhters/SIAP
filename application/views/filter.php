<?php
//echo $param;
if(!$label) $label = "Create Date";
$exp = explode("mz",$param);
$s_dte = $exp[0];
$s_pc = $exp[1];
$s_pr = $exp[2];
$s_ut = $exp[3];
?>
<form method="POST" action="<?php echo site_url($filez.'/'.$functionz);?>" style="margin-bottom:10px;">
	<div class="card-body p-0">
		<div class="col-md-12" style="">
  		<div class="row">
  			<!--<div class="col-md-3">
          <b>HTC Code</b>
          <input name="HTC_Code" class="form-control" value="<?php echo $s_htc;?>">
      	</div>-->
      	<div class="col-md-3">&nbsp;</div>
      	<div class="col-md-2"><b>Project</b><br>
  				<?php
          $paramx = GetPC();
					$opt=GetOptProjectCustom($paramx);
          echo form_dropdown("PG_Data",$opt,$s_pr, "id='dpg' class='select2 form-control'");
          ?>
        </div>
        <div class="col-md-3"><b>Profit Center</b><br>
  				<?php
          if($s_pr) $opt=GetOptProfitCenter($paramx);
          else $opt=array(''=> '- Profit Center -');
          echo form_dropdown("PC_Data",$opt,$s_pc, "id='dpc' class='select2 form-control'");
          ?>
        </div>
        <div class="col-md-2"><b>Unit</b><br>
  				<?php
  				if($s_pc) $opt=GetOptUnitPC($s_pc);
  				else $opt=array(''=> '- Unit -');
          echo form_dropdown("Unit_Type_Code",$opt,$s_ut, "id='dut' class='select2 form-control'");
          ?>
        </div>
        <div class="col-md-2"><b><?php echo $label;?></b><br>
        	<input name="DTE" type="text" class="date-time-picker form-control" data-options='{"timepicker":false, "format":"d-M-Y"}' value="<?php echo isset($s_dte) ? $s_dte : '';?>"/>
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