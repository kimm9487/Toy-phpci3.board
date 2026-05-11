<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * IDE-only type hints for CodeIgniter 3.
 *
 * CodeIgniter attaches libraries, models, and helpers dynamically at runtime.
 * Static analyzers such as Intelephense cannot always see those properties,
 * so this file documents the common controller/model properties used here.
 *
 * @property CI_Benchmark $benchmark
 * @property CI_Config $config
 * @property CI_DB_mysqli_driver $db
 * @property CI_Form_validation $form_validation
 * @property CI_Input $input
 * @property CI_Loader $load
 * @property CI_Output $output
 * @property CI_Pagination $pagination
 * @property CI_Router $router
 * @property CI_Security $security
 * @property CI_Session $session
 * @property CI_URI $uri
 * @property Auth_model $auth
 * @property Board_model $board
 */
class CI_Controller {}

class CI_Model {}

class MY_Controller extends CI_Controller {}

/**
 * @property CI_DB_mysqli_driver $db
 * @property CI_Input $input
 * @property CI_Loader $load
 * @property CI_Session $session
 */
class MY_Model extends CI_Model {}

/**
 * View variables.
 *
 * CodeIgniter views receive variables via extract() in CI_Loader::view(),
 * which static analyzers (Intelephense) cannot trace. Declaring them here
 * at file scope registers them as known globals so view files such as
 * application/views/board/form.php do not show "undefined variable" warnings.
 */
if (FALSE)
{
	/** @var string $mode */
	$mode = '';
	/** @var stdClass|null $post */
	$post = NULL;
	/** @var string $error */
	$error = '';
	/** @var string $action */
	$action = '';
	/** @var stdClass[] $replies */
	$replies = array();
	/** @var stdClass|null $reply_parent */
	$reply_parent = NULL;
	/** @var string $reply_error */
	$reply_error = '';
	/** @var stdClass|null $image */
	$image = NULL;
	/** @var stdClass[] $my_posts */
	$my_posts = array();
	/** @var stdClass[] $commented_posts */
	$commented_posts = array();
	/** @var stdClass|null $kpi */
	$kpi = NULL;
	/** @var stdClass[] $traffic */
	$traffic = array();
	/** @var stdClass|null $devices */
	$devices = NULL;
	/** @var stdClass[] $latest_posts */
	$latest_posts = array();
	/** @var stdClass[] $popular_posts */
	$popular_posts = array();
	/** @var stdClass[] $reports */
	$reports = array();
	/** @var stdClass[] $users */
	$users = array();
	/** @var stdClass[] $blocked_words */
	$blocked_words = array();
	/** @var string $message */
	$message = '';
	/** @var stdClass[] $rows */
	$rows = array();
	/** @var bool $rank */
	$rank = FALSE;
	/** @var stdClass[] $posts */
	$posts = array();
	/** @var string $pagination */
	$pagination = '';
	/** @var string $search_type */
	$search_type = '';
	/** @var string $search_keyword */
	$search_keyword = '';
}

// -----------------------------------------------------------------------
// CodeIgniter global helper function stubs (IDE only — never executed)
// -----------------------------------------------------------------------

if (FALSE)
{
	/**
	 * @param string $uri
	 * @param string|null $protocol
	 * @return string
	 */
	function site_url($uri = '', $protocol = NULL) { return ''; }

	/**
	 * @param string $uri
	 * @return string
	 */
	function base_url($uri = '') { return ''; }

	/**
	 * @param mixed  $var
	 * @param bool   $double_encode
	 * @return mixed
	 */
	function html_escape($var, $double_encode = TRUE) { return $var; }

	/**
	 * @param string $action
	 * @param array  $attributes
	 * @param bool   $hidden
	 * @return string
	 */
	function form_open($action = '', $attributes = array(), $hidden = array()) { return ''; }

	/**
	 * @param string $action
	 * @param array  $attributes
	 * @param bool   $hidden
	 * @return string
	 */
	function form_open_multipart($action = '', $attributes = array(), $hidden = array()) { return ''; }

	/**
	 * @param string $extra
	 * @return string
	 */
	function form_close($extra = '') { return ''; }

	/**
	 * @return string
	 */
	function validation_errors() { return ''; }

	/**
	 * @return string
	 */
	function current_url() { return ''; }

	/**
	 * @param string $uri
	 * @param bool   $method_check
	 * @return void
	 */
	function redirect($uri = '', $method_check = FALSE) {}
}
