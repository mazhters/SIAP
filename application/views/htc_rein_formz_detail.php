<style>
#table-edit_wrapper{min-height:50px;}
</style>
<div class="container-fluid animatedParent animateOnce my-3">
    <div class="animated fadeInUpShort">
        <div class="card" style="background:white;">
        	<div class="col-md-12 text-red">
        		<div class="tbl-cell tbl-cell-title btn-info btn btn-label text-left">
							<?php echo strtoupper($labelz);?>
						</div>
        	</div>
        	<div style="padding:15px;">
						<table width="100%">
							<tr><td>Project</td><td> : <b><?php echo $pg_name;?></b></td><td width="100">HTC Code</td><td> : <b><?php echo $htc;?></b></td></tr>
							<tr><td width="100">Profit Center</td><td> : <b><?php echo $pc_name;?></b></td><td>Unit</td><td> : <b><?php echo $ut;?></b></td></tr>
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
							<div style="text-align:center;margin:50px 0px;">
		        		<button type='button' name='back' class='btn btn-orange btn-sm' style='width:100px;margin-right:100px;'>Back</button>
			        	<button type='button' name='assign' value='1' class='btn btn-primary btn-sm'>Print Form Re-Inspection</button>
			        </div>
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
        {orderable: false}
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
				window.location="<?php echo site_url($filez.'/htc_item/"+uid_list+"/sign');?>";
			});
		} else return false;
	});
	
	/*var link_print = "<?php echo site_url($this->file.'/formz_pdf/'.$param);?>";
	$("#table-edit_wrapper").append("<div class='tbl-cell tbl-cell-title' style='float:right;cursor:pointer;margin-top:10px;'><a class='text-white btn btn-primary' target='_blank' href='"+link_print+"'>Print Form Re-Inspection</a></div>");
	*/
	
	$(".btn-primary").click(function(){
		window.open("<?php echo site_url($this->file.'/formz_pdf/'.$param);?>", '_blank');
	});
	$(".btn-orange").click(function(){
		window.location="<?php echo site_url($filez);?>";
	});
});
</script>