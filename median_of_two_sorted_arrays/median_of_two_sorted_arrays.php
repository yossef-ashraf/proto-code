<?php

class Solution {

    /**
     * @param Integer[] $nums1
     * @param Integer[] $nums2
     * @return Float
     */
    function findMedianSortedArrays($nums1, $nums2) {
        $super_array = array_merge($nums1, $nums2);
        sort($super_array);
        $count = count($super_array);
        $middle_num = (int) ($count / 2);
        $fin_num = $count % 2 == 1 ? $super_array[$middle_num] : ($super_array[$middle_num - 1] + $super_array[$middle_num]) / 2;
        return $fin_num;
    }
}

// Test example
$solution = new Solution();
echo $solution->findMedianSortedArrays([1, 3], [2]) . "\n";    // 2
echo $solution->findMedianSortedArrays([1, 2], [3, 4]) . "\n"; // 2.5
