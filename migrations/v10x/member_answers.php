<?php
/**
 *
 * Age Verification extension for the phpBB Forum Software package
 *
 * @copyright (c) 2026, phpBB Modders, https://www.phpbbmodders.com/
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 */

namespace phpbbmodders\ageverification\migrations\v10x;

/**
 * Saves a member's "too young" answer on their account, and adds the
 * setting that deactivates members who give it
 */
class member_answers extends \phpbb\db\migration\migration
{
	/**
	 * {@inheritdoc}
	 */
	public function effectively_installed()
	{
		return $this->db_tools->sql_column_exists($this->table_prefix . 'users', 'user_ageverification_no');
	}

	/**
	 * {@inheritdoc}
	 */
	public static function depends_on()
	{
		return ['\phpbbmodders\ageverification\migrations\v10x\install'];
	}

	/**
	 * user_ageverification_no: the board's answer version when the member
	 * said they are too young, 0 for never
	 *
	 * {@inheritdoc}
	 */
	public function update_schema()
	{
		return [
			'add_columns' => [
				$this->table_prefix . 'users' => [
					'user_ageverification_no' => ['USINT', 0],
				],
			],
		];
	}

	/**
	 * {@inheritdoc}
	 */
	public function revert_schema()
	{
		return [
			'drop_columns' => [
				$this->table_prefix . 'users' => [
					'user_ageverification_no',
				],
			],
		];
	}

	/**
	 * {@inheritdoc}
	 */
	public function update_data()
	{
		return [
			// Deactivate members who say they are too young (0 no, 1 yes); off
			// so nothing changes until the admin chooses
			['config.add', ['ageverification_deactivate', 0]],
		];
	}
}
