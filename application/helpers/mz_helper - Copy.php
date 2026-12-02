<?php  if (!defined('BASEPATH')) exit('No direct script access allowed');

if (!function_exists('print_mz')){	
	function print_mz($data)
	{
		echo "<pre>";
		print_r($data);
		echo "</pre>";
		die();
	}
}

if (!function_exists('lastq')){	
	function lastq()
	{
		$CI =& get_instance();
		die($CI->db->last_query());
	}
}

if (!function_exists('cekIpad')){
	function cekIpad()
	{
		$user_agent = $_SERVER['HTTP_USER_AGENT'];
		if(preg_match('/ipad/i',$user_agent)) return TRUE;
		else return FALSE;
	}
}

if (!function_exists('lang_url')){
	function lang_url($uri_string){
		return site_url(lang_preferred(true).'/'.$uri_string);
	}
}

if(!function_exists('GetDaystogo')){
	function GetDaystogo($tgl)
	{
		$countdown = (strtotime($tgl) - strtotime(date("Y-m-d"))) / 86400;
		return $countdown;
	}
}
	
function cekAccessMenu($ref_menu)
{
	$CI =& get_instance();
	$CI->db->where("filez",$ref_menu);
	$query = $CI->db->get("user_menu_input");
	//die($this->db->last_query());
	return $query;
}

function cekLogin($username,$userpass)
{
	$CI =& get_instance();
	$db_master = $CI->load->database('master', TRUE);
	$db_master->where("App_User_Id",$username);
	$db_master->where("User_Pass_Temp",$userpass);
	$db_master->where("App_Code","AIMS");
	$query=$db_master->get("APP_User_Temp_Pass");
	return $query;
}
	
if (!function_exists('permission')){
	function permission()
	{
		$CI =& get_instance();
		if(!$CI->session->userdata("int_grup")){
			redirect(site_url("login"));
			/*$CI->session->set_userdata('int_name','Mazhters');
			$CI->session->set_userdata('int_grup','8910');
			$CI->session->set_userdata('int_id','1');*/
		}
		
		return $CI->session->userdata("int_id");
	}
}

if (!function_exists('GetUserID')){
	function GetUserID()
	{
		$CI =& get_instance();
		return $CI->session->userdata("int_id");
	}
}

if (!function_exists('GetEmail')){
	function GetEmail()
	{
		$CI =& get_instance();
		return $CI->session->userdata("int_email");
	}
}

if (!function_exists('GetUserGrup')){
	function GetUserGrup()
	{
		$CI =& get_instance();
		return $CI->session->userdata("int_grup");
	}
}

if (!function_exists('GetHeaderFooter')){	
	function GetHeaderFooter($flag_sidebar=NULL)
	{
		$CI =& get_instance();
		
		if($CI->session->userdata('int_id'))
		{
			$data['dis_login'] = "display:'';";
			$data['nama_user'] = $CI->session->userdata('int_name');
			//$data['breadcrumb'] = Breadcrumb();
		}
		else
		{
			$data['dis_login'] = "display:none;";
			$data['nama_user'] = "";
		}
		
		$data['header'] = 'header';
		$data['menu'] = 'menu';
		$data['breadcrumb'] = 'breadcrumb';
		$data['footer'] = 'footer';

		return $data;
	}
}

if (!function_exists('cek_akses')){
	function cek_akses($db, $id_menu, $int_grup)
	{
		$CI =& get_instance();
		$CI->db->where("id_user_grup", $int_grup);
		$CI->db->where("id_menu", $id_menu);
		$q = $CI->db->get("user_auth");
		if($q->num_rows() > 0) return true;
		else return false;
	}
}

if (!function_exists('Breadcrumb')){
	function Breadcrumb()
	{
		$CI =& get_instance();
		$breadcrumb = "";//Home
		$flag=1;
		$id_menu = $id_menu_temp = GetValue("id","user_menu", array("filez"=> "where/".$CI->uri->segment(1)));
		if($id_menu)
		{
			while($flag)
			{
				$CI->db->where("id", $id_menu);
				$q = $CI->db->get("user_menu");
				foreach($q->result_array() as $r)
				{
					if($id_menu_temp == $id_menu) $breadcrumb = "<li class='bread_".strtolower($r['title'])."'>".$r['title']."</li>".$breadcrumb;
					else $breadcrumb = "<li class='bread_".strtolower($r['title'])."'><a href='".site_url($r['filez'])."'><b>".$r['title']."</b></a></li>".$breadcrumb;
					$id_menu=$r['id_parents'];
					if($r['id_parents'] == 0) $flag=0;
				}
			}
		}
		
		if($CI->uri->segment(1) == "home" || !$CI->uri->segment(1)) return "<li class='first bread_home'><a>Dashboard</a></li><li class='bread_nas'><a>Nasional</a></li><li>&nbsp;</li>";
		else return "<li class='first bread_home'><a>Dashboard</a></li>".$breadcrumb;
	}
}

if (!function_exists('GetValue')){
	function GetValue($field,$table,$filter=array(),$filter_where_in=array())
	{
		$CI =& get_instance();
		$CI->db->select($field);
		foreach($filter as $key=> $value)
		{
			$exp = explode("/",$value);
			if(isset($exp[1]))
			{
				if($exp[0] == "where") $CI->db->where($key, $exp[1]);
				else if($exp[0] == "like") $CI->db->like($key, $exp[1]);
				else if($exp[0] == "like_after") $CI->db->like($key, $exp[1], 'after');
				else if($exp[0] == "like_before") $CI->db->like($key, $exp[1], 'before');
				else if($exp[0] == "not_like") $CI->db->not_like($key, $exp[1]);
				else if($exp[0] == "not_like_after") $CI->db->not_like($key, $exp[1], 'after');
				else if($exp[0] == "not_like_before") $CI->db->not_like($key, $exp[1], 'before');
				else if($exp[0] == "wherebetween"){
					$xx=explode(',',$exp[1]);
				 $CI->db->where($key.' >=',$xx[0]);
				 $CI->db->where($key.' <=',$xx[1]);
				}
				else if($exp[0] == "order")
				{
					$key = str_replace("=","",$key);
					$CI->db->order_by($key, $exp[1]);
				}
				else if($key == "limit") $CI->db->limit($exp[1], $exp[0]);
			}
			
			if($exp[0] == "group") $CI->db->group_by($key);
		}
		
		foreach($filter_where_in as $key=> $value)
		{
			if(preg_match("/!=/", $key)) $CI->db->where_not_in(str_replace("!=","",$key), $value);
			else $CI->db->where_in($key, $value);
		}
		
		$q = $CI->db->get($table);
		foreach($q->result_array() as $r)
		{
			return $r[$field];
		}
		return 0;
	}
}

if (!function_exists('GetValueMST')){
	function GetValueMST($field,$table,$filter=array(),$filter_where_in=array())
	{
		$CI =& get_instance();
		$dbx = $CI->load->database('default', TRUE);
		$dbx->select($field);
		foreach($filter as $key=> $value)
		{
			$exp = explode("/",$value);
			if(isset($exp[1]))
			{
				if($exp[0] == "where") $dbx->where($key, $exp[1]);
				else if($exp[0] == "like") $dbx->like($key, $exp[1]);
				else if($exp[0] == "like_after") $dbx->like($key, $exp[1], 'after');
				else if($exp[0] == "like_before") $dbx->like($key, $exp[1], 'before');
				else if($exp[0] == "not_like") $dbx->not_like($key, $exp[1]);
				else if($exp[0] == "not_like_after") $dbx->not_like($key, $exp[1], 'after');
				else if($exp[0] == "not_like_before") $dbx->not_like($key, $exp[1], 'before');
				else if($exp[0] == "wherebetween"){
					$xx=explode(',',$exp[1]);
				 $dbx->where($key.' >=',$xx[0]);
				 $dbx->where($key.' <=',$xx[1]);
				}
				else if($exp[0] == "order")
				{
					$key = str_replace("=","",$key);
					$dbx->order_by($key, $exp[1]);
				}
				else if($key == "limit") $dbx->limit($exp[1], $exp[0]);
			}
			
			if($exp[0] == "group") $dbx->group_by($key);
		}
		
		foreach($filter_where_in as $key=> $value)
		{
			if(preg_match("/!=/", $key)) $dbx->where_not_in(str_replace("!=","",$key), $value);
			else $dbx->where_in($key, $value);
		}
		
		$q = $dbx->get($table);
		foreach($q->result_array() as $r)
		{
			return $r[$field];
		}
		return 0;
	}
}

