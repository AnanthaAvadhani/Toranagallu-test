<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

/*
|--------------------------------------------------------------------------
| File and Directory Modes
|--------------------------------------------------------------------------
|
| These prefs are used when checking and setting modes when working
| with the file system.  The defaults are fine on servers with proper
| security, but you may wish (or even need) to change the values in
| certain environments (Apache running a separate process for each
| user, PHP under CGI with Apache suEXEC, etc.).  Octal values should
| always be used to set the mode correctly.
|
*/
define('FILE_READ_MODE', 0644);
define('FILE_WRITE_MODE', 0666);
define('DIR_READ_MODE', 0755);
define('DIR_WRITE_MODE', 0777);

/*
|--------------------------------------------------------------------------
| File Stream Modes
|--------------------------------------------------------------------------
|
| These modes are used when working with fopen()/popen()
|
*/

define('FOPEN_READ',							'rb');
define('FOPEN_READ_WRITE',						'r+b');
define('FOPEN_WRITE_CREATE_DESTRUCTIVE',		'wb'); // truncates existing file data, use with care
define('FOPEN_READ_WRITE_CREATE_DESTRUCTIVE',	'w+b'); // truncates existing file data, use with care
define('FOPEN_WRITE_CREATE',					'ab');
define('FOPEN_READ_WRITE_CREATE',				'a+b');
define('FOPEN_WRITE_CREATE_STRICT',				'xb');
define('FOPEN_READ_WRITE_CREATE_STRICT',		'x+b');
define('title','JSW Ladle');
define('FOLDERN','jsw');
define( 'GOOGLE_API_KEY', 'AIzaSyCUssHX1NNa6xjPwvexwtzdBqrB3GR5TMY' );
define('fottertitle','JSW LADLE');
// 🔹 Source constants
define('LOADS_SOURCE_TMT', "'BF3','BF4'");
define('LOADS_SOURCE_FMT', "'BF1','BF2','Corex1','Corex2'");
define('bf_weighment_SOURCE_TMT', "'BF3','BF4'");
define('bf_weighment_SOURCE_FMT', "'BF1','BF2','Corex1','Corex2'");
define('af_weighment_SOURCE_TMT', "'BF3','BF4'");
define('af_weighment_SOURCE_FMT', "'BF1','BF2','Corex1','Corex2'");
define('hm_onwheel_SOURCE_TMT', "'BF3','BF4'");
define('hm_onwheel_SOURCE_FMT', "'BF1','BF2','Corex1','Corex2'");






/* End of file constants.php */
/* Location: ./application/config/constants.php */