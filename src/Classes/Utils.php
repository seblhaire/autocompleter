<?php

namespace Seblhaire\Autocompleter\Classes;

use Stringy\Stringy as S;



final class Utils {

    // function to highlight search string in autocompleter result lines
    static public function highlite(
            string $line, // result string
            string $search, // search string
            string $classes // classes to highlight result
    ): string {
        $lowersrch = S::create($search)->toLowerCase();
        $lowerstr = S::create($line)->toLowerCase();
        $len = $lowerstr->length() + 1;
        $srchlen = $lowersrch->length();
        $idx = [];
        $pos = $lowerstr->indexOfLast($lowersrch);
        while ($pos !== false) {
            $idx[] = $pos;
            if ($pos == 0) {
                $pos = false;
            } else {
                $offset = - $len + $pos;
                $pos = $lowerstr->indexOfLast($lowersrch, $offset);
            }
        }
        $str = S::create($line);
        foreach ($idx as $i) {
            $str = $str->insert("</span>", $i + $srchlen)->insert('<span class="' . $classes . '">', $i);
        }
        return $str->__toString();
    }
}