if (!function_exists('GetAll')){
	function GetAll($tbl,$filter=array(),$filter_where_in=array())
	{
		$CI =& get_instance();
		foreach($filter as $key=> $value)
		{
			// Multiple Like
			if(is_array($value))
			{
				$key = str_replace(" =","",$key);
				$like="";
				$v=0;
				foreach($value as $r=> $s)
				{
					$v++;
					$exp = explode("/",$s);
					if(isset($exp[1]))
					{
						if($exp[0] == "like")
						{
							if($key == "tanggal" || $key == "tahun")
							{
								$key = "tanggal";
								if(strlen($exp[1]) == 4)
								{
									if($v == 1) $like .= $key." LIKE '%".$exp[1]."-%' ";
									else $like .= " OR ".$key." LIKE '%".$exp[1]."-%' ";
								}
								else 
								{
									if($v == 1) $like .= $key." LIKE '%-".$exp[1]."-%' ";
									else $like .= " OR ".$key." LIKE '%-".$exp[1]."-%' ";
								}
							}
							else
							{
								if($v == 1) $like .= $key." LIKE '%".$exp[1]."%' ";
								else $like .= " OR ".$key." LIKE '%".$exp[1]."%' ";
							}
						}
					}
				}
				if($like) $CI->db->where("id > 0 AND ($like)");
				$exp[0]=$exp[1]="";
			}
			else $exp = explode("/",$value);
			
			if(isset($exp[1]))
			{
				if($exp[0] == "where") $CI->db->where($key, $exp[1]);
				else if($exp[0] == "like") $CI->db->like($key, $exp[1]);
				else if($exp[0] == "or_like") $CI->db->or_like($key, $exp[1]);
				else if($exp[0] == "like_after") $CI->db->like($key, $exp[1], 'after');
				else if($exp[0] == "like_before") $CI->db->like($key, $exp[1], 'before');
				else if($exp[0] == "not_like") $CI->db->not_like($key, $exp[1]);
				else if($exp[0] == "not_like_after") $CI->db->not_like($key, $exp[1], 'after');
				else if($exp[0] == "not_like_before") $CI->db->not_like($key, $exp[1], 'before');
				else if($exp[0] == "wherebetween"){
					$xx=explode(',',$exp[1]);
				 $CI->db->where($key.' >=',$xx[0]);
				 $CI->db->where($key.' <=',$xx[1]);
				}
				else if($exp[0] == "order")
				{
					$key = str_replace("=","",$key);
					$CI->db->order_by($key, $exp[1]);
				}
				else if($key == "limit") $CI->db->limit($exp[1], $exp[0]);
			}
			else if($exp[0] == "where") $CI->db->where($key);
			
			if($exp[0] == "group") $CI->db->group_by($key);
		}
		
		foreach($filter_where_in as $key=> $value)
		{
			if(preg_match("/!=/", $key)) $CI->db->where_not_in(str_replace("!=","",$key), $value);
			else $CI->db->where_in($key, $value);
		}
		
		$q = $CI->db->get($tbl);
		//die($CI->db->last_query());
		
		return $q;
	}
}

if (!function_exists('GetAllMST')){
	function GetAllMST($tbl,$filter=array(),$filter_where_in=array())
	{
		$CI =& get_instance();
		$dbx = $CI->load->database('default', TRUE);
		foreach($filter as $key=> $value)
		{
			// Multiple Like
			if(is_array($value))
			{
				$key = str_replace(" =","",$key);
				$like="";
				$v=0;
				foreach($value as $r=> $s)
				{
					$v++;
					$exp = explode("/",$s);
					if(isset($exp[1]))
					{
						if($exp[0] == "like")
						{
							if($key == "tanggal" || $key == "tahun")
							{
								$key = "tanggal";
								if(strlen($exp[1]) == 4)
								{
									if($v == 1) $like .= $key." LIKE '%".$exp[1]."-%' ";
									else $like .= " OR ".$key." LIKE '%".$exp[1]."-%' ";
								}
								else 
								{
									if($v == 1) $like .= $key." LIKE '%-".$exp[1]."-%' ";
									else $like .= " OR ".$key." LIKE '%-".$exp[1]."-%' ";
								}
							}
							else
							{
								if($v == 1) $like .= $key." LIKE '%".$exp[1]."%' ";
								else $like .= " OR ".$key." LIKE '%".$exp[1]."%' ";
							}
						}
					}
				}
				if($like) $dbx->where("id > 0 AND ($like)");
				$exp[0]=$exp[1]="";
			}
			else $exp = explode("/",$value);
			
			if(isset($exp[1]))
			{
				if($exp[0] == "where") $dbx->where($key, $exp[1]);
				else if($exp[0] == "like") $dbx->like($key, $exp[1]);
				else if($exp[0] == "or_like") $dbx->or_like($key, $exp[1]);
				else if($exp[0] == "like_after") $dbx->like($key, $exp[1], 'after');
				else if($exp[0] == "like_before") $dbx->like($key, $exp[1], 'before');
				else if($exp[0] == "not_like") $dbx->not_like($key, $exp[1]);
				else if($exp[0] == "not_like_after") $dbx->not_like($key, $exp[1], 'after');
				else if($exp[0] == "not_like_before") $dbx->not_like($key, $exp[1], 'before');
				else if($exp[0] == "wherebetween"){
					$xx=explode(',',$exp[1]);
				 $dbx->where($key.' >=',$xx[0]);
				 $dbx->where($key.' <=',$xx[1]);
				}
				else if($exp[0] == "order")
				{
					$key = str_replace("=","",$key);
					$dbx->order_by($key, $exp[1]);
				}
				else if($key == "limit") $dbx->limit($exp[1], $exp[0]);
			}
			else if($exp[0] == "where") $dbx->where($key);
			
			if($exp[0] == "group") $dbx->group_by($key);
		}
		
		foreach($filter_where_in as $key=> $value)
		{
			if(preg_match("/!=/", $key)) $dbx->where_not_in(str_replace("!=","",$key), $value);
			else $dbx->where_in($key, $value);
		}
		
		$q = $dbx->get($tbl);		
		return $q;
	}
}

if (!function_exists('GetAllSelect')){
	function GetAllSelect($tbl,$select,$filter=array(),$filter_where_in=array())
	{
		$CI =& get_instance();
		$CI->db->select($select);
		foreach($filter as $key=> $value)
		{
			// Multiple Like
			if(is_array($value))
			{
				$key = str_replace(" =","",$key);
				$like="";
				$v=0;
				foreach($value as $r=> $s)
				{
					$v++;
					$exp = explode("/",$s);
					if(isset($exp[1]))
					{
						if($exp[0] == "like")
						{
							if($key == "tanggal" || $key == "tahun")
							{
								$key = "tanggal";
								if(strlen($exp[1]) == 4)
								{
									if($v == 1) $like .= $key." LIKE '%".$exp[1]."-%' ";
									else $like .= " OR ".$key." LIKE '%".$exp[1]."-%' ";
								}
								else 
								{
									if($v == 1) $like .= $key." LIKE '%-".$exp[1]."-%' ";
									else $like .= " OR ".$key." LIKE '%-".$exp[1]."-%' ";
								}
							}
							else
							{
								if($v == 1) $like .= $key." LIKE '%".$exp[1]."%' ";
								else $like .= " OR ".$key." LIKE '%".$exp[1]."%' ";
							}
						}
					}
				}
				if($like) $CI->db->where("id > 0 AND ($like)");
				$exp[0]=$exp[1]="";
			}
			else $exp = explode("/",$value);
			
			if(isset($exp[1]))
			{
				if($exp[0] == "where") $CI->db->where($key, $exp[1]);
				else if($exp[0] == "like") $CI->db->like($key, $exp[1]);
				else if($exp[0] == "like_after") $CI->db->like($key, $exp[1], 'after');
				else if($exp[0] == "like_before") $CI->db->like($key, $exp[1], 'before');
				else if($exp[0] == "not_like") $CI->db->not_like($key, $exp[1]);
				else if($exp[0] == "not_like_after") $CI->db->not_like($key, $exp[1], 'after');
				else if($exp[0] == "not_like_before") $CI->db->not_like($key, $exp[1], 'before');
				else if($exp[0] == "order")
				{
					$key = str_replace("=","",$key);
					$CI->db->order_by($key, $exp[1]);
				}
				else if($key == "limit") $CI->db->limit($exp[1], $exp[0]);
			}
			else if($exp[0] == "where") $CI->db->where($key);
			
			if($exp[0] == "group") $CI->db->group_by($key);
		}
		
		foreach($filter_where_in as $key=> $value)
		{
			$CI->db->where_in($key, $value);
		}
		
		$q = $CI->db->get($tbl);
		//die($CI->db->last_query());
		
		return $q;
	}
}

