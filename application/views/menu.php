<aside class="main-sidebar fixed offcanvas shadow" data-toggle='offcanvas'>
    <section class="sidebar">
        <div class="w-150px mt-3 mb-3 ml-3">
            <img src="<?php echo base_url();?>assets/images/logo_siap3.png" alt="" style="width:50%;">
        </div>
        <div class="relative">
            <div class="user-panel p-3 light mb-2">
                <div>
                    <div class="float-left image">
                    	<?php
                    	$avatar = $this->session->userdata("admin_instansi");
                    	$img = $avatar ? str_replace("admin/","",base_url()."uploads/".$avatar) : base_url()."assets/img/dummy/u2.png";
                    	?>
                      <img class="user_avatar" src="<?php echo $img;?>" alt="Avatar" title="Avatar">
                    </div>
                    <div class="float-left info text-white">
                        <h6 class="font-weight-light mt-2 mb-1 text-black" style="margin-top:0px !important;margin-bottom:0px !important;"><b><?php echo $this->session->userdata("int_name");?></b></h6>
                        <div style="font-size:12px;line-height:12px;margin-bottom:5px;"><?php echo $this->session->userdata("int_email");?></div>
                        <!--<div style="white-space:nowrap;">-->
	                        <a href="<?php echo site_url('login/logout');?>"><b>( Logout )</b></a>
                      	<!--</div>-->
                    </div>
                </div>
            </div>
        </div>
        <ul class="sidebar-menu">
        	<?php
        	//if(GetUserGrup()==1) {
        	?>
            <li class="treeview">
            	<a href="<?php echo site_url('home');?>">
            		<i class="icon icon-dialpad blue-text"></i>
                <span>Dashboard</span>
           		</a>
            </li>
            <li class="treeview">
            	<a href="#">
            		<i class="icon icon-dialpad blue-text"></i>
                <span>Handover to Customer</span><i class="icon icon-angle-left s-18 pull-right"></i>
           		</a>
           		<ul class="treeview-menu">
           			<?php
           			$flow = GetFlowType();
           			//if(count($flow)==0) $flow[] = "CON";
           			//else {
         				//Cek Vendor
         				$pic = GetValue("PIC_Name","ST_Vendor_PIC",array("PIC_Email_ID"=> "where/".$this->session->userdata("int_email"), "Sts_Record"=> "where/A"));
         				if(!$pic) $pic = GetValue("PIC_Name","ST_Vendor_PIC",array("PIC_Email"=> "where/".$this->session->userdata("int_email"), "Sts_Record"=> "where/A"));
         				//GetValue("Ven_PIC_Email","Trx_HTC_Defect_Item_Con_PIC",array("Ven_PIC_Email"=> "where/".$this->session->userdata("int_email")));
         				if($pic) $flow[] = "CON";
           			//}
           			$flow_title = GetApvTitle();
           			if(in_array("CSI",$flow)) echo "<li><a href='".site_url('htc_defect')."'><i class='icon icon-angle-right s-18'></i>Customer Inspection</a></li>";
           			if(in_array("DFL",$flow)) echo "<li><a href='".site_url('htc_defect_sign')."'><i class='icon icon-angle-right s-18'></i>Sign Defect List Form</a></li>";
           			if(in_array("RSA",$flow)) echo "<li><a href='".site_url('htc_assign_con')."'><i class='icon icon-angle-right s-18'></i>Responsibility Assignment List</a></li>";
           			if(in_array("CON",$flow)) echo "<li><a href='".site_url('htc_con')."'><i class='icon icon-angle-right s-18'></i>Contractor Task List</a></li>";
           			if(in_array("APV",$flow) && in_array("APV-1",$flow_title)) echo "<li><a href='".site_url('htc_spv')."'><i class='icon icon-angle-right s-18'></i>Approval 1</a></li>";
           			if(in_array("APV",$flow) && in_array("APV-2",$flow_title)) echo "<li><a href='".site_url('htc_pm')."'><i class='icon icon-angle-right s-18'></i>Approval 2</a></li>";
           			if(in_array("APV",$flow) && in_array("APV-3",$flow_title)) echo "<li><a href='".site_url('htc_pmo')."'><i class='icon icon-angle-right s-18'></i>Approval 3</a></li>";
           			if(in_array("RIS",$flow)) {
           				echo "<li><a href='".site_url('htc_rein/formz')."'><i class='icon icon-angle-right s-18'></i>Print Form Re-Inspection</a></li>";
           				echo "<li><a href='".site_url('htc_rein/updz')."'><i class='icon icon-angle-right s-18'></i>Update Re-Inspection</a></li>";
           			}
           			if(in_array("ADM",$flow)) {
           				echo "<li><a href='".site_url('htc_adm')."'><i class='icon icon-angle-right s-18'></i>Administration</a></li>";
           				echo "<li><a href='".site_url('htc_finish')."'><i class='icon icon-angle-right s-18'></i>Complete</a></li>";
           			}
           			?>
	                <!--<li><a href="<?php echo site_url('htc_defect_sign');?>"><i class="icon icon-angle-right s-18"></i>Sign Defect List Form</a></li>
	                <li><a href="<?php echo site_url('htc_assign_con');?>"><i class="icon icon-angle-right s-18"></i>Responsibility Assignment List</a></li>
	                <li><a href="<?php echo site_url('htc_con');?>"><i class="icon icon-angle-right s-18"></i>Contractor Task List</a></li>
	                <li><a href="<?php echo site_url('htc_spv');?>"><i class="icon icon-angle-right s-18"></i>Project Approval List</a></li>
	                <!--<li><a href="<?php echo site_url('htc_item');?>"><i class="icon icon-angle-right s-18"></i>Defect Item</a></li>
	                <li><a href="<?php echo site_url('htc_status/htc_status/open');?>"><i class="icon icon-angle-right s-18"></i>Defect Open</a></li>
	                <li><a href="<?php echo site_url('htc_status/htc_status/process');?>"><i class="icon icon-angle-right s-18"></i>Defect Process</a></li>
	                <li><a href="<?php echo site_url('htc_status/htc_status/finish');?>"><i class="icon icon-angle-right s-18"></i>Defect Finish</a></li>-->
	            </ul>
            </li>
            <li class="treeview">
            	<a href="#">
            		<i class="icon icon-dialpad blue-text"></i>
                <span>Report</span><i class="icon icon-angle-left s-18 pull-right"></i>
           		</a>
           		<ul class="treeview-menu">
	                <li><a href="<?php echo site_url('report/defect_progress');?>"><i class="icon icon-angle-right s-18"></i>Defect Item Progress Report</a></li>
	                <li><a href="<?php echo site_url('report/defect_progress');?>"><i class="icon icon-angle-right s-18"></i>Closed Defect Item Report</a></li>
	                <li><a href="<?php echo site_url('report/defect_progress');?>"><i class="icon icon-angle-right s-18"></i>Defect List Report</a></li>
	                <li><a href="<?php echo site_url('report/defect_progress');?>"><i class="icon icon-angle-right s-18"></i>Total Defect Handover</a></li>
	                <li><a href="<?php echo site_url('report/defect_progress');?>"><i class="icon icon-angle-right s-18"></i>Defect Item Progress Report All</a></li>
	                <li><a href="<?php echo site_url('report/struktur_approval');?>"><i class="icon icon-angle-right s-18"></i>Struktur Approval</a></li>
	            </ul>
            </li>
            <?php
            if($this->session->userdata('menu_password')) {?>
            <li class="treeview">
            	<a href="<?php echo site_url('login/change_password');?>">
            		<i class="icon icon-dialpad blue-text"></i>
                <span>Change Password</span>
           		</a>
            </li>
          	<?php }?>
            <li class="treeview" style="display:none;">
            	<a href="#">
            		<i class="icon icon-dialpad blue-text"></i>
                <span>Master</span><i class="icon icon-angle-left s-18 pull-right"></i>
           		</a>
           		<ul class="treeview-menu">
	                <!--<li><a href="<?php echo site_url('master/akun');?>"><i class="icon icon-angle-right s-18"></i>User Access</a></li>-->
	                <li><a href="<?php echo site_url('master_project');?>"><i class="icon icon-angle-right s-18"></i>Project Group</a></li>
	                <li><a href="<?php echo site_url('master_property');?>"><i class="icon icon-angle-right s-18"></i>Property</a></li>
	                <li><a href="<?php echo site_url('master_location');?>"><i class="icon icon-angle-right s-18"></i>Location</a></li>
	                <li><a href="<?php echo site_url('master_unit');?>"><i class="icon icon-angle-right s-18"></i>Unit</a></li>
	                <li><a href="<?php echo site_url('master_element');?>"><i class="icon icon-angle-right s-18"></i>Element</a></li>
	            </ul>
            </li>
          <?php //}
          ?>
        </ul>
    </section>
</aside>