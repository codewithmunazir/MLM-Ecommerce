<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Autopool_model extends CI_Model
{
     public function __construct()
    {
      parent::__construct();
       $this->load->helper('commonn_helper');
      date_default_timezone_set('Asia/Kolkata');
    }
    public function complete_levels($root_id = 1, $after_count = 3)
    {
        $total_nodes = 1 + (int)$after_count; // root + after nodes
        $level = 0;
        $used_nodes = 0;

        while (true) {
            $nodes_this_level = pow(2, $level);

            if ($used_nodes + $nodes_this_level <= $total_nodes) {
                $used_nodes += $nodes_this_level;
                $level++;
            } else {
                break;
            }
        }

        echo "Given Root ID: $root_id<br>";
        echo "Total Nodes: $total_nodes<br>";
        echo "Complete Levels: $level";
    }

    public function full_filled_depth($root_id)
{
    $this->load->database();
    $current_level = [$root_id];
    $depth = 0;

    while (!empty($current_level)) {
        $expected_nodes = pow(2, $depth);
        $next_level = [];

        foreach ($current_level as $node_id) {
            $this->db->where('parent_id', $node_id);
            $children = $this->db->get('auto_poolpv')->result_array();

            foreach ($children as $child) {
                $next_level[] = $child['id'];
            }
        }

        if (count($current_level) == $expected_nodes) {
            $depth++;
            $current_level = $next_level;
        } else {
            break;
        }
    }

    return $depth;
}
// public function full_filled_subtree_depth($root_id)
// {
//     $this->load->database();
//     $current_level = [$root_id];
//     $depth = 0;

//     while (!empty($current_level)) {
//         $expected_nodes = pow(2, $depth);
//         $next_level = [];

//         foreach ($current_level as $node_id) {
//             $this->db->where('parent_id', $node_id);
//             $children = $this->db->get('auto_poolpv')->result_array();

//             foreach ($children as $child) {
//                 $next_level[] = $child['id'];
//             }
//         }

//         if (count($current_level) == $expected_nodes) {
//             $depth++;
//             $current_level = $next_level;
//         } else {
//             break;
//         }
//     }

//     return $depth;
// }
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

    return $depth;
}
///
public function refull_filled_subtree_depth($root_id, $target_pool_no)
{
    $this->load->database();

    $depth = 0;
    $current_level = [$root_id];
    $remaining_node_ids = [];

    while (!empty($current_level)) {
        $expected_nodes = pow(2, $depth);
        $next_level = [];

        // Fetch children of all nodes in current level
        foreach ($current_level as $node_id) {
            $this->db->where('parent_id', $node_id);
            $children = $this->db->get('auto_poolpv')->result_array();

            foreach ($children as $child) {
                $next_level[] = $child;
            }
        }

        // Check if next level is fully filled
        if (count($next_level) != pow(2, $depth + 1)) {
            foreach ($next_level as $child) {
                if ($child['pool_no'] == $target_pool_no) {
                    $remaining_node_ids[] = $child['id'];
                }
            }
            break;
        }

        // Check if all nodes in next level match pool_no
        foreach ($next_level as $child) {
            if ($child['pool_no'] != $target_pool_no) {
                foreach ($next_level as $c) {
                    if ($c['pool_no'] == $target_pool_no) {
                        $remaining_node_ids[] = $c['id'];
                    }
                }
                return [
                    'depth' => $depth,
                    'remaining_nodes' => $remaining_node_ids
                ];
            }
        }

        // All good → move to next level
        $depth++;
        $current_level = array_column($next_level, 'id');
    }

    return [
        'depth' => $depth,
        'remaining_nodes' => $remaining_node_ids
    ];
}







}