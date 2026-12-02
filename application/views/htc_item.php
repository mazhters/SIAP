<style>
#table-edit_wrapper{min-height:unset;}
</style>
<div class="container-fluid animatedParent animateOnce my-3">
    <div class="animated fadeInUpShort">
        <div class="card" style="background:white;">
        	<div class="col-md-12 text-red">
        		<div class="tbl-cell tbl-cell-title btn-info btn btn-label text-left">
							<?php if(!$finish) {$link_back="htc_defect";echo strtoupper($labelz);}?>
							<?php if($finish=="sign") {$link_back="htc_defect_sign";echo strtoupper($labelz);}?>
						</div>
						<?php
						if(!$finish){?>
        		<div class="tbl-cell tbl-cell-title" style="float:right;cursor:pointer;">
							<a class="text-white btn btn-success" href="<?php echo site_url($filez.'/'.$functionz.'_detail/'.$param.'/0');?>">Add Defect</a>
							<?php if($cek_defect) {?>
								<a class="text-white btn btn-primary" href="#">Submit</a>
							<?php } ?>
						</div>
						<?php }?>
        	</div>
        	<div style="padding:15px;">
						<table width="100%">
							<tr><td>Project</td><td> : <b><?php echo $pg_name;?></b></td><td width="100">HTC Code</td><td> : <b><?php echo $htc;?></b></td></tr>
							<tr><td width="100">Profit Center</td><td> : <b><?php echo $pc_name;?></b></td><td>Unit</td><td> : <b><?php echo $ut;?></b></td><?php if($finish=="sign") {?><td style="text-align:right;"><a class="text-white btn btn-success" href="<?php echo site_url($filez.'/'.$functionz.'_detail/'.$param.'/0/sign');?>">Add Defect</a></td><?php }?></tr>
						</table>
					</div>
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
						<div style="text-align:center;margin:50px 0px;">
							<button type='button' name='back' class='btn btn-orange btn-sm' style='width:200px;margin-right:100px;'>Back</button>
						</div>
          </div>
        </div>
    </div>
</div>
<script src="<?php echo base_url();?>assets/js/datatables-net/datatables.min.js"></script>
<link href="<?php echo base_url();?>assets/css/datatables-net.min.css" rel="stylesheet" type="text/css" />
<script>
var finishz = "<?php echo $finish;?>";
var table;
$(document).ready(function() {
	$(".btn-primary").click(function(){
		if(confirm('Anda yakin Submit Defect ini ?')) {
			var pc_data = "<?php echo $pc;?>";
			var htc_data = "<?php echo $htc;?>";
			$.post("<?php echo site_url($filez.'/'.$functionz.'_submit');?>", {PC_Data : pc_data, HTC_Code : htc_data},  function(response) {
				if(response=="ok") window.location="<?php echo site_url('htc_defect');?>";
			});
		}
	});
	$(".ganti_type").change(function(){
		var rel = $(this).val();
		window.location="<?php echo site_url($filez.'/'.$functionz.'/"+rel+"');?>";
	});
  //datatables
  table = $('#table-edit').DataTable({
      //"scrollY": "970px",
      "order" : [],
      "ordering": false,
      "searching": false,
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
        	targets: [0,1,6],
	        className: 'tengah'
	      },
      ],
      "ajax": {
          "url": "<?php echo site_url($filez.'/'.$functionz.'_list/'.$htc.'/'.$pc.'/'.$param.'/'.$finish);?>",
          "type": "POST"
      },
  });
  $('#table-edit').on('click', '.akt', function () {
  	var rel = $(this).attr("rel");
  	var uid_list = $(this).attr("alt");
  	if(confirm('Are your sure Delete ?')) {
			$.post("<?php echo site_url($filez.'/'.$functionz.'_delete');?>", {idz : rel},  function(response) {
				window.location="<?php echo site_url($filez.'/htc_item/"+uid_list+"/"+finishz+"');?>";
			});
		} else return false;
	});
	$(".btn-orange").click(function(){
		window.location="<?php echo site_url($link_back);?>";
	});
});
</script>