if (!function_exists('GetQuery')){
	function GetQuery($field,$table,$where='',$order='',$group='')
	{
		$CI =& get_instance();
		$where = !empty($where) ? "WHERE ".$where : "";
		$order = !empty($order) ? "ORDER BY ".$order : "";
		$group = !empty($group) ? "GROUP BY ".$group : "";		
		
		$q = $CI->db->query("SELECT $field FROM $table $where $order $group");
		
		return $q;
	}
}

if (!function_exists('GetJoin')){
	function GetJoin($tbl,$tbl_join,$condition,$type,$select,$filter=array(),$filter_where_in=array())
	{
		$CI =& get_instance();
		$CI->db->select($select);
		foreach($filter as $key=> $value)
		{
			// Multiple Like
			if(is_array($value))
			{
				if($key == "group") $CI->db->group_by($value);
				$exp[0]=$exp[1]="";
			}
			else $exp = explode("/",$value);
			if(isset($exp[1]))
			{
				if($exp[0] == "where") $CI->db->where($key, $exp[1]);
				else if($exp[0] == "like") $CI->db->like($key, $exp[1]);
				else if($exp[0] == "or_like") $CI->db->or_like($key, $exp[1]);
				else if($exp[0] == "order") $CI->db->order_by($key, $exp[1]);
				else if($key == "limit") $CI->db->limit($exp[1], $exp[0]);
			}
			
			if($exp[0] == "group") $CI->db->group_by($key);
		}
		
		foreach($filter_where_in as $key=> $value)
		{
			if(preg_match("/!=/", $key)) $CI->db->where_not_in(str_replace("!=","",$key), $value);
			else $CI->db->where_in($key, $value);
		}
		
		$CI->db->join($tbl_join, $condition, $type);
		$q = $CI->db->get($tbl);
		//die($CI->db->last_query());
		
		return $q;
	}
}

if (!function_exists('GetSum')){
	function GetSum($table,$field,$filter=array(),$get="")
	{
		$CI =& get_instance();
		$CI->db->select("SUM($field) as total");
		foreach($filter as $key=> $value)
		{
			$exp = explode("/",$value);
			if(isset($exp[1]))
			{
				if($exp[0] == "where") $CI->db->where($key, $exp[1]);
				else if($exp[0] == "like") $CI->db->like($key, $exp[1]);
				else if($exp[0] == "likel") $CI->db->like($key, $exp[1], 'before');
				else if($exp[0] == "liker") $CI->db->like($key, $exp[1], 'after');
				else if($exp[0] == "order") $CI->db->order_by($key, $exp[1]);
				else if($key == "limit") $CI->db->limit($exp[1], $exp[0]);
			}
			
			if($exp[0] == "group") $CI->db->group_by($key);
		}
		
		$q = $CI->db->get($table);
		
		if($get == "value")
		{
			$val = 0;
			//die($CI->db->last_query());
			foreach($q->result_array() as $r) $val=$r['total'];
			return $val;
		}
		else return $q;
	}
}

if (!function_exists('GetCount')){
	function GetCount($table,$field,$filter=array(),$get="")
	{
		$CI =& get_instance();
		$CI->db->select("$field as label, COUNT($field) as total");
		foreach($filter as $key=> $value)
		{
			$exp = explode("/",$value);
			if(isset($exp[1]))
			{
				if($exp[0] == "where") $CI->db->where($key, $exp[1]);
				else if($exp[0] == "like") $CI->db->like($key, $exp[1]);
				else if($exp[0] == "likel") $CI->db->like($key, $exp[1], 'before');
				else if($exp[0] == "liker") $CI->db->like($key, $exp[1], 'after');
				else if($exp[0] == "order") $CI->db->order_by($key, $exp[1]);
				else if($key == "limit") $CI->db->limit($exp[1], $exp[0]);
			}
			
			if($exp[0] == "group") $CI->db->group_by($key);
		}
		$q = $CI->db->get($table);
		if($get == "value")
		{
			$val = 0;
			//die($CI->db->last_query());
			foreach($q->result_array() as $r) $val=$r['total'];
			return $val;
		}
		else return $q;
	}
}

if (!function_exists('GetCountIn')){
	function GetCountIn($table,$field,$filter=array(),$filter_where_in=array(),$get="")
	{
		$CI =& get_instance();
		$CI->db->select("$field, COUNT($field) as total");
		foreach($filter as $key=> $value)
		{
			$exp = explode("/",$value);
			if(isset($exp[1]))
			{
				if($exp[0] == "where") $CI->db->where($key, $exp[1]);
				else if($exp[0] == "like") $CI->db->like($key, $exp[1]);
				else if($exp[0] == "order") $CI->db->order_by($key, $exp[1]);
				else if($key == "limit") $CI->db->limit($exp[1], $exp[0]);
			}
			
			if($exp[0] == "group") $CI->db->group_by($key);
		}
		
		foreach($filter_where_in as $key=> $value)
		{
			if(preg_match("/!=/", $key)) $CI->db->where_not_in(str_replace("!=","",$key), $value);
			else $CI->db->where_in($key, $value);
		}
		
		$q = $CI->db->get($table);
		if($get == "value")
		{
			$val = 0;
			//die($CI->db->last_query());
			foreach($q->result_array() as $r) $val=$r['total'];
			return $val;
		}
		else return $q;
	}
}

if (!function_exists('GetColumns')){	
	function GetColumns($tbl)
	{
		$CI =& get_instance();
		//if(substr($tbl,0,3) != "mz_") $tbl = "mz_".$tbl;
		$query = $CI->db->query("SHOW COLUMNS FROM ".$tbl);
		return $query->result_array();
	}
}
	
if (!function_exists('GetUrlDate')){	
	function GetUrlDate($date)
	{
		$exp1 = explode(" ", $date);
		$exp = explode("-",$exp1[0]);
		return $exp[2]."/".$exp[1]."/".$exp[0];
	}
}

if (!function_exists('ExplodeNameFile')){
	function ExplodeNameFile($source)
	{
		$ext = strrchr($source, '.');
		$name = ($ext === FALSE) ? $source : substr($source, 0, -strlen($ext));

		return array('ext' => substr($ext,1), 'name' => $name);
	}
}

if (!function_exists('GetThumb')){	
	function GetThumb($image, $path="_thumb")
	{
		$exp = ExplodeNameFile($image);
		return $exp['name'].$path.$exp['ext'];
	}
}

if (!function_exists('ResizeImage')){	
	function ResizeImage($up_file,$w,$h)
	{
		//Resize
		$CI =& get_instance();
		$config['image_library'] = 'gd2';
		$config['source_image'] = $up_file;
		$config['dest_image'] = "./".$CI->config->item('path_upload')."/";
		$config['create_thumb'] = TRUE;
		$config['maintain_ratio'] = TRUE; //Width=Height
		$config['height'] = $h;
		$config['width'] = $w;
		
		$CI->load->library('image_lib', $config);
		if($CI->image_lib->resize()) return 1;
		else return 0; 
	}
}

if (!function_exists('InputFile')){
	function InputFile($filez,$filesize=500)
	{
		$CI =& get_instance();
		$file_up = $_FILES[$filez]['name'];
		$ext_file = strrchr($file_up, '.');
		$file_up = str_replace($ext_file,"",$file_up);
		$file_up = str_replace("-","_",url_title($file_up)).".".date("YmdHis").$ext_file;
		$myfile_up	= $_FILES[$filez]['tmp_name'];
		$ukuranfile_up = $_FILES[$filez]['size'];
		if($filez == "foto" || $filez == "foto1" || $filez == "foto2")
		$up_file = "./".$CI->config->item('path_upload')."/tokoh/".$file_up;
		else
		$up_file = "./".$CI->config->item('path_upload')."/".$file_up;
		
		if($ukuranfile_up < ($filesize * 1024))
		{
			if(strtolower($ext_file) == ".jpg" || strtolower($ext_file) == ".JPG" ||strtolower($ext_file) == ".jpeg" || strtolower($ext_file) == ".png")
			{
				if(copy($myfile_up, $up_file))
				{
					//Thumbnail
					//ResizeImage($up_file, 250, 250);
					return $file_up;
				}
			}
			//else if(strtolower($ext_file) == ".doc" || strtolower($ext_file) == ".docx" || strtolower($ext_file) == ".pdf")
			else
			{
				if(copy($myfile_up, $up_file))
				{
					return $file_up;
				}
				else return 3;
			}
			
		}
		else return 2;
	}
}

