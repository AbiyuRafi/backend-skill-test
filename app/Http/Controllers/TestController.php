<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TestController extends Controller
{
    public function index()
    {
        return view('home');
    }

    public function soal1()
    {
        $input = "aaabbcccddeddbzaa";
        $counts = [];
        $order = [];

        for ($i = 0; $i < strlen($input); $i++) {
            $char = $input[$i];
            if (!isset($counts[$char])) {
                $counts[$char] = 0;
                $order[] = $char;
            }
            $counts[$char]++;
        }

        $result = "";

        foreach ($order as $char) {
            $result .= $char;

            if ($counts[$char] > 1) {
                $result .= $counts[$char];
            }
        }
        return $result;
    }

    public function soal2()
    {
        $array = [9, 3, 7, 8, 2, 6, 1, 4, 10, 2, 2, 3];
        $r = count($array);

        for ($i = 0; $i < $r - 1; $i++) {
            for ($j = 0; $j < $r - $i - 1; $j++) {
                if ($array[$j] > $array[$j + 1]) {
                    $temp = $array[$j];
                    $array[$j] = $array[$j + 1];
                    $array[$j + 1] = $temp;
                }
            }
        }
        return $array;
    }

    public function soal3(Request $request)
    {
        $type =  $request->type;
        $qty = $request->qty;
        $day = $request->day;

        $total = null;

        if ($type && $qty && $day) {

            if ($type == 'A') {
                $price = 99900;
                $total = $price * $qty;

                if ($qty > 50) {
                    $total *= 0.95;
                }

                if (in_array($day, ['Senin', 'Kamis'])) {
                    $total *= 0.90;
                }
            } elseif ($type == 'B') {
                $price = 49900;
                $total = $price * $qty;

                if ($qty > 100) {
                    $total *= 0.90;
                }

                if ($day == 'Jumat') {
                    $total *= 0.95;
                }
            }
            $total = "Rp " . number_format($total, 0, ',', '.');
        }
        return view('soal3', compact('total', 'type', 'qty', 'day'));
    }
}
