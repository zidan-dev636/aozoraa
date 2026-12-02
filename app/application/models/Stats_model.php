<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 *
 * Model Admin_model
 *
 * This Model for ...
 * 
 * @package		CodeIgniter
 * @category	Model
 * @author    Setiawan Jodi <jodisetiawan@fisip-untirta.ac.id>
 * @link      https://github.com/setdjod/myci-extension/
 * @param     ...
 * @return    ...
 *
 */

class Stats_model extends CI_Model
{

	// ------------------------------------------------------------------------

	public function __construct()
	{
		parent::__construct();
	}

	// ------------------------------------------------------------------------


	// ------------------------------------------------------------------------

	public function countAll_by($page)
	{
		return $this->db->get_where('sk_stats', ['by_page' => $page]);
	}

	public function countMonth_byPage($page, $datenow = '')
	{
		$stats = array();
		if ($datenow == '') {
			$datenow = date('Y');
		} else {
			$datenow = $datenow;
		}
		for ($i = 1; $i <= 12; $i++) {
			$count = $this->db->query("SELECT * FROM sk_stats WHERE CAST(substr(created_at, 1, 4) AS INTEGER) = $datenow AND CAST(substr(created_at, 6, 2) AS INTEGER) = $i AND by_page='$page'")->num_rows();
			$stats[$i] = $count;
		}
		return $stats;
	}

	public function countDays_byPage($page, $year = '', $month = '')
	{
		if ($year == '' && $month == '') {
			$year = date("Y");
			$month = date("m");
		} else {
			$year = $year;
			$month = $month;
		}
		$data = '';
		$dates = cal_days_in_month(CAL_GREGORIAN, $month, $year);
		for ($i = 1; $i < $dates + 1; $i++) {
			$count = $this->db->query("SELECT * FROM sk_stats WHERE CAST(substr(created_at, 1, 4) AS INTEGER) = $year AND CAST(substr(created_at, 6, 2) AS INTEGER) = $month AND CAST(substr(created_at, 9, 2) AS INTEGER) = $i AND by_page='$page'")->num_rows();
			$data = "$data,$count";
		}
		return ltrim($data, ',');
	}

	// ------------------------------------------------------------------------

}

/* End of file Admin_model.php */
/* Location: ./application/models/Admin_model.php */