if (!function_exists('Page')){
	function Page($jum_record,$lmt,$pg,$path,$uri_segment)
	{
		$link = "";
		$config['base_url'] = $path;
		$config['total_rows'] = $jum_record;
		$config['per_page'] = $lmt;
		$config['num_links'] = 3;
		$config['cur_tag_open'] = '<li class="page-item"><strong>';
		$config['cur_tag_close'] = '</strong></li>';
		$config['num_tag_open'] = '<li class="page-item">';
		$config['num_tag_close'] = '</li>';
		$config['next_tag_open'] = '<li class="page-item">';
		$config['next_tag_close'] = '</li>';
		$config['prev_tag_open'] = '<li class="page-item">';
		$config['prev_tag_close'] = '</li>';
		$config['first_tag_open'] = '<li class="page-item">';
		$config['first_tag_close'] = '</li>';
		$config['last_tag_open'] = '<li class="page-item">';
		$config['last_tag_close'] = '</li>';
		$config['uri_segment'] = $uri_segment;
		$CI =& get_instance();
		$CI->load->library('pagination');
		$CI->pagination->initialize($config);
		$link = $CI->pagination->create_links();
		return $link;
	}
}

if (!function_exists('Limit')){
	function Limit() {
		return 15;
	}
}

if (!function_exists('CaptchaSecurityImages')){	
	function CaptchaSecurityImages($width='120',$height='40',$characters='6') 
	{
		$CI =& get_instance();
		$font = './assets/font/monofont.ttf';
		$code = generateCode($characters);
		/* font size will be 75% of the image height */
		$font_size = $height * 0.75;
		$image = @imagecreate($width, $height) or die('Cannot initialize new GD image stream');
		/* set the colours */
		$background_color = imagecolorallocate($image, 255, 255, 255);
		$text_color = imagecolorallocate($image, 20, 40, 100);
		$noise_color = imagecolorallocate($image, 100, 120, 180);
		/* generate random dots in background */
		for( $i=0; $i<($width*$height)/3; $i++ ) {
			imagefilledellipse($image, mt_rand(0,$width), mt_rand(0,$height), 1, 1, $noise_color);
		}
		/* generate random lines in background */
		for( $i=0; $i<($width*$height)/150; $i++ ) {
			imageline($image, mt_rand(0,$width), mt_rand(0,$height), mt_rand(0,$width), mt_rand(0,$height), $noise_color);
		}
		/* create textbox and add text */
		$textbox = imagettfbbox($font_size, 0, $font, $code) or die('Error in imagettfbbox function');
		$x = ($width - $textbox[4])/2;
		$y = ($height - $textbox[5])/2;
		imagettftext($image, $font_size, 0, $x, $y, $text_color, $font , $code) or die('Error in imagettftext function');
		
		
		/* output captcha image to browser */
		header('Content-Type: image/jpeg');
		imagejpeg($image);
		imagedestroy($image);
		$CI->session->set_userdata("security_code", $code);
	}
}

if (!function_exists('GetTanggal')){	
	function GetTanggal($tgl)
	{
		if(strlen($tgl) == 1) $tgl = "0".$tgl;
		return $tgl;
	}
}

if (!function_exists('GetBulanIndo')){	
	function GetBulanIndo($Bulan)
	{
		if($Bulan == "January")
			$Bulan = "Januari";
		else if($Bulan == "February")
			$Bulan = "Februari";
		else if($Bulan == "March")
			$Bulan = "Maret";
		else if($Bulan == "May")
			$Bulan = "Mei";
		else if($Bulan == "June")
			$Bulan = "Juni";
		else if($Bulan == "July")
			$Bulan = "Juli";
		else if($Bulan == "August")
			$Bulan = "Agustus";
		else if($Bulan == "October")
			$Bulan = "Oktober";
		else if($Bulan == "December")
			$Bulan = "Desember";

		return $Bulan;
	}
}

if (!function_exists('GetMonthIndex')){	
	function GetMonthIndex($var)
	{
		$bln = array("Jan"=> "01","Feb"=> "02","Mar"=> "03","Apr"=> "04","May"=> "05","Jun"=> "06","Jul"=> "07","Aug"=> "08","Sep"=> "09","Oct"=> "10","Nov"=> "11","Dec"=> "12");
		return $bln[$var];
	}
}

if (!function_exists('GetMonth')){	
	function GetMonth($id)
	{
		$bln = array("","Jan","Feb","Mar","Apr","May","Jun","Jul","Aug","Sep","Oct","Nov","Dec");
		return $bln[$id];
	}
}

if (!function_exists('GetMonthFull')){	
	function GetMonthFull($id)
	{
		$id=intval($id);
		$bln = array("","Januari","Februari","Maret","April","Mei","Juni","Juli","Agustus","September","Oktober","November","Desember");
		return $bln[$id];
	}
}

if (!function_exists('GetMonthShort')){	
	function GetMonthShort($val)
	{
		$bln = array("Januari"=> "Jan","Februari"=>"Feb","Maret"=>"Mar","April"=>"Apr","Mei"=>"May","Juni"=>"Jun","Juli"=>"Jul","Agustus"=>"Aug","September"=>"Sep","Oktober"=>"Oct","November"=>"Nov","Desember"=>"Dec");
		return $bln[$val];
	}
}

if (!function_exists('GetOptDate')){	
	function GetOptDate()
	{
		$opt[''] = "- Tanggal -";
		for($i=1;$i<=31;$i++)
		{
			if(strlen($i) == 1) $j = "0".$i;
			else $j=$i;
			$opt[$j] = $j;
		}
		return $opt;
	}
}

if (!function_exists('GetOptMonth')){	
	function GetOptMonth()
	{
		$opt[''] = "- Bulan -";
		$bln = array("01"=> "Januari","02"=> "Februari","03"=> "Maret","04"=>"April","05"=>"Mei","06"=>"Juni",
		"07"=>"Juli","08"=>"Agustus","09"=>"September","10"=>"Oktober","11"=>"November","12"=>"Desember");
		foreach($bln as $r=> $val)
		{
			$opt[$r] = $val;
		}
		
		return $opt;
	}
}

if (!function_exists('GetOptMonthFull')){	
	function GetOptMonthFull()
	{
		$opt[''] = "- Bulan -";
		$bln = array("Januari"=> "Januari","Februari"=> "Februari","Maret"=> "Maret","April"=>"April","Mei"=>"Mei","Juni"=>"Juni",
		"Juli"=>"Juli","Agustus"=>"Agustus","September"=>"September","Oktober"=>"Oktober","November"=>"November","Desember"=>"Desember");
		foreach($bln as $r=> $val)
		{
			$opt[$r] = $val;
		}
		
		return $opt;
	}
}

if (!function_exists('GetOptTahun')){	
	function GetOptTahun()
	{
		$opt[''] = "- Tahun -";
		for($i=date("Y");$i>=1930;$i--) {
			$opt[$i] = $i;
		}
		
		return $opt;
	}
}

if (!function_exists('GetOptProv')){	
	function GetOptProv()
	{
		$opt=array();
		$opt[''] = "- Pilih Provinsi -";
		$q = GetAll("provinsi");
		foreach($q->result_array() as $r) {
			//$opt[$r['id_prov']] = ucwords(strtolower($r['provinsi']));
			$opt[$r['id']] = ($r['provinsi']);
		}
		
		return $opt;
	}
}

if (!function_exists('GetKabList')){	
	function GetKabList($id_prov=0, $id_kab=0)
	{
		$opt=array();
		$opt[''] = "- Pilih Kota -";
		$q = GetAll("kota", array("provinsi_id"=> "where/".$id_prov));
		foreach($q->result_array() as $r) {
			$opt[$r['id']] = $r['kabupaten'];
		}
		$xx = form_dropdown("id_city",$opt,isset($id_kab) ? $id_kab : "","class=\"form-control\"");
		return $xx;
	}
}

if (!function_exists('GetOptKab')){	
	function GetOptKab($id_prov=0)
	{
		$opt=array();
		$opt[''] = "- Pilih Kab/Kota -";
		if($id_prov) $q = GetAll("ref_kab", array("id_prov"=> "where/".$id_prov));
		else $q = GetAll("ref_kab");
		foreach($q->result_array() as $r) {
			if($id_prov) $opt[$r['id_kab']] = $r['kabupaten'];
			else $opt[$r['id_kab']] = $r['kabupaten'];
		}
		if(!count($opt)) $opt[] = "- Kabupaten/Kota -";
		
		return $opt;
	}
}

if (!function_exists('GetOptKecByProv')){	
	function GetOptKecByProv($id_prov=0)
	{
		$opt=array();
		$q = GetAll("zref_kec", array("id_prov"=> "where/".$id_prov));
		foreach($q->result_array() as $r) {
			$opt[$r['id_kec']] = $r['kecamatan'];
		}
				
		return $opt;
	}
}

if (!function_exists('GetOptDesaByProv')){	
	function GetOptDesaByProv($id_prov=0)
	{
		$opt=array();
		$q = GetAll("zref_desa", array("id_prov"=> "where/".$id_prov));
		foreach($q->result_array() as $r) {
			$opt[$r['id']] = $r['desa'];
		}
				
		return $opt;
	}
}

