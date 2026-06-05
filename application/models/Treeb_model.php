<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Treeb_model extends CI_Model {

    // Get single node details
    public function get_node($user_id) {
        return $this->db->where('user_id', $user_id)->get('reg_table')->row_array();
    }

    // Get children of a parent
    public function get_children($parent_id) {
        return $this->db->where('parent_idd', $parent_id)
                        ->get('reg_table')->result_array();
    }

    // Build tree with left/right from actual_position
    public function build_tree($user_id, $depth = 2, $level = 0) {
        $node = $this->get_node($user_id);
        if (!$node) return null;

        $tree = [
            'user_id'  => $node['user_id'],
            'istopup'  => isset($node['istopup']) ? $node['istopup'] : 0,
            'children' => ['left' => null, 'right' => null]
        ];

        if ($level < $depth) {
            $children = $this->get_children($user_id);

            foreach ($children as $child) {
                if ($child['actual_position'] == 'left') {
                    $tree['children']['left'] = $this->build_tree($child['user_id'], $depth, $level + 1);
                } elseif ($child['actual_position'] == 'right') {
                    $tree['children']['right'] = $this->build_tree($child['user_id'], $depth, $level + 1);
                }
            }
        }

        return $tree;
    }

    // Convert left/right children into array for D3
    public function format_tree($node) {
        if (!$node) return null;

        $children = [];
        if (!empty($node['children']['left'])) {
            $children[] = $this->format_tree($node['children']['left']);
        } else {
            $children[] = ['user_id' => 'Empty Left', 'istopup' => 0, 'children' => []];
        }
        if (!empty($node['children']['right'])) {
            $children[] = $this->format_tree($node['children']['right']);
        } else {
            $children[] = ['user_id' => 'Empty Right', 'istopup' => 0, 'children' => []];
        }

        return [
            'user_id'  => $node['user_id'],
            'istopup'  => $node['istopup'],
            'children' => $children
        ];
    }
}
