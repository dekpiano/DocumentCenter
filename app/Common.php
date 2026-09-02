<?php

/**
 * The goal of this file is to allow developers a location
 * where they can overwrite core procedural functions and
 * replace them with their own. This file is loaded during
 * the bootstrap process and is called during the framework's
 * execution.
 *
 * This can be looked at as a `master helper` file that is
 * loaded early on, and may also contain additional functions
 * that you'd like to use throughout your entire application
 *
 * @see: https://codeigniter.com/user_guide/extending/common.html
 */

/**
 * คำนวณปีงบประมาณไทย (Thai Government Fiscal Year)
 * เริ่มต้น 1 ตุลาคม สิ้นสุด 30 กันยายน ของปีถัดไป
 * - เดือน 10, 11, 12 (ต.ค. - ธ.ค.): ปี พ.ศ. ปัจจุบัน + 1
 * - เดือน 1 - 9 (ม.ค. - ก.ย.): ปี พ.ศ. ปัจจุบัน
 *
 * @param string|int|null $date วันที่หรือ timestamp
 * @return int ปีงบประมาณ (พ.ศ.)
 */
if (!function_exists('getFiscalYear')) {
    function getFiscalYear($date = null): int
    {
        $time = $date ? (is_numeric($date) ? (int)$date : strtotime($date)) : time();
        $month = (int) date('n', $time);
        $yearCe = (int) date('Y', $time);
        $yearBe = $yearCe + 543;

        return ($month >= 10) ? ($yearBe + 1) : $yearBe;
    }
}

