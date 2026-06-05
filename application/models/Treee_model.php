<?php
class Treee_model extends CI_Model {

    // public function get_all_nodes()
    // {
    //     return $this->db->select('id, user_id, parent_idd, actual_position')
    //                     ->from('reg_table')
    //                     ->get()
    //                     ->result_array();
    // }

    // public function get_node_by_userid($user_id)
    // {
    //     return $this->db->select('id, user_id, parent_idd, actual_position')
    //                     ->from('reg_table')
    //                     ->where('user_id', $user_id)
    //                     ->get()
    //                     ->row_array();
    // }

    // public function get_root()
    // {
    //     return $this->db->select('id, user_id, parent_idd, actual_position')
    //                     ->from('reg_table')
    //                     ->where('parent_idd', 0)
    //                     ->get()
    //                     ->row_array();
    // }
public function get_all_nodes()
    {
        return $this->db->select('user_id, parent_idd, actual_position')
                        ->from('reg_table')
                        ->get()
                        ->result_array();
    }

    public function get_node_by_userid($user_id)
    {
        return $this->db->select('user_id, parent_idd, actual_position')
                        ->from('reg_table')
                        ->where('user_id', $user_id)
                        ->get()
                        ->row_array();
    }

    // Count how many users are on left side and right side of $root_user_id
    public function count_left_right($root_user_id)
    {
        // Load all nodes once
        $rows = $this->db->select('user_id, parent_idd, actual_position')
                         ->from('reg_table')->get()->result_array();

        // Build parent -> children map (keyed by parent user_id)
        $childrenMap = [];
        foreach ($rows as $r) {
            $p = $r['parent_idd'];
            $childrenMap[$p][] = $r;
        }

        // Find immediate left & right child of the root
        $leftChild = null; $rightChild = null;
        foreach (($childrenMap[$root_user_id] ?? []) as $child) {
            $pos = strtolower(trim((string)$child['actual_position']));
            if ($pos === 'left')  $leftChild  = $child;
            if ($pos === 'right') $rightChild = $child;
        }

        // DFS count including the node itself
        $subtreeSize = function ($uid) use (&$childrenMap, &$subtreeSize) {
            $count = 1; // count this node
            if (!empty($childrenMap[$uid])) {
                foreach ($childrenMap[$uid] as $ch) {
                    $count += $subtreeSize($ch['user_id']);
                }
            }
            return $count;
        };

        // Left/right counts include that immediate child + all its descendants
        $leftCount  = $leftChild  ? $subtreeSize($leftChild['user_id'])  : 0;
        $rightCount = $rightChild ? $subtreeSize($rightChild['user_id']) : 0;

        return ['left' => $leftCount, 'right' => $rightCount];
    }
 
    public function get_side_users_array($parent_idd)
    {
        if ($parent_idd === null) {
            return [
                'left_users_array'  => [],
                'right_users_array' => []
            ];
        }

        // get all nodes
        $nodes = $this->get_all_nodes();

        // root node
        $root = $this->get_node_by_userid($parent_idd);
        if (!$root) {
            return [
                'left_users_array'  => [],
                'right_users_array' => []
            ];
        }

        // find left and right children of root
        $children = array_filter($nodes, function($n) use ($root) {
            return $n['parent_idd'] === $root['user_id'];
        });

        $left_child = null;
        $right_child = null;
        foreach ($children as $child) {
            if (strtolower($child['actual_position']) == 'left') {
                $left_child = $child;
            } elseif (strtolower($child['actual_position']) == 'right') {
                $right_child = $child;
            }
        }

        // collect nodes recursively
        $left_nodes = [];
        if ($left_child) {
            $this->collect_side_nodesss($nodes, $left_child['user_id'], $left_nodes);
        }

        $right_nodes = [];
        if ($right_child) {
            $this->collect_side_nodesss($nodes, $right_child['user_id'], $right_nodes);
        }

        return [
            'left_users_array'  => $left_nodes,
            'right_users_array' => $right_nodes
        ];
    }

    private function collect_side_nodesss($nodes, $user_id, &$list)
    {
        $list[] = $user_id;

        $children = array_filter($nodes, function($n) use ($user_id) {
            return $n['parent_idd'] === $user_id;
        });

        foreach ($children as $child) {
            $this->collect_side_nodesss($nodes, $child['user_id'], $list);
        }
    }
    public function get_all_myleft_right_teams_mynodee($parent_idd)
    {
        $team_counts = $this->get_side_users_array($parent_idd);

        // Default
        $leftuser = 0;
        $rightuser = 0;

        if (!empty($team_counts['left_users_array'])) {
            $leftuser = $this->db->where_in('user_id', $team_counts['left_users_array'])
                                 ->where('istopup', 1)
                                 ->count_all_results('reg_table');
        }

        if (!empty($team_counts['right_users_array'])) {
            $rightuser = $this->db->where_in('user_id', $team_counts['right_users_array'])
                                  ->where('istopup', 1)
                                  ->count_all_results('reg_table');
        }

        return array(
            'left_teams'  => $leftuser,
            'right_teams' => $rightuser
        );
    }




}