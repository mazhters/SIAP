<div class="container-fluid animatedParent animateOnce my-3">
    <div class="animated fadeInUpShort">
        <div class="card" style="background:white;">
        	<div class="col-md-12 p-b-20 text-red">
        		<div class="tbl-cell tbl-cell-title btn-info btn btn-label">
							<?php echo strtoupper($labelz);?>
						</div>
        		<!--<div class="tbl-cell tbl-cell-title" style="float:right;cursor:pointer;">
							<a class="text-white btn btn-success" href="<?php echo site_url($filez.'/'.$functionz.'_detail/0');?>">Add New</a>
						</div>-->
        	</div>
        	<?php
        	$s_param = "";
        	$s_htc = $_POST['DTE'] ? $_POST['DTE'] : "";
        	$s_pc = $_POST['PC_Data'] ? $_POST['PC_Data'] : "";
        	$s_pr = $_POST['PG_Data'] ? $_POST['PG_Data'] : "";
        	$exp_pr = explode("/",$s_pr);
        	$s_ut = $_POST['Unit_Type_Code'] ? $_POST['Unit_Type_Code'] : "";
        	$s_param=$s_htc."mz".$s_pc."mz".$exp_pr[1]."mz".$s_ut;
        	$s_param_f=$s_htc."mz".$s_pc."mz".$s_pr."mz".$s_ut;
        	$data_filter = array("param"=> $s_param_f, "filez"=> $filez, "functionz"=> $functionz);
        	$this->load->view("filter", $data_filter);
        	?>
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
        	targets: [0,1,5,6],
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
	$('#table-edit').on('click', '.actx', function (e) {
		var relz = $(this).attr("rel");
		$(".up"+relz).show();
		e.stopPropagation();
	});
	$('#table-edit').on('click', '.pr', function (e) {
		var relz = $(this).attr("rel");
		$(".up"+relz).show();
		//e.stopPropagation();
	});
	/*$('#table-edit').on('click', 'tr', function (data) {
		var xxx = table.row(this).data()[7];
		window.location="<?php echo site_url('htc_item/htc_item/"+xxx+"/sign');?>";
	});*/

});
</script>