<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pool_model extends CI_Model
{
    /**
     * Get level income for a pool and level
     */
    private function get_level_income($pool, $level)
    {
        $pools = [
            1 => [0, 10, 20, 40, 80, 160],
            2 => [0, 20, 40, 80, 160, 320],
            3 => [0, 60, 120, 240, 480, 960],
            4 => [0, 240, 480, 960, 1920, 3840],
            5 => [0, 800, 1600, 3200, 6400, 12800],
            6 => [0, 3600, 7200, 14400, 28800, 57600],
            7 => [0, 20000, 40000, 80000, 160000, 320000],
            8 => [0, 120000, 240000, 480000, 960000, 1920000],
            9 => [0, 1000000, 2000000, 4000000, 8000000, 16000000],
            10 => [0, 8000000, 16000000, 32000000, 64000000, 128000000],
            11 => [0, 60000000, 120000000, 240000000, 480000000, 960000000]
        ];

        return isset($pools[$pool][$level]) ? $pools[$pool][$level] : 0;
    }

    /**
     * Get upgrade cost to next pool
     */
    private function get_pool_upgrade_amount($pool)
    {
        $costs = [0, 110, 220, 860, 2440, 9800, 61600, 320000, 2720000, 21000000, 158000000, 860000000];
        return isset($costs[$pool]) ? $costs[$pool] : 0;
    }


    /**
     * Get auto income based on upgrade value
     */
    private function get_incomeaoto($upgrade)
    {
        $valueue = array(
            '110' => 310,
            '220' => 620,
            '860' => 1860,
            '2440' => 7440,
            '9800' => 24800,
            '61600' => 111600,
            '320000' => 620000,
            '2720000' => 3720000,
            '21000000' => 31000000,
            '158000000' => 248000000,
            '860000000' => 1860000000
        );

        return isset($valueue[(string)$upgrade]) ? $valueue[(string)$upgrade] : 0;
    }




    /**
     * Get level thresholds
     */

  public function full_filled_subtree_depth($root_id, $target_pool_no)
{
    $this->load->database();

    $depth = 0;
    $current_level = [$root_id];

    while (!empty($current_level)) {
        $expected_nodes = pow(2, $depth);
        $next_level = [];

        // Build next level and filter only valid children
        foreach ($current_level as $node_id) {
            $this->db->where('parent_id', $node_id);
            $children = $this->db->get('auto_poolpv')->result_array();

            foreach ($children as $child) {
                $next_level[] = $child;
            }
        }

        // Check if next level is complete
        if (count($next_level) != pow(2, $depth + 1)) {
            break; // not fully filled
        }

        // Check if all nodes in next level have matching pool_no
        foreach ($next_level as $child) {
            if ($child['pool_no'] != $target_pool_no) {
                return $depth; // mismatch found
            }
        }

        // Valid level, increase depth
        $depth++;
        $current_level = array_column($next_level, 'id');
    }

    if($depth>5)
    {
        $mydepth=5;
    }else{
        $mydepth=$depth;
    }
    return $mydepth;
}

    private function get_level_thresholds()
    {
        return [0, 2, 6, 14, 30, 62];
    }


    /**
     * Process a single user's pool levels and upgrades
     */
    public function process_user_pool($id, $registeruser_id, $current_pool)
    {
        //$thresholds = $this->get_level_thresholds();

        // Sanitize team count
        // $team = is_numeric($team) && $team >= 0 ? (int)$team : 0;

        // Determine achieved level
        // $achieved_level = 0;
        // foreach ($thresholds as $level => $threshold) {
        //     if ($team >= $threshold) {
        //         $achieved_level = $level;
        //     }
        // }
        $achieved_level=$this->full_filled_subtree_depth($id, $current_pool);

        if ($achieved_level == 0) {
            return;  // No payout if no level achieved
        }

        // Get last paid level
        $query = $this->db
            ->select_max('level')
            ->where('pool_id', $id)
            ->where('pool', $current_pool)
            ->get('pool_statuss')
            ->row();

        $last_level_paid = $query && $query->level ? (int)$query->level : 0;

        // Pay for new levels
        for ($level = $last_level_paid + 1; $level <= $achieved_level; $level++) {
            $income = $this->get_level_income($current_pool, $level);
            if ($income > 0) {
                $already = $this->db
                    ->where('pool_id', $id)
                    ->where('registeruser_id', $registeruser_id)
                    ->where('pool', $current_pool)
                    ->where('level', $level)
                    ->where('credit >', 0)
                    ->get('pool_statuss')
                    ->num_rows();

                if ($already == 0) {
                    $deduction = $income * 0.10;
                    $net = $income - $deduction;

                    $this->db->insert('pool_statuss', [
                        'pool_id'         => $id,
                        'registeruser_id' => $registeruser_id,
                        'pool'            => $current_pool,
                        'level'           => $level,
                        'credit'          => $income,
                        'debit'           => 0,
                        'wdate'           => date('Y-m-d H:i:s'),
                        'wstatus'         => 'success',
                        'remark'          => "Level $level income (Deducted: $deduction)"
                    ]);

                    // Optional logging
                    log_message('info', "User $registeruser_id earned level $level income of $income in pool $current_pool");
                }
            }
        }

        // Upgrade logic if level 5 achieved
        if ($achieved_level >= 5) {
            $upgrade_amount = $this->get_pool_upgrade_amount($current_pool);

            $upgrade_done = $this->db
                ->where('pool_id', $id)
                ->where('registeruser_id', $registeruser_id)
                ->where('pool', $current_pool)
                ->where('level', 6)
                ->where('debit >', 0)
                ->get('pool_statuss')
                ->num_rows();

            if ($upgrade_done == 0) {
                // Debit entry for upgrade
                $amount = $this->get_incomeaoto($upgrade_amount);
                    $income=$amount-$upgrade_amount;
                    $deduction=$income*0.10;
                    $net=$income-$deduction;
                $this->db->insert('pool_statuss', [
                    'pool_id'         => $id,
                    'registeruser_id' => $registeruser_id,
                    'pool'            => $current_pool,
                    'level'           => 6,
                    'credit'          => 0,
                    'debit'           => $upgrade_amount,
                    'wdate'           => date('Y-m-d H:i:s'),
                    'wstatus'         => 'success',
                    'remark'          => "Pool upgrade to " . ($current_pool + 1)
                ]);

                // Credit entry in success_pool_statuss (✅ fixed key names)
                $this->db->insert('success_pool_statuss', [
                    'pool_id'         => $id,
                    'registeruser_id' => $registeruser_id,
                    'pool'            => $current_pool,
                    'level'           => 6,
                    'credit'          => $upgrade_amount,
                    'debit'           => 0,
                    'wdate'           => date('Y-m-d H:i:s'),
                    'wstatus'         => 'success',
                    'remark'          => "Pool upgrade to " . ($current_pool + 1)
                ]);
                 $this->db->insert('ax_tbl_nonworking', [
                        'registeruser_id' => $registeruser_id,
                        'credit'          => $net,
                        'debit'           => 0,
                        'wdate'           => date('Y-m-d H:i:s'),
                        'wstatus'         => 'Autopool Income',
                        'remark'          => "Pool-id : $id Pool: $current_pool",
                        'withdra_method'  =>"Total ₹ $income , Decution ₹ $deduction   (5% Admin & 5% TDS Charge)"
                    ]);

                // Update current pool number in auto_poolpv
                $this->db
                    ->where('id', $id)
                    ->update('auto_poolpv', ['pool_no' => $current_pool + 1]);

                log_message('info', "User $registeruser_id upgraded to pool " . ($current_pool + 1));
            }
        }
    }
}
