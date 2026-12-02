<style>
.mztable td, .mztable th{font-size:10px;}
.row div{float:left;text-align:center;}
</style>
<?php
$opt_pro=GetOptProject();
$opt_pt=GetOptProperty();
$opt_un=GetOptUnit();
$opt_ec=GetOptEntity();
$opt_pc=GetOptProfitCenter();
$opt_loc=GetOptLocationName();
$opt_el=GetOptElement();
$opt_df=GetOptDefect();
$db_master = $this->load->database('master', TRUE);
$cus = $db_master->query("Select * from SAP_Data_Unit_Cust where PC_Data='".$val['PC_Data']."' AND Unit_Code='".$val['Unit_Type_Code']."'")->result_array()[0];
?>
<div class="page-content">
    <div class="container-fluid">
	    	<section class="card card-gold">
					<div class="card-block">
						<h3 class="m-t-lg with-border m-t-0" style="text-align:center;">Defect List Re-Inspection</h3>
						<div class="row">
							<table class="mztable" width="100%" border="0">
								<tr>
									<td style="width:60px;"><b>Code</b></td>
									<td style="width:10px;">:</td>
									<td><?php echo $val['HTC_Code'];?></td>
									<!--<td><b>Property</b></td>
									<td>: <?php echo $opt_pt[$val['Prop_Type']];?></td>-->
									<td style="width:100px;"><b>Nama Pemilik</b></td>
									<td style="width:10px;">:</td>
									<td><?php echo $cus['Cust_Name'];?></td>
								</tr>
								<tr>
									<td><b>Project</b></td>
									<td style="width:10px;">:</td>
									<td><?php echo $opt_pro[$val['PG_Data']];?></td>
									<!--<td><b>Entity Code</b></td>
									<td>: <?php echo $opt_ec[$val['EC_Data']];?></td>-->
									<td><b>No Telp</b></td>
									<td style="width:10px;">:</td>
									<td><?php echo $cus['Cust_Telp'];?></td>
								</tr>
								<tr>
									<td><b>Unit</b></td>
									<td style="width:10px;">:</td>
									<td><?php echo $val['Unit_Type_Code'];?></td>
									<!--<td><b>Profil Center</b></td>
									<td>: <?php echo $opt_pc[$val['PC_Data']];?></td>-->
									<td><b>Email</b></td>
									<td style="width:10px;">:</td>
									<td><?php echo $cus['Cust_Email'];?></td>
								</tr>
							</table>
						</div>
						
						<div class="row" style="margin-top:20px;">
							<table class="mztable" border="1" width="100%">
								<tr>
									<th class="center" rowspan="2">Item Code</th>
									<th class="center" rowspan="2">Lokasi</th>
									<th class="center" rowspan="2">Element</th>
									<th class="center" rowspan="2" width="150">Defect</th>
									<th class="center" rowspan="2" width="80">Deskripsi</th>
									<th class="center" colspan="3">Status</th>
								</tr>
								<tr>
									<th class="center" width="10">Approve</th>
									<th class="center" width="10">Reject</th>
									<th class="center" width="10">Pending</th>
								</tr>
								<?php
								$admin_id=permission();
								$no=0;
								//$q = GetAll("Trx_HTC_Defect_Item",array("HTC_Code"=> "where/".$val['HTC_Code'], "PC_Data"=> "where/".$val['PC_Data'], "Sts_Record"=> "where/A"));
								$q = $this->db->query("SELECT a.* FROM Trx_HTC_Defect_Item a INNER JOIN Trx_HTC_Apv b on b.Item_Code=a.Item_Code WHERE a.HTC_Code='".$val['HTC_Code']."' AND a.PC_Data='".$val['PC_Data']."' AND a.Sts_Record='A' AND b.Flow_Type='RIS' AND b.Apv_User='".$admin_id."' ORDER BY a.PC_Data asc, a.Item_Code asc");
								foreach($q->result_array() as $r) {
									$no++;
									$Loc = $r['Loc_Name'];//$opt_loc[$r['Loc_Code']];
									$El = $r['EL_Name'];//$opt_el[$r['EL_Code']];
									$Df = $r['DF_Name'];//$opt_df[$r['DF_Code']];
									echo "<tr>";
									//echo "<td style='text-align:center;'>".$no."</td>";
									echo "<td style='text-align:center;width:100px;'>".$r['Item_Code']."</td>";
									echo "<td>".$Loc."</td>";
									echo "<td>".$El."</td>";
									echo "<td>".$Df."</td>";
									echo "<td>".$r['Description']."</td>";
									//echo "<td style='text-align:center;'>".$r['Sts_Record']."</td>";
									if($r['Sts_Apv']=="F") echo "<td style='text-align:center;'>X</td>";
									else echo "<td>&nbsp;</td>";
									if($r['Sts_Apv']=="R") echo "<td style='text-align:center;'>X</td>";
									else echo "<td>&nbsp;</td>";
									if($r['Sts_Apv']=="P") echo "<td style='text-align:center;'>X</td>";
									else echo "<td>&nbsp;</td>";
									echo "</tr>";
								}
								?>
							</table>
						</div>
						
						<div class="row" style="margin-top:50px;">
							<table class="mztable" border="0" width="100%">
								<tr>
									<td style="width:50%;">
										&nbsp;
									</td>
									<td style="width:50%;">
										<table style="width:100%;">
											<tr>
												<td style="width:50%;text-align:center;"><br>Diserahkan Oleh</td>
												<td style="width:50%;text-align:center;"><br>Diterima Oleh</td>
											</tr>
											<tr>
												<td style="width:50%;text-align:center;"><br><br><br><br><br><u>Project/Property</u><br>Tgl:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<br><br></td>
												<td style="width:50%;text-align:center;"><br><br><br><br><br><u>Konsumen</u><br>Tgl:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<br><br></td>
											</tr>
										</table>
									</td>
								</tr>
							</table>							
						</div>
					</div>
				</section>
    </div>
</div>