if (!function_exists('GetOptDesaByKab')){	
	function GetOptDesaByKab($id=0)
	{
		$opt=array();
		$q = GetAll("ref_kel", array("id_kab"=> "where/".$id));
		foreach($q->result_array() as $r) {
			$opt[$r['id']] = $r['desa'];
		}
				
		return $opt;
	}
}

if (!function_exists('GetOptKec')){	
	function GetOptKec($id_kab=0)
	{
		$opt=array();
		$opt[''] = "- Pilih Kecamatan -";
		if($id_kab) $q = GetAll("ref_kec", array("id_kab"=> "where/".$id_kab));
		else $q = GetAll("ref_kec");
		foreach($q->result_array() as $r) {
			$opt[$r['id_kec']] = $r['kecamatan'];
		}
		if(!count($opt)) $opt[] = "- Kecamatan -";
		
		return $opt;
	}
}

if (!function_exists('GetOptBulan')){	
	function GetOptBulan()
	{
		$opt=array(""=> "- bln -");
		for($i=1;$i<=12;$i++) {
			if($i<10) $i="0".$i;
			$opt[$i] = $i;
		}
		
		return $opt;
	}
}

/* OPTIONS DROPDOWN */

if (!function_exists('GetOptPublish')){	
	function GetOptPublish()
	{
		$opt = array("Publish"=> "Publish", "NotPublish"=> "NotPublish");
		
		return $opt;
	}
}

if (!function_exists('GetOptGrup')){	
	function GetOptGrup()
	{
		$q = GetAll("int_grup");
		$opt[''] = "- Grup User -";
		foreach($q->result_array() as $r)
		{
			$opt[$r['id']] = $r['title'];
		}
		
		return $opt;
	}
}

if (!function_exists('GetOptMenuTop')){	
	function GetOptMenuTop()
	{
		$q = GetAll("menu_top", array("is_publish"=> "where/1"));
		$opt[''] = "- Parent Menu -";
		foreach($q->result_array() as $r)
		{
			$opt[$r['id']] = $r['title'];
		}
		
		return $opt;
	}
}

if (!function_exists('GetOptMenuBottom')){	
	function GetOptMenuBottom()
	{
		$q = GetAll("menu_bottom", array("is_publish"=> "where/1"));
		$opt[''] = "- Parent Menu -";
		foreach($q->result_array() as $r)
		{
			$opt[$r['id']] = $r['title'];
		}
		
		return $opt;
	}
}

if (!function_exists('GetOptBlogCat')){	
	function GetOptBlogCat()
	{
		$opt = array();
		$q = GetAll("blog_cat", array("is_publish"=> "where/1", "is_delete"=> "where/0"));
		foreach($q->result_array() as $r)
		{
			$opt[$r['id']] = $r['title'];
		}
		
		return $opt;
	}
}

if (!function_exists('GetOptProductCat')){	
	function GetOptProductCat()
	{
		$opt = array();
		$q = GetAll("product_cat", array("is_publish"=> "where/1", "is_delete"=> "where/0"));
		foreach($q->result_array() as $r)
		{
			$opt[$r['id']] = $r['title'];
		}
		
		return $opt;
	}
}

if (!function_exists('GetOptVideoCat')){	
	function GetOptVideoCat()
	{
		$opt = array();
		$q = GetAll("video_cat", array("is_publish"=> "where/1", "is_delete"=> "where/0"));
		foreach($q->result_array() as $r)
		{
			$opt[$r['id']] = $r['title'];
		}
		
		return $opt;
	}
}

if (!function_exists('GetOptMediaCat')){	
	function GetOptMediaCat()
	{
		$opt = array();
		$q = GetAll("media_cat", array("is_publish"=> "where/1", "is_delete"=> "where/0"));
		foreach($q->result_array() as $r)
		{
			$opt[$r['id']] = $r['title'];
		}
		
		return $opt;
	}
}

if (!function_exists('DelImage')){	
	function DelImage()
	{
		$CI =& get_instance();
		$int_id = $this->auth();
		$mz_function = new mz_function();
		$id = $CI->input->post('del_id_img');
		$table = $CI->input->post('del_table');
		$field = $CI->input->post('del_field');
		
		$GetFile = GetValue($field,$table, array("id"=> "where/".$id));
		$GetThumb = GetThumb($GetFile);
		if(file_exists("./".$CI->config->item('path_upload')."/".$GetFile)) unlink("./".$CI->config->item('path_upload')."/".$GetFile);
		if(file_exists("./".$CI->config->item('path_upload')."/".$GetThumb)) unlink("./".$CI->config->item('path_upload')."/".$GetThumb);
		
		$data[$field] = "";
		$this->db->where("id", $id);
		$this->db->update($table, $data);
	}
}

if (!function_exists('FormatTanggal')){
	function FormatTanggal($tgl, $flag="time")
	{
		if($flag=="time") {
			$exp = explode("-", substr($tgl,0,10));
			$time = substr($tgl,11,8);
			$tgl = $exp[2]."/".date("M", strtotime($tgl))."/".$exp[0]." ".$time;
		} else {
			$exp = explode("-", $tgl);
			$tgl = $exp[2]." ".GetMonthFull(intval($exp[1]))." ".$exp[0];
		}
		return $tgl;
	}
}

if (!function_exists('FormatTanggalShort')){
	function FormatTanggalShort($tgl)
	{
		$exp = explode("-", $tgl);
		//$tgl = $exp[2]." ".GetMonth(intval($exp[1]))." ".substr($exp[0],2,2);
		$tgl = $exp[2]." ".GetMonth(intval($exp[1]))." ".$exp[0];
		return $tgl;
	}
}

if (!function_exists('FormatTanggalChart')){
	function FormatTanggalChart($tgl)
	{
		$exp = explode("-", $tgl);
		//$tgl = $exp[2]." ".GetMonth(intval($exp[1]))." ".substr($exp[0],2,2);
		$tgl = $exp[2]."/".$exp[1];
		return $tgl;
	}
}

if (!function_exists('Rupiah')){
	function Rupiah($rp)
	{
		if($rp && $rp!="-") return "Rp ".number_format($rp,0,",",".").",-";
		else return 0;
	}
}

if (!function_exists('Decimal')){
	function Decimal($rp,$koma=2)
	{
		$rp = str_replace(" ","",$rp);
		if($rp=="-1") return "N/A";
		else if($rp && $rp!="-") return number_format($rp,$koma);
		else return 0;
	}
}

if (!function_exists('Number')){
	function Number($rp)
	{
		$rp = str_replace(" ","",$rp);
		if($rp && $rp!="-") return number_format($rp,0,",",".");
		else return 0;
	}
}

if (!function_exists('KomaToTitik')){
	function KomaToTitik($rp)
	{
		return str_replace(",","",$rp);
	}
}

if (!function_exists('GetFilename')){
	function GetFilename($val)
	{
		if($val) return substr($val,15);
		else return "";
	}
}

if (!function_exists('GetTanggalIndo')){
	function GetTanggalIndo($val, $time=NULL)
	{
		$dt = strtotime($val);
		$dt = date("d", $dt)." ".GetBulanIndo(date("F", $dt))." ".date("Y", $dt);
		if($time) $dt .= "&nbsp;&nbsp;".substr($val,11,8);
		return $dt;
	}
}

if (!function_exists('GetTanggalIndoNew')){
	function GetTanggalIndoNew($val, $time=NULL)
	{
		$exp=explode("/",$val);
		$new_val=$exp[2]."-".$exp[1]."-".$exp[0];
		$dt = strtotime($new_val);
		$dt = date("d", $dt)." ".GetBulanIndo(date("F", $dt))." ".date("Y", $dt);
		if($time) $dt .= "&nbsp;&nbsp;".substr($val,11,8);
		return $dt;
	}
}

if (!function_exists('to_excel')){
	function to_excel($query, $filename='xlsoutput')
	{
		$headers = '';
	  header("Content-type: application/x-msdownload");
	  header("Content-Disposition: attachment; filename=$filename.xls");
	  echo "$headers\n$query";
	}
}

if (!function_exists('to_doc')){
	function to_doc($query, $filename='docoutput')
	{
		header("Content-type: application/msword");
	  header("Content-Disposition: attachment; filename=$filename.doc");
	  echo "$query";
	}
}

if (!function_exists('CekKotaKab')){
	function CekKotaKab($kab)
	{
		if(preg_match("/jakarta/", strtolower($kab)) || preg_match("/seribu/", strtolower($kab))) $kab = $kab;
		else if(!preg_match("/kota /", strtolower($kab))) $kab = "Kabupaten ".$kab;
		else $kab = str_replace("KOTA", "Kota", $kab);
		return $kab;
	}
}

if (!function_exists('GetProv')){	
	function GetProv($id)
	{
		return GetValue("provinsi", "zref_prov", array("id_prov"=> "where/".$id));
	}
}

