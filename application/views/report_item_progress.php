<div class="container-fluid animatedParent animateOnce my-3">
    <div class="animated fadeInUpShort">
        <div class="card" style="background:white;">
        	<div class="col-md-12 p-b-20 text-red">
        		<div class="tbl-cell tbl-cell-title btn-info btn btn-label">
							<?php echo strtoupper($labelz);?>
						</div>
        	</div>
        	<?php
        	$s_param = "";
        	$exp_pr = explode("/",$_POST['s_pr']);
        	$s_pr = $exp_pr[1];
        	$s_pc = $_POST['s_pc'] ? $_POST['s_pc'] : "";
        	$s_ut = $_POST['s_ut'] ? $_POST['s_ut'] : "";
        	$s_stat = $_POST['s_stat'] ? $_POST['s_stat'] : "";
        	$s_cre_f = $_POST['s_cre_f'] ? $_POST['s_cre_f'] : "";
        	$s_cre_t = $_POST['s_cre_t'] ? $_POST['s_cre_t'] : "";
        	if($s_pr || $s_pc || $s_ut || $s_stat || $s_cre_f || $s_cre_t) {
        		$s_param=$s_pr."mz".$s_pc."mz".$s_ut."mz".$s_stat."mz".$s_cre_f."mz".$s_cre_t;
        		$s_param_f=$_POST['s_pr']."mz".$s_pc."mz".$s_ut."mz".$s_stat."mz".$s_cre_f."mz".$s_cre_t;
        	}
        	$data_filter = array("param"=> $s_param_f, "filez"=> $filez, "functionz"=> $functionz);
        	$this->load->view("filter_report", $data_filter);
        	?>
        	<!--<form method="POST" action="<?php echo site_url($filez.'/'.$functionz);?>" style="margin-bottom:10px;">
        		<div class="card-body p-0">
	        		<div class="col-md-12" style="">
	          		<div class="row">
	          			<div class="col-md-2"><b>Project</b><br>
	          				<?php
                    $opt=GetOptProject();
                    echo form_dropdown("s_pr",$opt,$s_pr, "class='select2 form-control'");
                    ?>
	                </div>
	                <div class="col-md-2"><b>Profit Center</b><br>
	          				<?php
                    $param = GetPC();
                    $opt=GetOptProfitCenter($param);
                    echo form_dropdown("s_pc",$opt,$s_pc, "class='select2 form-control'");
                    ?>
	                </div>
	                <div class="col-md-2"><b>Unit</b><br>
	          				<?php
                    $opt=GetOptUnitPC();
                    echo form_dropdown("s_ut",$opt,$s_ut, "class='select2 form-control'");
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
	        </form>-->
	        
	        <?php
	        if($s_param) {?>
        	<div class="card-body p-0">
          	<form id="form_dt" method="POST" action="#">
              <table id="table-edit" class="table table-bordered table-hover">
								<thead>
									<tr>
										<th width="20">No</th>
										<?php
										$exp = explode(",",$label_field);
										foreach($exp as $e) {
											echo "<th>".$e."</th>";
										}
										?>
										<th>Action</th>
									</tr>
								</thead>
								<tbody>
								</tbody>
							</table>
						</form>
          </div>
        	<?php }
        	?>
        </div>
    </div>
</div>
<script src="<?php echo base_url();?>assets/js/datatables-net/datatables.min.js"></script>
<link href="<?php echo base_url();?>assets/css/datatables-net.min.css" rel="stylesheet" type="text/css" />
<script>
var table;
$(document).ready(function() {
	$(".ganti_type").change(function(){
		var rel = $(this).val();
		window.location="<?php echo site_url($filez.'/'.$functionz.'/"+rel+"');?>";
	});
  //datatables
  table = $('#table-edit').DataTable({
      //"scrollY": "970px",
      "order" : [],
      "ordering": false,
      "searching": true,
      "info": false,
      "processing": true, //Feature control the processing indicator.
      "serverSide": true, //Feature control DataTables' server-side processing mode.
      "scrollX" : true,
      "lengthChange": true,
      "lengthMenu": [[10, 50, 100], [10, 50, 100]],
      "language": {
      	"search": "Cari",
      },
      "columnDefs" : [
      	{orderable: false,},
        {
        	targets: [],
	        className: 'kanan'
	      },
	      {
        	targets: [0,1,2],
	        className: 'tengah'
	      },
      ],
      "ajax": {
          "url": "<?php echo site_url($filez.'/'.$functionz.'_list/'.$s_param);?>",
          "type": "POST"
      },
  });
  $('#table-edit').on('click', '.akt', function () {
  	var rel = $(this).attr("rel");
		var zz = $(this).attr("zz");
		var lbl;
		if(zz==2) lbl="Delete";
		else lbl="";
		if(confirm('Are your sure '+lbl+' ?')) {
			$.post("<?php echo site_url($filez.'/'.$functionz.'_aktif');?>", {idz : rel, akt : zz},  function(response) {
				window.location="<?php echo site_url($filez.'/main');?>";
			});
		} else return false;
	});
});
</script>