<?php

if (!class_exists('ListNode')) {
    class ListNode {
        public $val = 0;
        public $next = null;

        public function __construct($val = 0, $next = null) {
            $this->val = $val;
            $this->next = $next;
        }
    }
}

class Solution {

    /**
     * @param ListNode $l1
     * @param ListNode $l2
     * @return ListNode
     */
    function addTwoNumbers($l1, $l2) {
        $dummy = new ListNode(0);
        $current = $dummy;
        $carry = 0;

        while ($l1 !== null || $l2 !== null || $carry > 0) {
            $val1 = $l1 !== null ? $l1->val : 0;
            $val2 = $l2 !== null ? $l2->val : 0;

            $sum = $val1 + $val2 + $carry;
            $carry = intdiv($sum, 10);

            $current->next = new ListNode($sum % 10);
            $current = $current->next;

            if ($l1 !== null) {
                $l1 = $l1->next;
            }
            if ($l2 !== null) {
                $l2 = $l2->next;
            }
        }

        return $dummy->next;
    }
}

// Test example
function buildList(array $values): ?ListNode {
    $dummy = new ListNode(0);
    $current = $dummy;
    foreach ($values as $value) {
        $current->next = new ListNode($value);
        $current = $current->next;
    }
    return $dummy->next;
}

function listToArray(?ListNode $head): array {
    $result = [];
    while ($head !== null) {
        $result[] = $head->val;
        $head = $head->next;
    }
    return $result;
}

$solution = new Solution();
print_r(listToArray($solution->addTwoNumbers(buildList([2, 4, 3]), buildList([5, 6, 4])))); // [7, 0, 8]
print_r(listToArray($solution->addTwoNumbers(buildList([0]), buildList([0]))));             // [0]
print_r(listToArray($solution->addTwoNumbers(buildList([9, 9, 9, 9, 9, 9, 9]), buildList([9, 9, 9, 9])))); // [8, 9, 9, 9, 0, 0, 0, 1]