if (!function_exists('GetKab')){	
	function GetKab($id)
	{
		return GetValue("kabupaten", "zref_kab", array("id_kab"=> "where/".$id));
	}
}

if (!function_exists('GetKec')){	
	function GetKec($id)
	{
		return GetValue("kecamatan", "zref_kec", array("id_kec"=> "where/".$id));
	}
}

if (!function_exists('GetDesa')){	
	function GetDesa($id)
	{
		return GetValue("desa", "zref_desa", array("id_desa"=> "where/".$id));
	}
}

if (!function_exists('GetConfig')){
	function GetConfig($kode='')
	{
		$val = $kode ? GetValue("param", "config", array("kode"=> "where/".$kode)) : "";
		
		return $val;
	}
}

if (!function_exists('randPassword')){	
	function randPassword()
	{
		$pass = "";
		$jum = rand(1,5);
		
		//Huruf
		$huruf = "abcdefghijkmnpqrstuvwxyzABCDEFGHJKLMNPQRSTUVWXYZ";
		for($i=1;$i<=$jum;$i++) {
			$pass .= substr($huruf,rand(0,47),1);
		}
		
		//Angka
		$angka = "23456789";
		for($i=1;$i<=9-$jum;$i++) {
			$pass .= substr($angka,rand(0,7),1);
		}
		
		return $pass;
	}
}

if (!function_exists('randPIN')){	
	function randPIN()
	{
		$pass = "";
		//Angka
		$angka = "1234567890";
		for($i=1;$i<=6;$i++) {
			$pass .= substr($angka,rand(0,9),1);
		}
		
		return $pass;
	}
}

//Intiland//////////////////////////////////////////////////////////////////////////////////////
if (!function_exists('GetDocType')){
	function GetDocType()
	{
		$CI =& get_instance();
		$dbx = $CI->load->database('default', TRUE);
		$q = $dbx->query("Select Doc_Type from ST_NF_Apv where Apv_User='".$CI->session->userdata("int_id")."' AND Sts_Record='A' Group by Doc_Type");
		$dt=array();
		foreach($q->result_array() as $r) {
			$dt[] = $r['Doc_Type'];
		}
		return $dt;
	}
}

if (!function_exists('GetFlowType')){
	function GetFlowType()
	{
		$CI =& get_instance();
		$dbx = $CI->load->database('default', TRUE);
		$q = $dbx->query("Select Flow_Type from ST_NF_Apv where Apv_User='".$CI->session->userdata("int_id")."' AND Sts_Record='A' Group by Flow_Type");
		$ft=array();
		foreach($q->result_array() as $r) {
			$ft[] = $r['Flow_Type'];
		}
		return $ft;
	}
}

if (!function_exists('GetApvTitle')){
	function GetApvTitle()
	{
		$CI =& get_instance();
		$dbx = $CI->load->database('default', TRUE);
		$q = $dbx->query("Select Apv_Title from ST_NF_Apv where Apv_User='".$CI->session->userdata("int_id")."' AND Sts_Record='A' Group by Apv_Title");
		$ft=array();
		foreach($q->result_array() as $r) {
			$ft[] = $r['Apv_Title'];
		}
		return $ft;
	}
}

if (!function_exists('GetEC')){
	function GetEC()
	{
		$CI =& get_instance();
		$dbx = $CI->load->database('default', TRUE);
		$q = $dbx->query("Select EC from ST_NF_Apv where Apv_User='".$CI->session->userdata("int_id")."' AND Sts_Record='A' Group by EC");
		$ec=array();
		foreach($q->result_array() as $r) {
			$ec[] = $r['EC'];
		}
		return $ec;
	}
}

if (!function_exists('GetECFromPC')){	
	function GetECFromPC($val)
	{
		$CI =& get_instance();
		$dbx = $CI->load->database('master', TRUE);
		$EC="";
		$q = $dbx->query("Select Company_Code from ST_Profit_Center where Profit_Center='".$val."'");
		foreach($q->result_array() as $r) {
			$EC = $r['Company_Code'];
		}	
		return $EC;
	}
}

if (!function_exists('GetPGFromPC')){	
	function GetPGFromPC($val)
	{
		$CI =& get_instance();
		$dbx = $CI->load->database('default', TRUE);
		$PG="";
		$q = $dbx->query("Select PG_Code from ST_PC_PG where Profit_Center='".$val."'");
		foreach($q->result_array() as $r) {
			$PG = $r['PG_Code'];
		}	
		return $PG;
	}
}

if (!function_exists('GetPC')){
	function GetPC()
	{
		$CI =& get_instance();
		$dbx = $CI->load->database('default', TRUE);
		$q = $dbx->query("Select PC from ST_NF_Apv where Apv_User='".$CI->session->userdata("int_id")."' AND Sts_Record='A' Group by PC");
		$pc=array();
		foreach($q->result_array() as $r) {
			$pc[] = $r['PC'];
		}
		return $pc;
	}
}


if (!function_exists('GetOptProject')){	
	function GetOptProject($param=NULL)
	{
		$CI =& get_instance();
		$dbx = $CI->load->database('default', TRUE);
		if($param) $q = $dbx->query("Select * from ST_PC_PG where Profit_Center in ('".join("','",$param)."')");
		else $q = $dbx->query("Select * from MST_Project_Group where Sts_Record='A'");
		//die($dbx->last_query());
		$opt[''] = "- Project -";
		foreach($q->result_array() as $r) {
			if($param) $opt[$r['PG_Code']] = $r['PG_Code'];
			else $opt[$r['PG_Code']] = $r['PG_Code']." - ".$r['PG_Name'];
		}
		return $opt;
	}
}

if (!function_exists('GetOptProperty')){	
	function GetOptProperty()
	{
		$CI =& get_instance();
		$dbx = $CI->load->database('default', TRUE);
		$q = $dbx->query("Select * from MST_Property where Sts_Record='A'");
		//die($dbx->last_query());
		$opt[''] = "- Property -";
		foreach($q->result_array() as $r) {
			$opt[$r['Prop_Type']] = $r['Prop_Type']." - ".$r['Prop_Name'];
		}		
		return $opt;
	}
}

if (!function_exists('GetOptUnit')){	
	function GetOptUnit()
	{
		$CI =& get_instance();
		$dbx = $CI->load->database('default', TRUE);
		$q = $dbx->query("Select * from MST_Unit_Type where Sts_Record='A'");
		//die($dbx->last_query());
		$opt[''] = "- Unit Type -";
		foreach($q->result_array() as $r) {
			//$opt[$r['UT_Code']] = $r['UT_Code']." - ".$r['UT_Name'];
			$opt[$r['UT_Code']] = $r['UT_Name'];
		}		
		return $opt;
	}
}

if (!function_exists('GetOptUnitLocation')){	
	function GetOptUnitLocation()
	{
		$CI =& get_instance();
		$opt_name=GetOptUnit();
		$dbx = $CI->load->database('default', TRUE);
		$q = $dbx->query("Select Unit_Type_Code from ST_Unit_Type_Location where Sts_Record='A' Group by Unit_Type_Code");
		//die($dbx->last_query());
		$opt[''] = "- Unit Type -";
		foreach($q->result_array() as $r) {
			$opt[$r['Unit_Type_Code']] = $r['Unit_Type_Code']." - ".$opt_name[$r['Unit_Type_Code']];
		}		
		return $opt;
	}
}

if (!function_exists('GetOptUnitPC')){	
	function GetOptUnitPC()
	{
		$CI =& get_instance();
		$dbx = $CI->load->database('default', TRUE);
		$q = $dbx->query("Select Unit_Code from ST_Unit_PC where Sts_Record='A'");
		$opt[''] = "- Unit -";
		foreach($q->result_array() as $r) {
			$opt[$r['Unit_Code']] = $r['Unit_Code'];
		}		
		//print_mz($opt);
		return $opt;
	}
}

if (!function_exists('GetOptPropLocation')){	
	function GetOptPropLocation()
	{
		$CI =& get_instance();
		$opt_name=GetOptProperty();
		$dbx = $CI->load->database('default', TRUE);
		$q = $dbx->query("Select Prop_Type from ST_Unit_Type_Location where Sts_Record='A' Group by Prop_Type");
		//die($dbx->last_query());
		$opt[''] = "- Property -";
		foreach($q->result_array() as $r) {
			$opt[$r['Prop_Type']] = $opt_name[$r['Prop_Type']];
		}		
		return $opt;
	}
}

