		<div class="container-fluid animatedParent animateOnce my-3">
		    <div class="animated">
		        <div class="card">
		            <div class="card-header white" style="margin-bottom:0px;">
		                <h6>Dashboard</h6>
		            </div>
		            <?php
	          		/*$jum_signup = $this->db->query("select * from kg_member where is_delete=0 AND type_reg2 in (10,11,12) AND type_reg in (8,6,17,13,14,15,16,19,20,18)");
	          		$jum_reg = $this->db->query("select * from kg_member where is_delete=0 AND ktp is not null AND type_reg2 in (10,11,12) AND type_reg in (8,6,17,13,14,15,16,19,20,18)");
	          		$jum_dao = GetAll("member_dao", array("id_parents >"=> "where/0", "is_delete"=> "where/0"))->num_rows();
	          		$jum_speaker = $this->db->query("select * from kg_member where is_delete=0 AND type_reg2 in (10) AND type_reg in (8,6,17,13,14,15,16,19,20,18)")->num_rows();*/
	          		?>
		            <div class="card-body p-0" style="background:white;">
		                <div class="lightSlider" data-item="4" data-item-xl="4" data-item-md="3" data-item-sm="1"
		                    data-pause="7000" data-pager="false" data-auto="false" data-loop="true">
		                    <div class="col-md-12 text-center p-t-b-20" style="background:#f4ecad;">
		                        <h5 class="font-weight-normal s-14">Defect List</h5>
		                        <div class="col-md-12 float-left">
		                            <span
		                                class="s-36 font-weight-bold text-black"><?php echo GetAll("Trx_HTC_Defect_List",array("Sts_Record"=> "where/A"))->num_rows();?></span><br>
		                        </div>
		                    </div>
		                    <div class="col-md-12 text-center p-t-b-20" style="background:#dfd4f4;">
		                        <h5 class="font-weight-normal s-14">Defect Item</h5>
		                        <div class="col-md-12 float-left">
		                            <span
		                                class="s-36 font-weight-bold text-black"><?php echo GetAll("Trx_HTC_Defect_Item",array("Sts_Record"=> "where/A"))->num_rows();?></span><br>
		                        </div>
		                    </div>
		                    <div class="col-md-12 text-center p-t-b-20" style="background:#f4ecad;">
		                        <h5 class="font-weight-normal s-14">Assignment</h5>
		                        <div class="col-md-12 float-left">
		                            <span class="s-36 font-weight-bold text-black"><?php echo GetAll("Trx_HTC_Defect_Item_Con",array("Sts_Record"=> "where/A"))->num_rows();?></span><br>
		                        </div>
		                    </div>
		                    <div class="col-md-12 text-center p-t-b-20" style="background:#dfd4f4;">
		                        <h5 class="font-weight-normal s-14">Complete</h5>
		                        <div class="col-md-12 float-left">
		                            <span class="s-36 font-weight-bold text-black"><?php echo GetAll("Trx_HTC_Apv",array("Apv_Status"=> "where/F"))->num_rows();?></span><br>
		                        </div>
		                    </div>
		                </div>
		            </div>
		        </div>
		    </div>
		</div>