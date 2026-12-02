<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$active_group = 'default';
$query_builder = TRUE;

$db['default'] = array(
	'dsn'	=> '',
	/*'hostname' => '103.37.124.145',
	'username' => 'sa',
	'password' => 'vr;z1o2loGY6',
	'database' => 'db_intiland',*/
	'hostname' => '202.51.108.53',
	'username' => 'int_siap',
	'password' => 'siap2026',
	'database' => 'INT_SIAP',
	'dbdriver' => 'sqlsrv',
	'dbprefix' => '',
	'pconnect' => TRUE,
	'db_debug' => (ENVIRONMENT !== 'production'),
	'cache_on' => FALSE,
	'cachedir' => '',
	'char_set' => 'utf8',
	'dbcollat' => 'utf8_general_ci',
	'swap_pre' => '',
	'encrypt' => FALSE,
	'compress' => FALSE,
	'stricton' => FALSE,
	'failover' => array(),
	'save_queries' => TRUE
);

$db['master'] = array(
	'dsn'	=> '',
	/*'hostname' => '103.37.124.145',
	'username' => 'sa',
	'password' => 'vr;z1o2loGY6',
	'database' => 'db_intiland',*/
	'hostname' => '202.51.108.53',
	'username' => 'int_siap',
	'password' => 'siap2026',
	'database' => 'DILD_MASTER',
	'dbdriver' => 'sqlsrv',
	'dbprefix' => '',
	'pconnect' => TRUE,
	'db_debug' => (ENVIRONMENT !== 'production'),
	'cache_on' => FALSE,
	'cachedir' => '',
	'char_set' => 'utf8',
	'dbcollat' => 'utf8_general_ci',
	'swap_pre' => '',
	'encrypt' => FALSE,
	'compress' => FALSE,
	'stricton' => FALSE,
	'failover' => array(),
	'save_queries' => TRUE
);

$db['live'] = array(
	'dsn'	=> '',
	/*'hostname' => '103.37.124.145',
	'username' => 'sa',
	'password' => 'vr;z1o2loGY6',
	'database' => 'db_intiland',*/
	'hostname' => '202.51.108.53',
	'username' => 'int_siap',
	'password' => 'siap2026',
	'database' => 'INT_SIAP',
	'dbdriver' => 'sqlsrv',
	'dbprefix' => '',
	'pconnect' => TRUE,
	'db_debug' => (ENVIRONMENT !== 'production'),
	'cache_on' => FALSE,
	'cachedir' => '',
	'char_set' => 'utf8',
	'dbcollat' => 'utf8_general_ci',
	'swap_pre' => '',
	'encrypt' => FALSE,
	'compress' => FALSE,
	'stricton' => FALSE,
	'failover' => array(),
	'save_queries' => TRUE
);