if (!function_exists('GetOptHTC')){	
	function GetOptHTC()
	{
		$CI =& get_instance();
		$dbx = $CI->load->database('default', TRUE);
		$q = $dbx->query("Select * from Trx_HTC_Defect_List");
		//die($dbx->last_query());
		$opt[''] = "- HTC COde -";
		foreach($q->result_array() as $r) {
			$opt[$r['HTC_Code']] = $r['HTC_Code'];
		}		
		return $opt;
	}
}

if (!function_exists('GetOptLocation')){
	function GetOptLocation($ec=NULL,$pg=NULL,$pc=NULL,$pt=NULL,$ut=NULL)
	{
		$CI =& get_instance();
		$opt_name=GetOptLocationName();
		$dbx = $CI->load->database('default', TRUE);
		//$q = $dbx->query("Select * from ST_Property_Location where Sts_Record='A'");
		//$q = $dbx->query("Select * from ST_Unit_Type_Location where PG_Code='".$pg."' AND Prop_Type='".$pt."' AND Unit_Type_Code='".$ut."' AND Sts_Record='A'");
		//$q = $dbx->query("Select * from ST_NF_Data_Parameter where Project_Group='".$pg."' AND Prop_Type='".$pt."' AND Unit_Type_Code='".$ut."' AND Sts_Record='A'");
		$q = $dbx->query("Select * from NF_Fn_DropDown_Location('".$ec."','".$pg."','".$pc."','".$pt."','".$ut."')");
		//die("Select * from NF_Fn_DropDown_Location('".$ec."','".$pg."','".$pc."','".$pt."','".$ut."')");
		$opt[''] = "- Location -";
		foreach($q->result_array() as $r) {
			$opt[$r['Loc_Code']] = $opt_name[$r['Loc_Code']];
		}
		return $opt;
	}
}

if (!function_exists('GetOptLocationUC')){	
	function GetOptLocationUC($pg=NULL,$pt=NULL,$ut=NULL)
	{
		$CI =& get_instance();
		$opt_name=GetOptLocationName();
		$dbx = $CI->load->database('default', TRUE);
		$q = $dbx->query("Select * from ST_Unit_Type_Location where PG_Code='".$pg."' AND Prop_Type='".$pt."' AND Unit_Type_Code='".$ut."' AND Sts_Record='A'");
		$opt[''] = "- Location -";
		foreach($q->result_array() as $r) {
			$opt[$r['Loc_Code']] = $opt_name[$r['Loc_Code']];
		}
		return $opt;
	}
}

if (!function_exists('GetOptLocationName')){	
	function GetOptLocationName()
	{
		$CI =& get_instance();
		$dbx = $CI->load->database('default', TRUE);
		$q = $dbx->query("Select * from MST_Location where Sts_Record='A'");
		$opt[''] = "- Location -";
		foreach($q->result_array() as $r) {
			$opt[$r['Loc_Code']] = $r['Loc_Name'];
		}
		return $opt;
	}
}

if (!function_exists('GetOptEl')){	
	function GetOptEl()
	{
		$CI =& get_instance();
		$dbx = $CI->load->database('default', TRUE);
		$q = $dbx->query("Select * from MST_Element where Sts_Record='A'");
		$opt[''] = "- Element -";
		foreach($q->result_array() as $r) {
			$opt[$r['EL_Code']] = $r['EL_Code']." - ".$r['EL_Name'];
		}		
		return $opt;
	}
}

if (!function_exists('GetOptElement')){	
	function GetOptElement()
	{
		$CI =& get_instance();
		$el = GetOptEl();
		$dbx = $CI->load->database('default', TRUE);
		$q = $dbx->query("Select EL_Code from ST_Defect where Sts_Record='A' Group by EL_Code");
		//die($dbx->last_query());
		$opt[''] = "- Element -";
		foreach($q->result_array() as $r) {
			$opt[$r['EL_Code']] = $el[$r['EL_Code']];
		}		
		return $opt;
	}
}

if (!function_exists('GetOptDefect')){	
	function GetOptDefect()
	{
		$CI =& get_instance();
		$dbx = $CI->load->database('default', TRUE);
		//$q = $dbx->query("Select * from MST_Defect where Sts_Record='A'");
		$q = $dbx->query("Select * from ST_Defect where Sts_Record='A'");
		$opt[''] = "- Defect -";
		foreach($q->result_array() as $r) {
			//$opt[$r['EL_Code']." - ".$r['DF_Code']] = $r['EL_Code']." - ".$r['DF_Code']." - ".$r['DF_Name'];
			$opt[$r['DF_Code']] = $r['DF_Code']." - ".$r['DF_Name'];
		}		
		return $opt;
	}
}

if (!function_exists('GetOptStatus')){	
	function GetOptStatus()
	{
		$CI =& get_instance();
		$dbx = $CI->load->database('default', TRUE);
		$q = $dbx->query("Select * from ST_Record_Status where Sts_Record='A'");
		$opt[''] = "- Status -";
		foreach($q->result_array() as $r) {
			$opt[$r['Status_Record']] = $r['Status_Desc'];
		}		
		return $opt;
	}
}

if (!function_exists('GetOptCompany')){	
	function GetOptCompany()
	{
		$CI =& get_instance();
		$dbx = $CI->load->database('master', TRUE);
		$q = $dbx->query("Select * from ST_DILD_Company");
		$opt['-'] = "- Company -";
		foreach($q->result_array() as $r) {
			$opt[$r['Company_Code']] = $r['Company_Name'];
		}		
		return $opt;
	}
}

if (!function_exists('GetOptEntity')){	
	function GetOptEntity($param=NULL)
	{
		$CI =& get_instance();
		$dbx = $CI->load->database('default', TRUE);
		//$q = $dbx->query("Select * from ST_EC_Source");
		if($param) {
			//$q = $dbx->query("Select * from NF_VW_List_EC where Entity_Code in ('".join("','",$param)."')");
			//$q = $dbx->query("Select Entity_Code,EC_Name from NF_VW_List_Loc where Entity_Code in ('".join("','",$param)."') group by Entity_Code,EC_Name");
			/*Biasa*/
			//$q = $dbx->query("Select Entity_Code,EC_Name from ST_NF_Data_Parameter where Entity_Code in ('".join("','",$param)."') group by Entity_Code,EC_Name");
			/*Function*/
			$q = $dbx->query("SELECT * FROM NF_Fn_DropDown_EC() where Entity_Code in ('".join("','",$param)."') ");
			//$q = $dbx->query("Select a.Entity_Code,a.EC_Name from NF_VW_List_EC a inner join ST_Unit_PC b on b.Entity_Code=a.Entity_Code inner join ST_Unit_Type_Location c on c.Unit_Type_Code=b.Unit_Type_Code where a.Entity_Code in ('".join("','",$param)."') group by a.Entity_Code,a.EC_Name");
			//die($dbx->last_query());
		} else {
			//$q = $dbx->query("Select * from NF_VW_List_EC");
			$q = $dbx->query("Select * from NF_Fn_DropDown_EC()");
		}
		$opt['-'] = "- Entity -";
		foreach($q->result_array() as $r) {
			$opt[$r['Entity_Code']] = $r['EC_Name'];
		}		
		return $opt;
	}
}

if (!function_exists('GetOptProfitCenter')){	
	function GetOptProfitCenter($param=NULL)
	{
		$CI =& get_instance();
		$dbx = $CI->load->database('master', TRUE);
		//die("Select * from ST_Profit_Center where Profit_Center in ('".join("','",$param)."')");
		if($param) $q = $dbx->query("Select * from ST_Profit_Center where Profit_Center in ('".join("','",$param)."')");
		else $q = $dbx->query("Select * from ST_Profit_Center");
		$opt[''] = "- Profit Center -";
		foreach($q->result_array() as $r) {
			if($r['Profit_Center_Name']) $opt[$r['Profit_Center']] = $r['Profit_Center']." - ".$r['Profit_Center_Name'];
		}		
		return $opt;
	}
}

if (!function_exists('GetOptVendor')){	
	function GetOptVendor()
	{
		$CI =& get_instance();
		$dbx = $CI->load->database('default', TRUE);
		$q = $dbx->query("Select * from MST_Vendor WHERE Sts_Record='A'");
		$opt[''] = "- Vendor -";
		foreach($q->result_array() as $r) {
			$opt[$r['Ven_Code']] = $r['Ven_Name'];
		}		
		return $opt;
	}
}

if (!function_exists('GetOptContractor')){	
	function GetOptContractor($param)
	{
		$ven = GetOptVendor();
		$CI =& get_instance();
		$dbx = $CI->load->database('default', TRUE);
		//$q = $dbx->query("Select * from ST_Vendor_EC where Sts_Record='A' AND Entity_Code='".$param."'");
		$q = $dbx->query("Select * from NF_VW_List_Vendor where Entity_Code='".$param."'");
		$opt[''] = "- Contractor -";
		foreach($q->result_array() as $r) {
			$opt[$r['Ven_Code']] = $ven[$r['Ven_Code']];
		}
		return $opt;
	}
}

if (!function_exists('GetOptMainPIC')){	
	function GetOptMainPIC()
	{
		$CI =& get_instance();
		$dbx = $CI->load->database('default', TRUE);
		$q = $dbx->query("Select * from ST_Vendor_PIC WHERE Sts_Record='A'");
		$opt[''] = "- Main PIC -";
		foreach($q->result_array() as $r) {
			$opt[$r['PIC_Email']] = $r['PIC_Name']." (".$r['PIC_Email'].")";
		}		
		return $opt;
	}
}

if (!function_exists('GetOptWBSH')){	
	function GetOptWBSH()
	{
		$CI =& get_instance();
		$dbx = $CI->load->database('default', TRUE);
		$q = $dbx->query("Select * from MST_WBS_H");
		$opt[''] = "- WBS Header -";
		foreach($q->result_array() as $r) {
			$opt[$r['WBS_Code_H']] = $r['Wbs_Name_H'];
		}		
		return $opt;
	}
}

if (!function_exists('GetOptWBSD')){	
	function GetOptWBSD()
	{
		$CI =& get_instance();
		$dbx = $CI->load->database('default', TRUE);
		$q = $dbx->query("Select * from MST_WBS_D");
		$opt[''] = "- WBS Detail -";
		foreach($q->result_array() as $r) {
			$opt[$r['WBS_Code_D']] = $r['Wbs_Name_D'];
		}		
		return $opt;
	}
}

if (!function_exists('GetOptWBS')){	
	function GetOptWBS()
	{
		$wbs_h = GetOptWBSH();
		$wbs_d = GetOptWBSD();
		//print_mz($wbs_d);
		$CI =& get_instance();
		$dbx = $CI->load->database('default', TRUE);
		$q = $dbx->query("Select * from ST_WBS WHERE Sts_Record='A'");
		$opt[''] = "- WBS -";
		foreach($q->result_array() as $r) {
			$opt[$r['WBS_Code_D']] = $wbs_h[$r['WBS_Code_H']]." - ".$wbs_d[$r['WBS_Code_D']];
		}
		return $opt;
	}
}

if (!function_exists('GetOptWorkScope')){	
	function GetOptWorkScope()
	{
		$CI =& get_instance();
		//$dbx = $CI->load->database('master', TRUE);
		//$q = $dbx->query("Select * from ST_Vendor");
		$opt[''] = "- Work Scope -";
		$opt['MI'] = "Minor (Max 14 hari)";
		$opt['MJ'] = "Major (Max 30 hari)";
		//foreach($q->result_array() as $r) {
			//$opt[$r['Ven_Code']] = $r['Ven_Name'];
		//}
		return $opt;
	}
}

if (!function_exists('GetNFApv')){	
	function GetNFApv($pc,$seqn)
	{
		$CI =& get_instance();
		$dbx = $CI->load->database('default', TRUE);
		//$sql = "Select TOP 1 * from ST_NF_Apv where Apv_User='".$CI->session->userdata("int_id")."' AND PC='".$pc."' AND Flow_Type='".$flow."' AND Sts_Record='A' order by Apv_Seqn";
		$sql = "Select * from ST_NF_Apv where PC='".$pc."' AND Apv_Seqn='".$seqn."' AND Doc_Type='HTC' AND Sts_Record='A'";
		$q = $dbx->query($sql);
		if($q->num_rows() > 0) {
			foreach($q->result_array() as $key=> $xx) {
			//$xx = $q->result_array()[0];
				$field = array("EC","PG","PC","Doc_Type","Flow_Type","Apv_Seqn","Apv_Model","Apv_Order","Apv_Version","Apv_Type","Apv_Group","Apv_Default","Apv_User","Apv_Title","Apv_ByPass");
				foreach($field as $f) {
					if($f=="EC") $logs['EC_Data'] = $xx[$f];
					else if($f=="PG") $logs['PG_Code'] = $xx[$f];
					else if($f=="PC") $logs['PC_Data'] = $xx[$f];
					else $logs[$f] = $xx[$f];
				}
				$logs['Apv_Flag'] = "-";
		    $logs['Apv_Status'] = "A";
		    $logs['Apv_Action'] = "N";
		    $logs['Apv_Desc'] = "-";
		    $logs['Apv_Date'] = date("Y-m-d H:i:s");
		    $logs['Apv_Ven_Code'] = "-";
		    $logs['Apv_Status'] = "A";
		    $logs['Sts_Record'] = "A";
		    $logs['DTE'] = $logs['DTU'] = date("Y-m-d H:i:s");
				$logs['UE'] = $logs['UU'] = GetUserID();
				$logs_all[$key] = $logs;
			}
		} else return array();
		return $logs_all;
	}
}

if (!function_exists('GetNFLogApv')){	
	function GetNFLogApv($pc,$seqn)
	{
		$CI =& get_instance();
		$dbx = $CI->load->database('default', TRUE);
		//$sql = "Select TOP 1 * from ST_NF_Apv where PC='".$pc."' AND Apv_Seqn='".$seqn."' AND Sts_Record='A'";
		$sql = "Select TOP 1 * from ST_NF_Apv where PC='".$pc."' AND Apv_Seqn='".$seqn."' AND Sts_Record='A'";
		$q = $dbx->query($sql);
		if($q->num_rows() > 0) {
			$xx = $q->result_array()[0];
			$field = array("Doc_Type","Flow_Type","EC","PC","Apv_Seqn","Apv_Model","Apv_Order","Apv_Version","Apv_Type","Apv_Group","Apv_Default","Apv_User","Apv_Title","Apv_ByPass");
			foreach($field as $f) {
				if($f=="EC") $logs["EC_Data"] = $xx[$f];
				else if($f=="PC") $logs["PC_Data"] = $xx[$f];
				else $logs[$f] = $xx[$f];
			}
			return $logs;
		} else return array();
	}
}

if (!function_exists('TrxHTCApv')){
	function TrxHTCApv($pc,$htc_code,$item_code,$seqn) {
		$CI =& get_instance();
		$logs = GetNFApv($pc,1);
    $logs['Doc_Type'] = "HTC";
    $logs['EC_Data'] = GetECFromPC($pc);
    $logs['PC_Data'] = $pc;
    $logs['Doc_Code'] = $htc_code;
    $logs['PG_Code'] = GetPGFromPC($pc);
    $logs['Item_Code'] = $item_code;
    $logs['Apv_Flag'] = "-";
    $logs['Apv_Status'] = "A";
    $logs['Apv_Action'] = "A";
    $logs['Apv_Desc'] = "-";
    $logs['Apv_Date'] = date("Y-m-d H:i:s");
    $logs['Apv_Ven_Code'] = "-";
    $logs['Sts_Record'] = "A";
    $logs['DTE'] = $logs['DTU'] = date("Y-m-d H:i:s");
		$logs['UE'] = $logs['UU'] = GetUserID();
    $CI->db->insert("Trx_HTC_Apv", $logs);
	}
}

if (!function_exists('TrxNFLogApv')){	
	function TrxNFLogApv($pc,$htc_code,$seqn) {
		$CI =& get_instance();
		$nf_log = GetNFLogApv($pc,$seqn);
	  $nf_log['Doc_Code'] = $htc_code;
    $nf_log['PG_Data'] = GetPGFromPC($pc);
    $nf_log['Apv_Flag'] = "-";
    $nf_log['Apv_Date'] = date("Y-m-d H:i:s");
    $nf_log['Apv_Action'] = "N";
    $nf_log['Apv_Desc'] = "-";
    $nf_log['Apv_Status'] = "A";
	  $nf_log['Apv_Ven_Code'] = "-";
	  $nf_log['Log_Date_Time'] = date("Y-m-d H:i:s");
    $nf_log['Log_Desc'] = "-";
    $nf_log['Log_Action'] = "A";
    $nf_log['Sts_Record'] = "A";
    $nf_log['DTE'] = $nf_log['DTU'] = date("Y-m-d H:i:s");
		$nf_log['UE'] = $nf_log['UU'] = GetUserID();
    $q = GetAll("Trx_HTC_Defect_Item", array("HTC_Code"=> "where/".$htc_code, "PC_Data"=> "where/".$pc, "Sts_Record"=> "where/A"));
    foreach($q->result_array() as $r) {
	    $nf_log['Item_Code'] = $r['Item_Code'];
	    $log_sec = GetValue("Log_Seqn","Trx_NF_Log_Apv",array("PC_Data"=> "where/".$pc, "Item_Code"=> "where/".$r['Item_Code']));
	    $nf_log['Log_Seqn'] = $log_sec+1;
	    $CI->db->insert("Trx_NF_Log_Apv", $nf_log);
	  }
	}
}

?>